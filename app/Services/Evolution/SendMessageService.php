<?php

namespace App\Services\Evolution;

use App\Enums\EvolutionVersions;
use App\Enums\MessageStatus;
use App\Models\AggregatedMessageUser;
use App\Models\Company;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tymon\JWTAuth\Facades\JWTAuth;
use Modules\Wpbox\Events\Chatlistchange;


class SendMessageService
{

    public SendEvoMessageService $evolution;
    public SendMessageServiceMeta $meta;

    public function __construct()
    {
        $this->evolution = new SendEvoMessageService();
        $this->meta = new SendMessageServiceMeta();
    }

    private function trimString($str, $maxLength)
    {
        if (mb_strlen($str) <= $maxLength) {
            return $str;
        } else {
            $trimmed = mb_substr($str, 0, $maxLength);
            $lastSpaceIndex = mb_strrpos($trimmed, ' ');

            if ($lastSpaceIndex !== false) {
                return mb_substr($trimmed, 0, $lastSpaceIndex) . '...';
            } else {
                return $trimmed . '...';
            }
        }
    }

    public function sendMessage($message, $contact)
    {
        if (strlen($message->header_image) > 0) {
            return $this->evolution->sendImage(
                $contact->company_id,
                $contact->phone,
                $message->header_image,
                basename($message->header_image),
                $message->value
            );
        }

        if (strlen($message->header_video) > 0) {
            return $this->evolution->sendVideo(
                $contact->company_id,
                $contact->phone,
                $message->header_video,
                basename($message->header_video),
                $message->value
            );
        }

        if (strlen($message->header_audio) > 0) {
            return $this->evolution->sendAudio(
                $contact->company_id,
                $contact->phone,
                $message->header_audio
            );
        }

        if (strlen($message->header_document) > 0) {
            return $this->evolution->sendDocument(
                $contact->company_id,
                $contact->phone,
                $message->header_document,
                basename($message->header_document),
                $message->value
            );
        }

        if (strlen($message->value) > 0) {
            return $this->evolution->sendText(
                $contact->company_id,
                $contact->phone,
                $message->value
            );
        }
    }

    public function sendMessageToWhatsApp($idMessages, $contact)
    {
        $messages = Message::with('contact')->whereIn('id', $idMessages)->get();
        foreach ($messages as $message) {
            try {
                if ($contact->is_oficial == 1) {
                    $this->meta->sendMessageToOficialWPP($message, $contact);
                    continue;
                }
                if ($message->status == 0 || is_null($message->fb_message_id)) {
                    
                    $response = $this->sendMessage($message, $contact);

                    if (isset($response['key']['id'])) {
                        $message->update([
                            'step' => MessageStatus::SENT,
                            'fb_message_id' => $response['key']['id'],
                            'status' => 1
                        ]);

                        $contact->update([
                            'has_chat' => true,
                            'last_reply_at' => now(),
                            'last_client_reply_at' => now(),
                            'is_last_message_by_contact' => now(),
                            'last_message' => $this->trimString($message->value, 40)
                        ]);

                        if (!is_null($message->aggregated_message_user_id)) {
                            Message::where('aggregated_message_user_id', $message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                            AggregatedMessageUser::find($message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                        }

                        event(new Chatlistchange($contact->id, $contact->company_id));

                    } else {
                        Log::channel('evolution-messages')->warning(json_encode($response));
                        Log::channel('evolution-messages')->warning('Erro ao enviar a mensagem com o ID ' . $message->id . ' para o usuário ' . $contact->id);
                    }
                    sleep(2);
                }

            } catch (\Throwable $th) {
                Log::channel('evolution-messages')->warning('Erro grave ao enviar a mensagem com o ID ' . $message->id . 'Erro: ' . $th->getMessage() );
            }
        }
    }

    public function sendMessageToWhatsAppCompany($text, $user, $type)
    {

        $phone = $this->formatToWhatsappId($user->phone);

        $company = Company::where('id', env('COMPANY_ADMIN'))->first();

        $url = config('evolution.url') . '/message/sendText/' . $company->getConfig('evolution_instance_name');

        $dataToSend['options'] = ['linkPreview' => false];
        $dataToSend['text'] = $text;
        $dataToSend['number'] = $phone;

        try {
            $jwt = JWTAuth::fromUser($company);

            $response = Http::withToken($jwt)
                ->withHeaders([
                    'apikey' => $company->getConfig('evolution_instance_token'),
                    'Content-Type' => 'application/json',
                    'x-client-id' => $company->id
                ])->post($url, $dataToSend);

                if (!$response->successful()) {
                    Log::channel('evolution-messages')->warning('Erro ao enviar a mensagem para o usuário ' . $user->id . ' -> ' . json_encode($response->json()));
                    return;
                }

                Log::channel('evolution-messages')->info('Mensagem enviada para o usuário ' . $user->id . ' -> ' . json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning('Erro ao enviar a mensagem para o usuário ' . $user->id . ' -> ' . $th->getMessage());
        }
    }

    public function sendMessageToInstagram($idMessages, $contact)
    {
        $messages = Message::with('contact')->whereIn('id', $idMessages)->get();
        foreach ($messages as $message) {
            try {
                if ($contact->is_instagram) {
                    $this->meta->sendMessageToOficialInstagram($message, $contact);
                    continue;
                }

                if ($message->status == 0 || is_null($message->fb_message_id)) {

                    $response = $this->sendMessage($message, $contact);

                    if (isset($response['key']['id'])) {
                        $message->update([
                            'step' => MessageStatus::SENT,
                            'fb_message_id' => $response['key']['id'],
                            'status' => 1
                        ]);

                        $contact->update([
                            'has_chat' => true,
                            'last_reply_at' => now(),
                            'last_client_reply_at' => now(),
                            'is_last_message_by_contact' => now(),
                            'last_message' => $this->trimString($message->value, 40)
                        ]);

                        if (!is_null($message->aggregated_message_user_id)) {
                            Message::where('aggregated_message_user_id', $message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                            AggregatedMessageUser::find($message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                        }

                        event(new Chatlistchange($contact->id, $contact->company_id));

                    } else {
                        Log::channel('evolution-messages')->warning(json_encode($response));
                        Log::channel('evolution-messages')->warning('Erro ao enviar a mensagem com o ID ' . $message->id . ' para o usuário ' . $contact->id);
                    }
                    sleep(2);
                }
            } catch (\Throwable $th) {
                Log::channel('evolution-messages')->warning('Erro grave ao enviar a mensagem com o ID ' . $message->id . 'Erro: ' . $th->getMessage() );
            }
        }
    }

    function formatToWhatsappId($phone)
    {
        // Remove tudo que não for número
        $digits = preg_replace('/\D/', '', $phone);

        if (strlen($digits) === 11) {
            $ddd = substr($digits, 0, 2);
            $rest = substr($digits, 2);

            // Remove o primeiro 9, apenas se ele existir logo após o DDD
            if ($rest[0] === '9') {
                $rest = substr($rest, 1);
            }

            $formatted = '55' . $ddd . $rest;
            return $formatted;
        }

        // Retorna nulo ou erro caso o número não esteja no formato esperado
        return null;
    }
}
