<?php

namespace App\Livewire\FollowJourney;

use App\Models\Journey;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Carbon\CarbonInterval;

class ReportDetails extends Component
{
    public $journeyId;
    public $journey;
    public $funnelData = [];
    public $chartData = []; 

    public function mount($journeyId)
    {
        $this->journeyId = $journeyId;
        $this->loadReport();
    }

    protected $listeners = ['loadReport'];
    
    public function loadReport()
    {
        $this->journey = Journey::with('followUpMessages')->find($this->journeyId);
        $journeyId = $this->journey->id;
        $companyId = session('company_id');

        // 1. Contatos que entraram na jornada
        $entered = DB::table('messages as m')
            ->where('m.company_id', $companyId)
            ->where('m.is_message_by_contact', 0)
            ->whereNotNull('m.follow_up_id')
            ->whereExists(function ($q) use ($journeyId) {
                $q->select(DB::raw(1))
                ->from('follow_up_messages as fum')
                ->where('fum.journey_id', $journeyId)
                ->where(function ($q2) {
                    $q2->whereColumn('m.templates_meta_id', 'fum.templates_meta_id')
                        ->orWhereColumn('m.templates_evo_id', 'fum.templates_evo_id');
                });
            })
            ->distinct('m.contact_id')
            ->count('m.contact_id');

        // 2. Passos do funil
        $steps = DB::table('messages as m')
            ->selectRaw('fum.id, COUNT(DISTINCT m.contact_id) as total')
            ->join('follow_up_messages as fum', function ($join) use ($journeyId) {
                $join->where('fum.journey_id', $journeyId)
                    ->where(function ($q) {
                        $q->whereColumn('m.templates_meta_id', 'fum.templates_meta_id')
                        ->orWhereColumn('m.templates_evo_id', 'fum.templates_evo_id');
                    });
            })
            ->where('m.company_id', $companyId)
            ->where('m.is_message_by_contact', 0)
            ->whereNotNull('m.follow_up_id')
            ->groupBy('fum.id')
            ->pluck('total', 'fum.id');

            $stepsData = [];
            foreach ($this->journey->followUpMessages as $index => $fum) {
                if (!empty($steps[$fum->id])) {
                    $stepsData['step' . ($index + 1)] = $steps[$fum->id];
                }
            }

        // 3. Contatos que responderam (Convertidos)
        $convertedQuery = DB::table('messages as m_sent')
            ->where('m_sent.company_id', $companyId)
            ->where('m_sent.is_message_by_contact', 0)
            ->whereNotNull('m_sent.follow_up_id')
            ->whereExists(function ($q) use ($journeyId) {
                $q->select(DB::raw(1))
                ->from('follow_up_messages as fum')
                ->where('fum.journey_id', $journeyId)
                ->where(function ($q2) {
                    $q2->whereColumn('m_sent.templates_meta_id', 'fum.templates_meta_id')
                        ->orWhereColumn('m_sent.templates_evo_id', 'fum.templates_evo_id');
                });
            })
            ->whereExists(function ($q) {
                $q->select(DB::raw(1))
                ->from('messages as m_reply')
                ->whereColumn('m_reply.contact_id', 'm_sent.contact_id')
                ->whereColumn('m_reply.created_at', '>', 'm_sent.created_at')
                ->where('m_reply.is_message_by_contact', 1);
            });


        $converted = (clone $convertedQuery)
            ->distinct('m_sent.contact_id')
            ->count('m_sent.contact_id');


        $avgTimeSecondsToConvert = (clone $convertedQuery)
            ->selectRaw('
                AVG(
                    (
                        SELECT TIMESTAMPDIFF(
                            SECOND,
                            m_sent.created_at,
                            MIN(m_reply.created_at)
                        )
                        FROM messages m_reply
                        WHERE m_reply.contact_id = m_sent.contact_id
                        AND m_reply.created_at > m_sent.created_at
                        AND m_reply.is_message_by_contact = 1
                    )
                ) as avg_diff
            ')
            ->value('avg_diff');

        $avgTimeReadable = null;
        if ($avgTimeSecondsToConvert) {
            $avgTimeReadable = CarbonInterval::seconds($avgTimeSecondsToConvert)
                ->cascade()
                ->forHumans(['short' => true]);
        }

        $this->funnelData = array_merge([
            'entered' => $entered,
            'converted' => $converted,
            'avg_time' => $avgTimeReadable
        ], $stepsData);

        // Monta os dados para o gráfico
        $labels = ['Entraram'];
        $data = [$this->funnelData['entered']];

        foreach ($this->funnelData as $key => $value) {
            if (str_starts_with($key, 'step')) {
                $stepNumber = str_replace('step', '', $key);
                $labels[] = 'Passo ' . $stepNumber;
                $data[] = $value;
            }
        }

        $labels[] = 'Converteram';
        $data[] = $this->funnelData['converted'];

        $this->chartData = [
            'labels' => $labels,
            'data' => $data,
        ];

    }

    public function render()
    {
        return view('livewire.follow-journey.report-details');
    }
}
