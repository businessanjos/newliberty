<?php

namespace App\Livewire\Forms;

use App\Models\Company;
use App\Models\Establishment;
use App\Services\OpenAI\AssistantService;
use Livewire\Attributes\Validate;
use Livewire\Form;

class EstablishmentForm extends Form
{
    #[Validate('required|min:5')]
    public $name;
    public $country_id;

    public $country;
    public $state;
    public $city;

    public $neighborhood;
    public $street;
    public $number;
    public $complement;
    public $pix_key;

    public function store()
    {
        $this->validate();
        $company = Company::find(session('company_id'));
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }
        Establishment::create([
            'company_id' => $company->id,
            'name' => $this->name,
            'country_id' => $this->country_id,
            'state' => $this->state,
            'city' => $this->city,
            'neighborhood' => $this->neighborhood,
            'street' => $this->street,
            'number' => $this->number,
            'complement' => $this->complement,
            'pix_key' => $this->pix_key
        ]);
        $this->reset();
    }

    public function update($id)
    {
        $this->validate();
        $company = Company::find(session('company_id'));
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }
        
        Establishment::where('id', $id)->where('company_id', session('company_id'))->update([
            'company_id' => $company->id,
            'name' => $this->name,
            'country_id' => $this->country_id,
            'state' => $this->state,
            'city' => $this->city,
            'neighborhood' => $this->neighborhood,
            'street' => $this->street,
            'number' => $this->number,
            'complement' => $this->complement,
            'pix_key' => $this->pix_key
        ]);
    }
}
