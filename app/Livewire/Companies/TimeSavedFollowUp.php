<?php

namespace App\Livewire\Companies;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;
use Modules\Wpbox\Models\Message;

#[Isolate]
class TimeSavedFollowUp extends Component
{
    public $time;

    public function placeholder()
    {
        return view('placeholders.companies.time-saved-follow-up');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $companyId = session('company_id');
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today'; // Filtro padrão
        // Filtro HOJE
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'today') {
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->whereDate('created_at', date('Y-m-d'))
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';
            
            return;
        }

        // Fitros Semanal
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'week') {
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';
            return;
        }
        
        // Fitros Mensal
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'month') {
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';

            return;
        }

        // Filtro Trimestral
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'quarter') {
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->whereBetween('created_at', [now()->startOfQuarter(), now()->endOfQuarter()])
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';

            return;
        }

        // Filtro Anual
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'year') {
            
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->whereBetween('created_at', [now()->startOfYear(), now()->endOfYear()])
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';

            return;
        }

        // Filtro customizado
        if (isset($filters['filterPeriod']) && $filters['filterPeriod'] == 'custom') {
            
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->whereBetween('created_at', [$filters['customStartDate'], $filters['customEndDate']])
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';

            return;
        }

        // Sem filtro
        if (empty($filters['filterPeriod'])) {
            
            $messageIa = Message::where('company_id', $companyId)
            ->whereNotNull('follow_up_id')
            ->count();

            $seconds = $messageIa * 300; // 5 minutos em segundos
            
            $this->time = $messageIa > 0 ? CarbonInterval::seconds($seconds)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';

            return;
        }
        
    }
    
    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.time-saved-follow-up');
    }
}
