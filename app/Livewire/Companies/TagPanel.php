<?php

namespace App\Livewire\Companies;

use App\Models\Tag;
use Livewire\Component;

class TagPanel extends Component
{
    public $viewMode = 'table';
    public $days = 30;
    public $orderBy = 'quantity';
    public $selectedTags = [];


    public function changeViewMode($mode) { $this->viewMode = $mode; }
    public function setDays($qtdDias) { $this->days = $qtdDias; }
    public function setOrder($order) { $this->orderBy = $order; }


    /**
     * Calcula a variação percentual entre dois períodos
     * @param int $currentCount Contagem do período atual
     * @param int $previousCount Contagem do período anterior
     * @return array ['percentage' => float, 'type' => 'positive'|'negative'|'neutral']
     */
    private function calculateVariation($currentCount, $previousCount)
    {
        if ($previousCount == 0) {
            if ($currentCount == 0) {
                return ['percentage' => 0, 'type' => 'neutral'];
            }
            return ['percentage' => 100, 'type' => 'positive'];
        }

        $percentage = (($currentCount - $previousCount) / $previousCount) * 100;

        if ($percentage > 0) {
            $type = 'positive';
        } elseif ($percentage < 0) {
            $type = 'negative';
        } else {
            $type = 'neutral';
        }

        return ['percentage' => round($percentage, 2), 'type' => $type];
    }

    public function render()
    {
        $companyId = session('company_id');
        $dataLimite = now()->subDays($this->days);
        $dataAnteriorLimite = now()->subDays($this->days * 2);

        // Rótulos legíveis dos períodos comparados (ex: 16/02/2026 – 23/02/2026)
        $currentStartLabel = $dataLimite->copy()->format('d/m/Y');
        $currentEndLabel = now()->format('d/m/Y');
        $previousStartLabel = $dataAnteriorLimite->copy()->format('d/m/Y');
        $previousEndLabel = $dataLimite->copy()->subDay()->format('d/m/Y');

        $variationPeriodsLabel = "{$currentStartLabel} — {$currentEndLabel} vs {$previousStartLabel} — {$previousEndLabel}";

        $availableTags = Tag::where('company_id', $companyId)
            ->orderBy('name')
            ->get(['id', 'name']);


        $filtroPeriodo = function ($query) use ($dataLimite) {
            $query->where('created_at', '>=', $dataLimite);
        };

        $filtroPeriodoAnterior = function ($query) use ($dataAnteriorLimite, $dataLimite) {
            $query->where('created_at', '>=', $dataAnteriorLimite)
                  ->where('created_at', '<', $dataLimite);
        };

        $aplicarFiltroTags = function($query) {
            if (!empty($this->selectedTags)) {
                $query->whereIn('id', $this->selectedTags);
            }
        };

        $allTagsCount = Tag::where('company_id', $companyId)
            ->tap($aplicarFiltroTags) // Aplica o filtro de tags se houver
            ->count();

        $mostUsedTag = Tag::where('company_id', $companyId)
            ->tap($aplicarFiltroTags) // Se selecionar 1 tag, ela será a "mais usada"
            ->withCount(['contactsTags' => $filtroPeriodo])
            ->orderBy('contacts_tags_count', 'desc')
            ->first();

        $lessUsedTag = Tag::where('company_id', $companyId)
            ->tap($aplicarFiltroTags)
            ->withCount(['contactsTags' => $filtroPeriodo])
            ->orderBy('contacts_tags_count', 'asc')
            ->first();

        // LISTA/TABELA

        $query = Tag::where('company_id', $companyId)
            ->tap($aplicarFiltroTags) // <--- O filtro entra aqui
            ->withCount('contactsTags as total_count')
            ->withCount(['contactsTags' => $filtroPeriodo])
            ->withCount(['contactsTags as previous_period_count' => $filtroPeriodoAnterior]);

        // Ordenação
        switch ($this->orderBy) {
            case 'growth': $query->orderBy('contacts_tags_count', 'desc'); break;
            case 'drop':   $query->orderBy('contacts_tags_count', 'asc'); break;
            default:       $query->orderBy('total_count', 'desc'); break;
        }

        $tagsRaw = $query->get();

        // Calcula variação para cada tag
        $tags = $tagsRaw->map(function ($tag) {
            $currentCount = $tag->contacts_tags_count ?? 0;
            $previousCount = $tag->previous_period_count ?? 0;
            $variation = $this->calculateVariation($currentCount, $previousCount);

            $tag->variation_percentage = $variation['percentage'];
            $tag->variation_type = $variation['type'];

            return $tag;
        });

        return view('livewire.companies.tag-panel', [
            'tags' => $tags,
            'availableTags' => $availableTags,
            'allTagsCount' => $allTagsCount,
            'mostUsedTag' => $mostUsedTag,
            'lessUsedTag' => $lessUsedTag,
            'variationPeriods' => $variationPeriodsLabel,
        ]);
    }
}
