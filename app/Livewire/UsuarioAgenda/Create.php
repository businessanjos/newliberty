<?php

namespace App\Livewire\UsuarioAgenda;

use Livewire\Component;
use App\Models\Company;
use App\Models\Establishment;
use App\Models\EstablishmentAgenda;
use App\Models\User;
use App\Models\UserAgenda;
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
    public $user;

    public $user_id;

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
        $user = User::find($this->user_id);
        $establishment = User::find($this->user_id);

        try {
            DB::beginTransaction();

            $user = User::find($this->user_id);
            if ($this->selectedCalendar == 'create') {

                if (is_null($this->scheduling_name)) {
                    throw ValidationException::withMessages(['scheduling_name' => 'Campo obrigatório']);
                }

                $agenda = (new GoogleCalendarService)->createCalendar($user->google_token, $this->scheduling_name);

                if (!isset($agenda->id)) {
                    throw ValidationException::withMessages(['scheduling_name' => 'Houve um erro ao criar a sua agenda']);
                }

                $userAgenda  = UserAgenda::create([
                    'user_id' => $this->user_id,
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

                $userAgenda = UserAgenda::create([
                    'user_id' => $this->user_id,
                    'scheduling_duration' => $this->scheduling_duration,
                    'google_id' => $this->selectedCalendar,
                    'scheduling_max_days' => $this->scheduling_max_days,
                    'scheduling_antecedence' => $this->scheduling_antecedence,
                    'cancelling_antecedence' => $this->cancelling_antecedence
                ]);
            }

            $combined = $this->combineArrays($this->daysStartTime, $this->daysEndTime);
            $days = $combined->whereIn('index', $this->daysStatus);
            $userAgenda->userAgendaDays()->delete();
            $userAgenda->userAgendaDays()->createMany($days);

            $company = Company::find(session('company_id'));

            if (!is_null($company->openai_assistant_id)) {
                (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
            }

            if (!is_null($company->openai_assistant_insta_id)) {
                (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
            }

            DB::commit();
            return redirect()->route('usuarios.agenda.edit', [$this->user_id, $userAgenda->id])->with('success', 'Regras salvas com sucesso!');
        } catch (\Throwable $th) {
            DB::rollBack();
            return redirect()->route('usuarios.agenda.create', $this->user_id)->with('Error', 'Houve um erro ao salvar a sua agenda');
        }
    }

    public function mount()
    {
        $userAgenda = UserAgenda::with('userAgendaDays')
            ->where('user_id', $this->user_id)
            ->first();
        $this->user = User::find($this->user_id);

        if (!is_null($userAgenda)) {
            $this->scheduling_duration = $userAgenda->scheduling_duration;
            $this->scheduling_antecedence = $userAgenda->scheduling_antecedence;
            $this->scheduling_max_days = $userAgenda->scheduling_max_days;
            $days = $userAgenda->userAgendaDays;
            $this->daysStartTime = $days->pluck('start', 'index')->toArray();
            $this->daysEndTime = $days->pluck('end', 'index')->toArray();
            $this->daysStatus = $days->pluck('index')->toArray();
        }
    }

    public function render()
    {
        $googleCalendarService = new GoogleCalendarService(); // Instancia o serviço do Google Calendar

        $user = User::find($this->user_id); 
        $company = Company::find(session('company_id'));

        $calendars = $googleCalendarService->listCalendars($user->google_token); // Busca a lista de calendários
        return view(
            'livewire.usuario-agenda.create',
            [
                'calendars' => $calendars,
                'user' => $user,
                'company' => $company
            ]
        );
    }
}
