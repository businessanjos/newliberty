<?php

namespace App\Traits\Meta;

use App\Models\Template;
use App\Enums\TemplateFilesEnum;
use App\Models\TemplatesMeta;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Modules\Contacts\Models\Contact;

trait MetaJson
{

    public function getParams($text)
    {
        $params = [];

        if (str_contains($text, '{{primeiro_nome}}')) {
            $count = substr_count($text, '{{primeiro_nome}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'param_name' => 'primeiro_nome',
                    'example' => 'Maria'
                ];
            }
        }

        if (str_contains($text, '{{nome_completo}}')) {
            $count = substr_count($text, '{{nome_completo}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'param_name' => 'nome_completo',
                    'example' => 'Maria da Silva'
                ];
            }
        }

        if (str_contains($text, '{{data_consulta}}')) {
            $count = substr_count($text, '{{data_consulta}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'param_name' => 'data_consulta',
                    'example' => '01/01/2026'
                ];
            }
        }

        if (str_contains($text, '{{hora_consulta}}')) {
            $count = substr_count($text, '{{hora_consulta}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'param_name' => 'hora_consulta',
                    'example' => '14:00'
                ];
            }
        }


        return $params;
    }

    public function getParamsWithTypes($text, $name = "Maria da Silva", $appointment = null)
    {
        $params = [];

        $appointmentDate = null;
        $appointmentTime = null;
        if (!is_null($appointment) && !empty($appointment->start)) {
            $appointmentDate = Carbon::parse($appointment->start)->format('d/m/Y');
            $appointmentTime = Carbon::parse($appointment->start)->format('H:i');
        }

        if (str_contains($text, '{{primeiro_nome}}')) {
            $count = substr_count($text, '{{primeiro_nome}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'type' => "text",
                    'parameter_name' => 'primeiro_nome',
                    'text' => explode(" ", trim($name))[0]
                ];
            }
        }

        if (str_contains($text, '{{nome_completo}}')) {
            $count = substr_count($text, '{{nome_completo}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'type' => "text",
                    'parameter_name' => 'nome_completo',
                    'text' => $name
                ];
            }
        }

        if (str_contains($text, '{{data_consulta}}')) {
            $count = substr_count($text, '{{data_consulta}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'type' => "text",
                    'parameter_name' => 'data_consulta',
                    'text' => $appointmentDate ?? '01/01/2026'
                ];
            }
        }

        if (str_contains($text, '{{hora_consulta}}')) {
            $count = substr_count($text, '{{hora_consulta}}');

            for ($i = 0; $i < $count; $i++) {
                $params[] = [
                    'type' => "text",
                    'parameter_name' => 'hora_consulta',
                    'text' => $appointmentTime ?? '14:00'
                ];
            }
        }

        return $params;
    }

    public function getParamsWithFiles($header_midia, $header_format)
    {
        $json = [];
        if (!is_null($header_midia) && !is_null($header_format)) {
            $link = Storage::disk('s3')->temporaryUrl($header_midia, now()->addMinutes(10));
            $json[] = [
                "type" => $header_format,
                strtolower($header_format) => [
                    "link" => $link
                ]
            ];

            if ($header_format == "DOCUMENT") {
                $json[0]["document"]["filename"] = basename($header_midia);
            }
        }

        return $json;
    }

    public function makeHeaderParams($templateData, $file = null)
    {
        $json = [
            "type" => "HEADER",
            "format" => is_null($templateData['title']) ? $file['type'] : 'TEXT',
        ];

        if (!is_null($templateData['title'])) {
            $json['text'] = $templateData['title'];

            $params = $this->getParams($templateData['title']);

            if (sizeof($params) != 0) {
                $json['example']['header_text_named_params'] = $params;
            }
        }

        if (!is_null($file)) {
            $json['example']["header_handle"] = [
                $file['id']
            ];
        }

        return $json;
    }

    public function makeBodyParams($templateData)
    {
        $json = [
            'type' => "BODY",
            "text" => $templateData['text_msg']
        ];

        $params = $this->getParams($templateData['text_msg']);
        if (sizeof($params) != 0) {
            $json['example']['body_text_named_params'] = $params;
        }

        return $json;
    }

    public function makeButtons($templateData)
    {
        $json = [
            'type' => 'BUTTONS'
        ];

        foreach ($templateData['button'] as $button) {
            $json['buttons'][] = $button;
        }

        return $json;
    }

    public function makeCreateJsonTemplate($templateData, $file = null)
    {
        $json = [
            "name" => $templateData['meta_name'],
            "category" => $templateData['typeMeta'],
            "parameter_format" => "NAMED",
            "language" => "pt_BR"
        ];


        if (!is_null($templateData['title']) || !is_null($file)) {
            $headerParams = $this->makeHeaderParams($templateData, $file);
            $json['components'][] = $headerParams;
        }

        $json['components'][] = $this->makeBodyParams($templateData);

        if (isset($templateData['button']) && !is_null($templateData['button']) && sizeof($templateData['button']) != 0) {
            $json['components'][] = $this->makeButtons($templateData);
        }

        return $json;
    }

    public function makeSendTemplateToNumberJson(TemplatesMeta $template, $phoneNumber, $appointment = null)
    {
        $json = [
            "messaging_product" => 'whatsapp',
            "recipient_type" => "individual",
            "to" => "55" . $phoneNumber,
            "type" => "template",
            "template" => [
                'name' => $template->meta_name,
                'language' => [
                    'code' => 'pt_BR'
                ],
                "components" => []
            ]
        ];

        if (!is_null($template->header_text)) {
            $params = $this->getParamsWithTypes($template->header_text, "Maria da Silva", $appointment);

            if (sizeof($params) != 0) {
                $json['template']['components'][] = [
                    'type' => 'header',
                    'parameters' => $params
                ];
            }
        }

        if (!is_null($template->header_midia)) {
            $params = $this->getParamsWithFiles($template->header_midia, $template->header_format);

            if (sizeof($params) != 0) {
                $json['template']['components'][] = [
                    'type' => 'header',
                    'parameters' => $params
                ];
            }
        }

        if (!is_null($template->body_text)) {
            $params = $this->getParamsWithTypes($template->body_text, "Maria da Silva", $appointment);

            if (sizeof($params) != 0) {
                $json['template']['components'][] = [
                    'type' => 'body',
                    'parameters' => $params
                ];
            }
        }

        return $json;
    }

    public function makeSendTemplateToContactJson(TemplatesMeta $template, Contact $contact, $appointment = null)
    {
        $phoneNumber = telefone($contact->phone);
        $phoneNumber = str_replace(['(', ')', '-', ' '], '', $phoneNumber);

        $json = [
            "messaging_product" => 'whatsapp',
            "recipient_type" => "individual",
            "to" => "55" . $phoneNumber,
            "type" => "template",
            "template" => [
                'name' => $template->meta_name,
                'language' => [
                    'code' => 'pt_BR'
                ],
                "components" => []
            ]
        ];

        if (!is_null($template->header_text)) {
            $params = $this->getParamsWithTypes($template->header_text, $contact->name, $appointment);

            if (sizeof($params) != 0) {
                $json['template']['components'][] = [
                    'type' => 'header',
                    'parameters' => $params
                ];
            }
        }

        if (!is_null($template->header_midia)) {
            $params = $this->getParamsWithFiles($template->header_midia, $template->header_format);

            if (sizeof($params) != 0) {
                $json['template']['components'][] = [
                    'type' => 'header',
                    'parameters' => $params
                ];
            }
        }

        if (!is_null($template->body_text)) {
            $params = $this->getParamsWithTypes($template->body_text, $contact->name, $appointment);

            if (sizeof($params) != 0) {
                $json['template']['components'][] = [
                    'type' => 'body',
                    'parameters' => $params
                ];
            }
        }

        return $json;
    }

    public function makeUpdateJsonTemplate(Template $template)
    {
        $json = [];

        $example = [];
        $bodyParams = [];

        if (str_contains($template->message, '{{nome}}')) {
            $bodyParams[] = [
                "param_name" => "nome",
                "example" => "João"
            ];
        }

        if (str_contains($template->message, '{{data}}')) {
            $bodyParams[] = [
                "param_name" => "data",
                "example" => "01/01/2026"
            ];
        }

        if (str_contains($template->message, '{{hora}}')) {
            $bodyParams[] = [
                "param_name" => "hora",
                "example" => "10:00"
            ];
        }

        if (!empty($bodyParams)) {
            $example['body_text_named_params'] = $bodyParams;
        }

        $component = [
            'type' => "BODY",
            "text" => $template->message,
            "example" => $example
        ];

        $json['components'][] = $component;

        return $json;
    }
}
