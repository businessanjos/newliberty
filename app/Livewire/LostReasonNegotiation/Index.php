<?php

namespace App\Livewire\LostReasonNegotiation;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;
use App\Models\LostReasonNegotiation;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $perPage = 10;

    #[Url]
    public $activeTab = 'ativos';

    protected $listeners = ['lostReasonUpdated' => '$refresh'];

    public function setTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function restore($id)
    {
        $reason = LostReasonNegotiation::onlyTrashed()->find($id);
        if ($reason) {
            $reason->restore();
            $this->dispatch('lostReasonUpdated');
        }
    }

    public function delete($id)
    {
        $reason = LostReasonNegotiation::find($id);

        if ($reason) {
            $reason->delete();

            $this->dispatch('lostReasonDeleted');
        }
    }

    public function render()
    {
        $companyId = session('company_id');

        $query = LostReasonNegotiation::with(['company'])
            ->where('company_id', $companyId)
            ->where('description', 'like', '%' . $this->search . '%');

        if ($this->activeTab === 'inativos') {
            $query->onlyTrashed();
        }

        return view('livewire.lost-reason-negotiation.index', [
            'lostReasons' => $query->latest()->paginate($this->perPage)
        ]);
    }
}
