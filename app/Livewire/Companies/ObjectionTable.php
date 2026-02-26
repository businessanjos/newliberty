<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\Objection;
use App\Models\Question;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ObjectionTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $itemId;

    public function placeholder()
    {
        return view('placeholders.objection-table');
    }

    #[On('delete')]
    public function delete()
    {
        $objection = Objection::where('id', $this->itemId)->first();
        if ($objection) {
            $objection->delete();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
   
    public function render()
    {
        $company = Company::find(session('company_id'));

        $allobjections = Objection::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('objection', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.companies.objection-table', [
            'allobjections' => $allobjections,
        ]);
    }
}
