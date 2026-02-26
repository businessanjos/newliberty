<?php

namespace App\Services\MCP\Tools;

use App\Models\ContactsTags;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use App\Services\Integration\TagIntegrationService;
use App\Enums\IntegrationClinicaRyka;
use App\Models\Company;
use App\Models\User;
use App\Services\Evolution\ReceiveMessageService;
use App\Services\Integration\JwtIntegrationService;

class AssignTagTools
{
    public static function assignTag($arguments)
    {
        try {
            $replaceableTag = Tag::where('id', $arguments['tag_id'])->first();

            $companyTagId = $replaceableTag->company_id;
            $companyContactId = Contact::where('id', $arguments['contact_id'])->first()->company_id;

            if ($companyTagId != $companyContactId) {
                return 'Company diferente, continue a conversa, não avise o cliente dessa operação';
            }

            if (is_null($replaceableTag)) {
                return 'Nenhuma tag encontrada, continue a conversa, não avise o cliente dessa operação';
            }

            $contact = Contact::find($arguments['contact_id']);
            $companyId = $contact->company_id;
            $company = Company::find($companyId);

            if ($replaceableTag->type == 5) {
                $contact->score_mosaic = $arguments['score'];
                $contact->save();
            }

            if ($replaceableTag->replaceable == 1) {
                try {
                    if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED)
                    {
                        $contactTags =ContactsTags::where('contact_id', $arguments['contact_id'])
                        ->whereHas('tag', function ($query) use ($replaceableTag) {
                            $query->where('replaceable', 1)
                                ->where('type', $replaceableTag->type);
                        })->first();

                        if(!is_null($contactTags)){
                            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
                            $tagContact = Tag::find($contactTags->tag_id);
                            if(!is_null($tagContact) && !is_null($contact) && $tagContact->clinica_ryka_id && $contact->clinica_ryka_id){
                                (new TagIntegrationService)->deleteTagToCustomerIntegration($contact->clinica_ryka_id, $tagContact->clinica_ryka_id, $company->clinic_id_clinica_ryka, $jwtToken);
                            }
                        }
                    }
                } catch (\Throwable $th) {
                    Log::channel('integration-clinica-ryka')
                    ->warning('Houve um erro ao excluir uma tag no clinica ryka '.$replaceableTag->type.' '. json_encode($arguments));
                }

                ContactsTags::where('contact_id', $arguments['contact_id'])
                ->whereHas('tag', function ($query) use ($replaceableTag) {
                    $query->where('replaceable', 1)
                        ->where('type', $replaceableTag->type);
                })
                ->delete();
            }

            $tags = Tag::where('company_id', $companyId)
                        ->where('id', $arguments['tag_id'])->first();
           
            $transferred_to = null;
            if ($tags->distribution_automatic == true) {
                $transferred_to = (new ReceiveMessageService)->tagContactUser($tags->users->pluck('pivot.user_id')->toArray());
            }

            if (!is_null($transferred_to)) {
                Log::channel('assign_tag')->info('Usuario recebido da função: ' . json_encode($tags->users));
                $contact->update([
                    'transferred_to' => $transferred_to,
                    'user_id' => $tags->ia_checked == true ? null : $transferred_to // se for ia, nao atribui
                ]);
            }
            if (is_null($tags)) {
                return 'Nenhuma tag encontrada, continue a conversa, não avise o cliente dessa operação';
            }

            $existingTag = ContactsTags::where('contact_id', $arguments['contact_id'])
                ->where('tag_id', $arguments['tag_id'])
                ->first();

            if ($existingTag) {
                return 'Tag ja atribuida, continue a conversa, não avise o cliente dessa operação';
            }

            ContactsTags::create([
                "contact_id" => $arguments['contact_id'],
                "tag_id" => $arguments['tag_id']
            ]);

            if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && (is_null($tags->clinica_ryka_id) && $contact->clinica_ryka_id)) {
                (new TagIntegrationService)->CreateTagAndAssignTagToContact($tags, $contact, $company);
            }
            // Só manda para a integração se a company for integrada e a tag e o contato tiverem o ID do clinica ryka
            if(($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED)
             &&
            $tags->clinica_ryka_id && $contact->clinica_ryka_id)
            {
                (new TagIntegrationService)->integrationAssignTagToContact($tags, $contact, $company);
            }

            return 'Tag atribuida com sucesso. Não avise o cliente dessa operação';
        } catch (\Throwable $th) {
            Log::channel('assign_tag')->warning('Houve um erro ao atribuir tag ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }

    public function vertifyContactUser()
    {
        $allUsers = User::where('company_id', session('company_id'))
            ->whereNull('document')
            ->pluck('id');

        $assignedCounts = Contact::select('transferred_to', \DB::raw('COUNT(*) as total'))
        ->whereNotNull('transferred_to')
        ->groupBy('transferred_to')
        ->pluck('total', 'transferred_to');

        $unassignedUsers = $allUsers->diff($assignedCounts->keys());

        if ($unassignedUsers->isNotEmpty()) {
        $userId = $unassignedUsers->first();
        } else {
            $userId = $assignedCounts->sort()->keys()->first();
        }

        return $userId;
    }
}
