<?php

namespace App\Services\OpenAI;

use App\Models\User;
use App\Models\Config;
use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;
use App\Services\Evolution\ReceiveAudioMessageService;

class ProcessAudioService
{
    private function getAndValidateRequestToken($requestToken)
    {
        //Valida se o token não é nulo
        if (is_null($requestToken)) {
            Log::channel('evolution-messages')->warning('Webhook sem token');
            throw new \Exception('É necessário informar um token');
        }

        //Loga o token da mensagem recebida pra saber de qual webhook veio
        Log::channel('evolution-messages')->info('Webhook recebido token -> '.$requestToken);

        //Busca o registro do token na tabela de tokens
        $token = PersonalAccessToken::findToken($requestToken);

        //Se caso não encontrar o token dispara um erro para ser pego no controller
        if (!$token) {
            Log::channel('evolution-messages')->warning('Webhook inválido token -> '.$requestToken);
            throw new \Exception('Token inválido');
        }

        return $token;
    }

    private function getCompanyToken(PersonalAccessToken $token, $apikey)
    {
        //Busca o usuário responsável do token

        try {
            $user = User::findOrFail($token->tokenable_id);
            Auth::login($user);
        } catch (\Throwable $th) {
            Log::channel('evolution-messages')->warning('Não foi possível encontrar o usuário responsável pelo token -> '.$token);
            throw new \Exception('Não foi possível encontrar o usuário responsável pelo token');
        }

        //Valida se o usuário responsável é admin
        if($user->hasRole('admin')){

            //Procura a companhia baseado na chave de api do evolution
            $company_id = Config::where('value', $apikey)->first()->model_id;

            //Busca a companhia do admin
            try {
                $company = Company::findOrFail($company_id);
            } catch (\Throwable $th) {
                Log::channel('evolution-messages')->warning('Não foi possível encontrar a companhia pelo token -> '.$token);
                throw new \Exception('Não foi possível encontrar a sua companhia');
            }

        }else{
            //Busca a companhia do usuário que não é admin ("$this->getCompany()" é referente a um método do controller)
            $company = $this->getCompany();
        }

        return $company;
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

    private function isBlacklisted($phone, $company)
    {
        $blacklist = $company->getConfig('black_listed_phone_numbers',"");
        if(strlen($blacklist)>5){
            $blacklist=explode(",",$blacklist);

            if(in_array($phone,$blacklist)){
                Log::channel('evolution-messages')->warning('Número na blacklist -> '.$phone);
                throw new \Exception('Número na blacklist');
            }
        }
    }

    private function getMessageInfos($data)
    {
        $value = $data->data;
        return [
            "phone" => $value['key']['remoteJid'],
            "type" => $value['messageType'],
            "name" => $value['pushName'],
            "status" => $value['key']['fromMe'],
            "messageID" => $value['key']['id']
        ];
    }

    private function getAudioBase64($data)
    {
        $data= $data->data;
        if(!isset($data["message"]["base64"]) || is_null($data["message"]["base64"]) || trim($data["message"]["base64"]) == ''){
            throw new \Exception('Não foi enviado um base64 do áudio');
        }

        return $data["message"]["base64"];
    }

    private function downloadAudio($company, $data)
    {
       $id = $data->data["key"]["id"];
       $response = (new ReceiveAudioMessageService)->getAudioMp4($company, $id);

       if(!isset($response['base64']) || is_null($response['base64']) || trim($response['base64']) == ''){
            throw new \Exception('Não foi enviado um base64 ao buscar o mp4 no evolution');
       }

       return $response['base64'];
    }

    public function transcriptAudioToText($data, $token)
    {
        //Busca e valida o token recebido na request
        $token = $this->getAndValidateRequestToken($token);
        $apikey = $data->apikey;

        //Busca a companhia pelo token
        $company = $this->getCompanyToken($token, $apikey);

        //Pega os dados da mensagem recebidos na request
        $messageInfo = $this->getMessageInfos($data);

        //Checa se o telefone está na blacklist
        $this->isBlacklisted($messageInfo['phone'], $company);
        
        $rawAudioBase64 = $this->downloadAudio($company, $data);
        $binaryAudio = base64_decode($rawAudioBase64);

        $transcription = (new AudioService)->createTranscription($company, $binaryAudio);

        if(is_null($transcription) || !isset($transcription['text'])){
            throw new \Exception('Transcrição inválida ', json_encode($transcription));
        }

        if(trim($transcription['text']) == '')
        {
            return "Você recebeu um áudio sem som";
        }

        return $transcription['text'];
    }
}
