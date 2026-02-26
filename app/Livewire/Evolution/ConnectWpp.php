<?php

namespace App\Livewire\Evolution;

use Livewire\Component;
use App\Services\Evolution\InstanceService;
use Illuminate\Support\Facades\Log;

class ConnectWpp extends Component
{
    public $status;
    public $company;
    public $qrCode = '';
    public $error  = '';

    public function logoutInstance()
    {
        $instanceService = new InstanceService();
        $status = $instanceService->logoutInstance($this->company);
        if($status){
            $this->generateQRCode();
            Log::channel('evolution-instances')->info('A companhia '.$this->company->id.' desconectou o whatsapp');
        }
    }

    public function generateQRCode()
    {
        try {
            $instanceService = new InstanceService();
            $companyInstance = $instanceService->getCompanyInstance($this->company);

            if($this->company->getConfig('evolution_webhook_created') != 'yes') {
                $instanceService->createWebhook($this->company);
            }

            $this->status = $instanceService->getCompanyInstanceStatus($this->company);
            $this->qrCode = '';

            if ($this->status != "open") {
                $this->qrCode = $instanceService->getQRCodeInstance($this->company);
            }
            $this->reset('error');
        } catch (\Throwable $th) {
            $this->error = $th->getMessage();

        }
        $this->dispatch('atualizaStatus');
    }

    public function render()
    {
        return view('livewire.evolution.connect-wpp');
    }
}
