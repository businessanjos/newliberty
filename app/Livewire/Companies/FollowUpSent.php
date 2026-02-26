<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Wpbox\Models\Message;

#[Isolate]
class FollowUpSent extends Component
{
    public $totalSent;
    public $tag_id = [ ];
    public $converted;

    public function placeholder()
    {
        return view('placeholders.companies.follow-up-sent');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $this->tag_id = $filters['tag_id'] ?? [];
        $companyId = session('company_id');

        // Determina intervalo de datas
        switch ($filters['filterPeriod'] ?? 'today') {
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
                $start = $filters['customStartDate'];
                $end   = $filters['customEndDate'];
                break;
            default:
                $start = null;
                $end   = null;
        }

        // Contagem de mensagens enviadas
        $followUpSentQuery = Message::query()
            ->when($this->tag_id, fn($q) => $q->whereHas('contact.tags', fn($q) => $q->where('tag_id', $this->tag_id)))
            ->where('company_id', $companyId)
            ->whereNotNull('follow_up_id');

        if ($start && $end) {
            $followUpSentQuery->whereBetween('updated_at', [$start, $end]);
        }
        
        $sentCount = $followUpSentQuery->distinct('contact_id')->count('contact_id');
    
        // Contagem de mensagens agendadas
        $scheduledCount = DB::table('follow_up_rules as fr')
            ->join('follow_up_messages as fm', 'fm.follow_up_rule_id', '=', 'fr.id')
            ->join('contacts as c', 'c.company_id', '=', 'fr.company_id')
            ->leftJoin('messages as m', function ($join) {
                $join->on('m.media_id', '=', 'fm.id')
                    ->on('c.id', '=', 'm.contact_id');
            })
            ->where('fr.company_id', $companyId)
            ->whereNull('c.deleted_at')
            ->where('c.active_followup', 1)
            ->where('resolved_chat', 0)
            ->whereNull('c.user_id')
            ->when($this->tag_id, function ($q) {
                $q->whereExists(function ($sub) {
                    $sub->select(DB::raw(1))
                        ->from('contacts_tags as ct')
                        ->whereColumn('ct.contact_id', 'c.id')
                        ->whereIn('ct.tag_id', $this->tag_id)
                        ->whereNull('ct.deleted_at');
                });
            })
            ->when($start && $end, function ($q) use ($start, $end) {
                $q->whereBetween('fr.updated_at', [$start, $end]);
            });

        $scheduledCount = $scheduledCount->count('c.id');

        $conversionPercentage = 0;
        if ($scheduledCount > 0) {
            $conversionPercentage = round(($sentCount / $scheduledCount) * 100, 2);
        }

        $this->converted = $conversionPercentage;
        $this->totalSent = $sentCount;
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.follow-up-sent');
    }
}
