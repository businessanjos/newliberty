<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;


class WhatsappHelper
{
    private $client;

    public function __construct()
    {
        $this->client = Http::withToken(env('FACEBOOK_ADMIN_TOKEN'));
    }

    public function message($template, $phone, $bodyParameters, $companyPhone)
    {
        $facebookAPI = 'https://graph.facebook.com/v22.0/' . $companyPhone;
        $payload = [
            "messaging_product" => "whatsapp",
            "recipient_type" => "individual",
            "to" => $phone,
            "type" => "template",
            "template" => [
                "name" => $template,
                "language" => [
                    "code" => "pt_BR",
                ],
                "components" => [
                    [
                        "type" => "body",
                        "parameters" => $bodyParameters
                    ]
                ]
            ]
        ];

        $response = $this->client->post($facebookAPI . '/messages', $payload);
    }
}
