<?php

namespace App\Livewire\Companies;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Modules\Contacts\Models\Contact;
use Modules\Wpbox\Models\Message;

class Insights extends Component
{

    public $waitingCount;
    public $averageTimeByTag;
    public $waitingLeadNamesTooltip;

    public function placeholder()
    {
        return view('placeholders.companies.insights');
    }

    public function mount()
    {
        $companyId = session('company_id');

        $eightHoursAgo = Carbon::now()->subHours(8);

        $waitingContacts = Message::where('company_id', $companyId)
            ->whereHas('contact', function ($query) {
                $query->where('score_mosaic', '>=', 90);
            })
            ->where('is_message_by_contact', 1)
            ->whereIn('id', function ($query) {
                $query->selectRaw('MAX(id)')
                    ->from('messages')
                    ->groupBy('contact_id');
            })
            ->where('created_at', '<=', $eightHoursAgo)
            ->get();

        $this->waitingCount = $waitingContacts->count();
        $this->waitingLeadNamesTooltip = $waitingContacts
            ->pluck('contact.name')
            ->implode(', ');

        $averageTimeByTag = DB::select('
                    WITH ranked_respostas AS (
                        SELECT
                            m1.id AS lead_id,
                            m1.contact_id,
                            TIMESTAMPDIFF(MINUTE, m1.created_at, m2.created_at) AS diff_minutos,
                            ROW_NUMBER() OVER (PARTITION BY m1.id ORDER BY m2.created_at ASC) AS rn
                        FROM messages m1
                        JOIN messages m2
                        ON m1.contact_id = m2.contact_id
                        AND m2.is_message_by_contact = 0
                        AND m2.created_at > m1.created_at
                        WHERE m1.is_message_by_contact = 1
                        AND m1.company_id = ?
                    )
                    SELECT
                        t.name AS tag_name,
                        AVG(r.diff_minutos) AS tempo_medio_primeira_resposta
                    FROM ranked_respostas r
                    JOIN contacts c ON c.id = r.contact_id
                    JOIN contacts_tags ct ON ct.contact_id = c.id
                    JOIN tags t ON t.id = ct.tag_id
                    WHERE r.rn = 1
                    GROUP BY t.name
                    ORDER BY tempo_medio_primeira_resposta ASC;
                ', [$companyId]);
                // Pega o primeiro registro do resultado (menor tempo médio)
        $averageTimeByTag = $averageTimeByTag[0] ?? null;

        $this->averageTimeByTag = $averageTimeByTag->tag_name ?? '';
    }

    public function render()
    {
        return view('livewire.companies.insights');
    }
}
