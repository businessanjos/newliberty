<?php

namespace App\Traits;

use App\Models\Plans;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

trait CheckPlanLimits
{
    public static function bootCheckPlanLimits()
    {
        static::creating(function ($model) {
            $user = Auth::user();

            // 1. Se não tiver usuário logado ou for admin, libera tudo.
            if (!$user || $user->hasRole('admin')) {
                return true;
            }

            // 2. Identifica o Plano e a Company
            $company = null;
            $plan = null;

            if ($user->hasRole('owner')) {
                $plan = Plans::find($user->mplanid());
                $company = $user->company;
            } else {
                // Se for funcionário, pega do dono
                $owner = $user->company->user;
                if($owner) {
                    $plan = Plans::find($owner->mplanid());
                    $company = $user->company;
                }
            }

            if (!$plan || !$company) {
                Session::flash('error', __('Erro: Plano ou Empresa não identificados.'));
                return false; // Cancela a criação
            }

            if (empty($model->company_id)) {
                $model->company_id = $company->id;
            }

            // 3. Define Período
            $daysToCheck = ($plan->period == 2) ? 365 : 30;
            $multiplier = ($plan->period == 2) ? 12 : 1;

            // 4. Mapeia a Tabela atual para a Coluna do Plano
            $table = $model->getTable();
            $limit = 0;
            $currentCount = 0;
            $errorMsg = '';

            // Lógica específica para cada tabela
            if ($table === 'messages') {
                $limit = intval($plan->limit_views) * $multiplier;
                $currentCount = DB::table('messages')
                    ->where('created_at', '>=', Carbon::now()->subDays($daysToCheck))
                    ->where('company_id', $company->id)
                    ->whereNotNull('fb_message_id') // Mantendo sua regra
                    ->count();
                $errorMsg = __('Você excedeu o limite de mensagens do seu plano.');
            } 
            elseif ($table === 'campaigns') {
                $limit = intval($plan->limit_items) * $multiplier;
                $currentCount = DB::table('campaigns')
                    ->where('created_at', '>=', Carbon::now()->subDays($daysToCheck))
                    ->where('company_id', $company->id)
                    ->count();
                $errorMsg = __('Você excedeu o limite de campanhas do seu plano.');
            } 
            elseif ($table === 'contacts') {
                $limit = intval($plan->limit_orders) * $multiplier;
                $currentCount = DB::table('contacts')
                    ->where('company_id', $company->id)
                    ->count();
                $errorMsg = __('Você excedeu o limite de contatos do seu plano.');
            } else {
                // Se a model não for nenhuma das 3, ignora a validação
                return true;
            }
    
            // 5. Verifica o limite
            // Se o limite for > 0 e a contagem já for igual ou maior
            if ($limit > 0 && $currentCount >= $limit) {
                // Grava mensagem na sessão para exibir no front (opcional)
                Session::flash('error', $errorMsg);
                
                // Retorna false para cancelar o INSERT no banco
                return false; 
            }

            return true;
        });
    }
}