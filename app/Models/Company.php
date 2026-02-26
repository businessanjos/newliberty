<?php

namespace App\Models;

use App\Traits\HasConfig;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Modules\Wpbox\Models\Reply;
use Tymon\JWTAuth\Contracts\JWTSubject;

class Company extends MyModel implements JWTSubject
{
    use HasConfig;
    use HasFactory;
    use SoftDeletes;

    protected $modelName = "App\Models\Company";

    protected $guarded = [];

    protected $imagePath = '/uploads/companies/';

    protected $casts = ['ai_config' => 'json'];

    /**
     * Get the user that owns the company.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

    public function currentPlan(): BelongsTo
    {
        return $this->belongsTo(Plans::class, 'plan_id', 'id');
    }

    public function followUpRule(): HasOne
    {
        return $this->hasOne(FollowUpRule::class);
    }

    public function getAliasAttribute()
    {
        return $this->subdomain;
    }

    public function getPlanAttribute()
    {
        $planInfo = [
            'plan' => null,
            'canMakeNewOrder' => false,
            'canAddNewItems' => false,
            'itemsMessage' => '',
            'itemsAlertType' => 'success',
            'ordersMessage' => '',
            'ordersAlertType' => 'success',
        ];

        //Find the plan
        $currentPlan = Plans::withTrashed()->find($this->user->mplanid());
        if ($currentPlan == null) {
            //Make artificial plan - usefull when migrating the system  - or wrong free plan id
            $currentPlan = new Plans();
            $currentPlan->name = __('No plan found');
            $currentPlan->price = 0;
            $currentPlan->limit_items = 0;
            $currentPlan->enable_ordering = 1;
            $currentPlan->limit_orders = 0;
            $currentPlan->period = 1;
        }
        $planInfo['plan'] = $currentPlan->toArray();

        //Pure SaaS
        $planInfo['ordersMessage'] = $currentPlan->name . ' - ' . rtrim(money($currentPlan['price'], config('settings.cashier_currency'), config('settings.do_convertion', true))->format(), '.00') . '/' . ($currentPlan['period'] == 1 ? __('m') : __('y'));
        $planInfo['itemsMessage'] = $currentPlan->features;

        $plugins = $currentPlan->getConfig('plugins', null);

        if ($plugins) {
            $planInfo['allowedPluginsPerPlan'] = json_decode($plugins, false);
        } else {
            $planInfo['allowedPluginsPerPlan'] = null;
        }

        return $planInfo;
    }

    public function getLinkAttribute()
    {
        if (config('settings.wildcard_domain_ready')) {
            //As subdomain
            return str_replace('://', '://' . $this->subdomain . '.', config('app.url', ''));
        } else {
            //As link
            return route('vendor', $this->subdomain);
        }
    }

    public function getLogomAttribute()
    {
        return $this->getImage($this->logo, config('global.company_details_image'));
    }

    public function getLogowideAttribute()
    {
        return $this->getImage($this->getConfig('resto_wide_logo', null), '/default/company_wide.png', '_original.png');
    }

    public function getLogowidedarkAttribute()
    {
        return $this->getImage($this->getConfig('resto_wide_logo_dark', null), '/default/company_wide_dark.png', '_original.png');
    }

    public function getIconAttribute()
    {
        return $this->getImage($this->logo, str_replace('_large.jpg', '_thumbnail.jpg', config('global.company_details_image')), '_thumbnail.jpg');
    }

    public function getCovermAttribute()
    {
        return $this->getImage($this->cover, config('global.company_details_cover_image'), '_cover.jpg');
    }

    public function staff(): HasMany
    {
        return $this->hasMany(\App\Models\User::class, 'company_id', 'id')->role('staff');
    }

    public function users(): HasMany
    {
        return $this->hasMany(\App\Models\User::class, 'company_id', 'id');
    }

    public function establishments(): HasMany
    {
        return $this->hasMany(Establishment::class);
    }

    public function kanbanBoards(): HasMany
    {
        return $this->hasMany(KanbanBoard::class);
    }

    public function niche(): BelongsTo
    {
        return $this->belongsTo(CompanyNiche::class, 'niche_id', 'id');
    }

    public function getAssistant()
    {
        return Reply::where('company_id', $this->id)->first();
    }

    public function getStringDay($index)
    {
        return [
            'Domingo',
            'Segunda-feira',
            'Terça-feira',
            'Quarta-feira',
            'Quinta-feira',
            'Sexta-feira',
            'Sábado'
        ][$index];
    }

    public function getStringPeriod($index)
    {
        return [
            '',
            'Manhã',
            'Tarde',
            'Noite'
        ][$index];
    }

    public function getHorarios($establishment)
    {
        $agenda = $establishment->agenda;
        if (is_null($agenda)) {
            return "Sem agenda cadastrada, não sugira nenhum horário!";
        }

        $listDays = [];
        foreach ($agenda->establishmentAgendaDays as $day) {
            $listDays[$this->getStringDay($day->index)] = ['start' => $day->start, 'end' => $day->end];
        }

        return $listDays;
    }

    public function establishmentString($establishment)
    {
        $establishmentString = [
            'ID'          => $establishment->id,
            'Nome'        => $establishment->name,
            'País'        => $establishment->country,
            'Estado'      => $establishment->state,
            'Cidade'      => $establishment->city,
            'Bairro'      => $establishment->neighborhood,
            'Rua'         => $establishment->street,
            'Número'      => $establishment->number,
            'Complemento' => $establishment->complement,
            'Chave pix (pagamento)' => $establishment->pix_key,
            'Atende presencialmente ' => $establishment->presence ? "Sim" : "Não",
            'Atende remotamente ' => $establishment->remote ? "Sim" : "Não",
            'Horário de funcionamento' => $this->getHorarios($establishment)
        ];

        $agenda = $establishment->agenda;
        if (is_null($agenda)) {
            return $establishmentString;
        }

        $establishmentString['Tempo médio de atendimento (minutos)'] = $agenda->scheduling_duration;
        $establishmentString['Antecedência miníma para cancelar uma consulta (minutos)'] = $agenda->cancelling_antecedence;

        return $establishmentString;
    }

    public function tagsString($tag)
    {
        $establishmentString = [
            'ID'          => $tag->id,
            'Nome'        => $tag->name,
            'Palavra chave' => $tag->keyword,
            'Contexto'      => $tag->context,

        ];

        return $establishmentString;
    }

    public function kanbanColumnString($kanbanColumn)
    {
        $kanbanColumnString = [
            'ID'          => $kanbanColumn->id,
            'Descrição'        => $kanbanColumn->description,
            'instructions' => $kanbanColumn->instructions,
        ];

        return $kanbanColumnString;
    }

    public function objectionsString($objection)
    {
        $objectionsString = [
            'ID'          => $objection->id,
            'Objeção'        => $objection->objection,
            'Resposta' => $objection->response,
        ];

        return $objectionsString;
    }

    public function questionsString($question)
    {
        $questionsString = [
            'ID'          => $question->id,
            'Duvida'        => $question->question,
            'Resposta' => $question->response,
        ];

        return $questionsString;
    }

    public function getTagTypeString($type)
    {
        return [
            0 => "MATRIX_ORIGIN",
            1 => "EMOTIONAL_OBSERVATION",
            2 => "ACTION_SIGNAL",
            3 => "ACELERATION",
            4 => "FIT_INDEX",
            5 => "Tags de Taxa de conversão atual do cliente (se ele está muito ou pouco interessado)",
            6 => "QUALIFICATION",
        ][$type];
    }

    public function getPromptAttribute()
    {
        $prompt = $this->ai_prompt;
        $configs = (object) $this->ai_config;
        $establishments = $this->establishments;
        $tags = Tag::where('company_id', $this->id)
            ->where('ia_atribute',1)
            ->get();
        $questions = Question::where('company_id', $this->id)->get();
        $objections = Objection::where('company_id', $this->id)->get();

        $kanbanBoards = $this->kanbanBoards;
        // Lista de kanban Columns
        $listKanbanColumns = [];
        foreach ($kanbanBoards->flatMap->columns as $kanbanColumn) {
            $listKanbanColumns[] = $this->kanbanColumnString($kanbanColumn);
        }
        $listKanbanColumns = json_encode($listKanbanColumns);

        // Lista de establecimentos
        $listEstablishments = [];
        foreach ($establishments as $establishment) {
            $listEstablishments[] = $this->establishmentString($establishment);
        }

        $listEstablishments = json_encode($listEstablishments);

        // Lista de tags
        $listTags = [];
        foreach ($tags as $tag) {
            $listTags[$this->getTagTypeString($tag->type)][] = $this->tagsString($tag);
        }
        $listTags = json_encode($listTags);

        // Lista de duvidas
        $listQuestions = [];
        foreach ($questions as $question) {
            $listQuestions[] = $this->questionsString($question);
        }
        $listQuestions = json_encode($listQuestions);

        // Lista de objecoes
        $listObjections = [];
        foreach ($objections as $objection) {
            $listObjections[] = $this->objectionsString($objection);
        }
        $listObjections = json_encode($listObjections);

        $variaveis = [
            '__EMPRESA__' => $this->name,
            '__NOMEAI__' => $configs->name ?? "",
            '__METODOS__' => $configs->methods ?? "",
            '__ESTABELECIMENTOS__' => $listEstablishments ?? "",
            '__TAGS__' => $listTags ?? "",
            '__DUVIDAS__' => $listQuestions ?? "",
            '__OBJECAO__' => $listObjections ?? "",
            '__SOBRE__' => $configs->description . "\n\n ## Perfil de lead \n" . isset($configs->lead_profile) ? $configs->lead_profile : "". "\n" ?? "",
            '__PRECOCONSULTA__' => $configs->price ?? "",
            '__PRECOTRATAMENTO__' => $configs->treatment_price ?? "",
            '__DOUTOR__' => $configs->doctor ?? "",
            '__HORARIO__' => $configs->business_hours ?? "",
            '__KANBAN__' => $listKanbanColumns ?? "",
        ];


        return str_replace(array_keys($variaveis), array_values($variaveis), $prompt);
    }

    public function getInstaPromptAttribute()
    {
        $prompt = $this->ai_prompt_instagram;
        $configs = (object) $this->ai_config;
        $establishments = $this->establishments;
        $tags = Tag::where('company_id', $this->id)
            ->where('ia_atribute',1)
            ->get();
        $questions = Question::where('company_id', $this->id)->get();
        $objections = Objection::where('company_id', $this->id)->get();

        $kanbanBoards = $this->kanbanBoards;
        // Lista de kanban Columns
        $listKanbanColumns = [];
        foreach ($kanbanBoards->flatMap->columns as $kanbanColumn) {
            $listKanbanColumns[] = $this->kanbanColumnString($kanbanColumn);
        }
        $listKanbanColumns = json_encode($listKanbanColumns);

        // Lista de establecimentos
        $listEstablishments = [];
        foreach ($establishments as $establishment) {
            $listEstablishments[] = $this->establishmentString($establishment);
        }

        $listEstablishments = json_encode($listEstablishments);

        // Lista de tags
        $listTags = [];
        foreach ($tags as $tag) {
            $listTags[$this->getTagTypeString($tag->type)][] = $this->tagsString($tag);
        }
        $listTags = json_encode($listTags);

        // Lista de duvidas
        $listQuestions = [];
        foreach ($questions as $question) {
            $listQuestions[] = $this->questionsString($question);
        }
        $listQuestions = json_encode($listQuestions);

        // Lista de objecoes
        $listObjections = [];
        foreach ($objections as $objection) {
            $listObjections[] = $this->objectionsString($objection);
        }
        $listObjections = json_encode($listObjections);

        $variaveis = [
            '__EMPRESA__' => $this->name,
            '__NOMEAI__' => $configs->name ?? "",
            '__METODOS__' => $configs->methods ?? "",
            '__ESTABELECIMENTOS__' => $listEstablishments ?? "",
            '__TAGS__' => $listTags ?? "",
            '__DUVIDAS__' => $listQuestions ?? "",
            '__OBJECAO__' => $listObjections ?? "",
            '__SOBRE__' => $configs->description . "\n\n ## Perfil de lead \n" . isset($configs->lead_profile) ? $configs->lead_profile : "". "\n" ?? "",
            '__PRECOCONSULTA__' => $configs->price ?? "",
            '__PRECOTRATAMENTO__' => $configs->treatment_price ?? "",
            '__DOUTOR__' => $configs->doctor ?? "",
            '__HORARIO__' => $configs->business_hours ?? "",
            '__KANBAN__' => $listKanbanColumns ?? "",
        ];


        return str_replace(array_keys($variaveis), array_values($variaveis), $prompt);
    }

    public function getLogoUrlAttribute()
    {
        $disk = config('settings.use_s3_as_storage', false) ? 's3' : 'public';
        return $this->logo_path ? Storage::disk($disk)->url($this->logo_path) : asset('images/default-logo.png');
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
        // return [
        //     'company' => [
        //         'id' => $this->id,
        //         'name' => $this->name
        //     ]
        // ];
    }

    public function currentReferral()
    {
        // Empresa que me indicou
        return $this->belongsTo(Company::class, 'referral_id', 'id');
    }

    public function referrals()
    {
        // Empresas que eu indiquei
        return $this->hasMany(Company::class, 'referral_id');
    }

    public function activeReferrals()
    {
        return $this->referrals()
            ->with('user.subscription')
            ->get()
            ->filter(function ($company) {
                $subscription = optional($company->user)->subscription;
                return $subscription && !$subscription->isExpired();
            });
    }

    public function getReferralCommissionPercentage()
    {
        $activeCount = $this->activeReferrals()->count();

        return match (true) {
            $activeCount < 11 => env('REFERRAL_TIER_I'),
            $activeCount > 10 && $activeCount < 20 => env('REFERRAL_TIER_II'),
            $activeCount > 20 => env('REFERRAL_TIER_III'),
        };
    }

    public function getTotalReferralCommissions($status = 'paid')
    {
        $referrals = $this->referrals()->with('user.subscription.payments')->orderBy('created_at', 'desc')->get();
        $percentage = $this->getReferralCommissionPercentage();

        $total = 0;
        foreach ($referrals as $refCompany) {
            $subscription = optional($refCompany->user)->subscription;
            if ($subscription) {
                $paidAmount = $subscription->payments->where('status', $status)->sum('amount');
                $total += $paidAmount * $percentage / 100;
            }
        }
        return $total;
    }

    public function getReferralCommissionsPerClient()
    {
        $activeReferrals = $this->referrals()->with('user.subscription')->orderBy('created_at', 'desc')->get();
        $percentage = $this->getReferralCommissionPercentage();

        $perClient = [];
        foreach ($activeReferrals as $refCompany) {
            $subscription = optional($refCompany->user)->subscription;
            $paidAmount = $subscription->payments->where('status', 'paid')->sum('amount');

            $perClient[] = [
                'cliente' => $refCompany->name,
                'email' => $refCompany->user->email ?? '',
                'comissao' => $paidAmount * $percentage / 100,
                'status' => $subscription && !$subscription->isExpired() ? 'Ativo' : 'Inativo',
                'data_entrada' => $refCompany->created_at->format('d/m/Y'),
            ];
        }
        return $perClient;
    }

    public function configs()
    {
        return $this->hasMany(Config::class, 'model_id', 'id');
    }

    public function getConfigArrayAttribute()
    {
        return $this->configs()->pluck('value', 'key')->toArray();
    }

}
