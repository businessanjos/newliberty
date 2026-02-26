<?php

namespace App\Services\OpenAI;

use App\Models\User;
use App\Models\Config;
use App\Models\Company;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\PersonalAccessToken;
use Symfony\Component\Mime\MimeTypes;
use Str;

class ProcessMediaService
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

    public function handleFile($data, $token)
{
    //Busca e valida o token recebido na request
    $token = $this->getAndValidateRequestToken($token);
    $apikey = $data->apikey;

    //Busca a companhia pelo token
    $company = $this->getCompanyToken($token, $apikey);

    try {
        $base64String = $data['data']['message']['base64'];
        $decodedFile = base64_decode($base64String);

        if ($decodedFile === false || empty($decodedFile)) {
            Log::channel('evolution-messages')->warning('Falha ao decodar arquivo recebido.');
            return null;
        }

        // Identifica o mimetype conforme o tipo da mensagem
        switch ($data['data']['messageType']) {
            case 'imageMessage':
                $pathInfo = $data['data']['message']['imageMessage']['mimetype'];
                break;
            case 'documentMessage':
                $pathInfo = $data['data']['message']['documentMessage']['mimetype'];
                break;
            case 'videoMessage':
                $pathInfo = $data['data']['message']['videoMessage']['mimetype'];
                break;
            case 'audioMessage':
                $pathInfo = $data['data']['message']['audioMessage']['mimetype'];
                break;
            default:
                $pathInfo = null;
                break;
        }

        if (!$pathInfo) {
            Log::channel('evolution-messages')->warning('Não foi possível encontrar o mimetype do arquivo');
            return null;
        }

        // Remove parâmetros extras do mimetype (ex: "audio/ogg; codecs=opus")
        $mime = explode(';', $pathInfo)[0];

        // Mapeamento manual para tipos comuns do WhatsApp
        $customMap = [
            'audio/ogg'  => 'ogg',
            'audio/opus' => 'opus',
            'audio/aac'  => 'aac',
            'audio/mpeg' => 'mp3',
        ];

        // Busca extensão padrão pelo MimeTypes do Symfony
        $extensions = MimeTypes::getDefault()->getExtensions($mime);
        $extension = $extensions[0] ?? ($customMap[$mime] ?? 'bin');

        $filename = 'uploads/media/received/' . $company->id . "/" . Str::uuid() . '.' . $extension;

        // Salva o arquivo no s3
        $success = Storage::disk('s3')->put($filename, $decodedFile);

        if ($success) {
            // Retorna a url do arquivo salvo
            return Storage::disk('s3')->url($filename);
        } else {
            Log::channel('evolution-messages')->warning('Falha ao salvar arquivo no s3: ' . $filename);
            return null;
        }
    } catch (\Throwable $th) {
        Log::channel('evolution-messages')->warning('Erro ao salvar arquivo no s3: ' . $th->getMessage());
        return null;
    }
}

}
