<?php

namespace App\Services\FollowUp;

use Carbon\Carbon;
use App\Models\FollowUp;
use App\Models\FollowUpRule;
use App\Enums\MessageStatus;
use App\Models\FollowUpMessage;
use Modules\Wpbox\Models\Message;
use App\Jobs\SendEvolutionMessage;
use App\Models\ContactsTags;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;
use App\Services\OpenAI\ThreadService;
use Illuminate\Support\Facades\Storage;

class SetStatusConversationService
{

    private function getContactsToFollowUp()
    {
        return Contact::selectRaw('contacts.*')
            ->join('companies', 'companies.id', 'contacts.company_id')
            ->join('follow_up_rules', 'companies.id', 'follow_up_rules.company_id')
            ->join('follow_up_messages', 'follow_up_rules.id', 'follow_up_messages.follow_up_rule_id')
            ->where('resolved_chat', 0)
            ->where('active_followup', 1)
            ->where('companies.status_ia', true)
            ->where('companies.followup_active', 1)
            ->whereNull('contacts.user_id')
            ->whereHas('company.currentPlan', function ($query) {
                $query->where('has_follow_up', true);
            })->whereHas('company.followUpRule.followUpDays', function ($query) {
                $query->where('index', $this->getWeekday(date('Y-m-d')))
                    ->where('start', '<=', date('H:i'))
                    ->where('end', '>=', date('H:i'));
            })->groupBy('contacts.id');
    }

    private function getWeekday($date)
    {
        return date('w', strtotime($date));
    }

    private function getFollowUp(Contact $contact)
    {
        $followUp = $contact->activeFollowUp;

        if (is_null($followUp)) {
            $followUp = FollowUp::create([
                'status' => 0,
                'contact_id' => $contact->id
            ]);

            $tagId = Tag::where('name', 'IGNOROU')->where('company_id', $contact->company_id)->first();

                ContactsTags::where('contact_id', $contact->id)
                ->whereHas('tag', function ($query) use ($tagId) {
                    $query->where('replaceable', 1)
                        ->where('type', $tagId->type);
                })
                ->delete();

                ContactsTags::create([
                    "contact_id" => $contact->id,
                    "tag_id" => $tagId->id,
                    "created_at" => now(),
                    "updated_at" => now()
                ]);
        }

        return $followUp;
    }

    public function setStatusConversationWithAI()
    {
        Log::channel('follow-up')->warning('INICIO FOLLOW UP - Versão 1.0');
        
        // Pegamos todos os contatos que devem receber um follow up e os dividimos em chunks de 100 em 100
        // para evitar que o servidor caia devido ao grande volume de contatos.
        // A cada chunk de 100 contatos, vamos executar a query abaixo
        $this->getContactsToFollowUp()->chunk(100, function ($contacts) {
    
            if (empty($contacts)) {
                Log::channel('follow-up')->warning('FINAL FOLLOW UP - Versão 1.0 -> NÃO HAVIAM CONTATOS A RECEBER UM FOLLOW UP');
                return;
            }

            foreach ($contacts as $contact) {
                try {
                    if ($contact->messages()->count() == 0 || $contact->KanbanTasks()->count() == 0) {
                        continue;
                    }

                    $followUpRule = FollowUpRule::where('company_id', $contact->company_id)->first();
                    $activeFollowUp = $this->getFollowUp($contact);
                    $sentMedias = $activeFollowUp->messages->pluck('media_id')->toArray();
                    $diff = Carbon::now()->diffInMinutes($contact->messages()->max('created_at'));
                    $contactTagIds = $contact->tags->pluck('id')->toArray();
                
                    $ruleMedia = FollowUpMessage::where('follow_up_rule_id', $followUpRule->id)
                    ->whereNotIn('media_id', $sentMedias)
                    ->where('time', '<', $diff)
                    ->whereNull('journey_id')
                    ->where(function ($query) use ($contactTagIds) {
                        
                        $query->whereDoesntHave('followUpByTags') 
                            ->orWhereHas('followUpByTags', function ($tagQuery) use ($contactTagIds) {
                                $tagQuery->whereIn('tag_id', $contactTagIds);
                            });
                    })
                    ->orderBy('time')
                    ->first();

                    $countMessages = FollowUpMessage::where('follow_up_rule_id', $followUpRule->id)->count();

                    if (is_null($ruleMedia) && sizeof($sentMedias) == $countMessages) {
                        $contact->update(['resolved_chat' => 1, 'active_followup' => 0]);
                        continue;
                    }

                    if (is_null($ruleMedia)) {
                        continue;
                    }

                    $media = $ruleMedia->media;

                    if (!is_null($media->description)) {
                        $message = Message::create([
                            "contact_id" => $contact->id,
                            "company_id" => $contact->company_id,
                            "value" => $media->description,
                            "header_text" => '',
                            "footer_text" => '',
                            "buttons" => "[]",
                            "is_message_by_contact" => false,
                            "is_campign_messages" => false,
                            "status" => 0,
                            "fb_message_id" => null,
                            "step" => MessageStatus::SCHEDULED,
                            "ai_bot_has_replied" => 1,
                            "message_type" => 1,
                            "media_id" => $media->id,
                            "follow_up_id" => $activeFollowUp->id
                        ]);

                        SendEvolutionMessage::dispatch([$message->id], $contact);
                        (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');
                    }

                    if ($media->media != null || $media->media != '') {
                        $mediaUrl = Storage::disk('s3')->url($media->media);
                        $extension = strtolower(pathinfo($media->media, PATHINFO_EXTENSION));

                        $message = Message::create([
                            "contact_id" => $contact->id,
                            "company_id" => $contact->company_id,
                            "header_image" => in_array($extension, ['png', 'jpg', 'jpeg', 'gif']) ? $mediaUrl : '',
                            "header_video" => $extension == 'webm' || $extension == 'mp4' ? $mediaUrl : '',
                            "header_audio" => in_array($extension, ['mp3', 'ogg', 'wav']) ? $mediaUrl : '',
                            "header_document" => $extension == 'pdf' ? $mediaUrl : '',
                            "footer_text" => '',
                            "buttons" => "[]",
                            "is_message_by_contact" => false,
                            "is_campign_messages" => false,
                            "status" => 0,
                            "message_type" => 2,
                            "fb_message_id" => null,
                            "step" => 3,
                            "follow_up_id" => $activeFollowUp->id,
                            "media_id" => $media->id
                        ]);

                        SendEvolutionMessage::dispatch([$message->id], $contact);
                        (new ThreadService)->addContactMsgToThread($contact, "MIDIA ENVIADA PARA O USUÁRIO", 'assistant');
                    }
                } catch (\Throwable $th) {
                    Log::channel('follow-up')->warning('ERRO AO ENVIAR FOLLOW UP - Versão 1.0 -> ' . $th->getMessage() . ' Contato: ' . $contact->id . ' FollowUp: ' . $activeFollowUp->id);
                }

            }
        });

        Log::channel('follow-up')->warning('FINAL FOLLOW UP - Versão 1.0');
    }
}
