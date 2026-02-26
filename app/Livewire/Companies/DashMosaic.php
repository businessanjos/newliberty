<?php

namespace App\Livewire\Companies;

use App\Helpers\Date\FormatMinutesToText;
use Carbon\Carbon;
use App\Models\Tag;
use Livewire\Component;
use App\Models\Company;
use App\Models\KanbanBoard;
use App\Models\KanbanColumn;
use App\Models\KanbanColumnContacts;
use App\Models\KanbanHistory;
use App\Models\KanbanTask;
use Livewire\Attributes\On;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;

class DashMosaic extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $search = '';
    public $sortField = 'name';
    public $sortDirection = 'asc';
    public $itemId;
    public $totalLeads;
    public $tags;
    public $tag_id;
    public $filterPeriod = 'today';
    public $customStartDate;
    public $customEndDate;
    public $kanbans = [];
    public $period ;

    public $kanbanBoardId;
    public $kanbanColumns;

    public $averages = [];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount() {
        $this->filterPeriod = 'today';

        $filters = [
            'filterPeriod'     => $this->filterPeriod,
            'customStartDate'  => $this->customStartDate,
            'customEndDate'    => $this->customEndDate,
            'tag_id'           => $this->tag_id,
            'kanbanBoardId'    => $this->kanbanBoardId
        ];

        $this->dispatch('updateFilters', $filters);
        $this->updateTotalLeads($filters);
        $this->period = $filters['filterPeriod'];

    }

    #[On('updateFilters')]
    public function updateFilters()
    {
        $filters = [
            'filterPeriod'     => $this->filterPeriod,
            'customStartDate'  => $this->customStartDate,
            'customEndDate'    => $this->customEndDate,
            'tag_id'           => $this->tag_id,
            'kanbanBoardId'    => $this->kanbanBoardId
        ];
        $this->dispatch('updateFilters', $filters);
        $this->updateTotalLeads($filters);
    }

    public function getChartData()
    {
        $company = Company::find(session('company_id'));

        if (!$company) {
            return view('livewire.companies.dash-mosaic', [
                'groupedTags' => [],
                'chartData' => [],
            ]);
        }

        $allTags = Tag::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('keyword', 'like', '%' . $this->search . '%');
            })
            ->withCount([
                'contactsTags',
                'contactsTags as resolved_contacts_count' => function ($query) {
                    $query->whereHas('contact', function ($q) {
                        $q->where('resolved_chat', 1)
                          ->where('active_followup', 0);
                    });
                }
            ])
            ->orderBy('type', 'asc')
            ->get()
            ->groupBy('type');

        $colorPalette = [
            0 => ['#d2b467', '#d2b467', '#d2b467'],
            1 => ['#2196f3', '#EF4744', '#cfd8dc'],
            2 => ['#d2b467', '#d2b467', '#d2b467'],
            3 => ['#4c6968', '#4c6968', '#4c6968'],
            4 => ['#3f51b5', '#7986cb', '#c5cae9'],
            5 => ['#f59e2e', '#ffe100ff', '#00c77f'],
            6 => ['#3183ED', '#F59F2E', '#4CA24A'],
            'default' => ['#999999', '#cccccc', '#eeeeee'],
        ];

        $chartData = [];

        foreach ($allTags as $type => $tags) {
            $palette = $colorPalette[$type] ?? $colorPalette['default'];

            $labels = [];
            $finalColors = [];
            $chartData[$type] = [];

            if (in_array($type, [0,4])) { // tipos que terão barras duplas
                $totalData = [];
                $conversionRates = [];
                $colorsTotal = [];
                $colorsConversion = [];

                foreach ($tags as $index => $tag) {
                    $total = $tag->contacts_tags_count;
                    $resolved = $tag->resolved_contacts_count ?? 0;
                    $rate = $total > 0 ? round(($resolved / $total) * 100, 0) : 0;

                    $labels[] = $tag->name;
                    $totalData[] = $total;
                    $conversionRates[] = $rate;

                    $colorsTotal[] = $palette[$index % count($palette)];
                    $colorsConversion[] = '#5BC880';
                }

                $chartData[$type] = [
                    'labels' => $labels,
                    'datasets' => [
                        [
                            'label' => 'Total Leads',
                            'data' => $totalData,
                            'backgroundColor' => $colorsTotal,
                        ],
                        [
                            'label' => 'Taxa de Conversão (%)',
                            'data' => $conversionRates,
                            'backgroundColor' => $colorsConversion,
                        ],
                    ],
                ];
            } else {
                $data = [];
                foreach ($tags as $index => $tag) {
                    $labels[] = $tag->name;
                    $data[] = $tag->contacts_tags_count;
                    $finalColors[] = $palette[$index % count($palette)];
                }
                $chartData[$type] = [
                    'labels' => $labels,
                    'data' => $data,
                    'colors' => $finalColors,
                ];
            }
        }

        $this->dispatch('updateChart', $chartData);
    }

    #[On('updateFilters')]
    public function updateTotalLeads($filters)
    {
        $companyId = session('company_id');

        $query = KanbanTask::where('kanban_tasks.user_id', $companyId);
        $filterPeriod = $filters['filterPeriod'] ?? 'month';

        $start = null;
        $end   = null;
        switch ($filterPeriod) {
            case 'today':
                $start = now()->startOfDay();
                $end   = now()->endOfDay();
                break;
            case 'week':
                $start = now()->startOfWeek();
                $end   = now()->endOfWeek();
                break;
            case 'month':
                $start = now()->startOfMonth();
                $end   = now()->endOfMonth();
                break;
            case 'quarter':
                $start = now()->startOfQuarter();
                $end   = now()->endOfQuarter();
                break;
            case 'year':
                $start = now()->startOfYear();
                $end   = now()->endOfYear();
                break;
            case 'custom':
                $start = $filters['customStartDate'] ?? null;
                $end   = $filters['customEndDate'] ?? null;
                break;
        }

        if ($start && $end) {
            $query->whereBetween('updated_at', [$start, $end]);
        }

        if (!empty($filters['tag_id'])) {
            $query->when($this->tag_id,
                fn($q) => $q->whereHas('contact.tags',
                fn($q) => $q->whereIn('tag_id', $this->tag_id))
            );
        }

        $this->totalLeads = $query->count() ?? 0;

        if (session('kanbanBoardId')) {
            $tagId = $filters['tag_id'] ?? [];

            $this->kanbanColumns = KanbanColumn::query()
                ->where('kanban_board_id', $this->kanbanBoardId)
                ->withCount([
                    'kanbanColumnContacts' => function ($query) use ($start, $end, $tagId) {
                        if ($start && $end) {
                            $query->whereBetween('updated_at', [$start, $end]);
                        }

                        if ($tagId) {
                            $query->whereHas('contact.tags', function ($q) use ($tagId) {
                                $q->whereIn('tags.id', $tagId);
                            });
                        }
                    }
                ])
                ->orderBy('order')
                ->get();

            // if($this->kanbanBoardId) {
            //     $this->getAverageKanbanCustomHistory();
            // }
            $previous = null;

            $this->kanbanColumns = $this->kanbanColumns->map(function ($col) use (&$previous) {
                $col->contact_passed = KanbanHistory::where('previous_column_id', $col->id)->where('previous_column_type', 'App\Models\KanbanColumn')->count();
                $current = (int) $col->kanban_column_contacts_count;

                if (!empty($previous)) {
                    $col->conversion = $previous != 0
                        ? round(($col->contact_passed / $previous) * 100, 2)
                        : 0;
                } else {
                    $col->conversion = 0;
                }

                $previous = $col->contact_passed;

                return $col;
            });

            $this->totalLeads = $this->kanbanColumns->sum('kanban_column_contacts_count');
        }

    }

    #[On('updateFilters')]
    public function getFilter($filters)
    {
        $this->period = $filters;
        $this->updateKanbanBoard();
        $this->updateTotalLeads($filters);
    }

    public function updateKanbanBoard()
    {
        $filterPeriod = $this->period['filterPeriod'] ?? 'today';
        $start = null;
        $end = null;

        switch ($filterPeriod) {
            case 'today':
                $start = now()->startOfDay();
                $end   = now()->endOfDay();
                break;
            case 'week':
                $start = now()->startOfWeek();
                $end   = now()->endOfWeek();
                break;
            case 'month':
                $start = now()->startOfMonth();
                $end   = now()->endOfMonth();
                break;
            case 'quarter':
                $start = now()->startOfQuarter();
                $end   = now()->endOfQuarter();
                break;
            case 'year':
                $start = now()->startOfYear();
                $end   = now()->endOfYear();
                break;
            case 'custom':
                $start = $this->period['customStartDate'] ?? null;
                $end   = $this->period['customEndDate'] ?? null;
                break;
        }

        $this->kanbanColumns = KanbanColumn::query()
            ->where('kanban_board_id', $this->kanbanBoardId)
            ->withCount(['kanbanColumnContacts' => function ($query) use ($start, $end) {

                if ($start && $end) {
                    $query->whereBetween('updated_at', [$start, $end]);
                }

            }])
            ->orderBy('order')
            ->get();

        $this->totalLeads = $this->kanbanColumns->sum('kanban_column_contacts_count');

        if ($this->kanbanBoardId) {
            session()->put('kanbanBoardId', intval($this->kanbanBoardId));
        } else {
            session()->forget('kanbanBoardId');
        }
        $this->updateTotalLeads($this->period);
    }

    // public function getAverageKanbanCustomHistory()
    // {
    //     $companyId = session('company_id');

    //     if (!$this->kanbanBoardId) return;

    //     $results = DB::select("
    //         WITH entradas_consolidadas AS (
    //             SELECT
    //                 kb.id AS coluna_id,
    //                 kb.description AS nome_coluna,
    //                 kb.order AS ordem_coluna,
    //                 AVG(UNIX_TIMESTAMP(kh.created_at)) AS media_unix_entrada
    //             FROM kanban_history kh
    //             JOIN kanban_column kb ON kh.next_column_id = kb.id
    //             WHERE kh.company_id = :companyId
    //             AND kb.kanban_board_id = :boardId
    //             GROUP BY kb.id, kb.description, kb.order
    //         )
    //         SELECT
    //             atual.coluna_id AS id_origem,
    //             atual.nome_coluna AS nome_origem,
    //             proxima.nome_coluna AS nome_destino,
    //             ROUND((proxima.media_unix_entrada - atual.media_unix_entrada) / 60, 2) AS media_minutos
    //         FROM entradas_consolidadas atual
    //         JOIN entradas_consolidadas proxima ON proxima.ordem_coluna = atual.ordem_coluna + 1
    //     ", [
    //         'companyId' => $companyId,
    //         'boardId'   => $this->kanbanBoardId
    //     ]);

    //     $this->averages = [];
    //     foreach ($results as $row) {
    //         $this->averages[$row->id_origem] = [
    //             'from'    => $row->nome_origem,
    //             'to'  => $row->nome_destino,
    //             'media' => FormatMinutesToText::formatMinutesToText($row->media_minutos) ?? "Sem informação"
    //         ];
    //     }
    //     dump($this->averages);

    //     return $this->averages;
    // }

    public function render()
    {

        $company = Company::find(session('company_id'));

        if (!$company) {
            return view('livewire.companies.dash-mosaic', [
                'groupedTags' => [],
                'chartData' => [],
            ]);
        }

        // Query para buscar todas tags da compania
        $allTags = Tag::where('company_id', $company->id)
            ->where(function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('keyword', 'like', '%' . $this->search . '%');
            })
            ->withCount([
                'contactsTags',
                'contactsTags as resolved_contacts_count' => function ($query) {
                    $query->whereHas('contact.appointments', function ($q) {
                        $q->where('resolved_chat', 1)
                            ->where('active_followup', 0);
                    });
                }

            ])

            ->orderBy('type', 'asc')
            ->get()
            ->groupBy('type');

        // Cores para os graficos
        $colorPalette = [
            0 => ['#d2b467', '#d2b467', '#d2b467'],
            1 => ['#2196f3', '#EF4744', '#cfd8dc'],
            2 => ['#d2b467', '#d2b467', '#d2b467'],
            3 => ['#4c6968', '#4c6968', '#4c6968'],
            4 => ['#3f51b5', '#7986cb', '#c5cae9'],
            5 => ['#f59e2e', '#ffe100ff', '#00c77f'],
            6 => ['#3183ED', '#F59F2E', '#4CA24A'],
            'default' => ['#999999', '#cccccc', '#eeeeee'],
        ];

        // Formata os dados para o grafico
        $chartData = [];

        // Itera sobre os tipos de tags
        foreach ($allTags as $type => $tags) {
            $palette = $colorPalette[$type] ?? $colorPalette['default'];

            $labels = [];
            $finalColors = [];
            $chartData[$type] = [];

            if (in_array($type, [0,4])) { // tipos que terão barras duplas
                $totalData = [];
                $conversionRates = [];
                $colorsTotal = [];
                $colorsConversion = [];

                foreach ($tags as $index => $tag) {
                    $total = $tag->contacts_tags_count;
                    $resolved = $tag->resolved_contacts_count ?? 0;
                    $rate = $total > 0 ? round(($resolved / $total) * 100, 0) : 0;

                    $labels[] = $tag->name;
                    $totalData[] = $total;
                    $conversionRates[] = $rate;

                    $colorsTotal[] = $palette[$index % count($palette)];
                    $colorsConversion[] = '#5BC880';
                }

                $chartData[$type] = [
                    'labels' => $labels,
                    'datasets' => [
                        [
                            'label' => 'Total Leads',
                            'data' => $totalData,
                            'backgroundColor' => $colorsTotal,
                        ],
                        [
                            'label' => 'Taxa de Conversão (%)',
                            'data' => $conversionRates,
                            'backgroundColor' => $colorsConversion,
                        ],
                    ],
                ];
            } else {
                $data = [];
                foreach ($tags as $index => $tag) {
                    $labels[] = $tag->name;
                    $data[] = $tag->contacts_tags_count;
                    $finalColors[] = $palette[$index % count($palette)];
                }
                $chartData[$type] = [
                    'labels' => $labels,
                    'data' => $data,
                    'colors' => $finalColors,
                ];
            }
        }

        $this->kanbans = KanbanBoard::where('company_id', $company->id)->get();

        return view('livewire.companies.dash-mosaic', [
            'groupedTags' => $allTags,
            'chartData' => $chartData,
            'kanbans' => $this->kanbans
        ]);
    }
}
