<?php

namespace App\Livewire\Register;

use App\Models\Company;
use Livewire\Attributes\On;
use Livewire\Component;

class PaymentInformations extends Component
{
    public $flag = 'generic';

    public function render()
    {
        $company = Company::find(session('company_id'));
        $referral = $company->referral_id;
        

        return view('livewire.register.payment-informations',
            compact('company', 'referral'));
    }

    #[On('cardNumberChange')]
    public function handleCreditCard($card)
    {
        $this->flag = get_card_brand($card);
    }

    public function logout()
    {
        auth()->logout();

        return redirect()->route('login');
    }
}
