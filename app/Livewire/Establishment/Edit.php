<?php

namespace App\Livewire\Establishment;

use App\Models\Company;
use Livewire\Component;
use App\Models\Establishment;
use App\Services\OpenAI\AssistantService;
use Modules\Contacts\Models\City;
use Modules\Contacts\Models\State;
use Modules\Contacts\Models\Country;
use Illuminate\Validation\ValidationException;

class Edit extends Component
{

    public $establishment_id;
    public $countries;
    public $states;
    public $cities;
    public $company_id;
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
    public $presence;
    public $remote;

    public function save()
    {
        if (is_null($this->name)) {
            $this->state = null;
            throw ValidationException::withMessages(['name' => 'Campo obrigatório']);
        }
        if (is_null($this->country_id)) {
            $this->state = null;
            throw ValidationException::withMessages(['country_id' => 'Campo obrigatório']);
        }
        if (is_null($this->state)) {
            $this->state = null;
            throw ValidationException::withMessages(['state' => 'Campo obrigatório']);
        }
        if (is_null($this->city)) {
            $this->state = null;
            throw ValidationException::withMessages(['city' => 'Campo obrigatório']);
        }
        if (is_null($this->neighborhood)) {
            $this->state = null;
            throw ValidationException::withMessages(['neighborhood' => 'Campo obrigatório']);
        }
        if (is_null($this->street)) {
            $this->state = null;
            throw ValidationException::withMessages(['street' => 'Campo obrigatório']);
        }
        if (is_null($this->number)) {
            $this->state = null;
            throw ValidationException::withMessages(['number' => 'Campo obrigatório']);
        }
        if ($this->remote == false && $this->presence == false) {
            $this->state = null;
            throw ValidationException::withMessages(['presence' => 'Necessário um tipo de atendimento']);
        }

        $country = Country::find($this->country_id);
        $establishment = Establishment::find($this->establishment_id);
        $establishment->update([
            'company_id' => $this->company_id,
            'name' => $this->name,
            'country' => $country?->iso2,
            'country_id' => $this->country_id,
            'state' => $this->state,
            'city' => $this->city,
            'neighborhood' => $this->neighborhood,
            'street' => $this->street,
            'number' => $this->number,
            'complement' => $this->complement,
            'pix_key' => $this->pix_key,
            'presence' => $this->presence,
            'remote' => $this->remote
        ]);

        $company = Company::find(session('company_id'));

        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }

        return redirect()->route('estabelecimentos.edit', $this->establishment_id)->with('success', 'Estabelecimento editado com sucesso!');
    }

    public function mount()
    {
        $this->countries = Country::get()->pluck('iso2', 'id');
        $this->states = State::get()->pluck('name', 'id');
        $this->cities = City::get()->pluck('name', 'id');

        $establishment = Establishment::find($this->establishment_id);
        $this->country_id = $establishment->country_id;
        $this->state = $establishment->state;
        $this->city = $establishment->city;
        $this->neighborhood = $establishment->neighborhood;
        $this->street = $establishment->street;
        $this->number = $establishment->number;
        $this->complement = $establishment->complement;
        $this->name = $establishment->name;
        $this->pix_key = $establishment->pix_key;
        $this->presence = $establishment->presence == 1;
        $this->remote = $establishment->remote == 1;
        $this->company_id = session('company_id');

        $this->loadCitiesFromState($this->state);
    }

    public function loadCitiesFromState($stateName)
    {
        $state = State::where('name', $stateName)->first();

        if ($state) {
            $this->cities = City::where('state_id', $state->id)->pluck('name', 'id');
        } else {
            $this->cities = collect();
        }
    }

    public function updatedState($value)
    {
        $this->loadCitiesFromState($value);
    }

    public function render()
    {
        return view('livewire.establishment.edit');
    }
}
