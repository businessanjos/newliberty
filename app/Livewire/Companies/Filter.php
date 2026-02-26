<?php

namespace App\Livewire\Companies;

use App\Models\KanbanTask;
use App\Models\Tag;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

class Filter extends Component
{
    public $filterPeriod = 'today';
    public $customStartDate;
    public $customEndDate;
    public $tags;
    public $tag_id = [];
    public $totalLeads;

    public function mount() {
        $this->tags = Tag::where('company_id', session('company_id'))->get();
        $this->totalLeads = KanbanTask::where('kanban_tasks.user_id', session('company_id'))->
        whereBetween('kanban_tasks.updated_at', [now()->startOfDay(), now()->endOfDay()])->count();
        $this->filterPeriod = 'today';
    }

    public function updateFilters()
    {
        $filters = [
            'filterPeriod'     => $this->filterPeriod,
            'customStartDate'  => $this->customStartDate,
            'customEndDate'    => $this->customEndDate,
            'tag_id'           => $this->tag_id,
        ];

        $this->dispatch('updateFilters', $filters);
        $this->updateTotalLeads($filters);
    }

    public function updateTotalLeads($filters)
    {
        $companyId = session('company_id');
        $query = KanbanTask::where('kanban_tasks.user_id', $companyId);

        // aplica período
        $start = null;
        $end   = null;
        switch ($filters['filterPeriod'] ?? null) {
            case 'today':
                $start = now()->startOfDay();
                $end   = now()->endOfDay();
                break;
            case 'week':
                $start = now()->startOfWeek();
                $end   = now()->endOfWeek();
                break;
            case 'month':
                $start = now()->startOfMonth();
                $end   = now()->endOfMonth();
                break;
            case 'quarter':
                $start = now()->startOfQuarter();
                $end   = now()->endOfQuarter();
                break;
            case 'year':
                $start = now()->startOfYear();
                $end   = now()->endOfYear();
                break;
            case 'custom':
                $start = $filters['customStartDate'] ?? null;
                $end   = $filters['customEndDate'] ?? null;
                break;
        }

        if ($start && $end) {
            $query->whereBetween('updated_at', [$start, $end]);
        }

        // aplica tag
        if (!empty($filters['tag_id'])) {
            $query->when($this->tag_id,
                fn($q) => $q->whereHas('contact.tags',
                fn($q) => $q->where('tag_id', $this->tag_id))
            );
        }

        $this->totalLeads = $query->count();

    }

    public function render()
    {
        return view('livewire.companies.filter', [
            'tags' => $this->tags,
            'totalLeads' => $this->totalLeads,
        ]);
    }
}
