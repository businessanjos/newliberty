<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class ReactivatedLeads extends Component
{
    public array $filters = [];
    public $validContacts;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.reactivated-leads');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $this->filters = $filters;
    }

    public function mount()
    {
        $this->filters = [];
    }

    public function render()
    {
        $companyId = session('company_id'); 
        $this->tag_id = $this->filters['tag_id'] ?? [];

        // base query
        $query = DB::table('messages as f')
            ->join('messages as r', function($join) {
                $join->on('r.contact_id', '=', 'f.contact_id')
                    ->whereColumn('r.created_at', '>', 'f.created_at')
                    ->where('r.is_message_by_contact', 1);
            })
            ->join('contacts as c', 'c.id', '=', 'r.contact_id')
            ->join('contacts_tags as ct', 'ct.contact_id', '=', 'c.id')
            ->where('f.company_id', $companyId)
            ->where('f.is_message_by_contact', 0)
            ->whereNotNull('f.follow_up_id')
            ->when(!empty($this->tag_id), function ($q) {
                $q->whereIn('ct.tag_id', $this->tag_id);
            });

        // aplica filtro de período
        switch ($this->filters['filterPeriod'] ?? 'today') {
            case 'today':
                $query->whereDate('r.created_at', date('Y-m-d'));
                break;

            case 'week':
                $query->whereBetween('r.created_at', [
                    now()->subDays(7)->toDateString(),
                    now()->toDateString()
                ]);
                break;

            case 'month':
                $query->whereMonth('r.created_at', date('m'))
                    ->whereYear('r.created_at', date('Y'));
                break;

            case 'quarter':
                $query->whereBetween('r.created_at', [
                    now()->subMonths(3)->toDateString(),
                    now()->toDateString()
                ]);
                break;

            case 'year':
                $query->whereYear('r.created_at', date('Y'));
                break;
        }

        // pega a contagem de leads que responderam
        $this->validContacts = $query->distinct('r.contact_id')->count('r.contact_id');

        return view('livewire.companies.reactivated-leads', [
            'validContacts' => $this->validContacts,
        ]);
    }

}
