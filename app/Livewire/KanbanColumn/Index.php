<?php

namespace App\Livewire\KanbanColumn;

use App\Models\Company;
use App\Models\Contact;
use App\Models\KanbanBoard;
use App\Models\KanbanColumn;
use App\Models\KanbanColumnContacts;
use App\Models\Tag;
use App\Models\User;
use App\Services\Pipedrive\PipedriveService;
use Carbon\Carbon;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $kanbans = [];
    public $kanbanId = null;
    public $tags;
     public $users;

    public $filterPeriod = 'today';
    public $customStartDate;
    public $customEndDate;
    public $tagFilter;
    public $userFilter;

    public $search;

    public $pipelines;
    public $pipelineId;
    public $pipeLineIntegration;
    public $pipedriveToken;
    public $showIntegrationPanel = false;

    public function mount()
    {
        $this->kanbans = KanbanBoard::where('company_id', session('company_id'))->get();
        $this->kanbanId = session('kanban_id') ?? KanbanBoard::where('company_id', session('company_id'))->first()->id ?? null;

        $company_id = session('company_id');
        $this->tags = Tag::when($company_id, function ($q) use ($company_id) {
            $q->where('company_id', $company_id);
        })->get();
        $this->users = User::where('company_id', session('company_id'))->get();

        $company = Company::find(session('company_id'));
        if ($company->pipedrive_token) {
            $this->updatePipeline();
        }

        if (!$this->pipeLineIntegration) {
            $this->showIntegrationPanel = true;
        }

        $this->pipedriveToken = $company->pipedrive_token;

    }

    public function updatePipeline(){
        $company_id = session('company_id');
        $pipeline = new PipedriveService(Company::find($company_id));

        $response = $pipeline->getPipelines();

        $this->pipelineId = KanbanBoard::where('id', $this->kanbanId)->first()->pipeline_id ?? null;

        $pipeExists = KanbanBoard::where('company_id', $company_id)->pluck('pipeline_id')->toArray();

        $this->pipelines = collect($response['data'] ?? [])
            ->pluck('name', 'id')
            ->filter(fn($item, $key) => !in_array($key, $pipeExists))
            ->toArray();
        
        $this->pipeLineIntegration = $pipeline->getPipelineIntegration($this->pipelineId);
        $this->pipeLineIntegration = $this->pipeLineIntegration['data']['name'] ?? null;

        if ($this->pipeLineIntegration) {
            $this->dispatch('close-pipedrive-modal');
        }
    }

    public function changePipeline()
    {
        $kanban = KanbanBoard::find($this->kanbanId);

        $kanban->pipeline_id = $this->pipelineId;
        $kanban->save();

        // Colunas do Kanban
        $columns = KanbanColumn::where('kanban_board_id', $kanban->id)->get();

        // Stages do Pipedrive (API retorna array)
        $stagesResponse = (new PipedriveService($kanban->company))
            ->getStages($this->pipelineId);

        // Transforma em Collection indexada pelo nome do stage
        $stages = collect($stagesResponse['data'] ?? [])
            ->mapWithKeys(function ($stage) {
                return [
                    strtolower(trim($stage['name'])) => $stage
                ];
            });

        foreach ($columns as $column) {

            // Atenção: você está usando description, não name
            $columnName = strtolower(trim($column->description));

            if ($stages->has($columnName)) {
                $stage = $stages->get($columnName);

                $column->stage_pipedrive = $stage['id'];
            } else {
                $column->stage_pipedrive = null;
            }

            $column->save();
        }

        $this->updatePipeline();
    }

    public function getColumns()
    {
        $this->pipelineId = KanbanBoard::where('id', $this->kanbanId)->first()->pipeline_id ?? null;
        $this->updatePipeline();
        return KanbanColumn::query()
            ->where('kanban_board_id', $this->kanbanId)
            ->orderBy('order', 'asc');
    }

    public function updatedKanbanId($value)
    {
        if ($value === 'create') {
            return redirect()->route('kanban-board.create');
        }
    }

    public function applyFilter(){
        return $this->filterPeriod;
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
    }

    public function applyDateFilter($query)
    {
        switch ($this->applyFilter()) {
            case 'today':

                $query->whereDate('kanban_column_contacts.updated_at', now());
                break;

            case 'week':
                $query->whereBetween('kanban_column_contacts.updated_at', [
                    now()->startOfWeek(), now()->endOfWeek()
                ]);
                break;

            case 'month':
                $query->whereBetween('kanban_column_contacts.updated_at', [
                    now()->startOfMonth(), now()->endOfMonth()
                ]);
                break;

            case 'quarter':
                $query->whereBetween('kanban_column_contacts.updated_at', [
                    now()->firstOfQuarter(), now()->lastOfQuarter()
                ]);
                break;

            case 'year':
                $query->whereBetween('kanban_column_contacts.updated_at', [
                    now()->startOfYear(), now()->endOfYear()
                ]);
                break;

            case 'custom':
                if ($this->customStartDate && $this->customEndDate) {
                    $start = Carbon::parse($this->customStartDate)->startOfDay();
                    $end = Carbon::parse($this->customEndDate)->endOfDay();
                    $query->whereBetween('kanban_column_contacts.updated_at', [$start, $end]);
                } else {
                    $query->whereRaw('1 = 0'); // evita resultados vazios
                }
                break;
        }

        return $query;
    }

    public function getContactsColumns (){

        return $this->getColumns()
            ->with(['kanbanColumnContacts' => function ($query) {

                $this->applyDateFilter($query);

                if (!empty($this->tagFilter)) {
                    $query->whereHas('contact.tags', function ($q) {
                        $q->where('tags.id', $this->tagFilter);
                    });
                }

                if (!empty($this->userFilter)) {
                    $query->whereHas('contact', function ($q) {
                        $q->where('user_id', $this->userFilter);
                    });
                }

                if (!empty($this->search)) {
                    $query->whereHas('contact', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                            ->orWhere('phone', 'like', '%' . $this->search . '%');
                    });
                }

                $query->with('contact.tags')
                    ->orderBy('kanban_column_contacts.updated_at', 'desc');
                $query->with('negotiation');
            }])
            ->get();
    }

    #[On('columnCreated')]
    public function refreshColumns()
    {
        // Força atualização se necessário
    }

    public function updateContactOrder($groups)
    {
        $kanban = KanbanBoard::find($this->kanbanId);

        foreach ($groups as $group) {

            $columnId = $group['value'];

            foreach ($group['items'] as $item) {

                $pivotId = $item['value'];

                $pivot = KanbanColumnContacts::find($pivotId);

                if (!$pivot) {
                    continue;
                }

                // Se não mudou de coluna, ignora
                if ($pivot->kanban_column_id == $columnId) {
                    continue;
                }

                // Atualiza coluna
                $pivot->update([
                    'kanban_column_id' => $columnId
                ]);

                // ===== PIPEDRIVE =====
                if ($kanban->company->pipedrive_token) {

                    $contact = Contact::find($pivot->contact_id);
                    $stagePipe = KanbanColumn::find($columnId);
                    if ($contact && $contact->pipedrive_dead_id) {
                        (new PipedriveService($kanban->company))
                            ->moveDealToStage(
                                $contact->pipedrive_dead_id,
                                $stagePipe->stage_pipedrive
                            );
                    }
                }
            }
        }
    }


    // Remover integração com PipeDrive
    public function unIntegrate(){
        $kanban = KanbanBoard::find($this->kanbanId);
        $kanban->pipeline_id = null;
        $kanban->save();

        $this->updatePipeline();
    }

    public function createPipedrive(){
        $company_id = session('company_id');
        $pipeline = new PipedriveService(Company::find($company_id));
        $kanban = KanbanBoard::find($this->kanbanId);
        
        $pipe = $pipeline->createPipedrive([
            'name' => $kanban->name,
            'active' => true
        ]);

        $kanban->pipeline_id = $pipe['data']['id'];
        $kanban->save();
        
        $columns = KanbanColumn::where('kanban_board_id', $kanban->id)->get();

        foreach ($columns as $column) {
            $stage = $pipeline->createStage([
                'name' => $column->description,
                'pipeline_id' => $kanban->pipeline_id
            ]);

            $column->stage_pipedrive = $stage['data']['id'];
            $column->save();
        }
    }

    public function render()
    {
        return view('livewire.kanban_column.index', [
            'columns' => $this->getContactsColumns(),
        ]);
    }
}
