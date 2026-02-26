<?php

namespace App\Livewire\Companies;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class AverageTime extends Component
{
    public $averageTime;
    public array $tag_id = [];

    public function placeholder()
    {
        return view('placeholders.companies.average-time');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';
        $companyId = session('company_id');

        if (isset($filters['tag_id'])) {
            $this->tag_id = $filters['tag_id'];
        }

        $hasTags = !empty($this->tag_id);

        // placeholders para IN (...)
        $placeholders = $hasTags
            ? implode(',', array_fill(0, count($this->tag_id), '?'))
            : null;

        // datas
        $startDate = match ($filters['filterPeriod']) {
            'today'   => now()->startOfDay(),
            'week'    => now()->startOfWeek(),
            'month'   => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            'year'    => now()->startOfYear(),
            'custom'  => $filters['customStartDate'] ?? null,
            default   => null,
        };

        $endDate = $filters['filterPeriod'] === 'custom'
            ? ($filters['customEndDate'] ?? null)
            : null;

        // ================= QUERY BASE =================
        $sql = "
            WITH first_message_user AS (
                SELECT m.contact_id, MIN(m.created_at) AS first_m
                FROM messages m
                " . ($hasTags ? "JOIN contacts_tags ct ON ct.contact_id = m.contact_id" : "") . "
                WHERE m.company_id = ?
                AND m.is_message_by_contact = 1
                " . ($hasTags ? "AND ct.deleted_at IS NULL AND ct.tag_id IN ($placeholders)" : "") . "
                GROUP BY m.contact_id
            ),
            first_response_user AS (
                SELECT m.contact_id, MIN(m.created_at) AS first_r
                FROM messages m
                " . ($hasTags ? "JOIN contacts_tags ct ON ct.contact_id = m.contact_id" : "") . "
                WHERE m.company_id = ?
                AND m.is_message_by_contact = 0
                " . ($hasTags ? "AND ct.deleted_at IS NULL AND ct.tag_id IN ($placeholders)" : "") . "
                GROUP BY m.contact_id
            )
            SELECT FLOOR(AVG(TIMESTAMPDIFF(SECOND, first_m, first_r))) AS avg_resp
            FROM first_message_user m
            JOIN first_response_user r ON m.contact_id = r.contact_id
        ";

        if ($startDate && $endDate) {
            $sql .= " WHERE first_m BETWEEN ? AND ? ";
        } elseif ($startDate) {
            $sql .= " WHERE first_m >= ? ";
        }

        // ================= BINDS =================
        $bindings = [$companyId];

        if ($hasTags) {
            $bindings = array_merge($bindings, $this->tag_id);
        }

        $bindings[] = $companyId;

        if ($hasTags) {
            $bindings = array_merge($bindings, $this->tag_id);
        }

        if ($startDate && $endDate) {
            $bindings[] = $startDate;
            $bindings[] = $endDate;
        } elseif ($startDate) {
            $bindings[] = $startDate;
        }

        // ================= EXEC =================
        $response = DB::selectOne($sql, $bindings);

        $this->averageTime = $response?->avg_resp
            ? CarbonInterval::seconds($response->avg_resp)
                ->cascade()
                ->forHumans(['parts' => 2])
            : 'Sem informação';
    }

    public function mount()
    {
        $this->getInfos([]);
    }

    public function render()
    {
        return view('livewire.companies.average-time');
    }
}
