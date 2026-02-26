<?php

namespace App\Services\Meta;

use App\Enums\MessageStatus;
use App\Models\Company;
use App\Models\TemplatesEvo;
use App\Services\Evolution\SendEvoMessageService;
use App\Services\OpenAI\ThreadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Message;

class TemplateEvoService
{

    public SendEvoMessageService $evolution;

    public function __construct()
    {
        $this->evolution = new SendEvoMessageService();
    }

    public function createTemplate($templateData)
    {
        try {
            DB::beginTransaction();

            $company = Company::find(session('company_id'));

            $header_format = null;
            $fileName = null;

            $templateData['file_name'] = time();

            if(isset($templateData['title']) && !is_null($templateData['title'])){
                $header_format = "TEXT";
            }

            if(isset($templateData['image_file']) && !is_null($templateData['image_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['file_name'] .'.'.$templateData['image_file']->getClientOriginalExtension();
                $path = $templateData['image_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "IMAGE";
            }

            if(isset($templateData['audio_file']) && !is_null($templateData['audio_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['file_name'] .'.'.$templateData['audio_file']->getClientOriginalExtension();
                $path = $templateData['audio_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "AUDIO";
            }

            if(isset($templateData['video_file']) && !is_null($templateData['video_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['file_name'] .'.'.$templateData['video_file']->getClientOriginalExtension();
                $path = $templateData['video_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "VIDEO";
            }

            if(isset($templateData['doc_file']) && !is_null($templateData['doc_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['doc_file']->getClientOriginalName();
                $path = $templateData['doc_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "DOCUMENT";
            }

            $template = TemplatesEvo::create([
                'description'          => $templateData['description'] ?? null,
                'status'               => true,
                'header_text'          => $templateData['title'] ?? null,
                'header_format'        => $header_format,
                'header_midia'         => $fileName,
                'body_text'            => $templateData['text_msg'] ?? '',
                'template_types_id'    => $templateData['typeMessage'],
                'company_id'           => $company->id,
                'user_id'              => $templateData['user_id']
            ]);

            DB::commit();

            return $template;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function updateTemplate($templateData, $template)
    {
        try {
            DB::beginTransaction();

            $company = Company::find(session('company_id'));

            $header_format = null;
            $fileName = null;

            $templateData['file_name'] = time();

            if(isset($templateData['title']) && !is_null($templateData['title'])){
                $header_format = "TEXT";
            }

            #TODO ajustar para quando os arquivos vierem vazios

            if(isset($templateData['image_file']) && !is_null($templateData['image_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['file_name'] .'.'.$templateData['image_file']->getClientOriginalExtension();
                $path = $templateData['image_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "IMAGE";
            }

            if(isset($templateData['audio_file']) && !is_null($templateData['audio_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['file_name'] .'.'.$templateData['audio_file']->getClientOriginalExtension();
                $path = $templateData['audio_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "AUDIO";
            }

            if(isset($templateData['video_file']) && !is_null($templateData['video_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['file_name'] .'.'.$templateData['video_file']->getClientOriginalExtension();
                $path = $templateData['video_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "VIDEO";
            }

            if(isset($templateData['doc_file']) && !is_null($templateData['doc_file'])){
                $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['doc_file']->getClientOriginalName();
                $path = $templateData['doc_file']->getPathname();
                $fileContents = file_get_contents($path);
                Storage::disk('s3')->put($fileName, $fileContents);
                $header_format = "DOCUMENT";
            }

            if(isset($templateData['hasOldFile']) && $templateData['hasOldFile'] == 1 )
            {
                $header_format = $template->header_format;
                $fileName = $template->header_midia;
            }

            $template = $template->update([
                'description'          => $templateData['description'] ?? null,
                'status'               => true,
                'header_text'          => $templateData['title'] ?? null,
                'header_format'        => $header_format,
                'header_midia'         => $fileName,
                'body_text'            => $templateData['text_msg'] ?? '',
                'template_types_id'    => $templateData['typeMessage'],
                'company_id'           => $company->id,
            ]);

            DB::commit();

            return $template;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function replaceVariablesText($text, Contact $contact)
    {
        $text = str_replace('{{primeiro_nome}}', explode(" ", trim($contact->name))[0], $text);
        $text = str_replace('{{nome_completo}}', $contact->name, $text);

        return $text;
    }

    public function replaceVariablesTextTest($text)
    {
        $text = str_replace('{{primeiro_nome}}', "Maria", $text);
        $text = str_replace('{{nome_completo}}', "Maria da Silva", $text);
        $text = str_replace('{{data_consulta}}', "29/01/2026", $text);
        $text = str_replace('{{hora_consulta}}', "12:00", $text);
        return $text;
    }

    public function sendMessageToNumber($template, $phoneNumber)
    {
        if(is_null($template->header_format)){
            $text = $this->replaceVariablesTextTest($template->body_text);
            return $this->evolution->sendText($template->company_id, $phoneNumber, $text);
        }

        if ($template->header_format == "TEXT") {
            $text = "*".$template->header_text . "* \n".$template->body_text;
            return $this->evolution->sendText(
                $template->company_id,
                $phoneNumber,
                $text
            );
        }

        if($template->header_format == "AUDIO") {
            $text = $this->replaceVariablesTextTest($template->body_text);
            $this->evolution->sendAudio(
                $template->company_id,
                $phoneNumber,
                Storage::disk('s3')->url($template->header_midia),
            );
            return $this->evolution->sendText(
                $template->company_id,
                $phoneNumber,
                $text
            );
        }

        if ($template->header_format == "IMAGE") {
            $text = $this->replaceVariablesTextTest($template->body_text);
            return $this->evolution->sendImage(
                $template->company_id,
                $phoneNumber,
                Storage::disk('s3')->url($template->header_midia),
                basename($template->header_midia),
                $text
            );
        }

        if ($template->header_format == "DOCUMENT") {
            $text = $this->replaceVariablesTextTest($template->body_text);
            return $this->evolution->sendDocument(
                $template->company_id,
                $phoneNumber,
                Storage::disk('s3')->url($template->header_midia),
                basename($template->header_midia),
                $text
            );
        }

        if ($template->header_format == "VIDEO") {
            $text = $this->replaceVariablesTextTest($template->body_text);
            return $this->evolution->sendVideo(
                $template->company_id,
                $phoneNumber,
                Storage::disk('s3')->url($template->header_midia),
                basename($template->header_midia),
                $text
            );
        }
    }

    public function getUrl($header)
    {
       return !is_null($header) && trim($header) != '' ? Storage::disk('s3')->url($header) : '';
    }

    public function saveMessage(
        $contact,
        $response,
        $templateId = null,
        $text = null,
        $header_text = null,
        $header_audio = null,
        $header_video = null,
        $header_image = null,
        $header_document = null,
        $followUpId = null
    )
    {
        return Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "value" => $text ?? '',
            "header_text" =>  $this->getUrl($header_text),
            "header_audio" => $this->getUrl($header_audio),
            "header_video" => $this->getUrl($header_video),
            "header_image" => $this->getUrl($header_image),
            "header_document" => $this->getUrl($header_document),
            "buttons" => "[]",
            "is_message_by_contact" => false,
            "is_campign_messages" => false,
            "status" => 1,
            "fb_message_id" => $response['key']['id'],
            "step" => MessageStatus::SENT,
            "ai_bot_has_replied" => 0,
            "message_type" => 1,
            "templates_evo_id" => $templateId,
            "follow_up_id" => $followUpId,
        ]);
    }

    public function sendMessageToContact($template, $contact, $followUpId = null)
    {
        if(is_null($template->header_format)){
            $text = $this->replaceVariablesText($template->body_text, $contact);
            try {
                $response = $this->evolution->sendText($template->company_id, $contact->phone, $text);
            } catch (\Throwable $th) {
                $response = [
                    'key' => [
                        'id' => 'semID'
                    ]
                ];
            }
            return $this->saveMessage($contact, $response, $template->id, $text, followUpId: $followUpId);
        }

        if ($template->header_format == "TEXT") {
            $header_text = $this->replaceVariablesText($template->header_text, $contact);
            $text = $this->replaceVariablesText($template->body_text, $contact);
            $finalText = "*".$header_text . "* \n".$text;
            try {
                $response = $this->evolution->sendText(
                    $template->company_id,
                    $contact->phone,
                    $finalText
                );
            } catch (\Throwable $th) {
                $response = [
                    'key' => [
                        'id' => 'semID'
                    ]
                ];
            }
            return $this->saveMessage($contact, $response, $template->id, $text, $header_text, followUpId: $followUpId);
        }

        if($template->header_format == "AUDIO") {
            try {
                $responseAudio = $this->evolution->sendAudio(
                    $template->company_id,
                    $contact->phone,
                    Storage::disk('s3')->url($template->header_midia),
                );
            } catch (\Throwable $th) {
                $responseAudio = [
                    'key' => [
                        'id' => 'semID'
                    ]
                ];
            }

            $messageAudio = $this->saveMessage($contact, $responseAudio, $template->id, header_audio: $template->header_midia, followUpId: $followUpId);

            if(!is_null($template->body_text) && trim($template->body_text) != ''){
                $text = $this->replaceVariablesText($template->body_text, $contact);
                try {
                    $responseText = $this->evolution->sendText(
                        $template->company_id,
                        $contact->phone,
                        $text
                    );
                } catch (\Throwable $th) {
                    $responseText = [
                        'key' => [
                            'id' => 'semID'
                        ]
                    ];
                }
                $messageText = $this->saveMessage($contact, $responseText, text: $text);
            }

            return $messageAudio;
        }

        if ($template->header_format == "IMAGE") {
            $text = $this->replaceVariablesText($template->body_text, $contact);
            try {
                $response = $this->evolution->sendImage(
                    $template->company_id,
                    $contact->phone,
                    Storage::disk('s3')->url($template->header_midia),
                    basename($template->header_midia),
                    $text
                );
            } catch (\Throwable $th) {
                $response = [
                    'key' => [
                        'id' => 'semID'
                    ]
                ];
            }

            return $this->saveMessage($contact, $response, $template->id, $text, header_image: $template->header_midia, followUpId: $followUpId);
        }

        if ($template->header_format == "DOCUMENT") {
            $text = $this->replaceVariablesText($template->body_text, $contact);
            try {
                $response = $this->evolution->sendDocument(
                    $template->company_id,
                    $contact->phone,
                    Storage::disk('s3')->url($template->header_midia),
                    basename($template->header_midia),
                    $text
                );
            } catch (\Throwable $th) {
                $response = [
                    'key' => [
                        'id' => 'semID'
                    ]
                ];
            }

            return $this->saveMessage($contact, $response, $template->id, $text, header_document: $template->header_midia, followUpId: $followUpId);
        }

        if ($template->header_format == "VIDEO") {
            $text = $this->replaceVariablesText($template->body_text, $contact);
            try {
                $response = $this->evolution->sendVideo(
                    $template->company_id,
                    $contact->phone,
                    Storage::disk('s3')->url($template->header_midia),
                    basename($template->header_midia),
                    $text
                );
            } catch (\Throwable $th) {
                $response = [
                    'key' => [
                        'id' => 'semID'
                    ]
                ];
            }
            return $this->saveMessage($contact, $response, $template->id, $text, header_video: $template->header_midia, followUpId: $followUpId);
        }
    }

    public function sendTemplateMessageToNumber(TemplatesEvo $template, $phoneNumber)
    {
        try {
            $phoneNumber = '55'.str_replace(['(', ')', '-', ' '], '', $phoneNumber);
            $this->sendMessageToNumber($template, $phoneNumber);
            return true;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function sendTemplateMessageToContact(TemplatesEvo $template, $contact, $followUpId = null)
    {
        try {
            $message = $this->sendMessageToContact($template, $contact, $followUpId);
            try {
                $contact->update(['last_reply_at' => now()]);
                if(!is_null($message->value) && trim($message->value) != ''){
                    (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
                }
                event(new Chatlistchange($contact->id, $contact->company_id));
            } catch (\Throwable $th) {
                Log::channel('open-ai-threads')
                ->warning(
                    'Houve um erro ao adicionar a mensagem de template na thread -> contato : '
                    . $contact->id.' template : '.$template->id.' -> '
                    . $th->getMessage(). ' - ' . $th->getTraceAsString()
                );
            }
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')
            ->warning(
                'Houve um erro ao enviar um template no evolution -> contato : '
                . $contact->id.' template : '.$template->id.' -> '
                . $th->getMessage(). ' - ' . $th->getTraceAsString()
            );
        }
        
    }
}
