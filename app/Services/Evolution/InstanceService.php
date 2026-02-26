<?php

namespace App\Services\Evolution;

use App\Enums\EvolutionVersions;
use App\Models\Company;
use App\Models\Config;
use Tymon\JWTAuth\Facades\JWTAuth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use App\Traits\Evolution\ConfigsEvolution;

class InstanceService
{
    use ConfigsEvolution;

    private $evolution_url;
    private $evolution_token;

    public function __construct()
    {
        $this->evolution_url = config('evolution.url');
        $this->evolution_token = config('evolution.token');
    }

    public function getCompanyInstance(Company $company)
    {
        $status = $company->getConfig('evolution_instance_created');
        if ($status == 'yes') {
            return [
                'name'  => $company->getConfig('evolution_instance_name'),
                'token' => $company->getConfig('evolution_instance_token')
            ];
        }

        return $this->createInstance($company);
    }

    public function makeRequestEvolution($method, $token, $endpoint, $x_client, $body = null)
    {
        $url = $this->evolution_url . $endpoint;
        $company = Company::find($x_client);
        $jwt = JWTAuth::fromUser($company);

        try {
            $response = Http::withToken($jwt)
                ->withHeaders([
                    'apikey' => $token,
                    'x-client-id' => $x_client
                ])->send(
                    $method,
                    $url,
                    [
                        'json' => $body
                    ]
                );
            if ($response->successful()) {
                return $response->json();
            } else {
                throw new \Exception(json_encode($response->json()));
            }
        } catch (\Throwable $th) {
            return ['status' => false, 'response' => $th->getMessage()];
        }
    }

    public function createInstance(Company $company)
    {
        $endpoint = '/instance/create';

        $body = [
            'instanceName' => (string) $company->id,
            'integration' => config('evolution.integration'),
            'groupsIgnore' => true,
            'syncFullHistory' => true,
            'alwaysOnline' => true,
            'readMessages' => true
        ];

        $evolutionVersion = $company->evolution_version;

        try {
            $response = $this->makeRequestEvolution('POST', $this->evolution_token, $endpoint, $company->id, $body);
            $instanceName  = $response['instance']['instanceName'];

            if($evolutionVersion == EvolutionVersions::VERSION_1) {
                $token = $response['hash']['apikey'];
            } 
            
            if($evolutionVersion == EvolutionVersions::VERSION_2) {
                $token = $response['hash'];
            }

            $instance = ['name' => $instanceName, 'token' => $token];
            $this->saveInstanceConfig($company, $instance);
            return $instance;
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao criar a instância do whatsapp -> ' . $th->getMessage());
            $this->deleteInstance($company);
            $this->deleteInstanceConfig($company);
            throw new \Exception('Houve um erro ao gerar o QrCode, clique abaixo para tentar novamente');
        }
    }

    public function deleteInstanceConfig(Company $company)
    {
        
        $company = Company::find($company->id);
        if ($company) {
            try {
                Config::where('model_id', $company->id)
                ->where('model_type', Company::class)
                    ->whereNotIn('key', ['plain_token',
                        'whatsapp_business_account_id',
                        'whatsapp_phone_number_id', 
                        'whatsapp_settings_done',
                        'whatsapp_webhook_verified',
                        'meta_access_token',
                        'instagram_access_token',
                        'instagram_account_id',
                        'instagram_settings',
                        'instagram_settings_done',
                        ]
                    )
                    
                    ->delete();
                
            } catch (\Throwable $th) {
                Log::channel('evolution-instances')->warning('Houve um erro ao deletar a instância do whatsapp no evolution -> ' . $th->getMessage());
                throw new \Exception('Houve um erro ao deletar a instância do whatsapp');
            }
        }
    }

    public function deleteInstance(Company $company)
    {
        
        $url = $this->evolution_url . '/instance/delete/' . $company->id ;
       
        $apiKey = env('EVOLUTION_TOKEN');
        $response = Http::withHeaders([
            'apikey' => $apiKey
        ])->delete($url);

    }

