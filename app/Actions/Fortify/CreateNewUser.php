<?php

namespace App\Actions\Fortify;

use App\Helpers\OpenAiHelper;
use App\Models\Company;
use App\Models\CompanyNiche;
use Modules\Contacts\Models\Contact;
use App\Models\FollowUpMessage;
use App\Models\FollowUpRule;
use App\Models\KanbanBoard;
use App\Models\KanbanColumn;
use App\Models\Plans;
use App\Models\Tag;
use App\Models\UploadMedia;
use App\Models\User;
use App\Services\Evolution\SendMessageService;
use App\Services\OpenAI\ThreadService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Modules\Wpbox\Models\Message;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        //Validates form request
        Validator::make($input, [
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users'],
            'phone' => ['required'],
            'niche_id' => ['required'],
            'password' => $this->passwordRules(),
            'terms' =>  ['accepted', 'required'],
        ], [
            'niche_id.required' => 'O nicho da empresa é obrigatório',
            'password.required' => 'A senha é obrigatória',
            'phone.required' => 'O telefone é obrigatório',
            'terms.accepted' => 'Você precisa aceitar os termos e políticas de privacidade',
            'email.required' => 'O email é obrigatório',
            'email.email' => 'O email deve ser válido',
            'email.unique' => 'O email já está sendo usado',
            'email.max' => 'O email não pode ter mais que 255 caracteres',
            'name.required' => 'O nome é obrigatório',
            'name.max' => 'O nome não pode ter mais que 255 caracteres',
            'password.min' => 'A senha deve ter pelo menos 8 caracteres',
            'password.max' => 'A senha não pode ter mais que 128 caracteres',
            'password.same' => 'A senha e a confirmação devem ser iguais',
        ])->validate();

        try {
            DB::beginTransaction();

            //Creates the user
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'phone' => $input['phone'],
                'type_of_person' => 1,
                'password' => Hash::make($input['password']),
            ]);

            //Assigns the owner role
            $user->assignRole('owner');

            //Gets the niche to get the prompt
            $niche = CompanyNiche::find($input['niche_id']);

            if (is_null($niche)) {
                return abort(500);
            }

            $referralCompany = null;
            if (!empty($input['referral_code'])) {
                $referralCompany = Company::where('referral', $input['referral_code'])->first();
            }

            //Creates the company and vinculates it to the newly created user
            $company = $user->company()->create([
                'name' => $input['name'],
                'subdomain' => strtolower(preg_replace('/[^A-Za-z0-9]/', '', $input['name'])),
                'user_id' => $user->id,
                'niche_id' => $niche->id,
                'ai_prompt' => $niche->prompt,
                'ai_prompt_instagram' => $niche->prompt,
                'ai_prompt_follow_up' => $niche->prompt_follow_up,
                'plan_id' => $referralCompany ? Plans::where('name', 'Basic Mensal' )->first()->id : Plans::all()->first()->id,
                'niche_id' => $niche->id,
                'type_google' => 1,
                'referral_id' => $referralCompany ? $referralCompany->id : null,
                'referral' => generateReferralCode($user->id),
            ]);

            // Disparar mensagem ao suporte que a empresta foi criada. 
            $text = "Ola, a empresa {$company->name} acabou de ser criada em nosso sistema. entre em contato {$company->user->phone}!";
            $contact = Contact::where('phone', '5543988698606@s.whatsapp.net')->where('company_id', 221)->first();
            $userSupport = User::where('phone', '43988698606')->first();
            
            if ($contact) {
                $message = Message::create([
                    "contact_id" => $contact->id,
                    "company_id" => $contact->company_id,
                    "value" => $text,
                    "footer_text" => '',
                    "buttons" => "[]",
                    "is_message_by_contact" => false,
                    "is_campign_messages" => false,
                    "status" => 1,
                    "message_type" => 2,
                    "fb_message_id" => null,
                    "step" => 2,
                ]);

                // (new ThreadService)->addContactMsgToThread($contact, $message->value, 'assistant');

                if ($userSupport) {
                    (new SendMessageService)->sendMessageToWhatsAppCompany($text, $userSupport, 'trial');
                }
            }

            if ($niche->where('name', 'like', '%'.'estética'.'%')->first()) {
                $kanban = KanbanBoard::create([
                    'company_id' => $company->id,
                    'name' => 'Kanban',
                ]);

                $kanbanColumns = [
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'Mensagens',    
                        'color' => '#4fa845',
                        'instructions' => 'mover o lead para esta etapa quando ele enviar entre uma e quatro mensagens.',
                        'order' => 1,
                        'is_conversion' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'Conversas',    
                        'color' => '#f8f9fa',
                        'instructions' => 'mover o lead para esta etapa quando ele enviar entre cinco a cinco mil mensagens.',
                        'order' => 2,
                        'is_conversion' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'Agendamentos',    
                        'color' => '#4fa845',
                        'instructions' => 'mover o lead para esta etapa somente após o lead informar uma data confirmada de agendamento.',
                        'order' => 3,
                        'is_conversion' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'Confirmações',  
                        'instructions' => 'Mova o lead para essa coluna quando o mesmo confirmar uma consulta.',  
                        'color' => '#f8f9fa',
                        'order' => 4,
                        'is_conversion' => true,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'Consultas',   
                        'instructions' => 'Mova o lead para essa coluna quando o mesmo estiver em consulta.', 
                        'color' => '#4fa845',
                        'order' => 5,
                        'is_conversion' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'Vendas',    
                        'color' => '#4fa845',
                        'instructions' => 'Mova o lead para essa coluna quando o mesmo efetuar uma venda.',
                        'order' => 6,
                        'is_conversion' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ],
                    [
                        'kanban_board_id' => $kanban->id,
                        'description' => 'No-show',    
                        'color' => '#dd4145',
                        'instructions' => 'Mova o lead para essa coluna quando o mesmo cancelar uma consulta.',
                        'order' => 7,
                        'is_conversion' => false,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]
                ];

                KanbanColumn::insert(
                    $kanbanColumns
                );

            }

             $tags = [
                // O - Observação Emocional
                [
                    'name' => 'SEGURANÇA',
                    'type' => 1,
                    'color' => 'success',
                    'context' => 'Lead demonstra confiança e segurança nas palavras',
                    'ia_atribute' => 1,
                    'replaceable' => true,
                    'created_by' => 1,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'DÚVIDA',
                    'type' => 1,
                    'color' => 'warning',
                    'context' => 'Lead expressa incertezas e questionamentos',
                    'ia_atribute' => 1,
                    'replaceable' => true,
                    'created_by' => 1,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'URGÊNCIA',
                    'type' => 1,
                    'color' => 'danger',
                    'context' => 'Lead demonstra pressa e necessidade imediata',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                // S - Sinais de Ação
                [
                    'name' => 'AGENDOU',
                    'type' => 2,
                    'color' => 'primary',
                    'context' => 'Lead já agendou uma consulta',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'RESPONDEU',
                    'type' => 2,
                    'color' => 'success',
                    'context' => 'Lead respondeu ativamente às mensagens',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => false,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'IGNOROU',
                    'type' => 2,
                    'color' => 'danger',
                    'context' => 'Lead não respondeu ou ignorou contatos',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                // A - Aceleração
                [
                    'name' => 'RÁPIDO',
                    'type' => 3,
                    'color' => 'success',
                    'context' => 'Atribuia essa tag quando o cliente responde rapido, de 0 a 30 minutos',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'MÉDIO',
                    'type' => 3,
                    'color' => 'warning',
                    'context' => 'Atribuia essa tag quando o cliente responde, de 30 minutos a 4 horas',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'LENTO',
                    'type' => 3,
                    'color' => 'danger',
                    'context' => 'Atribuia essa tag quando o cliente responde, de 4 horas acima',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                // i - indice de fit
                [
                    'name' => 'PERFIL-IDEAL',
                    'type' => 4,
                    'color' => 'success',
                    'context' => 'Lead se encaixa perfeitamente no cliente ideal',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'BOM-FIT',
                    'type' => 4,
                    'color' => 'primary',
                    'context' => 'Lead tem bom encaixe com o perfil desejado',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'FIT-BAIXO',
                    'type' => 4,
                    'color' => 'warning',
                    'context' => 'Lead tem baixo encaixe com o perfil ideal',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                // c - classificação
                [
                    'name' => 'SCORE-ALTO',
                    'type' => 5,
                    'color' => 'success',
                    'context' => 'Atribuia essa tag quando a probabilidade de conversão for entre 80 a 100 pontos',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'SCORE-MÉDIO',
                    'type' => 5,
                    'color' => 'warning',
                    'context' => 'Atribuia essa tag quando a probabilidade de conversão for entre 50 a 79 pontos',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
                [
                    'name' => 'SCORE-BAIXO',
                    'type' => 5,
                    'color' => 'danger',
                    'context' => 'Atribuia essa tag quando a probabilidade de conversão for entre 0 a 49 pontos',
                    'ia_atribute' => 1,
                    'created_by' => 1,
                    'replaceable' => true,
                    'company_id' => $company->id
                ],
            ];

            foreach ($tags as $tag) {
                Tag::create($tag);
            }

            $uploadMedia =  new UploadMedia([
                'company_id' => $company->id,
                'description' => 'Tá tudo certo por aí? Me dá um sinal, sempre me preocupo quando alguém some.',
                'type' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $uploadMedia->save();

            $followUpRule = new FollowUpRule([
                'company_id' => $company->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $followUpRule->save();

            $followUpMessage = new FollowUpMessage([
                'company_id' => $company->id,
                'media_id' => $uploadMedia->id,
                'follow_up_rule_id' => $followUpRule->id,
                'time' => 21600,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $followUpMessage->save();

            $user->subscription()->create([
                'name' => 'Assinatura',
                'subscription_plan_id' => 1,
                'plan_frequency' => 1,
                'start_at' => now(),
                'status' => 0,
            ]);

            DB::commit();
            return $user;
        } catch (\Throwable $th) {
            DB::rollBack();
            throw new \Exception('Houve um erro ao realizar o cadastro');
        }
    }
}
