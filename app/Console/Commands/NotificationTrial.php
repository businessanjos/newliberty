<?php

namespace App\Console\Commands;

use App\Enums\EvolutionVersions;
use App\Jobs\SendEvolutionMessage;
use App\Models\Company;
use App\Models\Notification;
use App\Notifications\NotificationSevenDayTrial;
use App\Notifications\NotificationThreeDayTrial;
use App\Services\Evolution\SendMessageService;
use App\Services\OpenAI\ThreadService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;

class NotificationTrial extends Command
{
    protected $signature = 'notification:run';
    protected $description = 'Rotina para notificar a company que está encerrando o trial.';

    public function handle()
    {
        try {
            $companies = Company::whereNull('deleted_at')->get();

            foreach ($companies as $company) {
                
                // Se a company for indicação nao manda, exceto se ela for indicada pela 28
                if ($company->referral_id && $company->referral_id != 28) {
                    continue;
                }

                $user = $company->user;

                if (!$user || !$user->subscription) {
                    continue;
                }

                $subscription = $user->subscription;

                // Trial válido: ainda não assinou plano pago external id e diferente de nullo, ou seja nao entra cancelado. starts at nao eh nullo, pagamento vazio.
                $isTrial = !is_null($subscription->external_subscription_id) &&
                            !is_null($subscription->starts_at) &&
                            $subscription->starts_at->isValid() &&
                            ($subscription->payments->where('status', 'paid')->count() == 0);

                if (!$isTrial) {
                    continue;
                }

                $trialEndsAt = Carbon::parse($user->created_at)->addDays(env('TRIAL_PERIOD_DAYS'));
                $diffInDays = now()->startOfDay()->diffInDays($trialEndsAt->startOfDay());
                Log::info("Diff in days: {$diffInDays}.  empresa ID: {$company->id}");
                if ($trialEndsAt->lt(now())) {
                    continue;
                }
                
                if (!in_array($diffInDays, [3, 7])) {
                    continue;
                }

                $alreadyNotified = Notification::where('user_id', $user->id)
                    ->where('type', 'notification_trial')
                    ->whereDate('created_at', now())
                    ->exists();

                if ($alreadyNotified) {
                    continue;
                }

                $text = "Oie, Liberty aqui!! Vim te lembrar que seu teste acaba em $diffInDays dias e a cobrança automática será feita no seu cartão de crédito após isso. Caso queira Cancelar, acesse a Plataforma...";

                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'notification_trial',
                    'message' => $text,
                ]);

                $existContact = Contact::where('phone', 'like',  "%{$user->phone}%")->first();

                if (!$existContact) {
                    $contact = Contact::create([
                        'name' => $user->name,
                        'phone' => '55' . $user->phone . '@s.whatsapp.net',
                        'company_id' => env('COMPANY_ADMIN'),
                        'has_chat' => true,
                        'last_reply_at' => now(),
                    ]);
                } else {
                    $contact = $existContact;
                }

                $message = Message::create([
                    "contact_id" => $contact->id,
                    "company_id" => $contact->company_id,
                    "value" => $text,
                    "footer_text" => '',
                    "buttons" => "[]",
                    "is_message_by_contact" => false,
                    "is_campign_messages" => false,
                    "status" => 1,
                    "message_type" => 2,
                    "fb_message_id" => null,
                    "step" => 2,
                ]);

                (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');

                $user->notify($diffInDays == 7 ? new NotificationSevenDayTrial() : new NotificationThreeDayTrial());

                Log::channel('notifications-trial-success')->info("Notificação sobre o trial $diffInDays dias para empresa {$company->id}");

                (new SendMessageService)->sendMessageToWhatsAppCompany($text, $user, 'trial');
            }

        } catch (\Throwable $th) {
            Log::channel('notifications-trial-error')->warning(
                'Erro ao enviar notificação trial: ' . $th->getMessage()
            );
        }
    }
}
