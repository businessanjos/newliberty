<?php

namespace App\Services\FollowUp;

use Carbon\Carbon;
use App\Models\FollowUp;
use App\Models\FollowUpRule;
use App\Enums\TemplateChannelsEnum;
use App\Jobs\FollowJourney\SendTemplateMessage;
use App\Models\FollowUpMessage;
use App\Models\ContactsTags;
use App\Models\Tag;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;

class FollowJourneyService
{

    private function getContactsToFollowUp()
    {
        return Contact::selectRaw('contacts.*')
            ->join('companies', 'companies.id', 'contacts.company_id')
            ->where('resolved_chat', 0)
            ->where('active_followup', 1)
            ->where('companies.status_ia', true)
            ->where('companies.followup_active', 1)
            ->whereNull('contacts.user_id')
            ->whereHas('messages')
            ->whereHas('KanbanTasks')
            ->whereHas('company.currentPlan', function ($query) {
                $query->where('has_follow_up', true);
            })
            ->whereHas('company.followUpRule.followUpDays', function ($query) {
                $query->where('index', $this->getWeekday(date('Y-m-d')))
                    ->where('start', '<=', date('H:i'))
                    ->where('end', '>=', date('H:i'));
            });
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
        Log::channel('follow-up-journey')->warning('INICIO FOLLOW UP - JOURNEY');

        // Pegamos todos os contatos que devem receber um follow up e os dividimos em chunks de 100 em 100
        // para evitar que o servidor caia devido ao grande volume de contatos.
        // A cada chunk de 100 contatos, vamos executar a query abaixo
        $this->getContactsToFollowUp()->chunk(100, function ($contacts) {

            if (empty($contacts)) {
                Log::channel('follow-up-journey')->warning('FINAL FOLLOW UP JOURNEY -> NÃO HAVIAM CONTATOS A RECEBER UM FOLLOW UP');
                return;
            }
            foreach ($contacts as $contact) {
                try {

                    if ($contact->messages()->count() == 0 || $contact->KanbanTasks()->count() == 0) {
                        continue;
                    }

                    $followUpRule = FollowUpRule::where('company_id', $contact->company_id)->first();
                    if (!$followUpRule) {
                        continue;
                    }

                    $activeFollowUp = $this->getFollowUp($contact);
                    // $sentMedias = $activeFollowUp->messages->where('media_id', '!=', null)->pluck('media_id')->toArray();
                    $sentEvo = $activeFollowUp->messages->where('templates_evo_id', '!=', null)->pluck('templates_evo_id')->toArray();
                    $sentMeta = $activeFollowUp->messages->where('templates_meta_id', '!=', null)->pluck('templates_meta_id')->toArray();
                    $diff = Carbon::now()->diffInMinutes($contact->messages()->max('created_at'));
                    $contactTagIds = $contact->tags->pluck('id')->toArray();

                    // Consulta base reutilizável com todos os filtros
                    $ruleMedia = FollowUpMessage::whereHas('journey', function ($query) {
                        $query->where('status', 1);
                    })
                    ->whereNotNull('journey_id')
                    ->where('status', 1)
                    ->where('follow_up_rule_id', $followUpRule->id)
                    ->when($contact->is_oficial, function($q) use($sentMeta) {
                        $q->where(function($subQ) use($sentMeta) {
                            $subQ->whereNull('templates_meta_id')
                                ->orWhereNotIn('templates_meta_id', $sentMeta);
                        });
                    })
                    ->when(!$contact->is_oficial, function($q) use($sentEvo) {
                        $q->where(function($subQ) use($sentEvo) {
                            $subQ->whereNull('templates_evo_id')
                                ->orWhereNotIn('templates_evo_id', $sentEvo);
                        });
                    })
                    ->where('time', '<', $diff)
                    ->where(function ($query) use ($contactTagIds, $contact) {
                        // filtro por tags
                        $query->where(function ($q) use ($contactTagIds) {
                            $q->whereDoesntHave('followUpByTags')
                            ->orWhereHas('followUpByTags', function ($tagQuery) use ($contactTagIds) {
                                $tagQuery->whereIn('tag_id', $contactTagIds);
                            });
                        });

                        // filtro por KanbanStatus
                        $query->where(function ($q) use ($contact) {
                            $q->whereDoesntHave('followUpByKanbanStatus')
                            ->orWhereHas('followUpByKanbanStatus', function ($kanbanQuery) use ($contact) {
                                $kanbanQuery->where('kanban_list_id', $contact->KanbanTasks->first()->list_id);
                            });
                        });

                        // Filtro por KanbanColumn (Kanban Dinamico)
                        $kanbanColumnContact = $contact->KanbanColumnContacts->first();
                        $kanbanColumnId = $kanbanColumnContact?->kanban_column_id;
                        Log::channel('follow-up-journey')->info('Kanban Column ID: ' . $kanbanColumnId);
                        $query->where(function ($q) use ($kanbanColumnId) {

                            $q->whereDoesntHave('followUpByKanbanColumnStatus');

                            if ($kanbanColumnId) { 
                                $q->orWhereHas('followUpByKanbanColumnStatus', function ($kanbanQuery) use ($kanbanColumnId) {
                                    $kanbanQuery->where('kanban_column_id', $kanbanColumnId);
                                });
                            }

                        });

                    })
                    ->when($contact->is_oficial, function($q) {
                        $q->whereNotNull('templates_meta_id');
                    })
                    ->when(!$contact->is_oficial, function($q) {
                        $q->whereNotNull('templates_evo_id');
                    })
                    ->orderBy('time')
                    ->first();

                    if(is_null($ruleMedia)){
                        continue;
                    }

                    // Passo 2: Pegar o tempo da primeira mídia. Este será o nosso "lote" de tempo.
                    $timeOfNextBatch = $ruleMedia->time;

                    // Passo 3: Agora buscar TODAS as mídias que pertencem a este lote de tempo usando GET()
                    $ruleMediasToSend = FollowUpMessage::whereHas('journey', function ($query) {
                        $query->where('status', 1);
                    })
                    ->whereNotNull('journey_id')
                    ->where('status', 1)
                    ->where('follow_up_rule_id', $followUpRule->id)
                    ->when($contact->is_oficial, function($q) use($sentMeta) {
                        $q->where(function($subQ) use($sentMeta) {
                            $subQ->whereNull('templates_meta_id')
                                ->orWhereNotIn('templates_meta_id', $sentMeta);
                        });
                    })
                    ->when(!$contact->is_oficial, function($q) use($sentEvo) {
                        $q->where(function($subQ) use($sentEvo) {
                            $subQ->whereNull('templates_evo_id')
                                ->orWhereNotIn('templates_evo_id', $sentEvo);
                        });
                    })
                    ->where('time', '<', $diff)
                    ->where(function ($query) use ($contactTagIds, $contact) {
                        // filtro por tags
                        $query->where(function ($q) use ($contactTagIds) {
                            $q->whereDoesntHave('followUpByTags')
                            ->orWhereHas('followUpByTags', function ($tagQuery) use ($contactTagIds) {
                                $tagQuery->whereIn('tag_id', $contactTagIds);
                            });
                        });

                        // filtro por KanbanStatus
                        $query->where(function ($q) use ($contact) {
                            $q->whereDoesntHave('followUpByKanbanStatus')
                            ->orWhereHas('followUpByKanbanStatus', function ($kanbanQuery) use ($contact) {
                                $kanbanQuery->where('kanban_list_id', $contact->KanbanTasks->first()->list_id);
                            });
                        });
                    })
                    ->when($contact->is_oficial, function($q) {
                        $q->whereNotNull('templates_meta_id');
                    })
                    ->when(!$contact->is_oficial, function($q) {
                        $q->whereNotNull('templates_evo_id');
                    })
                    ->where('time', $timeOfNextBatch)
                    ->get();

                    // Passo 4: Fazer o FOREACH e enviar cada mensagem do lote
                    foreach ($ruleMediasToSend as $ruleMedia) {
                        if(!is_null($ruleMedia->templates_evo_id) && !$contact->is_oficial){
                            SendTemplateMessage::dispatch(
                                $contact->id,
                                $ruleMedia->templates_evo_id,
                                $activeFollowUp->id,
                                TemplateChannelsEnum::WHATSAPP_EVOLUTION->value
                            );
                            continue;
                        }

                        if(!is_null($ruleMedia->templates_meta_id) && $contact->is_oficial){
                            SendTemplateMessage::dispatch(
                                $contact->id,
                                $ruleMedia->templates_meta_id,
                                $activeFollowUp->id,
                                TemplateChannelsEnum::WHATSAPP_OFICIAL->value
                            );
                            continue;
                        }
                    }
                } catch (\Throwable $th) {
                    $followUpId = isset($activeFollowUp) ? $activeFollowUp->id : 'N/A';
                    Log::channel('follow-up-journey')->warning('ERRO AO ENVIAR FOLLOW UP JOURNEY -> ' . $th->getMessage() . ' Contato: ' . $contact->id . ' Follow Up: ' . $followUpId);
                }
            }
        });

        Log::channel('follow-up-journey')->warning('FINAL FOLLOW UP JOURNEY');
    }
}
