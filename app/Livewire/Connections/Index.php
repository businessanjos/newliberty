<?php

namespace App\Livewire\Connections;

use App\Models\Company;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        $company = Company::find(session('company_id'));
        $whatsappWeb = $company->getConfig('evolution_whatsapp_settings_done');
        $whatsappOficial = $company->getConfig('whatsapp_webhook_verified');

        $countConnected = $whatsappWeb == 'yes' ? 1 : 0;
        $countappOficial = $whatsappOficial == 'yes' ? 1 : 0;

        $total = $countConnected + $countappOficial;

        return view('livewire.connections.index',
            compact('company','whatsappWeb', 'total', 'whatsappOficial'));
    }
}
