<?php

namespace App\Console\Commands;

use App\Enums\MessageStatus;
use App\Jobs\SendEvolutionMessage;
use App\Models\EstablishmentAgAppointment;
use Illuminate\Console\Command;
use App\Services\FollowUp\SetStatusConversationService;
use App\Services\OpenAI\ThreadService;
use Carbon\Carbon;
use Modules\Wpbox\Models\Message;

class PresenceAtTheConsultation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'presence-consultation:run';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Rotina para verificar presença na consulta';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $targetTime = now()->addMinutes(5)->startOfMinute();
        $startRange = $targetTime->copy();
        $endRange = $targetTime->copy()->addSeconds(59);

        $appointments = EstablishmentAgAppointment::whereBetween('start', [$startRange, $endRange])
            ->get();


        foreach ($appointments as $appointment) {
        $contact = $appointment->contact;
           $message = Message::create([
                "contact_id" => $contact->id,
                "company_id" => $contact->company_id,
                "value" => 'Olá, ' . $contact->name
                    . ', Me sinaliza assim que chegar, ok? Quero deixar tudo pronto pra você. ',
                "status" => 0,
                "step" => MessageStatus::SCHEDULED,
                "ai_bot_has_replied" => 1,
                "message_type" => 1,
            ]);

            SendEvolutionMessage::dispatch([$message->id], $contact);
            (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
            $appointment->update(['message_sent' => 1]);
        }
        
        
    }
}
