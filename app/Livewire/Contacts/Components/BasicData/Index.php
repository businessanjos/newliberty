<?php

namespace App\Livewire\Contacts\Components\BasicData;

use App\Enums\ContactEmailsTypesEnum;
use App\Enums\ContactPhoneTypesEnum;
use App\Models\KanbanList;
use App\Models\Tag;
use Livewire\Component;
use Livewire\Attributes\Modelable;
use Livewire\Attributes\Reactive;
use Modules\Contacts\Models\Country;

class Index extends Component
{
    #[Modelable]
    public $basicData;
    public $countries;
    #[Reactive]
    public $erros;

    public $origemTags;
    public $steps;

    public function mount(){
        $this->countries = Country::get();
        $this->steps = KanbanList::get();
        $this->origemTags = Tag::where('type', 0)
            ->where('company_id', session('company_id'))
            ->get();
    }
    
    public function render()
    {
        return view('livewire.contacts.components.basic-data.index')->withErrors(json_decode($this->erros));
    }
}
