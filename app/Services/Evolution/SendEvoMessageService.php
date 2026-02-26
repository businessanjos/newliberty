<?php

namespace App\Services\Evolution;

use App\Clients\EvoClient;
use Illuminate\Support\Facades\Log;

class SendEvoMessageService
{
    public EvoClient $client;

    public function __construct()
    {
        $this->client = new EvoClient();
    }

    public function sendImage($companyId, $number, $imgUrl, $fileName, $caption = null)
    {
        try {
            $endpoint = '/message/sendMedia/' . $companyId;
            $body = [
                'number'    => $number,
                'mediatype' => 'image',
                "caption"   => $caption,
                "media"     => $imgUrl,
                "fileName"  => $fileName
            ];

            return $this->client->makeRequest('POST', $endpoint, $companyId, $body);
        } catch (\Throwable $th) {
            Log::channel('evolution-client')->warning('Houve um erro ao enviar uma imagem no evolution -> ' . $th->getMessage(). ' - ' . $th->getTraceAsString());
            throw new \Exception('Erro ao enviar uma imagem no evolution');
        }
    }

    public function sendVideo($companyId, $number, $videoUrl, $fileName, $caption = null)
    {
        try {
            $endpoint = '/message/sendMedia/' . $companyId;
            $body = [
                'number'    => $number,
                'mediatype' => 'video',
                "caption"   => $caption,
                "media"     => $videoUrl,
                "fileName"  => $fileName
            ];

            return $this->client->makeRequest('POST', $endpoint, $companyId, $body);
        } catch (\Throwable $th) {
            Log::channel('evolution-client')->warning('Houve um erro ao enviar um vídeo no evolution -> ' . $th->getMessage(). ' - ' . $th->getTraceAsString());
            throw new \Exception('Erro ao enviar um vídeo no evolution');
        }
    }

    public function sendDocument($companyId, $number, $documentUrl, $fileName, $caption = null)
    {
        try {
            $endpoint = '/message/sendMedia/' . $companyId;
            $body = [
                'number'    => $number,
                'mediatype' => 'document',
                "caption"   => $caption,
                "media"     => $documentUrl,
                "fileName"  => $fileName
            ];

            return $this->client->makeRequest('POST', $endpoint, $companyId, $body);
        } catch (\Throwable $th) {
            Log::channel('evolution-client')->warning('Houve um erro ao enviar um documento no evolution -> ' . $th->getMessage(). ' - ' . $th->getTraceAsString());
            throw new \Exception('Erro ao enviar um documento no evolution');
        }
    }

    public function sendAudio($companyId, $number, $audioUrl)
    {
        try {
            $endpoint = '/message/sendWhatsAppAudio/' . $companyId;
            $body = [
                'number'    => $number,
                'delay'     => 1,
                'audio'     => $audioUrl
            ];

            return $this->client->makeRequest('POST', $endpoint, $companyId, $body);
        } catch (\Throwable $th) {
            Log::channel('evolution-client')->warning('Houve um erro ao enviar um áudio no evolution -> ' . $th->getMessage(). ' - ' . $th->getTraceAsString());
            throw new \Exception('Erro ao enviar um áudio no evolution');
        }
    }

    public function sendText($companyId, $number, $text)
    {
        try {
            $endpoint = '/message/sendText/' . $companyId;
            $body = [
                'number'      => $number,
                'text'        => $text,
                'linkPreview' => false
            ];

            return $this->client->makeRequest('POST', $endpoint, $companyId, $body);
        } catch (\Throwable $th) {
            Log::channel('evolution-client')->warning('Houve um erro ao enviar um texto no evolution -> ' . $th->getMessage(). ' - ' . $th->getTraceAsString());
            throw new \Exception('Erro ao enviar um texto no evolution');
        }
    }
}
