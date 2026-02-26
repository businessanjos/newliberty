<?php

namespace App\Services\Meta;

use App\Enums\TemplateChannelsEnum;
use App\Enums\TemplateFilesEnum;
use App\Jobs\FollowJourney\SendTemplateMessage;
use App\Jobs\SendEvolutionMessage;
use App\Models\Company;
use App\Models\Template;
use App\Models\TemplateMeta;
use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Models\User;
use App\Services\OpenAI\ThreadService;
use App\Traits\Meta\MetaJson;
use App\Traits\Meta\MetaClient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Events\Chatlistchange;
use Modules\Wpbox\Models\Message;

class TemplateService
{
    use MetaJson;
    use MetaClient;

    #TODO Criar o handler de midias

    public function createMetaTemplate(Company $company, $jsonTemplate)
    {
        try {
            $endpoint = '/' . $company->getConfig('whatsapp_business_account_id') . '/message_templates';
            $body = $jsonTemplate;
            $token = $company->getConfig('meta_access_token');
            $response = $this->makeRequestToMeta($token, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao criar o template da companhia ' . $company->id . ' na Meta ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar o template da companhia na Meta');
        }
    }

    public function sendMetaFixTemplate(Company $company)
    {

        $templateData['typeMeta'] = 'UTILITY';
        $templateData['title'] = null;
        $templateData['button'] = null;
        $templateData['footer'] = null;
        $templateData['text_msg'] = "Olá {{1}}, tudo bem? Passando para confirmar o seu agendamento no dia {{2}} ás {{3}}. Posso confirmar?";

        try {
            $textFixMeta = "Olá {{nome_completo}}, tudo bem? Passando para confirmar o seu agendamento no dia {{data_consulta}} ás {{hora_consulta}}. Posso confirmar?";
            $templateName = 'confirmacao_agendamento' . '_' . $company->id;

            $jsonTemplateFix = [
                "name" => $templateName,
                "category" => $templateData['typeMeta'],
                "language" => "pt_BR",
                "components" => [
                    [
                        "type" => "BODY",
                        "text" => $templateData['text_msg'],
                        "example" => [
                            "body_text" => [
                                [
                                    "Roberto",
                                    "27/04/2026",
                                    "12:00"
                                ],
                            ]
                        ]
                    ]
                ]
            ];

            $result = $this->createMetaTemplate($company, $jsonTemplateFix);

            if ($result['id']) {

                $template = TemplatesMeta::create(

                [
                    'description'       => 'Template de confirmação de agendamento',
                    'meta_name'         => $templateName,
                    'company_id'        => $company->id,
                    'meta_id'           => $result['id'] ?? null,
                    'meta_category'     => $templateData['typeMeta'],
                    'status'            => $result['status'] == 'APPROVED',
                    'body_text'         => $textFixMeta,
                    'meta_status'       => $result['status'] ?? 'PENDING',
                    'template_types_id' => 4,
                    'user_id'           => auth()->id() ?? $company->users()->first()->id,
                ]
            );

            return $template;

            }

        } catch (\Throwable $th) {
            Log::channel('meta-template')->error('Erro ao criar template fixo empresa ' . $company->id . ': ' . $th->getMessage());
            throw $th;
        }
    }

    public function sendMetaTemplateMessage(Company $company, $jsonTemplate)
    {
        try {
            $endpoint = '/' . $company->getConfig('whatsapp_phone_number_id') . '/messages';
            $body = $jsonTemplate;
            $token = $company->getConfig('meta_access_token');

            $response = $this->makeRequestToMeta($token, 'POST', $endpoint, $body);
            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao enviar uma mensagem com template da companhia ' . $company->id . ' na Meta ' . $th->getMessage());
            throw new \Exception('Houve um erro ao enviar uma mensagem com template na Meta');
        }
    }


    public function updateMetaTemplate(Company $company, Template $template, $jsonTemplate)
    {
        try {
            $endpoint = '/' . $template->meta_id;
            $body = $jsonTemplate;
            $token = $company->getConfig('meta_access_token');
            $response = $this->makeRequestToMeta($token, 'POST', $endpoint, $body);

            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao criar o template da companhia ' . $company->id . ' na Meta ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar o template da companhia na Meta');
        }
    }

    public function deleteMetaTemplate(Company $company, TemplatesMeta $template)
    {
        try {
            $endpoint = '/' . $company->getConfig('whatsapp_business_account_id') . '/message_templates';
            $body = null;
            $token = $company->getConfig('meta_access_token');
            $params = [
                "hsm_id" => $template->meta_id,
                "name" => $template->meta_name
            ];

            $response = $this->makeRequestToMeta($token, 'DELETE', $endpoint, $body, $params);
            if ($response->successful()) {
                return $response->json();
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao deletar o template da companhia ' . $company->id . ' na Meta ' . $th->getMessage());
            throw new \Exception('Houve um erro ao deletar o template da companhia na Meta');
        }
    }

    public function startUploadSessionMeta(Company $company, $file, $fileName)
    {
        try {
            $endpoint = '/' . config('meta.app_id') . '/uploads';

            $body = null;
            $token = $company->getConfig('meta_access_token');

            $params = [
                "file_name" => $fileName,
                "file_length" => $file->getSize(),
                "file_type" => $file->getMimeType()
            ];

            $response = $this->makeRequestToMeta($token, 'POST', $endpoint, $body, $params);

            if ($response->successful()) {
                return $response->json()['id'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao começar uma sessão de upload da companhia ' . $company->id . ' na Meta ' . $th->getMessage() . " " . $th->getTraceAsString());
            throw new \Exception('Houve um erro ao começar uma sessão de upload da companhia na Meta');
        }
    }

    public function uploadFileInSessionMeta(Company $company, $file, $fileName, $sessionId)
    {
        try {
            $endpoint = '/' . $sessionId;
            $token = $company->getConfig('meta_access_token');

            $headers = [
                'file_offset' => '0',
                'Content-Type' => $file->getMimeType(),
            ];

            $name = $fileName;
            $fullName = $fileName . "." . $file->getClientOriginalExtension();
            $filePath = $file->getRealPath();
            $binary = file_get_contents($filePath);

            $response = $this->makeRequestToMetaWithFiles($token, $endpoint, $headers, $binary, $name, $fullName);

            if ($response->successful()) {
                return $response->json()['h'];
            }

            throw new \Exception(json_encode($response->json()));
        } catch (\Throwable $th) {
            Log::channel('meta-template')->warning('Houve um erro ao enviar um arquivo em uma sessão de upload da companhia ' . $company->id . ' na Meta ' . $th->getMessage() . " " . $th->getTraceAsString());
            throw new \Exception('Houve um erro ao enviar um arquivo em uma sessão de upload da companhia na Meta');
        }
    }

    public function getFormat($templateData, $file)
    {
        if (!is_null($templateData['title'])) {
            return 'TEXT';
        }

        if (!is_null($file)) {
            return $file['type'];
        }
    }

    public function createTemplate($templateData)
    {
        try {
            DB::beginTransaction();

            $company = Company::find(session('company_id'));

            $templateData['meta_name'] = time();

            $file = null;

            if (isset($templateData['image_file']) && !is_null($templateData['image_file'])) {
                $sessionUploadId = $this->startUploadSessionMeta($company, $templateData['image_file'], $templateData['meta_name']);
                $fileId = $this->uploadFileInSessionMeta($company, $templateData['image_file'], $templateData['meta_name'], $sessionUploadId);
                $file = ['id' => $fileId, 'type' => 'IMAGE'];
            }

            if (isset($templateData['video_file']) && !is_null($templateData['video_file'])) {
                $sessionUploadId = $this->startUploadSessionMeta($company, $templateData['video_file'], $templateData['meta_name']);
                $fileId = $this->uploadFileInSessionMeta($company, $templateData['video_file'], $templateData['meta_name'], $sessionUploadId);
                $file = ['id' => $fileId, 'type' => 'VIDEO'];
            }

            if (isset($templateData['doc_file']) && !is_null($templateData['doc_file'])) {
                $sessionUploadId = $this->startUploadSessionMeta($company, $templateData['doc_file'], $templateData['meta_name']);
                $fileId = $this->uploadFileInSessionMeta($company, $templateData['doc_file'], $templateData['meta_name'], $sessionUploadId);
                $file = ['id' => $fileId, 'type' => 'DOCUMENT'];
            }

            if (is_null($file)) {
                $json = $this->makeCreateJsonTemplate($templateData);
            }

            if (!is_null($file)) {
                $json = $this->makeCreateJsonTemplate($templateData, $file);

                if (isset($templateData['image_file']) && !is_null($templateData['image_file'])) {
                    $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['meta_name'] . '.' . $templateData['image_file']->getClientOriginalExtension();
                    $path = $templateData['image_file']->getPathname();
                    $fileContents = file_get_contents($path);
                    Storage::disk('s3')->put($fileName, $fileContents);
                }

                if (isset($templateData['video_file']) && !is_null($templateData['video_file'])) {
                    $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['meta_name'] . '.' . $templateData['video_file']->getClientOriginalExtension();
                    $path = $templateData['video_file']->getPathname();
                    $fileContents = file_get_contents($path);
                    Storage::disk('s3')->put($fileName, $fileContents);
                }

                if (isset($templateData['doc_file']) && !is_null($templateData['doc_file'])) {
                    $fileName = 'uploads/meta/templates/' . $company->id . "/" . $templateData['doc_file']->getClientOriginalName();
                    $path = $templateData['doc_file']->getPathname();
                    $fileContents = file_get_contents($path);
                    Storage::disk('s3')->put($fileName, $fileContents);
                }
            }

            $format = $this->getFormat($templateData, $file);

            $result = $this->createMetaTemplate($company, $json);

            $template = TemplatesMeta::create([
                'description'          => $templateData['description'] ?? null,
                'meta_id'              => $result['id'] ?? null,
                'meta_name'            => $templateData['meta_name'],
                'meta_category'        => $result['category'] ?? null,
                'status'               => $result['status'] == 'APPROVED',
                'header_text'          => $templateData['title'] ?? null,
                'header_format'        => $format,
                'header_midia'         => $fileName ?? '',
                'header_midia_meta_id' => is_null($file) ? null : $file['id'],
                'body_text'            => $templateData['text_msg'],
                'footer_text'          => null,
                'buttons'              => isset($templateData['buttons']) && sizeof($templateData['button']) != 0 ? $templateData['button'] : null,
                'meta_status'          => $result['status'] ?? 'PENDING',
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

    public function sendTemplateMessageToNumber(TemplatesMeta $template, $phoneNumber)
    {
        try {
            $company = Company::find($template->company_id);
            $phoneNumber = str_replace(['(', ')', '-', ' '], '', $phoneNumber);

            $body = $this->makeSendTemplateToNumberJson($template, $phoneNumber);
            $this->sendMetaTemplateMessage($company, $body);

            return true;
        } catch (\Throwable $th) {
            throw $th;
        }
    }

    public function replaceVariablesText($text, Contact $contact, $appointment)
    {
        $text = str_replace('{{primeiro_nome}}', explode(" ", trim($contact->name))[0], $text);
        $text = str_replace('{{nome_completo}}', $contact->name, $text);
        
        if ($appointment) {
            $text = str_replace('{{data_consulta}}', Carbon::parse($appointment->start)->format('d/m/Y'), $text);
            $text = str_replace('{{hora_consulta}}', Carbon::parse($appointment->start)->format('H:i'), $text);    
        }
        
        return $text;
    }

    public function saveTemplateMessageInChat(TemplatesMeta $template, Contact $contact, $campaignId, $followUpId, $appointment)
    {
        $message = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "header_text" => $template->header_text ? $this->replaceVariablesText($template->header_text, $contact, $appointment) : "",
            "value" => $this->replaceVariablesText($template->body_text, $contact, $appointment) ?? "",
            "campaign_id" => $campaignId,
            "header_image" => "",
            "header_document" => "",
            "header_video" => "",
            "header_audio" => "",
            "header_location" => "",
            "is_message_by_contact" => 0,
            "status" => 1,
            "buttons" => "[]",
            "components" => "",
            "fb_message_id" => "",
            'step' => 5,
            'templates_meta_id' => $template->id,
            "follow_up_id" => $followUpId
        ]);
        dump($message);

        try {
            if (is_null($contact->external_thread_id)) {
                $contact->external_thread_id = (new ThreadService)->createThread($contact->company);
                $contact->save();
            }

            $thread_message =  ($message->header_text ?? "") . " " . $message->value;
            (new ThreadService)->addContactMsgToThread($contact, $thread_message, 'assistant');
            $contact->update(['last_reply_at' => now(),  'has_chat' => 1, 'last_message' => $message->value]);
        } catch (\Throwable $th) {
            //throw $th;
        }
    }

    public function saveTemplateEvoMessageInChat(TemplatesEvo $template, Contact $contact, $campaignId, $followUpId, $appointment)
    {
        $message = Message::create([
            "contact_id" => $contact->id,
            "company_id" => $contact->company_id,
            "header_text" => $template->header_text ? $this->replaceVariablesText($template->header_text, $contact, $appointment) : "",
            "value" => $this->replaceVariablesText($template->body_text, $contact, $appointment) ?? "",
            "campaign_id" => $campaignId,
            "header_image" => $template->header_format == 'IMAGE' ? Storage::disk('s3')->url($template->header_midia) : "",
            "header_document" => $template->header_format == 'DOCUMENT' ? Storage::disk('s3')->url($template->header_midia) : "",
            "header_video" => $template->header_format == 'VIDEO' ? Storage::disk('s3')->url($template->header_midia) : "",
            "header_audio" => $template->header_format == 'AUDIO' ? Storage::disk('s3')->url($template->header_midia) : "",
            "header_location" => "",
            "is_message_by_contact" => 0,
            "status" => 1,
            "buttons" => "[]",
            "components" => "",
            "fb_message_id" => null,
            'step' => 5,
            'templates_evo_id' => $template->id,
            "follow_up_id" => $followUpId
        ]);

        SendEvolutionMessage::dispatch([$message->id], $contact);
        (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');

        try {
            if (is_null($contact->external_thread_id)) {
                $contact->external_thread_id = (new ThreadService)->createThread($contact->company);
                $contact->save();
            }

            $thread_message =  ($message->headet_text ?? "") . " " . $message->value;
            SendEvolutionMessage::dispatch([$message->id], $contact);
            (new ThreadService)->addContactMsgToThread($contact, $thread_message, 'assistant');
            $contact->update(['last_reply_at' => now(),  'has_chat' => 1, 'last_message' => $message->value]);
        } catch (\Throwable $th) {
            dump($th);
        }
    }

    public function sendTemplateMessageToContact(TemplatesMeta $template, Contact $contact, $campaignId = null, $followUpId = null, $appointment = null)
    {
        try {
            $company = Company::find($template->company_id);
            $body = $this->makeSendTemplateToContactJson($template, $contact, $appointment);
            $this->sendMetaTemplateMessage($company, $body);
            $this->saveTemplateMessageInChat($template, $contact, $campaignId, $followUpId, $appointment);
            event(new Chatlistchange($contact->id, $contact->company_id));
            return true;
        } catch (\Throwable $th) {
            Log::channel('meta-template')
                ->warning(
                    'Houve um erro ao enviar um template na meta -> contato : '
                        . $contact->id . ' template : ' . $template->id . ' -> '
                        . $th->getMessage() . ' - ' . $th->getTraceAsString()
                );
            throw $th;
        }
    }

    public function sendTemplateEvoMessageToContact(TemplatesEvo $template, Contact $contact, $campaignId = null, $followUpId = null, $appointment = null)
    {
        try {
            $this->saveTemplateEvoMessageInChat($template, $contact, $campaignId, $followUpId, $appointment);
            event(new Chatlistchange($contact->id, $contact->company_id));
            return true;
        } catch (\Throwable $th) {
            Log::channel('meta-template')
                ->warning(
                    'Houve um erro ao enviar um template na meta -> contato : '
                        . $contact->id . ' template : ' . $template->id . ' -> '
                        . $th->getMessage() . ' - ' . $th->getTraceAsString()
                );
            throw $th;
        }
    }

    public function updateTemplate(Template $template, $message)
    {
        try {
            DB::beginTransaction();

            $company = Company::find(session('company_id'));

            $template->message = $message;

            $json = $this->makeUpdateJsonTemplate($template);

            $result = $this->updateMetaTemplate($company, $template, $json);

            $template->delete();

            if ($result["success"]) {
                DB::commit();
                return $template;
            }

            throw new \Exception(json_encode($result));
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function deleteTemplateMeta(TemplatesMeta $template)
    {
        try {
            DB::beginTransaction();

            $templateId = $template->id;
            $company = Company::find(session('company_id'));

            $result = $this->deleteMetaTemplate($company, $template);
            $template->delete();
            if ($result["success"]) {
                DB::commit();
                return $templateId;
            }

            throw new \Exception(json_encode($result));
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function deleteTemplateEvo(TemplatesEvo $template)
    {
        try {
            DB::beginTransaction();
            if ($template->company_id == session('company_id')) {
                $template->delete();
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }
}