    public function createWebhook(Company $company)
    {
        if ($company->getConfig('evolution_webhook_created') == 'yes') {
            return;
        }

        $instance = $this->getCompanyInstance($company);
        $personalToken = $company->getConfig('plain_token');
        $webhookUrl = config('app.url') . '/webhook/wpbox/receive/' . $personalToken;

        $evolutionVersion = $company->evolution_version;

        if($evolutionVersion == EvolutionVersions::VERSION_1) {
            $body = [
                'url' => $webhookUrl,
                'webhook_by_events' => true,
                "webhook_base64" => true,
                "events" => [
                    "MESSAGES_UPSERT",
                    // "CONNECTION_UPDATE"
                ]
            ];
        }

        if($evolutionVersion == EvolutionVersions::VERSION_2) {
            $body = [
                'webhook' => [
                    'url' => $webhookUrl,
                    'byEvents' => true,
                    "base64" => true,
                    "events" => [
                        "MESSAGES_UPSERT",
                        // "CONNECTION_UPDATE"
                    ],
                    'enabled' => true,
                ]
            ];
        }

        $endpoint = '/webhook/set/' . $instance['name'];

        try {
            $webhook = $this->makeRequestEvolution('POST', $instance['token'], $endpoint, $company->id, $body);
            $this->saveWebhookConfig($company, $webhook);
            return $webhook;
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao criar o webhook do evolution -> ' . $th->getMessage());
            $this->deleteInstanceConfig($company);
            throw new \Exception('Houve um erro ao criar o webhook do evolution');
        }
    }

    public function createCredentialOpenAI(Company $company)
    {
        if ($company->getConfig('evolution_openai_cred_created') == 'yes') {
            return;
        }

        $instance = $this->getCompanyInstance($company);

        $body = [
            'name'   => "keyOpenAI" . $company->id,
            'apiKey' => config('openai.api_key')
        ];

        $endpoint = '/openai/creds/' . $instance['name'];

        try {
            $openAI = $this->makeRequestEvolution('POST', $instance['token'], $endpoint, $company->id, $body);
            $this->saveOpenAICredentialsConfig($company, $openAI);
            return $openAI;
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao criar as credenciais da openai no evolution -> ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar as credenciais da openai no evolution');
        }
    }

    public function setSettingsOpenAI(Company $company)
    {
        if ($company->getConfig('evolution_openai_settings_created') == 'yes') {
            return;
        }

        $instance = $this->getCompanyInstance($company);

        $body = [
            "openaiCredsId" => $company->getConfig('evolution_openai_cred_id'),
            "expire" => 1,
            "keywordFinish" => "#SAIR",
            "delayMessage" => 1000,
            "unknownMessage" => "Mensagem não reconhecida",
            "listeningFromMe" => false,
            "stopBotFromMe" => false,
            "keepOpen" => false,
            "debounceTime" => 0,
            "ignoreJids" => [],
            "speechToText" => true
        ];

        $endpoint = '/openai/settings/' . $instance['name'];

        try {
            $settings = $this->makeRequestEvolution('POST', $instance['token'], $endpoint, $company->id, $body);
            $this->saveOpenAISettingsConfig($company, $settings);
            return $settings;
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao criar as settings da openai no evolution -> ' . $th->getMessage());
            throw new \Exception('Houve um erro ao criar as settings da openai no evolution');
        }
    }

    public function getCompanyInstanceStatus(Company $company)
    {
        $instance = $this->getCompanyInstance($company);
        $endpoint = '/instance/connectionState/' . $instance['name'];

        try {
            $response = $this->makeRequestEvolution('GET', $instance['token'], $endpoint, $company->id);
            $status = $response['instance']['state'];
            if ($status == "open") {
                $company->setConfig('evolution_whatsapp_settings_done', 'yes');
            } else {
                $company->setConfig('evolution_whatsapp_settings_done', 'no');
            }
            return $status;
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao verificar o status do evolution -> ' . $th->getMessage());
            $this->deleteInstanceConfig($company);
        }
    }

    public function logoutInstance(Company $company)
    {
        $instance = $this->getCompanyInstance($company);
        $endpoint = '/instance/logout/' . $instance['name'];

        try {
            $response = $this->makeRequestEvolution("DELETE", $instance['token'], $endpoint, $company->id);
            $status =  $response['status'] == 'SUCCESS';
            Log::channel('evolution-instances')->info('Instância desconectada com sucesso' . $company->id);
            return $status;
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao desconectar a instância do evolution -> ' . $th->getMessage());
            throw new \Exception('Houve um erro ao desconectar a instância');
        }
    }

    public function getQRCodeInstance(Company $company)
    {
        $this->logoutInstance($company);
        $instance = $this->getCompanyInstance($company);
        $endpoint = '/instance/connect/' . $instance['name'];

        try {
            $response = $this->makeRequestEvolution("GET", $instance['token'], $endpoint, $company->id);
            if (isset($response['base64'])) {
                return $response['base64'];
            } else {
                throw new \Exception(json_encode($response));
            }
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao buscar o QRCode da instância do evolution -> ' . $th->getMessage());
            throw new \Exception('Houve um erro ao buscar o QRCode, clique abaixo para atualizar');
        }
    }
}
