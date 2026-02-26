<?php

namespace App\Livewire\Agenda;

use Livewire\Component;
use App\Models\Company;
use App\Models\Establishment;
use App\Models\EstablishmentAgenda;
use App\Services\Google\GoogleCalendarService;
use App\Services\OpenAI\AssistantService;
use Illuminate\Support\Facades\DB;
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
    public $establishment;

    public $establishment_id;

    public $scheduling_duration = 60;

    public $scheduling_antecedence = 60;

    public $cancelling_antecedence = 60;

    public $scheduling_max_days = 30;

    public $agenda_name;

    public $selectedCalendar;

    public $scheduling_name;

    public $configuredCalendar;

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
        if (is_null($this->scheduling_duration)) {
            throw ValidationException::withMessages(['scheduling_duration' => 'Campo obrigatório']);
        }
        if (is_null($this->scheduling_duration)) {
            throw ValidationException::withMessages(['cancelling_antecedence' => 'Campo obrigatório']);
        }
        $googleCalendarService = new GoogleCalendarService();
        $company = Company::find(session('company_id'));
        $establishment = Establishment::find($this->establishment_id);

        try {
            DB::beginTransaction();

            $company = Company::find(session('company_id'));
            if ($this->selectedCalendar == 'create') {

                if (is_null($this->scheduling_name)) {
                    throw ValidationException::withMessages(['scheduling_name' => 'Campo obrigatório']);
                }

                $agenda = (new GoogleCalendarService)->createCalendar($company->google_token, $this->scheduling_name);

                if (!isset($agenda->id)) {
                    throw ValidationException::withMessages(['scheduling_name' => 'Houve um erro ao criar a sua agenda']);
                }

                $establishmentAgenda  = EstablishmentAgenda::create([
                    'establishment_id' => $this->establishment->id,
                    'scheduling_duration' => $this->scheduling_duration,
                    'google_id' => $agenda->id,
                    'scheduling_max_days' => $this->scheduling_max_days,
                    'scheduling_antecedence' => $this->scheduling_antecedence,
                    'cancelling_antecedence' => $this->cancelling_antecedence
                ]);
            } else {
                if (is_null($this->selectedCalendar)) {
                    throw ValidationException::withMessages(['selectedCalendar' => 'Campo obrigatório']);
                }

                $establishmentAgenda = EstablishmentAgenda::create([
                    'establishment_id' => $this->establishment->id,
                    'scheduling_duration' => $this->scheduling_duration,
                    'google_id' => $this->selectedCalendar,
                    'scheduling_max_days' => $this->scheduling_max_days,
                    'scheduling_antecedence' => $this->scheduling_antecedence,
                    'cancelling_antecedence' => $this->cancelling_antecedence
                ]);
            }

            $combined = $this->combineArrays($this->daysStartTime, $this->daysEndTime);
            $days = $combined->whereIn('index', $this->daysStatus);
            $establishmentAgenda->establishmentAgendaDays()->delete();
            $establishmentAgenda->establishmentAgendaDays()->createMany($days);

            if (!is_null($company->openai_assistant_id)) {
                (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
            }

            if (!is_null($company->openai_assistant_insta_id)) {
                (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
            }

            DB::commit();
            return redirect()->route('estabelecimentos.agenda.edit', [$this->establishment_id, $establishmentAgenda->id])->with('success', 'Regras salvas com sucesso!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('estabelecimentos.agenda.create', $this->establishment_id)->with('Error', 'Houve um erro ao salvar a sua agenda');
        }
    }

    public function mount()
    {
        $establishmentAgenda = EstablishmentAgenda::with('establishmentAgendaDays')
            ->where('establishment_id', $this->establishment_id)
            ->first();
        $this->establishment = Establishment::find($this->establishment_id);

        if (!is_null($establishmentAgenda)) {
            $this->scheduling_duration = $establishmentAgenda->scheduling_duration;
            $this->scheduling_antecedence = $establishmentAgenda->scheduling_antecedence;
            $this->scheduling_max_days = $establishmentAgenda->scheduling_max_days;
            $days = $establishmentAgenda->establishmentAgendaDays;
            $this->daysStartTime = $days->pluck('start', 'index')->toArray();
            $this->daysEndTime = $days->pluck('end', 'index')->toArray();
            $this->daysStatus = $days->pluck('index')->toArray();
        }
    }

    public function render()
    {
        $googleCalendarService = new GoogleCalendarService(); // Instancia o serviço do Google Calendar

        $company = Company::find(session('company_id')); // Busca a empresa logada

        $calendars = $googleCalendarService->listCalendars($company->google_token); // Busca a lista de calendários
        return view(
            'livewire.agenda.create',
            [
                'calendars' => $calendars,
                'company' => $company
            ]
        );
    }
}
