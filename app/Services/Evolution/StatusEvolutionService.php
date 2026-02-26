<?php

namespace App\Services\Evolution;

use App\Models\User;
use App\Models\Config;
use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class StatusEvolutionService
{

    private function getAndValidateRequestToken($requestToken)
    {
        //Valida se o token não é nulo
        if (is_null($requestToken)) {
            Log::channel('evolution-messages')->warning('Webhook sem token');
            throw new \Exception('É necessário informar um token');
        }

        //Loga o token da mensagem recebida pra saber de qual webhook veio
        Log::channel('evolution-messages')->info('Webhook recebido token -> ' . $requestToken);

        //Busca o registro do token na tabela de tokens
        $token = PersonalAccessToken::findToken($requestToken);

        //Se caso não encontrar o token dispara um erro para ser pego no controller
        if (!$token) {
            Log::channel('evolution-messages')->warning('Webhook inválido token -> ' . $requestToken);
            throw new \Exception('Token inválido');
        }

        return $token;
    }

    public function getCompany()
    {
        if (! auth()->user()->hasRole('owner') && ! auth()->user()->hasRole('staff')) {
            return null;
        }

        //If the owner hasn't set auth()->user()->company_id set it now
        if (auth()->user()->hasRole('owner')) {
            if (auth()->user()->company_id == null) {
                auth()->user()->company_id = Company::where('user_id', auth()->user()->id)->first()->id;
                auth()->user()->update();
            }
            //Get company for currerntly logged in user
            $company = Company::where('user_id', auth()->user()->id)->first();
            if ($company == null) {
                //There is error, company is not found, or removed
                auth()->logout();
                abort(403);
            }

            return Company::where('user_id', auth()->user()->id)->first();
        } else {
            //Staff
            return Company::findOrFail(auth()->user()->company_id);
        }
    }

    private function getCompanyToken(PersonalAccessToken $token, $apikey)
    {
        //Busca o usuário responsável do token
        try {
            $user = User::findOrFail($token->tokenable_id);
            Auth::login($user);
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning('Não foi possível encontrar o usuário responsável pelo token -> ' . $token);
            throw new \Exception('Não foi possível encontrar o usuário responsável pelo token');
        }

        //Valida se o usuário responsável é admin
        if ($user->hasRole('admin')) {

            //Procura a companhia baseado na chave de api do evolution
            $company_id = Config::where('value', $apikey)->first()->model_id;

            //Busca a companhia do admin
            try {
                $company = Company::findOrFail($company_id);
            } catch (\Throwable $th) {
                Log::channel('evolution-messages')->warning('Não foi possível encontrar a companhia pelo token -> ' . $token);
                throw new \Exception('Não foi possível encontrar a sua companhia');
            }
        } else {
            //Busca a companhia do usuário que não é admin ("$this->getCompany()" é referente a um método do controller)
            $company = $this->getCompany();
        }

        return $company;
    }

    public function statusUpdate($data, $token)
    {
        try {
            $data = $data->all();
            $state = $data['data']['state'];

            //Busca e valida o token recebido na request
            $token = $this->getAndValidateRequestToken($token);
            $apikey = $data['apikey'];

            //Busca a companhia pelo token
            $company = $this->getCompanyToken($token, $apikey);

            $config = Config::where('model_id', $company->id)
                ->where('key', 'evolution_whatsapp_settings_done')
                ->first();

            $config->value = $state == 'open' ? 'yes' : 'no';

            if ($state == 'close') {
                $companyAdmin = Company::find(env('COMPANY_ADMIN'));
                $text = 'Whatsapp desconectado - ' . $company->name . ' às ' . now()->format('d/m/Y H:i');
                (new SendMessageService)->sendMessageToWhatsAppCompany($text, $companyAdmin);
            }

            $config->save();
            Log::channel('evolution-status')->info('Sucesso ao atualizar status da company ' . $company->id . ' -> ' . $state);
        } catch (\Throwable $th) {
            Log::channel('evolution-status')->warning('Erro ao atualizar status do token ' . $token . ' -> ' . $th->getMessage());
        }
    }
}
