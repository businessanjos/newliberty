<?php

namespace App\Services\MCP\Tools;

use App\Enums\AppointmentModality;
use App\Enums\AppointmentStatus;
use App\Enums\DaysPeriod;
use App\Models\Notification;
use Carbon\Carbon;
use App\Models\KanbanTask;
use App\Models\Establishment;
use App\Enums\KanbanListStatus;
use App\Helpers\Date\TimeHelper;
use Illuminate\Support\Facades\Log;
use App\Helpers\Google\EventHelper;
use App\Jobs\SendEvolutionMessage;
use App\Models\ContactsTags;
use Modules\Contacts\Models\Contact;
use App\Models\EstablishmentAgAppointment;
use App\Models\Tag;
use App\Services\Establishment\AgendaService;
use App\Services\Evolution\SendMessageService;
use App\Services\Google\GoogleCalendarService;
use App\Services\Integration\ActionIntegrationService;
use App\Enums\IntegrationClinicaRyka;
use App\Models\Kanban;
use App\Models\KanbanList;
use App\Models\User;
use App\Models\UserAgAppointment;
use App\Services\KanbanHistory\KanbanHistoryService;

class GoogleAgendaTools
{
    //Essa função retorna os horários livres em vez dos ocupados, pois a IA se perdia com os ocupados.
    public static function getAgenda($arguments)
    {
        try {
            if (Carbon::parse($arguments['dataI'])->endOfDay()->lte(Carbon::parse(now()))) {
                return "Você não deve marcar consultas no passado, atualize a sua data atual novamente e encontre um horário livre com o cliente";
            }

            //Busca o estabelecimento e a sua agenda CASO o contato não tenha dono.
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);

            if (is_null($contact->transferred_to)) {
                $establishment = Establishment::with('agenda')->findOrFail($arguments['establishment_id']);
                if (is_null($establishment)) {
                    Log::channel('google-agenda')->info('O estabelecimento ' . $arguments['establishment_id'] . ' nao foi encontrado');
                    return "Não encontrou estabelecimento com o id " . $arguments['establishment_id'];
                }
                $agenda = $establishment->agenda;

                if (is_null($agenda)) {
                    return "O estabelecimento não possui agenda cadastrada";
                }

                $googleAgendaId = $agenda->google_id;

                //Busca o token da agenda do google da companhia
                $contact = Contact::with('company')->findOrFail($arguments['contact_id']);
                $googleAgendaToken = $contact->company->google_token;

                //Formata as datas de parâmetro no formato do google agenda
                $dataI = Carbon::parse($arguments['dataI'])->startOfDay()->toRfc3339String();
                $dataF = Carbon::parse($arguments['dataF'])->endOfDay()->toRfc3339String();

                //Busca os eventos no calendário dentro do parâmetro
                $events = (new GoogleCalendarService)->getEvents($googleAgendaToken, $googleAgendaId, $dataI, $dataF);

                //Inicializa o array com os tempos livres
                $freeTimes = [];
                $auxDate = Carbon::parse($arguments['dataI'])->startOfHour();

                $establishmentDays = $agenda->establishmentAgendaDays;

                //Faz um laço de repetição trazendo as datas entre o período definido pelo usuário
                while ($auxDate->lt(Carbon::parse($arguments['dataF']))) {


                    if ($auxDate->lt(Carbon::parse($arguments['dataI'])) || $auxDate->lt(Carbon::parse(now()))) {
                        $auxDate = $auxDate->addMinutes($agenda->scheduling_duration);
                        continue;
                    }

                    $isBetweenEvents = EventHelper::isBetweenEvents($events, $auxDate);
                    $isOnExpedient = (new AgendaService)->isOnExpedient($agenda, $auxDate);

                    if (!$isBetweenEvents && $isOnExpedient) {
                        $freeTimes[$auxDate->format('l d-m-Y')][] = $auxDate->format('H:i:s');
                    }

                    $auxDate = $auxDate->addMinutes($agenda->scheduling_duration);
                    continue;
                }

                return json_encode($freeTimes);
            }

            if ($contact->transferred_to) {
                $user = User::find($contact->transferred_to);
                $googleAgendaToken = $user->google_token;

                if ($googleAgendaToken) {

                    $agenda = $user->agenda;

                    if (is_null($agenda)) {
                        return "O usuario não possui agenda cadastrada";
                    }

                    $googleAgendaId = $agenda->google_id;

                    //Formata as datas de parâmetro no formato do google agenda
                    $dataI = Carbon::parse($arguments['dataI'])->startOfDay()->toRfc3339String();
                    $dataF = Carbon::parse($arguments['dataF'])->endOfDay()->toRfc3339String();

                    //Busca os eventos no calendário dentro do parâmetro
                    $events = (new GoogleCalendarService)->getEvents($googleAgendaToken, $googleAgendaId, $dataI, $dataF);

                    //Inicializa o array com os tempos livres
                    $freeTimes = [];
                    $auxDate = Carbon::parse($arguments['dataI'])->startOfHour();

                    $userDays = $user->agenda->userAgendaDays;

                    //Faz um laço de repetição trazendo as datas entre o período definido pelo usuário
                    while ($auxDate->lt(Carbon::parse($arguments['dataF']))) {

                        if ($auxDate->lt(Carbon::parse($arguments['dataI'])) || $auxDate->lt(Carbon::parse(now()))) {
                            $auxDate = $auxDate->addMinutes($user->agenda->scheduling_duration);
                            continue;
                        }

                        $isBetweenEvents = EventHelper::isBetweenEvents($events, $auxDate);
                        $isOnExpedient = (new AgendaService)->isOnExpedientUser($user->agenda, $auxDate);

                        if (!$isBetweenEvents && $isOnExpedient) {
                            $freeTimes[$auxDate->format('l d-m-Y')][] = $auxDate->format('H:i:s');
                        }

                        $auxDate = $auxDate->addMinutes($user->agenda->scheduling_duration);
                        continue;
                    }

                    return json_encode($freeTimes);
                }

            }

        } catch (\Throwable $th) {
            dump($th);
            Log::channel('google-agenda')->warning('Houve um erro ao listar os agendamentos com esses parâmetros ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }

    public static function scheduleTime($arguments)
    {
        try {
            if (Carbon::parse($arguments['data'])->endOfDay()->lte(Carbon::parse(now()))) {
                return "Você não deve marcar consultas no passado, atualize a sua data atual novamente e encontre um horário livre com o cliente";
            }

            //Busca o estabelecimento e a sua agenda caso não seja uma transferência
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);

            if (is_null($contact->transferred_to)) {
                $establishment = Establishment::with('agenda')->findOrFail($arguments['establishment_id']);
                $agenda = $establishment->agenda;
                $googleAgendaId = $agenda->google_id;

                //Busca o token da agenda do google da companhia
                $contact = Contact::with('company')->findOrFail($arguments['contact_id']);
                $contact->update(['name' => $arguments['full_name']]);
                $googleAgendaToken = $contact->company->google_token;

                $dataI = Carbon::parse($arguments['data']);
                $dataF = $dataI->copy()->addMinutes($agenda->scheduling_duration);
                $dataIGoogle = $dataI->copy()->startOfDay()->toRfc3339String();
                $dataFGoogle = $dataI->copy()->endOfDay()->toRfc3339String();

                //Busca as data pelo inicio do primeiro dia e o final do último
                //Foi necessário ser no inicio e no final, pois o google não retorna eventos caso o filtro estivesse na metade
                //Exemplo Consulta marcada das 10 as 13 se eu buscasse das 11 as 12 eu não encotraria nenhum evento
                $googleCalendarService = new GoogleCalendarService();
                $events = $googleCalendarService->getEvents(
                    $googleAgendaToken,
                    $googleAgendaId,
                    $dataIGoogle,
                    $dataFGoogle
                );

                $isBetweenEvents = EventHelper::isBetweenEvents($events, $dataI);
                $isOnExpedient = (new AgendaService)->isOnExpedient($agenda, $dataI);

                if ($isBetweenEvents) {
                    return 'Não foi possível marcar uma consulta, o horário já foi ocupado';
                }

                if (!$isOnExpedient) {
                    return 'Não foi possível marcar uma consulta por que não condiz com o horário do expediente';
                }

                $event = [
                    'summary' => $arguments['modality'] . ' - ' . $arguments['full_name'] . ' - ' . str_replace('@s.whatsapp.net', '', $contact->phone),
                    'start' => $dataI->copy()->toRfc3339String(),
                    'end' => $dataF->copy()->toRfc3339String()
                ];

                $response = $googleCalendarService->createEvent(
                    $googleAgendaToken,
                    $googleAgendaId,
                    $event
                );

                $meetLink = null;
                if ($response->getConferenceData() && $response->getConferenceData()->getEntryPoints()) {
                    foreach ($response->getConferenceData()->getEntryPoints() as $entryPoint) {
                        if ($entryPoint->getEntryPointType() === 'video') {
                            $meetLink = $entryPoint->getUri();
                            break;
                        }
                    }
                }

                $appointment = EstablishmentAgAppointment::create([
                    'contact_id' => $arguments['contact_id'],
                    'establishment_agenda_id' => $establishment->agenda->id,
                    'google_id' => $response->id,
                    'start' => $dataI,
                    'end' => $dataF,
                    'modality' => $arguments['modality'] == 'Presencial' ? AppointmentModality::PRESENTIAL : AppointmentModality::ONLINE
                ]);
            }

            if ($contact->transferred_to) {
                $user = User::findOrFail($contact->transferred_to);
                $agenda = $user->agenda;
                $googleAgendaId = $agenda->google_id;

                //Busca o token da agenda do google da companhia
                $contact = Contact::with('company')->findOrFail($arguments['contact_id']);
                $contact->update(['name' => $arguments['full_name']]);
                $googleAgendaToken = $user->google_token;

                $dataI = Carbon::parse($arguments['data']);
                $dataF = $dataI->copy()->addMinutes($agenda->scheduling_duration);
                $dataIGoogle = $dataI->copy()->startOfDay()->toRfc3339String();
                $dataFGoogle = $dataI->copy()->endOfDay()->toRfc3339String();

                //Busca as data pelo inicio do primeiro dia e o final do último
                //Foi necessário ser no inicio e no final, pois o google não retorna eventos caso o filtro estivesse na metade
                //Exemplo Consulta marcada das 10 as 13 se eu buscasse das 11 as 12 eu não encotraria nenhum evento
                $googleCalendarService = new GoogleCalendarService();
                $events = $googleCalendarService->getEvents(
                    $googleAgendaToken,
                    $googleAgendaId,
                    $dataIGoogle,
                    $dataFGoogle
                );

                $isBetweenEvents = EventHelper::isBetweenEvents($events, $dataI);
                $isOnExpedient = (new AgendaService)->isOnExpedientUser($agenda, $dataI);

                if ($isBetweenEvents) {
                    return 'Não foi possível marcar uma consulta, o horário já foi ocupado';
                }

                if (!$isOnExpedient) {
                    return 'Não foi possível marcar uma consulta por que não condiz com o horário do expediente';
                }

                $event = [
                    'summary' => $arguments['modality'] . ' - ' . $arguments['full_name'] . ' - ' . str_replace('@s.whatsapp.net', '', $contact->phone),
                    'start' => $dataI->copy()->toRfc3339String(),
                    'end' => $dataF->copy()->toRfc3339String()
                ];

                $response = $googleCalendarService->createEvent(
                    $googleAgendaToken,
                    $googleAgendaId,
                    $event
                );

                $meetLink = null;
                if ($response->getConferenceData() && $response->getConferenceData()->getEntryPoints()) {
                    foreach ($response->getConferenceData()->getEntryPoints() as $entryPoint) {
                        if ($entryPoint->getEntryPointType() === 'video') {
                            $meetLink = $entryPoint->getUri();
                            break;
                        }
                    }
                }

                $appointment = UserAgAppointment::create([
                    'contact_id' => $arguments['contact_id'],
                    'user_agenda_id' => $agenda->id,
                    'google_id' => $response->id,
                    'start' => $dataI,
                    'end' => $dataF,
                    'modality' => $arguments['modality'] == 'Presencial' ? AppointmentModality::PRESENTIAL : AppointmentModality::ONLINE
                ]);

            }

            $contact->update(['resolved_chat' => 1, 'active_followup' => 0]);

            try {
                $users = $contact->company->users;
                //Cria a notificação
                foreach ($users as $user) {
                    Notification::create([
                        'user_id' => $user->id,
                        'type' => 'appointment_created',
                        'message' => 'Nova consulta agendada com ' . $contact->name . ' às ' . $dataI->format('d/m/Y H:i'),
                        'read' => false,
                    ]);
                }

                // Cria a tag, varre do banco todas as do mesmo tipo e cria a nova
                $tagId = Tag::where('name', 'AGENDOU')->where('company_id', $contact->company_id)->first();

                ContactsTags::where('contact_id', $contact->id)
                ->whereHas('tag', function ($query) use ($tagId) {
                    $query->where('replaceable', 1)
                        ->where('type', $tagId->type);
                })
                ->delete();

                ContactsTags::create([
                    "contact_id" => $contact->id,
                    "tag_id" => $tagId->id,
                    "created_at" => now(),
                    "updated_at" => now()
                ]);

                // Dispara WhatsApp para a empresa
                $company = $contact->company->user;
                $text = 'Oie!! Liberty aqui 😊 Vim te avisar que agendei uma nova consulta!!! ' . $contact->name . ' às ' . $dataI->format('d/m/Y H:i');
                $type = 'consult';
                (new SendMessageService)->sendMessageToWhatsAppCompany($text, $company, $type);
            } catch (\Throwable $th) {
                Log::channel('notifications')->warning('Houve um erro ao criar a notificação para o usuario  ' . $user->id);
            }

            try {
                $company = $contact->company;
                $newListId = KanbanListStatus::APPOINTMENTS->value;

                $task = KanbanTask::where('contact_id', $contact->id)
                    ->firstOr(function () use ($contact, $company, $newListId) {
                        return KanbanTask::create([
                            'contact_id' => $contact->id,
                            'order' => $contact->id,
                            'color' => 'primary',
                            'list_id' => $newListId,
                            'user_id' => $company->id,
                        ]);
                    });

                $oldListId = $task->list_id;

                if ($oldListId != $newListId) {
                    $task->update(['list_id' => $newListId]);

                    $previousKanbanList = KanbanList::findOrFail($oldListId);
                    $nextKanbanList = KanbanList::findOrFail($newListId);

                    (new KanbanHistoryService())->createHistory(
                        $contact->id,
                        $company->id,
                        $previousKanbanList,
                        $nextKanbanList
                    );
                }

                if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED &&
                !is_null($contact->clinica_ryka_id)) {
                    (new ActionIntegrationService)->updateActionContactIntegrationSchedule($contact, KanbanListStatus::APPOINTMENTS, $arguments['data'], $arguments['full_name'], $agenda->scheduling_duration, $arguments['modality'], $appointment);
                }
            } catch (\Throwable $th) {
                Log::channel('kanban-task')->warning('Houve um erro ao criar um kanban task para o contato ' . $contact->id . ' Erro: ' . $th->getMessage());
            }
            return "Agendado com sucesso!. " . $meetLink;
        } catch (\Throwable $th) {
            Log::channel('google-agenda')->warning('Houve um erro ao realizar o agentamento com esses parâmetros ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }

    public static function searchScheduling($arguments)
    {
        try {
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);

            if (is_null($contact->transferred_to)) {
                $establishments = $contact->company->establishments;
                $googleAgendaToken = $contact->company->google_token;

                $schedules = [];
                foreach ($establishments as $establishment) {
                    $agenda = $establishment->agenda;
                    $googleAgendaId = $agenda->google_id;
                    $appointments = $agenda->appointments()->where('contact_id', $contact->id)->get();

                    foreach ($appointments as $appointment) {
                        try {
                            $event =  (new googleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
                            $start = $event->getStart()->getDateTime() ?: $event->getStart()->getDate();
                            $end = $event->getEnd()->getDateTime() ?: $event->getEnd()->getDate();

                            $meetLink = null;
                            if ($event->getConferenceData() && $event->getConferenceData()->getEntryPoints()) {
                                foreach ($event->getConferenceData()->getEntryPoints() as $entryPoint) {
                                    if ($entryPoint->getEntryPointType() === 'video') {
                                        $meetLink = $entryPoint->getUri();
                                        break;
                                    }
                                }
                            }

                            if ($event->getStatus() === 'cancelled') {
                                $schedules[] = [
                                    'start'  => $start,
                                    'end'    => $end,
                                    'status' => 'ESSE HORÁRIO FOI CANCELADO',
                                    'meet'   => $meetLink,
                                ];
                            } else {
                                $schedules[] = [
                                    'start'  => $start,
                                    'end'    => $end,
                                    'status' => 'Marcado',
                                    'meet'   => $meetLink,
                                ];
                            }
                        } catch (\Throwable $th) {
                            Log::channel('google-agenda')->info('O horário ' . $appointment->id . ' do usuário ' . $contact->id . ' não foi encontrado no google');
                        }
                    }
                }

                if (sizeof($schedules) == 0) {
                    return "O usuário não marcou nenhuma consulta";
                }
                return json_encode($schedules);
            }

            if ($contact->transferred_to) {
                $user = User::with('company')->findOrFail($contact->transferred_to);
                if ($user) {
                    $googleAgendaToken = $user->google_token;
                    $schedules = [];

                    $agenda = $user->agenda;
                    $googleAgendaId = $agenda->google_id;
                    $appointments = $agenda->appointments()->where('contact_id', $contact->id)->get();

                    foreach ($appointments as $appointment) {
                        try {
                            $event =  (new googleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
                            $start = $event->getStart()->getDateTime() ?: $event->getStart()->getDate();
                            $end = $event->getEnd()->getDateTime() ?: $event->getEnd()->getDate();
                            if ($event->status == "cancelled") {
                                $schedules[] = ['start' => $start, 'end' => $end, 'status' => "ESSE HORÁRIO FOI CANCELADO"];
                            } else {
                                $schedules[] = ['start' => $start, 'end' => $end, 'status' => "Marcado"];
                            }
                        } catch (\Throwable $th) {
                            Log::channel('google-agenda')->info('O horário ' . $appointment->id . ' do usuário ' . $contact->id . ' não foi encontrado no google');
                        }
                    }
                }
            }
        } catch (\Throwable $th) {
            Log::channel('google-agenda')->warning('Houve um erro ao buscar os agentamento do contato com esses parâmetros ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }

    public static function cancelScheduling($arguments)
    {
        try {
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);

            $user_id = $contact->transferred_to;

            // --- CENÁRIO 1: TEM VENDEDOR ATRIBUÍDO ---
            if (!is_null($user_id)) {
                $user = User::with('company', 'agenda')->find($user_id);

                if ($user && $user->agenda) {
                    $googleAgendaToken = $user->google_token;
                    $agenda = $user->agenda;
                    $googleAgendaId = $agenda->google_id;

                    $appointments = $agenda->appointments()->where('contact_id', $contact->id)->get();
                    $deleted = 0;
                    $idsToDeleteInIntegration = [];

                    foreach ($appointments as $appointment) {
                        try {
                            // Notificações e WhatsApp
                            if ($contact->company && $contact->company->users) {
                                foreach ($contact->company->users as $u) {
                                    Notification::create([
                                        'user_id' => $u->id,
                                        'type' => 'appointment_cancelled',
                                        'message' => 'Consulta cancelada com ' . $contact->name . ' às ' . now()->format('d/m/Y H:i'),
                                        'read' => false,
                                    ]);
                                }
                            }

                            $companyUser = $contact->company->user ?? null;
                            if ($companyUser) {
                                $text = 'Oie!! Liberty aqui 😊 Vim te avisar que cancelei a consulta de ' . $contact->name . ' às ' . now()->format('d/m/Y H:i');
                                (new SendMessageService)->sendMessageToWhatsAppCompany($text, $companyUser, 'consult');
                            }
                        } catch (\Throwable $th) {
                            Log::channel('notifications')->warning('Erro na notificação: ' . $th->getMessage());
                        }

                        // Lógica do Kanban (com proteção para findOrFail)
                        try {
                            $company = $contact->company;
                            $newListId = KanbanListStatus::NOSHOW->value;
                            $task = KanbanTask::where('contact_id', $contact->id)->first();

                            if (!$task) {
                                $task = KanbanTask::create([
                                    'contact_id' => $contact->id,
                                    'order' => $contact->id,
                                    'color' => 'danger',
                                    'list_id' => $newListId,
                                    'user_id' => $company->id,
                                ]);
                            }

                            if ($task->list_id != $newListId) {
                                $oldListId = $task->list_id;
                                $task->update(['list_id' => $newListId]);

                                $previousKanbanList = KanbanList::find($oldListId);
                                $nextKanbanList = KanbanList::find($newListId);

                                if ($previousKanbanList && $nextKanbanList) {
                                    (new KanbanHistoryService())->createHistory($contact->id, $company->id, $previousKanbanList, $nextKanbanList);
                                }
                            }
                        } catch (\Throwable $th) {
                            Log::channel('kanban-task')->warning('Erro no Kanban: ' . $th->getMessage());
                        }

                        // Google Calendar
                        try {
                            if ($googleAgendaToken && $googleAgendaId && $appointment->google_id) {
                                $service = new googleCalendarService();
                                $event = $service->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
                                if ($event && $event->status != "cancelled") {
                                    $service->deleteEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
                                }
                            }
                        } catch (\Throwable $th) {
                            Log::channel('google-agenda')->error('Erro Google Calendar: ' . $th->getMessage());
                        }

                        if ($appointment->schedule_clinica_ryka_id) {
                            $idsToDeleteInIntegration[] = $appointment->schedule_clinica_ryka_id;
                        }
                        $appointment->delete();
                        $deleted = 1;
                    }

                    // Integração externa
                    if (!empty($idsToDeleteInIntegration) && $contact->company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED) {
                        (new ActionIntegrationService)->deleteScheduleIntegration($contact, $idsToDeleteInIntegration);
                    }

                    if ($deleted == 1) {
                        $contact->update(['active_followup' => 1, 'resolved_chat' => 0]);
                        return "Cancelamento realizado com sucesso";
                    }
                }
            }

            // Query para quem não tem
            if (is_null($contact->transferred_to)) {
                $googleAgendaToken = $contact->company->google_token;

                $establishments = $contact->company->establishments;

                $deleted = 0;

                $idsToDeleteInIntegration = [];

                foreach ($establishments as $establishment) {
                    $agenda = $establishment->agenda;
                    $googleAgendaId = $agenda->google_id;
                    $appointments = $agenda->appointments()->where('contact_id', $contact->id)->get();

                    foreach ($appointments as $appointment) {
                        try {
                            $users = $contact->company->users;
                            //Cria a notificação
                            foreach ($users as $user) {
                                Notification::create([
                                    'user_id' => $user->id,
                                    'type' => 'appointment_cancelled',
                                    'message' => 'Consulta cancelada com ' . $contact->name . ' às ' . now()->format('d/m/Y H:i'),
                                    'read' => false,
                                ]);
                            }
                            // Dispara WhatsApp para a empresa
                            $company = $contact->company->user;
                            $text = 'Oie!! Liberty aqui 😊 Vim te avisar que cancelei a consulta de ' . $contact->name . ' às ' . now()->format('d/m/Y H:i');
                            $type = 'consult';
                            Log::channel('cancel_appointment')->info($text);
                            (new SendMessageService)->sendMessageToWhatsAppCompany($text, $company, $type);
                        } catch (\Throwable $th) {
                            Log::channel('notifications')->warning('Houve um erro ao criar a notificação de cancelamento para o usuario ' . $user->id);
                        }

                        try {
                            $company = $contact->company;
                            $newListId = KanbanListStatus::NOSHOW->value;

                            $task = KanbanTask::where('contact_id', $contact->id)
                                ->firstOr(function () use ($contact, $company, $newListId) {
                                    return KanbanTask::create([
                                        'contact_id' => $contact->id,
                                        'order' => $contact->id,
                                        'color' => 'danger',
                                        'list_id' => $newListId,
                                        'user_id' => $company->id,
                                    ]);
                                });

                            $oldListId = $task->list_id;

                            if ($oldListId != $newListId) {

                                $task->update(['list_id' => $newListId]);

                                $previousKanbanList = KanbanList::findOrFail($oldListId);
                                $nextKanbanList = KanbanList::findOrFail($newListId);

                                (new KanbanHistoryService())->createHistory(
                                    $contact->id,
                                    $company->id,
                                    $previousKanbanList,
                                    $nextKanbanList
                                );
                            }

                            if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED &&
                            !is_null($contact->clinica_ryka_id)) {
                                (new ActionIntegrationService)->updateActionContactIntegration($contact, KanbanListStatus::NOSHOW);
                            }
                        } catch (\Throwable $th) {
                            Log::channel('kanban-task')->warning('Houve um erro ao criar um kanban task para o contato ' . $contact->id . ' Erro: ' . $th->getMessage());
                        }
                        $deleted = 1;
                        $event =  (new googleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
                        if ($event->status != "cancelled") {
                            (new googleCalendarService)->deleteEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
                        }

                        if(!is_null($appointment->schedule_clinica_ryka_id)) {
                            array_push($idsToDeleteInIntegration, $appointment->schedule_clinica_ryka_id);
                        }

                        $appointment->delete();
                    }
                }

            }

            if(!empty($idsToDeleteInIntegration)) {
                if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED &&
                    !is_null($contact->clinica_ryka_id)) {
                    (new ActionIntegrationService)->deleteScheduleIntegration($contact, $idsToDeleteInIntegration);
                }
            }

            if ($deleted == 1) {
                $contact->update(['active_followup' => 1, 'resolved_chat' => 0]);
                return "Cancelamento realizado com sucesso";
            }

            return "O usuário não possuia agendamentos a serem cancelados";
        } catch (\Throwable $th) {
            Log::channel('google-agenda')->warning('Houve um erro ao cancelar os agendamento do contato com esses parâmetros ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }

    public static function confirmeScheduling($arguments)
    {
        try {
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);

            $user_id = $contact->transferred_to;
            $user = User::where('id', $user_id)->first();

            // --- CENÁRIO 1: TEM VENDEDOR ATRIBUÍDO ---
            if (!is_null($user_id)) {
                $appointments = UserAgAppointment::where('contact_id', $contact->id)->get();
            }

            // --- CENÁRIO 2: NÃO TEM VENDEDOR ATRIBUÍDO ---
            if (is_null($user)) {
                $appointments = EstablishmentAgAppointment::where('contact_id', $contact->id)->get();
            }

            foreach ($appointments as $appointment) {
                try {
                    $users = $contact->company->users;
                    //Cria a notificação
                    foreach ($users as $user) {
                        Notification::create([
                            'user_id' => $user->id,
                            'type' => 'appointment_confirmed',
                            'message' => 'Consulta confirmada com ' . $contact->name . ' às ' . $appointment->start->format('d/m/Y H:i'),
                            'read' => false,
                        ]);
                    }
                    // Dispara WhatsApp para a empresa
                    $company = $contact->company->user;
                    $text = 'Oie!! Liberty aqui 😊 Vim te avisar que confirmei a consulta com ' . $contact->name . ' às ' . $appointment->start->format('d/m/Y H:i');
                    $type = 'consult';
                    (new SendMessageService)->sendMessageToWhatsAppCompany($text, $company, $type);
                } catch (\Throwable $th) {
                    Log::channel('notifications')->warning('Houve um erro ao criar a notificação de confirmação para o usuario ' . $user->id);
                }

                try {
                    $company = $contact->company;
                    $newListId = KanbanListStatus::CONFIRMED_CONSULTATION->value;

                    $task = KanbanTask::where('contact_id', $contact->id)
                        ->firstOr(function () use ($contact, $company, $newListId) {
                            return KanbanTask::create([
                                'contact_id' => $contact->id,
                                'order' => $contact->id,
                                'color' => 'primary',
                                'list_id' => $newListId,
                                'user_id' => $company->id,
                            ]);
                        });
                    $oldListId = $task->list_id;

                    if ($oldListId != $newListId) {
                        $task->update(['list_id' => $newListId]);

                        $previousKanbanList = KanbanList::findOrFail($oldListId);
                        $nextKanbanList = KanbanList::findOrFail($newListId);

                        (new KanbanHistoryService())->createHistory(
                            $contact->id,
                            $company->id,
                            $previousKanbanList,
                            $nextKanbanList
                        );
                    }

                    $contact->update(['resolved_chat' => 1]);

                    if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED &&
                        !is_null($contact->clinica_ryka_id)) {
                        (new ActionIntegrationService)->updateActionContactIntegration($contact, KanbanListStatus::CONFIRMED_CONSULTATION, $arguments['data']);
                    }
                } catch (\Throwable $th) {
                    Log::channel('kanban-task')->warning('Houve um erro ao criar um kanban task para o contato ' . $contact->id . ' Erro: ' . $th->getMessage());
                }
                $appointment->update(['status' => AppointmentStatus::CONFIRMED]);
            }
            return "Confirmado com sucesso";
        } catch (\Throwable $th) {
            Log::channel('google-agenda')->warning('Houve um erro ao confirmar os agendamentos do contato com esses parâmetros ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }
}
