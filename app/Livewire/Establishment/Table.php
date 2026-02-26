<?php

namespace App\Livewire\Establishment;

use App\Models\Company;
use App\Models\Establishment;
use App\Models\EstablishmentAgendaDay;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class Table extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $itemId;

    public function placeholder()
    {
        return view('placeholders.establishment-table');
    }

    public function teste() {
        dump("oi");
        $this->dispatch('show-swal-delete-establishment');
    }

    #[On('delete')]
    public function delete()
    {
        $establishment = Establishment::where('id', $this->itemId)->first();

        if ($establishment) {

            $agenda = $establishment->agenda;

            if ($agenda) {
                $agenda->establishmentAgendaDays()->delete();

                $agenda->appointments()->delete();

                $agenda->delete();
            }

            $establishment->delete();
        }
    }

    public function render()
    {
        $company = Company::find(session('company_id'));
        $allEstablishments = Establishment::with('agenda')->where('company_id', session('company_id'))
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.establishment.table', compact('allEstablishments'));
    }
}
