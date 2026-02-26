<?php

namespace App\Livewire\Companies;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Livewire\Component;

class LeadsChart extends Component
{
    public $chartData = [];

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $companyId = session('company_id');

        $startDate = Carbon::now()->subDays(13)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        $contacts = DB::select("
            SELECT
                DATE(c.created_at) as data_referencia,
                t.name as tag_name,
                COUNT(c.id) as total_contatos
            FROM contacts_tags ct
            INNER JOIN contacts c ON ct.contact_id = c.id
            INNER JOIN tags t ON ct.tag_id = t.id
            WHERE c.company_id = :companyId
            AND c.created_at BETWEEN :start_date AND :end_date
            AND t.type = 0
            AND c.deleted_at IS NULL
            GROUP BY data_referencia, t.name
            ORDER BY data_referencia ASC
        ", [
            'companyId' => $companyId,
            'start_date' => $startDate->toDateTimeString(),
            'end_date'   => $endDate->toDateTimeString(),
        ]);

        $collection = collect($contacts);
        $labels = [];
        $days = [];

        for ($i = 13; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->format('Y-m-d');
            $labels[] = $date->format('d/m');
        }

        $uniqueTags = $collection->pluck('tag_name')->unique()->values();
        $datasets = [];

        foreach ($uniqueTags as $index => $tag) {
            $dataPoints = [];

            $tagColor = $this->getColorForTag($index);

            foreach ($days as $day) {
                $found = $collection->where('data_referencia', $day)
                                    ->where('tag_name', $tag)
                                    ->first();

                $dataPoints[] = $found ? (int)$found->total_contatos : 0;
            }

            $datasets[] = [
                'label' => $tag,
                'data' => $dataPoints,
                'backgroundColor' => $tagColor,
                'borderColor' => $tagColor,
                'borderRadius' => 4,
                'borderWidth' => 1
            ];
        }

        $this->chartData = [
            'labels' => $labels,
            'datasets' => $datasets,
            'totalGeral' => $collection->sum('total_contatos')
        ];

        $this->dispatch('render-chart');
    }

    private function getColorForTag($index) {
        $colors = [
            0 => '#C09C59',
            1 => '#677E7E',
            2 => '#506868',
            3 => '#C7A76B',

            4 => '#4A5555',
            5 => '#809191',
            6 => '#343A3A',

            7 => '#D3B06F',
            8 => '#B08D50',
            9 => '#E2C289',
            10 => '#967843',
            11 => '#CDB380',
            12 => '#A68954',
            13 => '#D9C5A0',
        ];

        return $colors[$index] ?? '#D3B06F';
    }

    public function render()
    {
        return view('livewire.companies.leads-chart');
    }
}
