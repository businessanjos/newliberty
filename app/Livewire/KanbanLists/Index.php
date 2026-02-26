<?php

namespace App\Livewire\KanbanLists;

use App\Models\Company;
use Livewire\Component;
use App\Models\KanbanTask;
use App\Models\KanbanList;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Modules\Contacts\Models\Contact;
use App\Enums\IntegrationClinicaRyka;
use App\Enums\KanbanListStatus;
use App\Models\KanbanHistory;
use App\Models\User;
use App\Services\Integration\ActionIntegrationService;
use App\Services\KanbanHistory\KanbanHistoryService;
use App\Services\Negotiation\UpdateNegotiationByMovingDefaultKanban;

class Index extends Component
{
    use WithPagination;

    public $kanbanId, $title, $itemId, $listId, $taskId, $color;
    public $editingListId = null;
    public $editingListTitle = '';
    public $colors = ['primary', 'success', 'danger', 'warning', 'info', 'dark'];
    public $colorLabels = [
        'primary' => 'Azul',
        'success' => 'Verde',
        'danger'  => 'Vermelho',
        'warning' => 'Amarelo',
        'info'    => 'Ciano',
        'dark'    => 'Preto'
    ];

    public $filterPeriod;
    public $customStartDate;
    public $customEndDate;
    public $search;
    public $listsId;
    public $lists;
    public $tasks;
    public $company;
    public $tags;
    public $users;
    public $tagFilter;
    public $userFilter;

    public $route = '';

    public function mount($kanbanId)
    {
        $this->kanbanId = $kanbanId;
        $this->company = Company::find(session('company_id'));
        $this->lists = KanbanList::where('kanban_id', $this->kanbanId)->orderBy('order', 'asc')->get();
        $this->listsId = $this->lists->pluck('id')->toArray();
        $this->getTasks();
        $company_id = session('company_id');
        $this->tags = Tag::when(isset($company_id) && !is_null($company_id), function ($q) use ($company_id) {
            $q->where('company_id', $company_id);
        })->get();
        $this->users = User::where('company_id', session('company_id'))->get();
    }

    public function updatedCustomStartDate()
    {
        // forçar reenderizar
    }

    public function updatedCustomEndDate()
    {
        // forçar reenderizar
    }

    public function updatedFilterPeriod()
    {
        $this->dispatch('$refresh');
    }

    public function updatedSearch()
    {
        $this->getTasks();
    }

    public function updatedRoute($value)
    {
        return redirect()->route($value);
    }

    // Exclui uma lista e suas tasks
    #[On('delete')]
    public function deleteList()
    {
        $list = KanbanList::find($this->itemId);
        KanbanTask::where('list_id', $list->id)->delete();

        $list->delete();
    }

    // Editar uma lista
    public function editList($listId)
    {
        $list = KanbanList::find($listId);
        $this->listId = $list->id;
        $this->color = $list->color;
    }

    // Salvar a lista
    public function saveList()
    {
        $list = KanbanList::find($this->listId);
        $list->color = $this->color;
        $list->save();

        $this->dispatch('close-modal-listedit');
    }

    // Editar title da lista
    public function editListTitle($listId)
    {
        $this->editingListId = $listId;
        $list = KanbanList::find($listId);
        $this->editingListTitle = $list->title ?? '';
    }

    // Salvar title da lista
    public function saveListTitle($listId)
    {
        $list = KanbanList::find($listId);
        $list = $list->find($listId);
        if ($list) {
            $list->title = $this->editingListTitle;
            $list->save();
        }
        $this->editingListId = null;
    }

    // Salva a lista
    public function save()
    {
        $this->validate(['title' => 'required|min:3']);

        $lastOrder = KanbanList::where('kanban_id', $this->kanbanId)
            ->max('order') ?? 0;

        KanbanList::create([
            'title' => $this->title,
            'kanban_id' => $this->kanbanId,
            'order' => $lastOrder + 1,
        ]);

        $this->reset('title');
        $this->dispatch('close-modal-list');
    }

    // Abre o modal de edição de uma tarefa
    public function editTask($taskId)
    {
        $task = KanbanTask::find($taskId);
        $this->taskId = $task->id;
        $this->color = $task->color;
    }

    // Salva a tarefa
    public function saveTask()
    {
        $task = KanbanTask::find($this->taskId);
        $task->color = $this->color;
        $task->save();

        $this->dispatch('close-modal-task');
    }

    // Atualiza a ordem das listas
    public function updateListOrder($items)
    {
        if (!auth()->user()->hasRole('admin')) {
            return;
        }

        foreach ($items as $item) {
            KanbanList::where('id', $item['value'])
                ->update(['order' => $item['order']]);
        }
    }

