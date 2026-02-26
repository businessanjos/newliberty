<?php

namespace Modules\Wpbox\Traits;

use App\Enums\MessageStatus;
use App\Models\AggregatedMessageUser;
use App\Models\Company;
use Modules\Wpbox\Models\Message;
use Illuminate\Support\Facades\Http;
use Modules\Wpbox\Events\Chatlistchange;

trait Instagram
{
    public static $instagramAPI = 'https://graph.instagram.com/v24.0/';

    private function getTokenInstagram(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('instagram_access_token', '');
    }

      private function getInstagramID(Company $company = null)
    {
        if ($company == null) {
            $company = $this->getCompany();
        }
        return $company->getConfig('instagram_account_id', '');
    }

    public function sendMessageToInstagram(Message $message, $contact)
    {
        $company = $contact->company;
        $url =  self::$instagramAPI . $this->getInstagramID($company) . '/messages';
        $accessToken = $this->getTokenInstagram($company);

        if (strlen($accessToken) > 5) {
            $dataToSend["recipient"]["id"] = $contact->phone;

            try {
                if (strlen($message->header_image) > 0) {
                    $dataToSend["message"]["attachment"]["type"] = "image";
                    $dataToSend["message"]["attachment"]["payload"]["url"] = $message->header_image;
                }

                if (strlen($message->header_audio) > 0) {
                    $dataToSend["message"]["attachment"]["type"] = "audio";
                    $dataToSend["message"]["attachment"]["payload"]["url"] = $message->header_audio;
                }

                if (strlen($message->header_video) > 0) {
                    if (substr($message->header_video, -4) == ".mp3") {
                        $dataToSend["message"]["attachment"]["type"] = "audio";
                    } else {
                        $dataToSend["message"]["attachment"]["type"] = "video";
                    }
                    $dataToSend["message"]["attachment"]["payload"]["url"] = $message->header_video;
                }

                if (strlen($message->value) > 0) {
                    $dataToSend["message"]["text"] = $message->value;
                }

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $accessToken,
                    'Content-Type' => 'application/json',
                ])->post($url, $dataToSend);

                $statusCode = $response->status();
                $content = json_decode($response->body(), true);
                $message->update(['step' => MessageStatus::SENT, 'fb_message_id' => $content['message_id'], 'status' => 1]);
                $contact->has_chat = true;
                $contact->last_reply_at = now();
                $contact->last_client_reply_at = now();
                $contact->is_last_message_by_contact = true;
                $contact->last_message = $this->trimString($message->value, 40);
                $contact->update();

                if (!is_null($message->aggregated_message_user_id)) {
                    Message::where('aggregated_message_user_id', $message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                    AggregatedMessageUser::find($message->aggregated_message_user_id)->update(['step' => MessageStatus::SENT]);
                }

                event(new Chatlistchange($contact->id, $contact->company_id));

                if (isset($content['error'])) {
                    $message->error = $content['error']['message'];
                    $message->update();
                }

            } catch (\Exception $e) {
                //if debug mode is on
                if (config('app.debug', false)) {
                    dd($e);
                }
            }
        }
    }
}
