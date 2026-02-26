<?php

namespace App\Services\Integration;

use App\Models\Tag;
use Illuminate\Support\Facades\Http;
use Modules\Contacts\Models\Contact;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use App\Models\Company;

class TagIntegrationService
{
    private $clinica_ryka_url;

    public function __construct()
    {
        $this->clinica_ryka_url = config('clinicaryka.url');
    }

    public function integrationAssignTagToContact(Tag $tag, Contact $contact, Company $company) {
        try {
            $tagClinicaRykaId = $tag->clinica_ryka_id;
            $contactClinicaRykaId = $contact->clinica_ryka_id;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $this->assignTagIntegration($tagClinicaRykaId, $contactClinicaRykaId, $clinicIdClinicaRyka, $jwtToken);
            Log::channel('integration-clinica-ryka')->info("Tag atribuida ao contato na integração!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao atribuir a tag na integração: " . $th->getMessage());
        }
    }

    public function CreateTagAndAssignTagToContact(Tag $tag, Contact $contact, Company $company) {
        try {
            $tagName = $tag->name;
            $contactClinicaRykaId = $contact->clinica_ryka_id;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $response = $this->createTagAndAssignTagIntegration($tagName, $contactClinicaRykaId, $clinicIdClinicaRyka, $jwtToken);
            $tag->update(['clinica_ryka_id' => $response->tag->id]);
            Log::channel('integration-clinica-ryka')->info("Tag atribuida ao contato na integração! " . $tag);
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao atribuir a tag na integração: " . $th->getMessage());
        }
    }

    public function createTagIntegration($tagName, $clinicIdClinicaRyka, $jwtToken) {
        // Faz o post para a API do Clinica Ryka
        $tagClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->post("$this->clinica_ryka_url/tags/integration/create", [
            "clinicId" => $clinicIdClinicaRyka,
            "tag" => $tagName
        ]);

        if($tagClinicaRyka->successful()) {
            // Captura o body da response
            $response = json_decode($tagClinicaRyka->body());

            // retorna apenas o UUID da tag para salvar no lado do liberty
            return $response->data->id;
        }

        throw new \Exception(json_encode($tagClinicaRyka->json()));
    }

    public function updateTagIntegration($tagClinicaRykaId, $tagName, $clinicIdClinicaRyka, $jwtToken) {
        $tagClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'endpoint' => $this->clinica_ryka_url,
            'tagId' => $tagClinicaRykaId
        ])
        ->put('{+endpoint}/tags/integration/edit/{tagId}', [
            "tag" => $tagName,
            "clinicId" => $clinicIdClinicaRyka,
        ]);

        if($tagClinicaRyka->successful()) {
            $response = json_decode($tagClinicaRyka->body());

            return $response->data;
        }

        throw new \Exception(json_encode($tagClinicaRyka->json()));
    }

    public function deleteTagIntegration($tagClinicaRykaId, $clinicIdClinicaRyka, $jwtToken) {
        $tagClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'endpoint' => $this->clinica_ryka_url,
            'tagId' => $tagClinicaRykaId
        ])
        ->delete('{+endpoint}/tags/integration/delete/{tagId}', [
            'clinicId' => $clinicIdClinicaRyka
        ]);

        if($tagClinicaRyka->successful()) {
            $response = json_decode($tagClinicaRyka->body());

            return $response->data;
        }

        throw new \Exception(json_encode($tagClinicaRyka->json()));
    }

    public function assignTagIntegration($tagId, $contactId, $clinicIdClinicaRyka, $jwtToken) {
        $tagClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'endpoint' => $this->clinica_ryka_url,
            'tagId' => $tagId,
            'contactId' => $contactId
        ])
        ->post('{+endpoint}/tags/integration/assignTag/{contactId}/{tagId}', [
            'clinicId' => $clinicIdClinicaRyka
        ]);

        if($tagClinicaRyka->successful()) {
            $response = json_decode($tagClinicaRyka->body());

            return $response->data;
        }

        throw new \Exception(json_encode($tagClinicaRyka->json()));
    }

    public function createTagAndAssignTagIntegration($tagName, $contactId, $clinicIdClinicaRyka, $jwtToken) {
        $tagClinicaRyka = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'endpoint' => $this->clinica_ryka_url,
        ])
        ->post('{+endpoint}/tags/integration/createTag/assignTag', [
            'clinicId' => $clinicIdClinicaRyka,
            'customerId' => $contactId,
            'tagName' => $tagName
        ]);

        if($tagClinicaRyka->successful()) {
            $response = json_decode($tagClinicaRyka->body());

            return $response->data;
        }

        throw new \Exception(json_encode($tagClinicaRyka->json()));
    }

    public function deleteTagToCustomerIntegration($customerIdClinicaRyka, $tagIdClinicaRyka, $clinicIdClinicaRyka, $jwtToken) {
        $deleteTag = Http::withHeaders([
            'Authorization' => 'Bearer ' . $jwtToken
        ])
        ->withUrlParameters([
            'endpoint' => $this->clinica_ryka_url,
        ])
        ->delete('{+endpoint}/tags/integration/deleteTag/customer', [
            'customerId' => $customerIdClinicaRyka,
            'tagId' => $tagIdClinicaRyka,
            'clinicId' => $clinicIdClinicaRyka
        ]);

        if($deleteTag->successful()) {
            $response = json_decode($deleteTag->body());

            return $response->data;
        }

        throw new \Exception(json_encode($deleteTag->json()));
    }
}