    // Atualiza a ordem das tarefas
    public function updateTaskOrder($params)
    {
        $task = KanbanTask::findOrFail($params['taskId']);
        $task->touch();

        if ($params['oldListId'] != $params['newListId']) {
            $task->list_id = $params['newListId'];

            $contact = Contact::where('id', $task->contact_id)->first();
            $companyId = session('company_id');
            $company = Company::where('id', $companyId)->first();
            $kanbanList = KanbanList::where('id', $task->list_id)->first();

            $previousKanbanList = KanbanList::findOrFail($params['oldListId']);
            $nextKanbanList = KanbanList::findOrFail($params['newListId']);

            $historyService = new KanbanHistoryService();

            $kanbanHistory = $historyService->createHistory(
                $contact->id,
                $company->id,
                $previousKanbanList,
                $nextKanbanList
            );

            if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && !is_null($contact) && !is_null($contact->clinica_ryka_id)) {
                (new ActionIntegrationService)->updateActionContactIntegration($contact, KanbanListStatus::from($kanbanList->id));
            }

            if($params['negotiationId']) {
                (new UpdateNegotiationByMovingDefaultKanban)->edit($params['negotiationId'], $params['newListId']);
            }
        }
        $task->save();
    }

    public function loadMoreTasks($listId)
    {
        $query = KanbanTask::where('list_id', $listId)
            ->leftJoin('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
            ->leftJoin('contacts_tags', 'contacts_tags.contact_id', '=', 'contacts.id');
        switch ($this->filterPeriod) {
                case 'today':
                    $query->whereDate('kanban_tasks.updated_at', now());
                    break;
                case 'week':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
                    break;

                case 'month':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->startOfMonth(),
                        now()->endOfMonth()
                    ]);
                    break;

                case 'quarter':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->firstOfQuarter(),
                        now()->lastOfQuarter()
                    ]);
                    break;

                case 'year':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->startOfYear(),
                        now()->endOfYear()
                    ]);
                    break;

                case 'custom':
                    if ($this->customStartDate && $this->customEndDate) {
                        $start = \Carbon\Carbon::parse($this->customStartDate)->startOfDay();
                        $end = \Carbon\Carbon::parse($this->customEndDate)->endOfDay();
                        $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
                    } else {
                        $query->whereRaw('1 = 0'); // força resultado vazio se não tiver datas
                    }
                    break;

                default:
                    $query->whereDate('kanban_tasks.updated_at', now());
                    break;
            }

        $data = $query->select(
            'kanban_tasks.*',
            'contacts.name',
            'contacts.phone',
            DB::raw('GROUP_CONCAT(contacts_tags.tag_id) as tags')
        )
            ->groupBy('kanban_tasks.id', 'contacts.id')
            ->orderBy('order')
            ->skip($this->tasks[$listId]['item'])
            ->take(10)
            ->get()
            ->toArray();
        $this->tasks[$listId]['item'] += 10;
        $this->tasks[$listId]['data'] = array_merge($this->tasks[$listId]['data'] ?? [], $data);
    }

    public function getTasks()
    {
        $tasksByList = [];

        foreach ($this->listsId as $listId) {
            $query = KanbanTask::where('kanban_tasks.list_id', $listId)
                ->leftJoin('contacts', 'contacts.id', '=', 'kanban_tasks.contact_id')
                ->leftJoin('contacts_tags', 'contacts_tags.contact_id', '=', 'contacts.id')
                ->leftJoin('negotiations', 'negotiations.id', '=', 'kanban_tasks.negotiation_id');

            // Filtro de período
            switch (isset($this->filterPeriod) ? $this->filterPeriod : 'month') {
                case 'today':
                    $query->whereDate('kanban_tasks.updated_at', now());
                    break;
                case 'week':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->startOfWeek(),
                        now()->endOfWeek()
                    ]);
                    break;

                case 'month':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->startOfMonth(),
                        now()->endOfMonth()
                    ]);
                    break;

                case 'quarter':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->firstOfQuarter(),
                        now()->lastOfQuarter()
                    ]);
                    break;

                case 'year':
                    $query->whereBetween('kanban_tasks.updated_at', [
                        now()->startOfYear(),
                        now()->endOfYear()
                    ]);
                    break;

                case 'custom':
                    if ($this->customStartDate && $this->customEndDate) {
                        $start = \Carbon\Carbon::parse($this->customStartDate)->startOfDay();
                        $end = \Carbon\Carbon::parse($this->customEndDate)->endOfDay();
                        $query->whereBetween('kanban_tasks.updated_at', [$start, $end]);
                    } else {
                        $query->whereRaw('1 = 0'); // força resultado vazio se não tiver datas
                    }
                    break;

                default:
                    break;
            }

            // Filtro por empresa
            $company = $this->company;
            $query->when(isset($company), function ($q) use ($company) {
                return $q->where('kanban_tasks.user_id', $company->id);
            });

            // Filtro por nome ou telefone
            $query->when($this->search, function ($q) {
                return $q->where(function ($query) {
                    $query->where('contacts.name', 'like', '%' . $this->search . '%')
                        ->orWhere('contacts.phone', 'like', '%' . $this->search . '%');
                });
            });

            // Filtro de tag
            $query->when($this->tagFilter, function ($q) {
                return $q->where('contacts_tags.tag_id', $this->tagFilter);
            });

            // Filtro por usuário
            $query->when($this->userFilter, function ($q) {
                return $q->where('contacts.user_id', $this->userFilter);
            });

            // Total com filtro aplicado
            $tasksByList[$listId]['total'] = $query->distinct('kanban_tasks.id')->count('kanban_tasks.id');

            // Dados paginados
            $tasksByList[$listId]['item'] = 10;
            $tasksByList[$listId]['data'] = (clone $query) // Clonar para não afetar a query original
                ->select(
                    'kanban_tasks.*',
                    'contacts.name',
                    'contacts.phone',
                    'negotiations.id as negotiation_id',
                    'negotiations.name as negotiation_name',
                    'negotiations.estimated_value as negotiation_estimated_value',
                    DB::raw('GROUP_CONCAT(contacts_tags.tag_id) as tags')
                )
                ->groupBy('kanban_tasks.id', 'contacts.id', 'negotiations.id')
                ->orderBy('order')
                ->limit(10)
                ->get()
                ->toArray();
        }

        $this->tasks = $tasksByList;
    }

    public function render()
    {
        $niche = session('company_id') ? Company::with('niche')
                        ->where('id', session('company_id'))
                        ->first()
                        ->niche
                        ->name : '';

        $this->getTasks();

        return view('livewire.kanban-lists.index', [
            'colors' => $this->colors,
            'colorLabels' => $this->colorLabels,
            'niche' => $niche ? $niche : ''
        ]);
    }
}
