<?php

namespace App\Livewire;

use App\Models\User;
use Livewire\Component;

class PasswordReset extends Component
{
    public $password, $password_confirmation, $passwordOld;

    protected $listeners = ['update'];


    public function update($profileId)
    {
        $this->validate();

        $profile = User::find($profileId);

        if (!password_verify($this->passwordOld, $profile->password)) {
            session()->flash('error', 'Senha antiga não confere.');
            return;
        }

        $profile->password = bcrypt($this->password);

        $profile->save();

        session()->flash('message', 'Senha atualizada com sucesso.');
    }

    protected function rules()
    {
        $rules = [
            'password' =>
            ['required', 'string', 'min:8'],
        ];

        $rules['password_confirmation'] = 'required|same:password';

        return $rules;
    }

    public function messages()
    {
        return [
            'password.required' => 'A senha é obrigatória.',
            'password.min' => 'A senha deve ter no mínimo 8 caracteres.',
            'password_confirmation.required' => 'A confirmação da senha é obrigatória.',
            'password_confirmation.same' => 'As senhas não coincidem.',
        ];
    }

    public function render()
    {
        return view('livewire.password-reset');
    }
}
