<?php

namespace App\Livewire\Companies;

use Carbon\CarbonInterval;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Isolate;
use Livewire\Attributes\On;
use Livewire\Component;

#[Isolate]
class CicleAvg extends Component
{
    public $avgGeral;
    public array $tag_id = [];

    public function placeholder()
    {
        return view('placeholders.companies.cicle-avg');
    }

    #[On('updateFilters')]
    public function getInfos($filters)
    {
        $filters['filterPeriod'] = $filters['filterPeriod'] ?? 'today';

        if (isset($filters['tag_id'])) {
            $this->tag_id = $filters['tag_id'];
        }

        $companyId = session('company_id');
        $hasTags   = !empty($this->tag_id);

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

        // ================= QUERY =================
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
            appointment AS (
                SELECT c.id AS contact_id, MIN(ag.created_at) AS first_ag
                FROM establishment_ag_appointments ag
                JOIN contacts c ON c.id = ag.contact_id
                " . ($hasTags ? "JOIN contacts_tags ct ON ct.contact_id = c.id" : "") . "
                WHERE c.company_id = ?
                " . ($hasTags ? "AND ct.deleted_at IS NULL AND ct.tag_id IN ($placeholders)" : "") . "
                GROUP BY c.id
            )
            SELECT FLOOR(AVG(TIMESTAMPDIFF(SECOND, first_m, first_ag))) AS avg_appointment
            FROM appointment ag
            JOIN first_message_user m ON ag.contact_id = m.contact_id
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

        $this->avgGeral = $response?->avg_appointment
            ? CarbonInterval::seconds($response->avg_appointment)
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
        return view('livewire.companies.cicle-avg');
    }
}
