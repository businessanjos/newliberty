<?php

namespace App\Livewire\FollowJourney;

use App\Models\Journey;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

class Index extends Component
{
    public $journeys = [];
    public $search = '';
    public $itemId;
    public $leadsActive;

    public function mount()
    {
        $this->loadJourneys();
        $this->leadsActive = Contact::where('company_id', session('company_id'))->count();
    }

    public function updatedSearch()
    {
        $this->loadJourneys();
    }

    public function loadJourneys()
    {
        $this->journeys = Journey::with([
            'followUpMessages.tags',
            'followUpMessages.followUpByTags',
            'followUpMessages.followUpByKanbanStatus.kanbanList',
            'followUpMessages.followUpRule', 
        ])
        ->where('company_id', session('company_id'))
        ->where(function ($query) {
            $query->whereHas('followUpMessages.followUpRule', function ($q) {
                $q->where('company_id', session('company_id'));
            })
            ->orWhereDoesntHave('followUpMessages'); 
        })
        ->when($this->search, function ($query) {
            $query->where('title', 'like', '%' . $this->search . '%');
        })
        ->get()
        ->map(function ($journey) {
            // Total de contatos potenciais da jornada 
            $totalContacts = $this->getTotalContactsForJourney($journey);
            
            // Total de contatos reativados (responderam após follow-up)
            $totalReactive = $this->getTotalContactsReactiveJourney($journey);

            // Preenche os atributos no objeto
            $journey->total_contacts   = $totalContacts;
            $journey->reactive_contacts = $totalReactive;
            $journey->reactive_percent  = $totalContacts > 0
                ? round(($totalReactive / $totalContacts) * 100, 2)
                : 0;

            return $journey;
        });
    }

    private function getTotalContactsForJourney($journey): int
    {
        $companyId = session('company_id');

        // 1. Extração de IDs das regras 
        $tagIds = $journey->followUpMessages
            ->flatMap(fn($msg) => $msg->tags->pluck('id'))
            ->unique()
            ->filter()
            ->values() // Opcional, mas limpa os índices do array
            ->all();

        $kanbanListIds = $journey->followUpMessages
            ->flatMap(fn($msg) => $msg->followUpByKanbanStatus->pluck('kanban_list_id'))
            ->unique()
            ->filter()
            ->values()
            ->all();

        // 2. Verificação de existência de uma "regra inversa"
        // Uma mensagem sem tag e sem status de kanban significa que queremos atingir
        // os contatos que NÃO se encaixam nas outras regras.
        $hasInverseRule = $journey->followUpMessages->contains(fn($msg) =>
            $msg->tags->isEmpty() && $msg->followUpByKanbanStatus->isEmpty()
        );

        // Se não há NENHUMA regra em toda a jornada, o alvo são todos os contatos.
        if (empty($tagIds) && empty($kanbanListIds)) {
            return DB::table('contacts')
                ->where('company_id', $companyId)
                ->count();
        }

        // 3. Construção da query de forma condicional e mais limpa
        $contactsWithRulesQuery = DB::table('contacts as c')
            ->where('c.company_id', $companyId)
            // Adiciona o join e o filtro de tags APENAS se houver $tagIds
            ->when($tagIds, function ($query) use ($tagIds) {
                $query->join('contacts_tags as ct', 'ct.contact_id', '=', 'c.id')
                    ->whereIn('ct.tag_id', $tagIds)
                    ->whereNull('ct.deleted_at');
            })
            // Adiciona o join e o filtro de kanban APENAS se houver $kanbanListIds
            ->when($kanbanListIds, function ($query) use ($kanbanListIds) {
                // Se o join com 'contacts_tags' já foi feito, não podemos usar um join simples
                // para 'kanban_tasks', pois isso criaria um AND muito restritivo.
                // Para encontrar contatos que tenham A TAG *OU* A LISTA, o ideal seria outra abordagem.
                // Contudo, seu código original implementa um AND (tem a tag E está na lista).
                // Manterei essa lógica. Se a lógica for OU, a query precisa ser mais complexa.
                $query->join('kanban_tasks as kt', 'kt.contact_id', '=', 'c.id')
                    ->whereIn('kt.list_id', $kanbanListIds);
            });

        $contactsWithRulesCount = $contactsWithRulesQuery->distinct()->count('c.id');

        // 4. Aplicação da lógica de inversão, se necessário
        if ($hasInverseRule) {
            // Apenas fazemos essa query extra se a regra de inversão existir
            $totalCompanyContacts = DB::table('contacts')
                ->where('company_id', $companyId)
                ->count();

            // O total será todos os contatos da empresa MENOS os que já foram filtrados
            return $totalCompanyContacts - $contactsWithRulesCount;
        }

        // Se não houver regra de inversão, o total é simplesmente a contagem dos filtrados
        return $contactsWithRulesCount;
    }

    private function getTotalContactsReactiveJourney($journey)
    {
        $companyId = session('company_id');

        return DB::table('messages as f')
            ->where('f.company_id', $companyId)
            ->where('f.is_message_by_contact', 0)
            ->whereNotNull('f.follow_up_id')

            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('messages as r')
                ->whereColumn('r.contact_id', 'f.contact_id')
                ->whereColumn('r.created_at', '>', 'f.created_at')
                ->where('r.is_message_by_contact', 1);
            })

            ->whereExists(function ($q) use ($journey) {
                $q->select(DB::raw(1))
                ->from('follow_up_messages as fum')
                ->where('fum.journey_id', $journey->id)
                ->where(function ($q2) {
                    $q2->whereColumn('f.templates_meta_id', 'fum.templates_meta_id')
                        ->orWhereColumn('f.templates_evo_id', 'fum.templates_evo_id');
                });
            })

            ->distinct('f.contact_id')
            ->count('f.contact_id');
    }

    public function activeDeactive($id)
    {
        $journey = Journey::find($id);
        if ($journey) {
            $journey->update(['status' => !$journey->status]);
            $this->loadJourneys();
        }
    }

    #[On('delete')]
    public function delete()
    {
        $journey = Journey::where('id', $this->itemId)->first();
        if ($journey) {
            $journey->delete();
            $this->loadJourneys();
        }
    }

    public function render()
    {
        return view('livewire.follow-journey.index', [
            'journeys' => $this->journeys,
            'leadsActive' => $this->leadsActive
        ]);
    }
}
