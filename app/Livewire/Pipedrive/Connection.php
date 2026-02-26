<?php

namespace App\Livewire\PipeDrive;

use App\Models\Company;
use Livewire\Component;

class Connection extends Component
{
    public $token; // Propriedade para vincular ao input do modal

    protected $rules = [
        'token' => 'required|string|min:10', // Validação básica
    ];

    public function render()
    {
        $companyId = session('company_id');

        return view('livewire.pipedrive.connection', [
            'company' => Company::find($companyId)
        ]);
    }

    public function saveToken()
    {
        $this->validate();

        $company = Company::find(session('company_id'));
        
        if ($company) {
            $company->pipedrive_token = $this->token;
            $company->save();
            
            // Limpa o input
            $this->reset('token');

            // Dispara evento para fechar o modal via JS
            $this->dispatch('close-pipedrive-modal'); 
            
            // Opcional: Feedback visual
            session()->flash('message', 'Token salvo com sucesso!');
        }
    }

    public function disconnect()
    {
        $company = Company::find(session('company_id'));
        if ($company) {
            $company->pipedrive_token = null;
            $company->save();
        }
    }
}