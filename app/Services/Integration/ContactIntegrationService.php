<?php

namespace App\Services\Integration;

use Illuminate\Support\Facades\Http;
use Modules\Contacts\Models\Contact;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;

class ContactIntegrationService
{
    private $clinica_ryka_url;

    public function __construct()
    {
        $this->clinica_ryka_url = config('clinicaryka.url');
    }

    public function createContactWithActionIntegration($name, $phone, $message, $clinicIdClinicaRyka, $userIdClinicaRyka, $jwtToken) {
        // Caso tenha uma substring, remove e manda apenas o numero limpo para o Clinica Ryka
        if(str_contains($phone, '@s.whatsapp.net')) {
            $phone = str_replace('@s.whatsapp.net', '', $phone);
        }

        if(str_contains($phone, '@lid')) {
            $phone = str_replace('@lid', '', $phone);
        }

        // Manda a requisição com os dados no Body
        $contactClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->post("$this->clinica_ryka_url/customer/integration/createWithAction", [
            "name" => $name,
            "whatsapp" => $phone,
            "createdById" => $userIdClinicaRyka,
            "currentUserId" => $userIdClinicaRyka,
            "strategyId" => config("clinicaryka.strategy"),
            "message" => $message,
            "clinicId" => $clinicIdClinicaRyka
        ]);

        if($contactClinicaRyka->successful()) {
            // Captura o Body e transforma em json
            $response = json_decode($contactClinicaRyka->body());

            // Retorno o UUID do cliente clinica ryka para salvar no DB do Liberty
            return $response->data->id;
        }

        throw new \Exception(json_encode($contactClinicaRyka->json()));
    }

    public function createContactManualIntegration($phone, $name, $clinicIdClinicaRyka, $userIdClinicaRyka, $jwtToken) {
        $contactClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->post("$this->clinica_ryka_url/customer/integration/createManual", [
            "name" => $name,
            "whatsapp" => $phone,
            "createdById" => $userIdClinicaRyka,
            "currentUserId" => $userIdClinicaRyka,
            "clinicId" => $clinicIdClinicaRyka,
        ]);

        if($contactClinicaRyka->successful()) {
            $response = json_decode($contactClinicaRyka->body());

            return $response->data->id;
        }

        throw new \Exception(json_encode($contactClinicaRyka->json()));
    }

    public function updateContactIntegration($name, $contactIdClinicaRyka, $jwtToken) {
        $contactClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'contactId' => $contactIdClinicaRyka
        ])
        ->put("$this->clinica_ryka_url/customer/integration/edit/{contactId}", [
            "name" => $name
        ]);

        if($contactClinicaRyka->successful()) {
            $response = json_decode($contactClinicaRyka->body());

            return $response->data;
        }

        throw new \Exception(json_encode($contactClinicaRyka->json()));
    }

    public function deleteContactIntegration($contactClinicaRykaId, $jwtToken) {
        $deleteContact = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'endpoint' => $this->clinica_ryka_url,
            'contactId' => $contactClinicaRykaId
        ])->delete('{+endpoint}/customer/integration/delete/{contactId}');

        if($deleteContact->successful()) {
            $response = json_decode($deleteContact->body());

            return $response->data;
        }

        throw new \Exception(json_encode($deleteContact->json()));
    }
}
