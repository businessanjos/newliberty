<?php

namespace App\Livewire\Contacts;

use App\Models\Contact;
use App\Models\CustomField;
use App\Services\Contacts\ContactService;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Modules\Contacts\Models\Country;

class Create extends Component
{
    #[Validate([
        'basicData' => 'required',
        'basicData.name' => 'required|min:3',
        'basicData.phones.0.phone' => 'required',
        'basicData.country_id' => 'required',
        'basicData.is_oficial' => 'required'
    ], attribute: [
        'basicData.name' => 'Nome Completo',
        'basicData.phones.0.phone' => 'Telefone',
        'basicData.country_id' => 'Pais',
        'basicData.is_oficial' => 'Canal de Conexão'
    ])]
    public $basicData = [
        'phones' => [
            [
                'type' => 2,
                'phone' => ''
            ]
        ],
        'emails' => [
            [
                'type' => 1,
                'email' => ''
            ]
        ]
    ];
    public $address = [];
    public $professional = [
        'enterprise' => '',
        'role' => '',
        'observations' => ''
    ];
    public $networks = [
        [
            'network' => 'Instagram', 
            'user' => '' 
        ]
    ];

    public $customFields;
    public $customFieldValues = []; 
    
    public $errorMessage;

    public function mount()
    {
        $customFields = CustomField::where('company_id', session('company_id'))->get();
            if ($customFields->count() > 0) {
                $this->customFields = $customFields; 
        }
    }

    public function save()
    {
        $this->reset('errorMessage');
        $this->validate();

        $contactData = $this->contactData();
        if (is_null($contactData)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'basicData.phones.0.phone' => 'Já existe um contato com esse telefone.'
            ]);
        }
        (new ContactService)->save($this->contactData(), $this->contactComplementData(), $this->address, $this->professional, $this->networks, $this->contactPhoneData(), $this->contactEmailData(), $this->customFieldValues);

        $this->dispatch('showSuccessMessage', [
            'title' => 'Sucesso!',
            'text' => 'Contato criado com sucesso!'
        ]);

        $this->dispatch('contactUpdated')->to(Index::class);
        $this->reset('basicData', 'address', 'professional', 'networks', 'customFieldValues');
    }

    public function contactData()
    {
        if (empty($this->basicData['phones']) || empty($this->basicData['phones'][0]['phone'])) {
            throw ValidationException::withMessages([
                'basicData.phones.0.phone' => 'Por favor, informe pelo menos um telefone.'
            ]);
        }

        $phone = $this->basicData['phones'][0]['phone'];
        $ddi = Country::find($this->basicData['country_id']);
        $rawPhone = preg_replace('/\D/', '', $phone);

        if ($this->contactExists($ddi, $rawPhone, $this->basicData['is_oficial'])) {
            throw ValidationException::withMessages([
                'basicData.phones.0.phone' => 'Já existe um contato com esse telefone.'
            ]);
        }

        return [
            'name' => $this->basicData['name'] ?? '',
            'phone' => $ddi->phone_code . $this->formatPhoneByType($rawPhone, $this->basicData['is_oficial']),
            'is_oficial' => $this->basicData['is_oficial'],
            'has_chat' => true,
            'last_reply_at' => now(),
            'user_id' => auth()->id(),
            'avatar' => '',
        ];
    }


    public function contactComplementData()
    {
        return [
            'cpf_cnpj' => preg_replace('/\D/', '', $this->basicData['cpf_cnpj'] ?? ''),
            'dob' => $this->basicData['dob'] ?? null,
            'gender' => $this->basicData['gender'] ?? '',
            'potential_value' => $this->basicData['potential_value'] ?? '',
            'lead_source' => $this->basicData['lead_source'] ?? null,
            'funnel_stage' => $this->basicData['funnel_stage'] ?? ''
        ];
    }

    public function contactPhoneData()
    {
        return collect($this->basicData['phones'])->map(function($phone) {
            $number = preg_replace('/\D/', '', $phone['phone']); 

            if ($phone['type'] == 1) {
                $number = $this->unformatPhone($number);
            } elseif ($phone['type'] == 2) {
                $number = $this->formatPhone($number);
            }

            return [
                'phone' => $number,
                'type' => $phone['type']
            ];
        })->toArray();
    }

    public function contactEmailData()
    {
        return $this->basicData['emails'];
    }

    private function contactExists($ddi, string $phone, int $isOficial): bool
    {
        $with9  = $this->formatPhone($phone);
        $no9    = $this->unformatPhone($phone);

        $possiblePhones = [];

        if ($isOficial == 1) {
            $possiblePhones = [
                $ddi->phone_code . $with9,
                $ddi->phone_code . $no9, 
            ];
        } else {
            $possiblePhones = [
                $ddi->phone_code . $no9 . '@s.whatsapp.net',
                $ddi->phone_code . $with9 . '@s.whatsapp.net', 
            ];
        }

        return Contact::whereIn('phone', $possiblePhones)
            ->where('is_oficial', $isOficial)
            ->exists();
    }

    private function formatPhone(string $telefone): string
    {
        // Remove tudo que não é número
        $telefone = preg_replace('/\D/', '', $telefone);

        // Adiciona 9 se tiver 10 dígitos (DDD + número sem 9)
        // if (strlen($telefone) === 10) {
        //     $telefone = substr($telefone, 0, 2) . '9' . substr($telefone, 2);
        // }

        return $telefone;
    }

    private function unformatPhone(string $telefone): string
    {
        $telefone = preg_replace('/\D/', '', $telefone);

        if (strlen($telefone) === 11 && substr($telefone, 2, 1) === '9') {
            $telefone = substr($telefone, 0, 2) . substr($telefone, 3);
        }

        return $telefone;
    }

    private function formatPhoneByType(string $phone, int $isOficial): string
    {
        if ($isOficial == 1) {
            return $this->unformatPhone($phone); 
        }

        $phone = $this->formatPhone($phone); 
        return $phone . '@s.whatsapp.net';
    }

    public function render()
    {
        return view('livewire.contacts.create');
    }
}
