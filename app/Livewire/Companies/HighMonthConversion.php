<?php

namespace App\Livewire\Companies;

use Carbon\Carbon;
use App\Enums\TagType;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class HighMonthConversion extends Component
{

    public $avgTag;

    public function placeholder()
    {
        return view('placeholders.companies.high-month-conversion');
    }

    public function mount()
    {
        $companyId = session('company_id');

        $avgTag = DB::table('establishment_ag_appointments as ag')
            ->join('contacts_tags as ct', 'ag.contact_id', '=', 'ct.contact_id')
            ->join('tags as t', 't.id', '=', 'ct.tag_id')
            ->select('t.name', DB::raw('count(ag.id) as count'))
            ->where('t.company_id', $companyId)
            ->where('t.type', TagType::MATRIX_ORIGIN)
            ->whereMonth('ag.created_at', '=', Carbon::now()->month)
            ->whereYear('ag.created_at', '=', Carbon::now()->year)
            ->groupBy('t.name')
            ->orderByDesc('count')
            ->limit(1)
            ->get()
            ->first();

        $this->avgTag = is_null($avgTag) ? '' : $avgTag->name;
    }

    public function render()
    {
        return view('livewire.companies.high-month-conversion');
    }
}
