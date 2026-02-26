<?php

namespace App\Livewire\FollowUpRules;

use Livewire\Component;
use App\Models\FollowUpRule;
use Illuminate\Validation\ValidationException;

class Create extends Component
{
    public $days = [
        ['index' => '1', 'day' => 'Segunda-feira'],
        ['index' => '2', 'day' => 'Terça-feira'],
        ['index' => '3', 'day' => 'Quarta-feira'],
        ['index' => '4', 'day' => 'Quinta-feira'],
        ['index' => '5', 'day' => 'Sexta-feira'],
        ['index' => '6', 'day' => 'Sábado'],
        ['index' => '0', 'day' => 'Domingo']
    ];

    public $daysStatus = [1, 2, 3, 4, 5];
    public $daysStartTime = [
        "0" => "07:00",
        "1" => "07:00",
        "2" => "07:00",
        "3" => "07:00",
        "4" => "07:00",
        "5" => "07:00",
        "6" => "07:00"
    ];
    public $daysEndTime = [
        "0" => "22:00",
        "1" => "22:00",
        "2" => "22:00",
        "3" => "22:00",
        "4" => "22:00",
        "5" => "22:00",
        "6" => "22:00"
    ];

    public function validateAllFields($allDays, $start, $end)
    {
        foreach ($allDays as $day) {
            if (in_array((int)$day, $allDays) && (!isset($start[$day]) || is_null($start[$day]))) {
                throw ValidationException::withMessages(['daysStartTime.' . $day => 'Esse campo é obrigatório']);
            }
            if (in_array((int)$day, $allDays) && (!isset($end[$day]) || is_null($end[$day]))) {
                throw ValidationException::withMessages(['daysEndTime.' . $day => 'Esse campo é obrigatório']);
            }
        }
    }

    public function combineArrays($start, $end)
    {
        $combined = [];

        foreach ($start as $key => $value) {
            if (strtotime($start[$key]) > strtotime($end[$key])) {
                throw ValidationException::withMessages(['daysStartTime.' . $key => 'A hora inicial deve ser maior que a final']);
            }

            $combined[$key]['start'] = $start[$key];
            $combined[$key]['end'] = $end[$key];
            $combined[$key]['index'] = $key;
        }

        return collect($combined);
    }

    public function save()
    {
        $followUpRule = FollowUpRule::updateOrCreate(['company_id' => session('company_id')]);

        $this->validateAllFields($this->daysStatus, $this->daysStartTime, $this->daysEndTime);
        $combined = $this->combineArrays($this->daysStartTime, $this->daysEndTime);
        $days = $combined->whereIn('index', $this->daysStatus);

        $followUpRule->followUpDays()->delete();
        $followUpRule->followUpDays()->createMany($days);

        $this->resetErrorBag();

        // Dispara evento de sucesso (pego no Blade via Alpine)
        $this->dispatch('success', message: 'Regras salvas com sucesso!');
    }

    public function mount()
    {
        $followUpRule = FollowUpRule::with('followUpDays')
            ->where('company_id', session('company_id'))
            ->first();

        if ($followUpRule) {
            // carrega exatamente o que está no banco
            $days = $followUpRule->followUpDays;
            $this->daysStartTime = $days->pluck('start', 'index')->toArray() + $this->daysStartTime;
            $this->daysEndTime   = $days->pluck('end', 'index')->toArray() + $this->daysEndTime;
            $this->daysStatus    = $days->pluck('index')->toArray(); // pode vir vazio
        } else {
            // mantém os defaults (segunda a sexta, 07:00 - 22:00)
            $this->daysStatus = [1, 2, 3, 4, 5];
        }
    }

    public function render()
    {
        return view('livewire.follow-up-rules.create');
    }
}
