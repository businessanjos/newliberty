<?php

namespace App\Livewire;

use Akaunting\Module\Commands\DumpCommand;
use App\Models\Company;
use Livewire\Component;
use Livewire\WithPagination;
use Akaunting\Module\Facade as Module;
use App\Models\Config;
use App\Models\KanbanTask;
use App\Models\User;
use Modules\Contacts\Models\Contact;
use Illuminate\Support\Facades\DB;

class CompanyTable extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    public $search = '';
    public $startDate;
    public $statusIa = '';
    public $statusWpp = '';
    public $subscription= '';
    public $contacts= '';

    protected $updatesQueryString = ['search'];

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function render()
    {        
        $hasCloner = Module::has('cloner');
        $companies = Company::query()
                ->leftJoin('users', 'users.id', '=', 'companies.user_id')
                ->leftJoin('subscriptions', 'subscriptions.user_id', '=', 'companies.user_id')
                ->where(function ($query) {
                    $query->where('companies.name', 'like', '%' . $this->search . '%')
                        ->orWhere('companies.id', 'like', '%' . $this->search . '%')
                        ->orWhere('users.email', 'like', '%' . $this->search . '%');
                })
                ->when($this->startDate, function ($query) {
                    $query->whereDate(
                        'companies.created_at',
                        \Carbon\Carbon::parse($this->startDate)->startOfDay()
                    );
                })
                
            ->when($this->statusIa !== '', function ($query) {
                $query->where('companies.status_ia', $this->statusIa);
            })
            ->when($this->statusWpp !== '', function ($query) {
                if ($this->statusWpp === 'yes') {
                    // ligado = registro existe com value 'yes'
                    $query->whereHas('configs', function ($q) {
                        $q->where('key', 'evolution_whatsapp_settings_done')
                        ->where('value', 'yes');
                    });
                } elseif ($this->statusWpp === 'no') {
                    // desligado = ou não existe, ou existe com value 'no'
                    $query->where(function ($q) {
                        $q->whereHas('configs', function ($sub) {
                            $sub->where('key', 'evolution_whatsapp_settings_done')
                                ->where('value', 'no');
                        })
                        ->orWhereDoesntHave('configs', function ($sub) {
                            $sub->where('key', 'evolution_whatsapp_settings_done');
                        });
                    });
                }
            })
            ->select('companies.*', DB::raw("
                CASE
                    WHEN subscriptions.external_subscription_id is null 
                        and subscriptions.starts_at = '0000-00-00 00:00:00' THEN 'Não iniciado'
                    WHEN subscriptions.external_subscription_id is null 
                        and subscriptions.starts_at != '0000-00-00 00:00:00' THEN 'Cancelado'
                    WHEN (
                        users.created_at + INTERVAL 31 DAY > CURDATE() 
                        or 
                        (
                        (subscriptions.ends_at is not null and subscriptions.ends_at > CURDATE()) or subscriptions.status = 1)
                    ) THEN 'Ativa'
                    ELSE 'Expirada'
                END AS status_subscription
            "),
            DB::raw('(SELECT COUNT(*) FROM contacts WHERE contacts.company_id = companies.id) AS conversations'),
            DB::raw('(SELECT COUNT(*) FROM kanban_tasks WHERE kanban_tasks.user_id = companies.id AND list_id > 2) AS pos_conversations')
            )
            ->when(trim($this->subscription) != '', function($query) {
                $query->having('status_subscription', $this->subscription);
            })
            ->paginate(100);
        
        return view('livewire.company-table', compact('companies', 'hasCloner'));
    }
}
