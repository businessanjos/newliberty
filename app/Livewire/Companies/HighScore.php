<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Contacts\Models\Contact;

#[Isolate]
class HighScore extends Component
{
    public $scoreHigh;
    public $tag_id = [ ];

    public function placeholder()
    {
        return view('placeholders.companies.high-score');
    }

    #[On('updateFilters')]
    public function getInfos($filters) {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';

        $companyId = session('company_id');
        $this->tag_id = $filters['tag_id'] ?? null;
        // Filtro hoje
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
            if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
                $this->scoreHigh = Contact::where('company_id', $companyId)
                    ->where('score_mosaic', '>=', 80)
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
                    ->whereDate('updated_at', date('Y-m-d'))
                    ->count();
            }
        }

        // Filtro semanal 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'week') {
            $this->scoreHigh = Contact::where('company_id', $companyId)
                    ->where('score_mosaic', '>=', 80)
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        }

        // Filtro mes 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'month') {
            $this->scoreHigh = Contact::where('company_id', $companyId)
                    ->where('score_mosaic', '>=', 80)
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])->count();
        }

        // Filtro trimestre
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'quarter') {
           $this->scoreHigh = Contact::where('company_id', $companyId)
                    ->where('score_mosaic', '>=', 80)
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfQuarter(), now()->endOfQuarter()])->count();
        }

        // Filtro ano 
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'year') {
            $this->scoreHigh = Contact::where('company_id', $companyId)
                    ->where('score_mosaic', '>=', 80)
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                            $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->whereBetween('updated_at', [now()->startOfYear(), now()->endOfYear()])->count();
        }

        // Sem Filtro 
        if (empty($filters['filterPeriod'])) {
            $this->scoreHigh = Contact::where('company_id', $companyId)
                    ->where('score_mosaic', '>=', 80)
                    ->when($this->tag_id, function ($query) {
                        $query->whereHas('ContactTags', function ($q) {
                             $q->whereIn('tag_id', $this->tag_id);
                        });
                    })
            ->count();
        }
        
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.high-score');
    }
}
