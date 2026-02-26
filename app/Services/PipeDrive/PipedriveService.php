<?php

namespace App\Services\Pipedrive;

use Illuminate\Support\Facades\Http;

class PipedriveService
{
    protected $url;
    protected $token;

    public function __construct()
    {
        $this->url = config('services.pipedrive.url');
        $this->token = config('services.pipedrive.token');
    }

    private function getUrl($endpoint)
    {
        return "{$this->url}/{$endpoint}?api_token={$this->token}";
    }

    public function getDeals()
    {
        return Http::get($this->getUrl('deals'))->json();
    }

    public function createDeal(array $data)
    {
        return Http::post($this->getUrl('deals'), $data)->json();
    }

    public function getPersons()
    {
        return Http::get($this->getUrl('persons'))->json();
    }

    public function createPerson(array $data)
    {
        return Http::post($this->getUrl('persons'), $data)->json();
    }

    public function createLead(array $data)
    {
        return Http::post($this->getUrl('leads'), $data)->json();
    }

    public function createWebhook(string $eventAction, string $eventObject, string $callbackUrl)
    {
        return Http::post($this->getUrl('webhooks'), [
            'event_action' => $eventAction, // added, updated, deleted
            'event_object' => $eventObject, // deal, person, organization
            'subscription_url' => $callbackUrl,
        ])->json();
    }
}