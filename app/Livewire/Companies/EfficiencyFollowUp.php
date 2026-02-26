<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

#[Isolate]
class EfficiencyFollowUp extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public string $pageName = 'followUpPage';
    public $tag_id = [];

    public array $filters = [];
    public $mensagemSelecionada = null;

    public function placeholder()
    {
        return view('placeholders.companies.efficiency-follow-up');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $this->filters = $filters;
        $this->resetPage($this->pageName); // reseta paginação ao trocar filtro
    }

    public function mount()
    {
        $this->filters = []; 
    }

    public function render()
    {
        $companyId = session('company_id');
        $this->tag_id = $this->filters['tag_id'] ?? [];

        $query = DB::table(DB::raw("(
            SELECT 
                fu.value,
                fu.contact_id,
                fu.created_at,
                (
                    SELECT r.id
                    FROM messages r
                    WHERE r.contact_id = fu.contact_id
                    AND r.created_at > fu.created_at
                    AND r.is_message_by_contact = 1
                    ORDER BY r.created_at
                    LIMIT 1
                ) AS first_response_id
            FROM messages fu
            WHERE fu.company_id = $companyId
            AND fu.follow_up_id IS NOT NULL
        ) as sub"));

        if ($this->tag_id) {
            $query->join('contacts_tags as ct', 'ct.contact_id', '=', 'sub.contact_id')
                ->whereIn('ct.tag_id', $this->tag_id)
                ->whereNull('ct.deleted_at');
        }

        $query->selectRaw("
                value as mensagem_enviada,
                COUNT(*) as enviados,
                SUM(first_response_id IS NOT NULL) as respondidos,
                ROUND(SUM(first_response_id IS NOT NULL) / COUNT(*) * 100, 0) as taxa_resposta
            ")
            ->groupBy('value')
            ->orderByDesc('enviados');

        switch ($this->filters['filterPeriod'] ?? 'today') {
            case 'today':
                $query->whereDate('sub.created_at', now()->toDateString());
                break;

            case 'week':
                $query->whereBetween('sub.created_at', [
                    now()->subDays(7)->toDateString(),
                    now()->toDateString()
                ]);
                break;

            case 'month':
                $query->whereMonth('sub.created_at', now()->month)
                    ->whereYear('sub.created_at', now()->year);
                break;

            case 'quarter':
                $query->whereBetween('sub.created_at', [
                    now()->subMonths(3)->toDateString(),
                    now()->toDateString()
                ]);
                break;

            case 'year':
                $query->whereYear('sub.created_at', now()->year);
                break;

            default:
                // sem filtro adicional
                break;
        }

        $results = $query->paginate(10, ['*'], $this->pageName);

        return view('livewire.companies.efficiency-follow-up', [
            'results' => $results
        ]);
    }

}
