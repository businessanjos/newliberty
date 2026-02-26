<?php

namespace App\Livewire;

use App\Helpers\AsaasHelper;
use App\Models\User;
use App\Rules\ValidaCpfCnpj;
use Livewire\Component;

class Profile extends Component
{
    public $name, $email, $phone, $type_of_person, $rg, $document, $ie, $zip_code, $address, $number, $district, $complement, $city, $state, $external_email, $external_document;

    protected $listeners = ['update'];

    public function mount()
    {
        $user = auth()->user();

        // Se estiver em modo de personificação, usa o ID do usuário personificado
        if (auth()->user()->isImpersonating()) {
            $user = User::find(session()->get('impersonate'));
        }

        $this->name = $user->name;
        $this->email = $user->email;
        $this->external_email = $user->company->external_email;
        $this->external_document = $user->company->external_document;
        $this->phone = $user->phone;
        $this->type_of_person = $user->type_of_person;
        $this->rg = $user->rg;
        $this->document = $user->document;
        $this->ie = $user->ie;
        $this->zip_code = $user->zip_code;
        $this->address = $user->address;
        $this->number = $user->number;
        $this->complement = $user->complement;
        $this->district = $user->district;
        $this->city = $user->city;
        $this->state = $user->state;
    }

    public function update($profileId)
    {
        $this->validate();
        $profile = User::find($profileId);

        // Se estiver em modo de personificação, usa o ID do usuário personificado
        if (auth()->user()->isImpersonating()) {
            $profile = User::find(session()->get('impersonate'));
        }

        $profile->name = $this->name;
        $profile->phone = str_replace(['(', ')', ' ', '-'], '', $this->phone);
        $profile->type_of_person = $this->type_of_person;
        $profile->rg = $this->rg ?? null;
        $profile->ie = $this->ie ?? null;
        $profile->zip_code = $this->zip_code;
        $profile->address = $this->address;
        $profile->number = $this->number;
        $profile->complement = $this->complement;
        $profile->district = $this->district;
        $profile->city = $this->city;
        $profile->state = $this->state;
        $profile->save();

        if ($profile->company && !$profile->company->external_wallet_id) {
            $profile->company->external_email = $this->external_email;
            $profile->company->external_document = str_replace(['.', '-', '/'], '', $this->external_document);
            $profile->company->save();

            $asaasHelper = new AsaasHelper();
            $assasResponse = $asaasHelper->createWallet($profile->company);

            if (isset($assasResponse['errors'])) {
                $messages = collect($assasResponse['errors'])->pluck('description')->toArray();

                foreach ($messages as $message) {
                    $this->addError('asaas_error', $message);
                }

                return;
            }
        }

        session()->flash('message', 'Perfil atualizado com sucesso.');
    }

    protected function rules()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'zip_code' => 'required|string|max:10',
            'address' => 'nullable|string|max:255',
            'number' => 'required|string|max:20',
            'district' => 'nullable|string|max:100',
            'complement' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:2',
            'phone' => 'required',
            'external_email' => 'required',
            'external_document' => 'required',
        ];

        $rules['document'] = ['required', new ValidaCpfCnpj];
        if ($this->type_of_person == 0) {
            $rules['rg'] = 'nullable|string|max:20';
            $rules['ie'] = 'nullable';
        } else {
            $rules['ie'] = 'nullable|string|max:20';
            $rules['rg'] = 'nullable';
        }

        return $rules;
    }

    protected function messages()
    {
        return [
            'name.required' => 'O nome é obrigatório',
            'name.max' => 'O nome não pode ter mais que 255 caracteres',
            'email.required' => 'O email é obrigatório',
            'email.email' => 'O email deve ser válido',
            'zip_code.required' => 'O CEP é obrigatório',
            'zip_code.max' => 'O CEP não pode ter mais que 10 caracteres',
            'address.max' => 'O endereço não pode ter mais que 255 caracteres',
            'number.required' => 'O número é obrigatório',
            'number.max' => 'O número não pode ter mais que 20 caracteres',
            'district.max' => 'O bairro não pode ter mais que 100 caracteres',
            'complement.max' => 'O complemento não pode ter mais que 100 caracteres',
            'city.max' => 'A cidade não pode ter mais que 100 caracteres',
            'state.max' => 'O estado não pode ter mais que 2 caracteres',
            'document.required' => 'O documento é obrigatório',
            'document.cpf_cnpj' => 'O documento deve ser válido',
            'rg.max' => 'O rg não pode ter mais que 20 caracteres',
            'ie.max' => 'O ie não pode ter mais que 20 caracteres',
            'phone.required' => 'O telefone é obrigatório',
            'external_email.required' => 'O email para comissionamento é obrigatório',
            'external_document.required' => 'O documento Asass é obrigatório',
        ];
    }

    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
