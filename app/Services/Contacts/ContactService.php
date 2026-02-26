<?php

namespace App\Services\Contacts;

use App\Enums\IntegrationClinicaRyka;
use App\Models\Company;
use App\Models\Contact;
use App\Models\ContactAddress;
use App\Models\ContactComplements;
use App\Models\ContactEmails;
use App\Models\ContactProfessional;
use App\Models\KanbanColumnContacts;
use App\Models\TagsUsersDistribution;
use App\Services\Integration\ContactIntegrationService;
use App\Services\Integration\JwtIntegrationService;
use App\Services\Pipedrive\PipedriveService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\State;

class ContactService
{
    public function save($contactData, $contactComplementData, $contactAddressData, $contactProfessionalData, $contactNetworkData, $contactPhoneData, $contactEmailData, $contactCustomFieldData)
    {
        DB::beginTransaction();
        try {
            $contactId = $this->createContact($contactData);

            $contactAddressData['contact_id'] = $contactId;
            $contactComplementData['contact_id'] = $contactId;
            $contactProfessionalData['contact_id'] = $contactId;
            $contactNetworkData['contact_id'] = $contactId;
            $contactPhoneData['contact_id'] = $contactId;
            $contactEmailData['contact_id'] = $contactId;
            $contactCustomFieldData['contact_id'] = $contactId;

            $this->createContactAddress($contactAddressData);
            $this->createContactComplement($contactComplementData);
            $this->createContactProfessional($contactProfessionalData);
            $this->createContactNetwork($contactNetworkData);
            $this->createContactPhone($contactPhoneData);
            $this->createContactEmail($contactEmailData);

            $this->createContactCustomField($contactCustomFieldData);

            DB::commit();
            return $contactId;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function update($contactId, $contactData, $contactComplementData, $contactAddressData, $contactProfessionalData, $contactNetworkData, $contactPhoneData, $contactEmailData, $contactCustomFieldData)
    {
        DB::beginTransaction();
        try {
            $contact = Contact::findOrFail($contactId);

            $this->updateContact($contact, $contactData);
            $this->updateContactComplement($contact, $contactComplementData);
            $this->updateContactAddress($contact, $contactAddressData);
            $this->updateContactProfessional($contact, $contactProfessionalData);
            $this->updateContactNetworks($contact, $contactNetworkData);
            $this->updateContactPhones($contact, $contactPhoneData);
            $this->updateContactEmails($contact, $contactEmailData);
            $this->updateContactCustomFields($contact, $contactCustomFieldData);
            
            if ($contact->company->pipedrive_token) {
                (new PipedriveService($contact->company))
                ->updateLead(
                    $contact->pipedrive_lead_id,
                    [
                        'value' => [
                            'amount' => $contact->complements->potential_value,
                            'currency' => 'BRL'
                        ]
                    ]
                );

                (new PipedriveService($contact->company))
                ->updateDeal(
                    $contact->pipedrive_dead_id,
                    [
                        'value' => $contact->complements->potential_value,
                        
                    ]
                );
            }

            DB::commit();
            return $contactId;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw $th;
        }
    }

    public function createContact($contactData){
        $contact = Contact::create($contactData);
        $companyId = session('company_id');

        $company = Company::find($companyId);

        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED) {
            $this->createContactManualIntegration($contact, $company);
        }

        return $contact->id;
    }

    public function createContactAddress($contactAddressData){
        $stateId = $contactAddressData['state_id'] ?? null;
        if ($stateId) {
            $contactAddressData['state_id'] = State::where('short_name', $stateId)->first()->id;
        }
        $contactAddress = ContactAddress::create($contactAddressData);
        return $contactAddress;
    }

    public function createContactComplement($contactComplementData){
        $contactComplement = ContactComplements::create($contactComplementData);
        $companyId = session('company_id');
        $contact = Contact::find($contactComplementData['contact_id']);
        if ($contactComplementData['funnel_stage'] != null) {
            $contact->KanbanTasks()->create([
                'contact_id' => $contact->id,
                'user_id' => $companyId,
                'list_id' => $contactComplementData['funnel_stage'],
            ]);
        }

        return $contactComplement;
    }

    public function createContactProfessional($contactProfessionalData){
        $contactProfessional = ContactProfessional::create($contactProfessionalData);
        return $contactProfessional;
    }

    public function createContactNetwork($contactNetworkData){
        $contactId = $contactNetworkData['contact_id'];
        unset($contactNetworkData['contact_id']);
        $contact = Contact::find($contactId);
        $contact->networks()->createMany($contactNetworkData);
        return $contact->networks;
    }

    public function createContactPhone($contactPhoneData){
        $contactId = $contactPhoneData['contact_id'];
        unset($contactPhoneData['contact_id']);
        $contact = Contact::find($contactId);
        $contact->phones()->createMany($contactPhoneData);
        return $contact->phones;
    }

    public function createContactEmail($contactEmailData){
        $contactId = $contactEmailData['contact_id'];
        unset($contactEmailData['contact_id']);
        $contact = Contact::find($contactId);
        $contact->emails()->createMany($contactEmailData);
        return $contact->phones;
    }

    public function createContactCustomField($contactCustomFieldData)
    {
        $contactId = $contactCustomFieldData['contact_id'];
        unset($contactCustomFieldData['contact_id']);

        $contact = Contact::find($contactId);

        $customFieldValuesToSave = [];

        foreach ($contactCustomFieldData as $customFieldId => $value) {
            if ($value !== null) {
                $customFieldValuesToSave[] = [
                    'custom_field_id' => $customFieldId,
                    'value' => $value
                ];
            }
        }

        $contact->customFieldValues()->createMany($customFieldValuesToSave);

        return $contact->customFields;
    }

    public function createContactManualIntegration(Contact $contact, Company $company) {
        try {
            $contactPhone = $contact->phone;
            $contactName = $contact->name;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $userIdClinicaRyka = $company->user_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $contactClinicaRykaId = (new ContactIntegrationService)->createContactManualIntegration($contactPhone, $contactName, $clinicIdClinicaRyka, $userIdClinicaRyka, $jwtToken);
            $contact->clinica_ryka_id = $contactClinicaRykaId;
            $contact->save();
            Log::channel('integration-clinica-ryka')->info("Contato criado de forma manual na integração com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao criar contato na integração: " . $th->getMessage());
        }
    }

    protected function updateContact(Contact $contact, array $contactData)
    {
        $contact->update($contactData);
    }

    protected function updateContactComplement(Contact $contact, array $contactComplementData)
    {
        $contact->complements()->updateOrCreate(
            ['contact_id' => $contact->id],
            $contactComplementData
        );
        if ($contactComplementData['funnel_stage'] != null) {
            $contact->KanbanTasks()->updateOrCreate(
                ['contact_id' => $contact->id],
                [
                    'list_id' => $contactComplementData['funnel_stage'],
                    'user_id' => session('company_id'),
                ]);
        }
    }

    protected function updateContactAddress(Contact $contact, array $contactAddressData)
    {
        $stateId = $contactAddressData['state_id'] ?? null;
        $state = State::where('short_name', $stateId)->first();
        $contactAddressData['state_id'] = $state ? $state->id : null;

        $contact->address()->updateOrCreate(
            ['contact_id' => $contact->id],
            $contactAddressData
        );
    }

    /**
     * Atualiza ou cria os dados profissionais do contato.
     */
    protected function updateContactProfessional(Contact $contact, array $contactProfessionalData)
    {
        $contact->professional()->updateOrCreate(
            ['contact_id' => $contact->id],
            $contactProfessionalData
        );
    }

    /**
     * Sincroniza as redes sociais (exclui antigas, cria novas).
     */
    protected function updateContactNetworks(Contact $contact, ?array $contactNetworkData)
    {
        // Se $contactNetworkData for nulo, não faz nada (preserva as redes existentes).
        // Se for um array (mesmo que vazio), prossegue com a sincronização.
        if (is_null($contactNetworkData)) {
            return;
        }

        $networksToCreate = [];
        foreach ($contactNetworkData as $networkData) {
            $cleanedNetwork = preg_replace('/[^\d]/', '', $networkData['user']);
            if (!empty($cleanedNetwork)) {
                $networksToCreate[] = [
                    'network'  => $networkData['network'],
                    'user' => $cleanedNetwork,
                ];
            }
        }

        $contact->networks()->delete();

        if (!empty($networksToCreate)) {
            $contact->networks()->createMany($networksToCreate);
        }
    }

    protected function updateContactPhones(Contact $contact, array $contactPhoneData)
    {
        $phonesToCreate = [];
        foreach ($contactPhoneData as $phoneData) {
            $cleanedPhone = preg_replace('/[^\d]/', '', $phoneData['phone']);
            if (!empty($cleanedPhone)) {
                $phonesToCreate[] = [
                    'type'  => $phoneData['type'],
                    'phone' => $cleanedPhone,
                ];
            }
        }

        $contact->phones()->delete();

        if (!empty($phonesToCreate)) {
            $contact->phones()->createMany($phonesToCreate);
        }
    }

    protected function updateContactEmails(Contact $contact, array $contactEmailData)
    {
        $emailsToCreate = [];
        foreach ($contactEmailData as $emailData) {
            if (!empty($emailData['email'])) {
                $emailsToCreate[] = [
                    'type'  => $emailData['type'],
                    'email' => $emailData['email'],
                ];
            }
        }

        $contact->emails()->delete();

        if (!empty($emailsToCreate)) {
            $contact->emails()->createMany($emailsToCreate);
        }
    }

    protected function updateContactCustomFields(Contact $contact, array $contactCustomFieldData)
    {
        $customFieldToCreate = [];
        foreach ($contactCustomFieldData as $customFieldId => $value) {
            if ($value !== null) {
                $customFieldToCreate[] = [
                    'custom_field_id' => $customFieldId,
                    'value' => $value
                ];
            }
        }

        $contact->customFieldValues()->delete();

        if (!empty($customFieldToCreate)) {
            $contact->customFieldValues()->createMany($customFieldToCreate);
        }
    }

    public function saveContact($companyId, $dados, $userId) {
        DB::beginTransaction();

        try {
            $existContact = Contact::where('phone', $dados->phone)->first();
            if ($existContact) {
                return [
                    'status' => 'erro',
                    'message' => 'Contato ja existente',
                    'code' => 409
                ];
            }

            $tag = TagsUsersDistribution::where('tag_id', $dados->tag)->where('user_id', $userId)->first();

            if (is_null($tag)) {
                return [
                    'status' => 'erro',
                    'message' => 'Tag nao encontrada',
                    'code' => 404
                ];
            }

            $contact = Contact::create([
                'name' => $dados->name,
                'phone' => $dados->phone,
                'avatar' => '',
                'company_id' => $companyId,
                'has_chat' => true,
                'created_at' => now(),
                'updated_at' => now(),
                'last_support_reply_at' => null,
                'last_reply_at' => now(),
                "last_message" => "",
                "is_last_message_by_contact" => true,
                "is_oficial" => true,
            ]);

            if ($dados->cpfcnpj) {
                ContactComplements::create([
                    'contact_id' => $contact->id,
                    'cnpj' => $dados->cpfcnpj
                ]);
            }

            if ($dados->email) {
                ContactEmails::create([
                    'contact_id' => $contact->id,
                    'email' => $dados->email,
                    'type' => 1
                ]);
            }

            if ($dados->tag) {
                $contact->tags()->attach($dados->tag);
            }

            if ($dados->pipeline) {
                KanbanColumnContacts::create([
                    'contact_id' => $contact->id,
                    'kanban_column_id' => $dados->pipeline
                ]);
            }

            DB::commit();

            return [
                'status' => 'sucesso',
                'data' => ['id' => $contact->id]
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return [
                'status' => 'erro',
                'message' => 'Ocorreu um erro ao salvar o contato',
                'code' => 500
            ];
        }
    }
}
