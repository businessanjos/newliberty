<?php

namespace App\Traits\Evolution;

use App\Enums\EvolutionVersions;
use Illuminate\Support\Facades\Log;

trait ConfigsEvolution
{
    public function saveInstanceConfig($company, $instance)
    {
        try {
            $company->setConfig('evolution_instance_created', 'yes');
            $company->setConfig('evolution_instance_name', $instance['name']);
            $company->setConfig('evolution_instance_token', $instance['token']);
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao salvar a instância do evolution no banco de dados -> '. $th->getMessage());
            throw new \Exception('Houve um erro ao salvar a instância do evolution no banco de dados');
        }
    }

    public function saveWebhookConfig($company, $webhook)
    {
        $evolutionVersion = $company->evolution_version;
        try {
            if($evolutionVersion == EvolutionVersions::VERSION_1) {
                $company->setConfig('evolution_webhook_url', $webhook['webhook']['webhook']['url']);
            }

            if($evolutionVersion == EvolutionVersions::VERSION_2) {
                $company->setConfig('evolution_webhook_url', $webhook['url']);
            }

            #$company->setConfig('evolution_webhook_id', $webhook['id']);
            $company->setConfig('evolution_webhook_created', 'yes');
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao salvar o webhook do evolution no banco de dados -> '. $th->getMessage());
            throw new \Exception('Houve um erro ao salvar o webhook do evolution no banco de dados');
        }
    }

    public function saveOpenAICredentialsConfig($company, $openAI)
    {
        try {
            $company->setConfig('evolution_openai_cred_id', $openAI['id']);
            $company->setConfig('evolution_openai_cred_name', $openAI['name']);
            $company->setConfig('evolution_openai_cred_created', 'yes');
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao salvar as configurações de credenciais da openai do evolution no banco de dados -> '. $th->getMessage());
            throw new \Exception('Houve um erro ao salvar as configurações de credenciais da openai do evolution no banco de dados');
        }
    }

    public function saveOpenAISettingsConfig($company, $settings)
    {
        try {
            $company->setConfig('evolution_openai_settings_id', $settings['openaiCredsId']);
            $company->setConfig('evolution_openai_settings_created', 'yes');
        } catch (\Throwable $th) {
            Log::channel('evolution-instances')->warning('Houve um erro ao salvar as settings da openai do evolution no banco de dados -> '. $th->getMessage());
            throw new \Exception('Houve um erro ao salvar as settings da openai do evolution no banco de dados');
        }
    }
}
