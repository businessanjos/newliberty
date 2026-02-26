<?php

namespace App\Console\Commands;

use App\Enums\MessageStatus;
use App\Helpers\WhatsappHelper;
use App\Jobs\SendEvolutionMessage;
use App\Models\Company;
use Modules\Contacts\Models\Contact;
use App\Models\Establishment;
use App\Models\EstablishmentAgAppointment;
use App\Models\EstablishmentAgenda;
use App\Models\Reminder;
use App\Models\TemplatesMeta;
use App\Models\User;
use App\Services\Google\GoogleCalendarService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Console\Command;
use App\Services\MCP\Tools\GoogleAgendaTools;
use App\Services\Meta\TemplateService;
use App\Services\OpenAI\ThreadService;
use Modules\Wpbox\Models\Message;
use function Livewire\str;
use App\Models\UserAgAppointment;
use App\Models\UserAgenda;
use Illuminate\Support\Facades\Log;

class AgendaConfirmation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'agenda_confirmation:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Confirmação de consulta perto da data do agendamento';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $companyActiveReminder = Company::where('reminder_active', true)
            ->get();

        if ($companyActiveReminder->isEmpty()) {
            return;
        }

        foreach ($companyActiveReminder as $company) {
            $this->processEvoReminders($company);
            $this->processMetaReminders($company);
        }
    }


    //Lembretes Fixos
    private function processReminders(array $reminderConfigs, $company)
    {
        foreach ($reminderConfigs as $hours => $handlerMethod) {
            //Buscar Estabelecimentos - Lembretes Fixos
            $appointments = $this->getAppointmentsForReminder($hours, $company);
            foreach ($appointments as $appointment) {
                $this->processAppointment($appointment, $handlerMethod, $company);
            }

            // Buscar usuário - Lembretes Fixos
            $userAppointments = $this->getUserAppointmentsForReminder($hours, $company);
            foreach ($userAppointments as $appointment) {
                $this->processUserAppointment($appointment, $handlerMethod);
            }
        }
    }

    private function getAppointmentsForReminder(int $hours, $company)
    {
        return  EstablishmentAgAppointment::where('message_sent', 0)
            ->whereDate('start', now()->addHours($hours)->toDateString())
            ->whereHas('agenda.establishment', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->get();
    }

    private function getUserAppointmentsForReminder(int $hours, $company)
    {
        return UserAgAppointment::where('message_sent', 0)
            ->whereDate('start', now()->addHours($hours)->toDateString())
            ->whereHas('agenda.user', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->get();
    }

    // Evo - Listar lembretes ativos, se tiver vazio executa mensagem fixa
    private function processEvoReminders($company)
    {
        $evoReminders = Reminder::where('status', true)
            ->where('company_id', $company->id)
            ->whereNotNull('template_evo_id',)
            ->with(['templatesEvo', 'company'])
            ->get();

        if ($evoReminders->isNotEmpty()) {
            foreach ($evoReminders as $evoReminder) {
                $this->processAppointmentReminderEvo($evoReminder);
            }
        } else {

            $legacyEvoReminders = [
                '48' => 'handleReminderFor48Hours',
                '24' => 'handleReminderFor24Hours',
                '12' => 'handleReminderFor12Hours',
                '2'  => 'handleReminderFor2Hours',
            ];
            $this->processReminders($legacyEvoReminders, $company);
        }
    }

    //Evo - Validações Google Agenda Estabelecimento
    private function processEvoAppointmentWithValidation($appointment, $evoReminder)
    {
        try {
            $contact = $appointment->contact;
            $googleAgendaToken = $contact->company->google_token;
            $googleAgendaId = $appointment->agenda->google_id;
            $event = (new GoogleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);

            if ($this->isEventDateDifferent($event, $appointment)) {
                $appointment->update(['start' => Carbon::parse($event->start->dateTime)->format('Y-m-d H:i:s')]);
                return;
            }

            if ($event->status === 'cancelled') {
                $this->cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId);
                return;
            }

            if (method_exists($this, $evoReminder)) {
                $this->{$evoReminder}($appointment, $contact);
            }
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id,
                'error' => $e->getMessage()
            ]);

            if (str_contains($e->getMessage(), 'Not Found')) {
                $appointment->delete();
            }
        }
    }
    //Evo - Validações Google Agenda
    private function processEvoUserAppointmentWithValidation($appointment, $metaReminder)
    {
        try {
            $contact = $appointment->contact;
            $googleAgendaToken = $contact->user->google_token;
            $googleAgendaId = $appointment->agenda->google_id;
            $event = (new GoogleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);

            if ($this->isEventDateDifferent($event, $appointment)) {
                $appointment->update(['start' => Carbon::parse($event->start->dateTime)->format('Y-m-d H:i:s')]);
                return;
            }

            if ($event->status === 'cancelled') {
                $this->cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId);
                return;
            }

            if (method_exists($this, $metaReminder)) {
                $this->{$metaReminder}($appointment, $contact);
            }
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id,
                'error' => $e->getMessage()
            ]);

            if (str_contains($e->getMessage(), 'Not Found')) {
                $appointment->delete();
            }
        }
    }
    //Evo - Processar lembretes de Agendamentos e diparar mensagens
    public function processAppointmentReminderEvo($evoReminder)
    {
        $hours = substr($evoReminder->hours_before, 0, 2);
        $minutes = substr($evoReminder->hours_before, 3, 2);

        $reminderDate = now()->addHours($hours)->addMinutes($minutes)->addDays($evoReminder->days_before);

        //Range Agenda Usuário Evo
        $company = Company::find($evoReminder->company_id);

        $usersId = $company->users->pluck('id')->toArray();

        $userAgenda = UserAgenda::whereIn('user_id', $usersId)->pluck('id');

        //Buscar agendamentos por usuário
        $rangeAppointmentsUsers = UserAgAppointment::where('message_sent', 0)
            ->whereIn('user_agenda_id', $userAgenda)
            ->whereBetween('start', [now()->toDateTimeString(), $reminderDate->toDateTimeString()])
            ->get();

        foreach ($rangeAppointmentsUsers as $appointment) {
            $this->processEvoUserAppointmentWithValidation($appointment, $evoReminder);

            try {

                $contact = $appointment->contact;

                $existingMessage = Message::where('contact_id', $contact->id)
                    ->where('templates_evo_id', $evoReminder->template_evo_id)
                    ->first();

                if ($contact->is_oficial == 0 && $appointment->message_sent == 0 && !$existingMessage) {
                    (new TemplateService)->sendTemplateEvoMessageToContact(
                        $evoReminder->templatesEvo,
                        $contact,
                        null,
                        null,
                        $appointment
                    );
                    $appointment->update(['message_sent' => 1]);
                }
            } catch (\Exception $e) {

                \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                    'google_id' => $appointment->google_id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        //Range Agenda Estabelecimento Evo
        $rangeAppointmentsEstablishment = EstablishmentAgAppointment::where('message_sent', 0)
            ->whereBetween(
                'start',
                [now()->toDateTime(), $reminderDate->toDateTime()]
            )
            ->whereHas('contact', function ($query) use ($evoReminder) {
                $query->where('company_id', $evoReminder->company_id);
            })
            ->get();

        //Buscar agendamentos por estabelecimento
        foreach ($rangeAppointmentsEstablishment as $appointment) {
            $this->processEvoAppointmentWithValidation($appointment, $evoReminder);

            try {

                $contact = $appointment->contact;
                $existingMessage = Message::where('contact_id', $contact->id)
                    ->where('templates_evo_id', $evoReminder->template_evo_id)
                    ->first();

                if ($contact->is_oficial == 0 && !$existingMessage) {
                    (new TemplateService)->sendTemplateEvoMessageToContact(
                        $evoReminder->templatesEvo,
                        $contact,
                        null,
                        null,
                        $appointment
                    );
                    $appointment->update(['message_sent' => 2]);
                }
            } catch (\Exception $e) {

                \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                    'google_id' => $appointment->google_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
    //Evo - Criar mensagem a partir do template
    public function buildEvoMessageFromTemplate($evoReminder, $appointment, $contact)
    {

        $templatesEvo = $evoReminder->templatesEvo;

        $templateService = new TemplateService();

        $messageEvo = $templateService->replaceVariablesText(
            $templatesEvo->body_text,
            $contact,
            $appointment
        );

        return $messageEvo;
    }
    // Meta - Listar lembretes ativos
    private function processMetaReminders($company)
    {
        $metaReminders = Reminder::where('status', true)
            ->whereNotNull('template_meta_id',)
            ->where('company_id', $company->id)
            ->with(['templatesMeta', 'company'])
            ->get();

        if ($metaReminders->isNotEmpty()) {
            foreach ($metaReminders as $metaReminder) {
                $this->processAppointmentReminderMeta($metaReminder);
            }
        } else {
            $templateFixMeta = [
                '48' => 'templateFixMeta',
                '24' => 'templateFixMeta',
                '12' => 'templateFixMeta',
                '2'  => 'templateFixMeta',
            ];

            $this->processReminders($templateFixMeta, $company);
        }
    }

    //Meta - Validações Google Agenda Estabelecimento
    private function processMetaAppointmentWithValidation($appointment, $metaReminder)
    {

        try {
            $contact = $appointment->contact;
            if (!$contact || !$contact->company || !$contact->company->google_token) {
                return;
            }
            $googleAgendaToken = $contact->company->google_token;
            $googleAgendaId = $appointment->agenda->google_id;
            $event = (new GoogleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);

            if ($this->isEventDateDifferent($event, $appointment)) {
                $appointment->update(['start' => Carbon::parse($event->start->dateTime)->format('Y-m-d H:i:s')]);
                return;
            }

            if ($event->status === 'cancelled') {
                $this->cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId);
                return;
            }

            if (method_exists($this, $metaReminder)) {
                $this->{$metaReminder}($appointment, $contact);
            }
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id,
                'error' => $e->getMessage()
            ]);

            if (str_contains($e->getMessage(), 'Not Found')) {
                $appointment->delete();
            }
        }
    }
    //Meta - Validações Google Agenda User
    private function processMetaUserAppointmentWithValidation($appointment, $metaReminder)
    {
        try {
            $contact = $appointment->contact;
            if (!$contact || !$contact->user || !$contact->user->google_token) {
                return;
            }
            $googleAgendaToken = $contact->user->google_token;
            $googleAgendaId = $appointment->agenda->google_id;
            $event = (new GoogleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);

            if ($this->isEventDateDifferent($event, $appointment)) {
                $appointment->update(['start' => Carbon::parse($event->start->dateTime)->format('Y-m-d H:i:s')]);
                return;
            }

            if ($event->status === 'cancelled') {
                $this->cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId);
                return;
            }

            if (method_exists($this, $metaReminder)) {
                $this->{$metaReminder}($appointment, $contact);
            }
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id,
                'error' => $e->getMessage()
            ]);

            if (str_contains($e->getMessage(), 'Not Found')) {
                $appointment->delete();
            }
        }
    }
    
    //Meta - Processar lembretes de Agendamentos e diparar mensagens
    public function processAppointmentReminderMeta($metaReminder)
    {
        $hours = substr($metaReminder->hours_before, 0, 2);
        $minutes = substr($metaReminder->hours_before, 3, 2);

        $reminderDate = now()->addHours($hours)->addMinutes($minutes)->addDays($metaReminder->days_before);

        //Buscar agendamentos pelo usuário Meta
        $company = Company::find($metaReminder->company_id);

        $usersId = $company->users->pluck('id')->toArray();

        $userAgenda = UserAgenda::whereIn('user_id', $usersId)->pluck('id');

        $rangeAppointmentsUsers = UserAgAppointment::whereIn('user_agenda_id', $userAgenda)
            ->whereBetween('start', [now()->toDateTimeString(), $reminderDate->toDateTimeString()])
            ->get();

        //Buscar agendamentos por usuário
        foreach ($rangeAppointmentsUsers as $appointment) {
            $this->processMetaUserAppointmentWithValidation($appointment, $metaReminder);

            try {

                $contact = $appointment->contact;

                $existingMessage = Message::where('contact_id', $contact->id)
                    ->where('templates_meta_id', $metaReminder->template_meta_id)->first();

                if ($contact->is_oficial == 1 && $appointment->message_sent == 0 && !$existingMessage) {
                    (new TemplateService)->sendTemplateMessageToContact(
                        $metaReminder->templatesMeta,
                        $contact,
                        null,
                        null,
                        $appointment
                    );

                    $appointment->update(['message_sent' => 3]);
                }
            } catch (\Exception $e) {

                \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                    'google_id' => $appointment->google_id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        //Buscar Agendamentos pelo estabelecimento
        $rangeAppointmentsEstablishment = EstablishmentAgAppointment::where('message_sent', 0)
            ->whereBetween(
                'start',
                [now()->toDateTime(), $reminderDate->toDateTime()]
            )
            ->whereHas('contact', function ($query) use ($metaReminder) {
                $query->where('company_id', $metaReminder->company_id);
            })
            ->get();

        foreach ($rangeAppointmentsEstablishment as $appointment) {
            $this->processMetaAppointmentWithValidation($appointment, $metaReminder);

            try {
                $contact = $appointment->contact;

                $existingMessage = Message::where('contact_id', $contact->id)
                    ->where('templates_meta_id', $metaReminder->template_meta_id)->first();

                if ($contact->is_oficial == 1 && $appointment->message_sent == 0 && !$existingMessage) {
                    (new TemplateService)->sendTemplateMessageToContact(
                        $metaReminder->templatesMeta,
                        $contact,
                        null,
                        null,
                        $appointment
                    );

                    $appointment->update(['message_sent' => 4]);
                }
            } catch (\Exception $e) {

                \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                    'appointment_id' => $appointment->id,
                    'google_id' => $appointment->google_id,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    //Meta - Criar mensagem a partir do template
    public function buildMetaMessageFromTemplate($reminder, $appointment, $contact)
    {
        $templatesMeta = $reminder->templatesMeta;

        $templateService = new TemplateService();

        $messageMeta = $templateService->replaceVariablesText(
            $templatesMeta->body_text,
            $contact,
            $appointment
        );

        return $messageMeta;
    }

    private function isEventDateDifferent($event, $appointment)
    {
        $eventDate = Carbon::parse($event->start->dateTime)->setTimezone('America/Sao_paulo')->format('Y-m-d H:i:s');
        $appointmentDate = Carbon::parse($appointment->start)->format('Y-m-d H:i:s');
        return $eventDate !== $appointmentDate;
    }

    private function cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId)
    {
        try {
            (new GoogleCalendarService)->deleteEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning($e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id
            ]);
        } finally {
            $appointment->delete();
        }
    }

    private function processAppointment($appointment, $handlerMethod)
    {
        try {
            $contact = $appointment->contact;
            if (!$contact || !$contact->company || !$contact->company->google_token) {
                return;
            }
            $googleAgendaToken = $contact->company->google_token;

            $googleAgendaId = $appointment->agenda->google_id;
            $event = (new GoogleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);

            if ($this->isEventDateDifferent($event, $appointment)) {
                $appointment->update(['start' => Carbon::parse($event->start->dateTime)->format('Y-m-d H:i:s')]);
                return;
            }

            if ($event->status === 'cancelled') {
                $this->cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId);
                return;
            }

            if (method_exists($this, $handlerMethod)) {
                $this->{$handlerMethod}($appointment, $contact);
            }
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id,
                'error' => $e->getMessage()
            ]);

            if (str_contains($e->getMessage(), 'Not Found')) {
                $appointment->delete();
            }
        }
    }

    private function processUserAppointment($appointment, $handlerMethod)
    {
        try {
            $contact = $appointment->contact;
            $user = $contact?->user ?? User::find($contact?->transferred_to);
            if (!$contact || !$user || !$user->google_token) {
                return;
            }

            $establishment = $this->getEstablishmentForAppointment($appointment, $user, $contact);

            $googleAgendaToken = $user->google_token;
            $googleAgendaId = $appointment->agenda->google_id;

            $event = (new GoogleCalendarService)->getEvent($googleAgendaToken, $googleAgendaId, $appointment->google_id);

            if ($this->isEventDateDifferent($event, $appointment)) {
                $appointment->update(['start' => Carbon::parse($event->start->dateTime)->format('Y-m-d H:i:s')]);
                return;
            }

            if ($event->status === 'cancelled') {
                $this->cancelAppointment($appointment, $googleAgendaToken, $googleAgendaId);
                return;
            }

            if (method_exists($this, $handlerMethod)) {
                $this->{$handlerMethod}($appointment, $contact);
            }
        } catch (\Exception $e) {
            \Log::channel('google-agenda')->warning('Erro ao processar agendamento: ' . $e->getMessage(), [
                'appointment_id' => $appointment->id,
                'google_id' => $appointment->google_id,
                'error' => $e->getMessage()
            ]);

            if (str_contains($e->getMessage(), 'Not Found')) {
                $appointment->delete();
            }
        }
    }

    private function getEstablishmentForAppointment($appointment, ?User $user, $contact = null)
    {
        return $appointment->agenda?->establishment
            ?? $appointment->establishment
            ?? $user?->company?->establishments?->first()
            ?? $contact?->company?->establishments?->first();
    }

    private function formatLocationData($establishment, ?string $companyName = null): string
    {
        if (!$establishment) {
            return $companyName ? $companyName : '';
        }

        $parts = array_filter([
            $establishment->name ?? null,
            isset($establishment->street)
                ? trim(($establishment->street ?? '') . ' ' . ($establishment->number ?? ''))
                : null,
            $establishment->complement ?? null,
        ]);

        return implode(' - ', $parts);
    }

    //Diparar template fixo meta
    public function templateFixMeta($appointment, $contact)
    {
        $contact = Contact::find($contact->id);
        $companyId = $contact->company_id;

        if ($contact->last_reply_at <= now()->subMinutes(10) && $contact->is_oficial == 1) {
            $company = Company::find($companyId);
            $templateName = 'confirmacao_agendamento' . '_' . $company->id;
            $templateFix = TemplatesMeta::where('company_id', $company->id)
                ->where('meta_name', $templateName)
                ->first();

            if (!$templateFix) {
                return;
            }

            (new TemplateService)->sendTemplateMessageToContact(
                $templateFix,
                $contact,
                null,
                null,
                $appointment
            );

            $appointment->update(['message_sent' => 5]);
        }
    }


    //Mensagens Fixas Evo
    private function handleReminderFor48Hours($appointment, $contact)
    {

        if ($contact->last_reply_at <= now()->subMinutes(10) && $contact->is_oficial == 0) {

            $establishmentName = $this->getEstablishmentForAppointment($appointment, null, $contact)?->name
                ?? $contact->company?->name
                ?? 'o estabelecimento';

            $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" => 'Olá, ' . $contact->name
                    . ', lembramos que você possui um agendamento para '
                    . Carbon::parse($appointment->start)->format('d/m/Y H:i')
                    . ' - ' . $establishmentName,
                "status" => 0,
                "step" => MessageStatus::SCHEDULED,
                "ai_bot_has_replied" => 1,
                "message_type" => 1,
            ]);

            SendEvolutionMessage::dispatch([$message->id], $contact);
            (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
            $appointment->update(['message_sent' => 6]);
        }
    }

    private function handleReminderFor24Hours($appointment, $contact)
    {
        if ($contact->last_reply_at <= now()->subMinutes(10) && $contact->is_oficial == 0) {
            $establishment = $this->getEstablishmentForAppointment($appointment, null, $contact);
            $establishmentName = $establishment?->name
                ?? $contact->company?->name
                ?? 'o estabelecimento';

            $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" =>
                $appointment->modality == 0
                    ? 'Olá, ' . $contact->name
                    . ', vocé possui um agendamento para '
                    . Carbon::parse($appointment->start)->format('d/m/Y H:i')
                    . ' - '
                    . $establishmentName .
                    ($establishment
                        ? ' Localizado na Rua ' . $establishment->street
                        . ', N° ' . $establishment->number . ' '
                        . (isset($establishment->complement)
                            ? $establishment->complement
                            : '')
                        . ' , podemos confirmar?'
                        : ' , podemos confirmar?')
                    : 'Olá, ' . $contact->name
                    . ', vocé possui um agendamento para '
                    . Carbon::parse($appointment->start)->format('d/m/Y H:i')
                    . ' - '
                    . $establishmentName .
                    ' Podemos confirmar?',

                "header_text" => '',
                "footer_text" => '',
                "buttons" => "[]",
                "is_message_by_contact" => false,
                "is_campign_messages" => false,
                "status" => 0,
                "fb_message_id" => null,
                "step" => MessageStatus::SCHEDULED,
                "ai_bot_has_replied" => 1,
                "message_type" => 1,

            ]);

            SendEvolutionMessage::dispatch([$message->id], $contact);
            (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
            $appointment->update(['message_sent' => 7]);
        }
    }

    private function handleReminderFor12Hours($appointment, $contact)
    {
        if ($contact->last_reply_at <= now()->subMinutes(10) && $contact->is_oficial == 0) {
            $establishmentName = $this->getEstablishmentForAppointment($appointment, null, $contact)?->name
                ?? $contact->company?->name
                ?? 'o estabelecimento';

            $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" => 'Olá, ' . $contact->name
                    . ' passando novamente para lembrar do seu compromisso agendado para '
                    . Carbon::parse($appointment->start)->format('d/m/Y H:i')
                    . ' - '
                    . $establishmentName . ' até breve :)',
                "header_text" => '',
                "footer_text" => '',
                "buttons" => "[]",
                "is_message_by_contact" => false,
                "is_campign_messages" => false,
                "status" => 0,
                "fb_message_id" => null,
                "step" => MessageStatus::SCHEDULED,
                "ai_bot_has_replied" => 1,
                "message_type" => 1,

            ]);
            SendEvolutionMessage::dispatch([$message->id], $contact);
            (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
            $appointment->update(['message_sent' => 8]);
        }
    }

    private function handleReminderFor2Hours($appointment, $contact)
    {
        if ($contact->last_reply_at <= now()->subMinutes(10) && $contact->is_oficial == 0) {
            $establishmentName = $this->getEstablishmentForAppointment($appointment, null, $contact)?->name
                ?? $contact->company?->name
                ?? 'o estabelecimento';

            $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" => 'Olá, ' . $contact->name
                    . ' nos confirme por gentileza seu horário agendado para '
                    . Carbon::parse($appointment->start)->format('d/m/Y H:i')
                    . ' - '
                    . $establishmentName,
                "header_text" => '',
                "footer_text" => '',
                "buttons" => "[]",
                "is_message_by_contact" => false,
                "is_campign_messages" => false,
                "status" => 0,
                "fb_message_id" => null,
                "step" => MessageStatus::SCHEDULED,
                "ai_bot_has_replied" => 1,
                "message_type" => 1,
            ]);

            SendEvolutionMessage::dispatch([$message->id], $contact);
            (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
            $appointment->update(['message_sent' => 9]);
        }
    }
}
