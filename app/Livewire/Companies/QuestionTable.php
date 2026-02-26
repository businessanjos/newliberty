<?php

namespace App\Livewire\Companies;

use App\Models\Company;
use App\Models\Question;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class QuestionTable extends Component
{
    use WithPagination;
    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $itemId;

    public function placeholder()
    {
        return view('placeholders.question-table');
    }

    #[On('delete')]
    public function delete()
    {
        $question = Question::where('id', $this->itemId)->first();
        if ($question) {
            $question->delete();
        }
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

   
    public function render()
    {
        $company = Company::find(session('company_id'));

        $allquestions = Question::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('question', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.companies.question-table', [
            'allquestions' => $allquestions,
        ]);
    }
}
