<?php

namespace App\Livewire\Companies;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class CicleAvgPartial extends Component
{

    public $avgGeral;

    public function placeholder()
    {
        return view('placeholders.companies.cicle-avg-partial');
    }

    #[On('updateFilters')]
    public function getDados($filters)
    {
        $companyId = session('company_id');
        $response = DB::selectOne('
                    with first_message_user as (
                        select m.contact_id as contact_id, min(m.created_at) as first_m from messages m
                        where company_id = ?
                        and m.is_message_by_contact = 1
                        group by contact_id
                    ),
                    appointment as (
                        select c.id as contact_id, min(ag.created_at) as first_ag from establishment_ag_appointments ag
                        join contacts c on c.id = ag.contact_id
                        where c.company_id = ?
                        group by c.id
                    )
                    select floor(avg(TIMESTAMPDIFF(SECOND, first_m, first_ag))) as avg_appointment from appointment ag
                    join first_message_user m on ag.contact_id = m.contact_id
                    ', [$companyId, $companyId]);

        $this->avgGeral = $response->avg_appointment > 0 ? CarbonInterval::seconds($response->avg_appointment)->cascade()->forHumans(['parts' => 2]) : 'Sem informação';
    }

    public function mount()
    {
        $this->getDados([]);
    }

    public function render()
    {
        return view('livewire.companies.cicle-avg-partial');
    }
}
