<?php

namespace App\Livewire\TrainingAi;

use App\Models\Company;
use App\Models\Establishment;
use App\Models\Objection;
use App\Models\Personalitie;
use App\Models\PersonalitiesNiche;
use App\Models\Question;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {

        $items = [
            ['id' => 1, 'title' => 'Estabelecimentos', 'disabled' => false, 'color' => 'info'],  // 0
            ['id' => 2, 'title' => 'Dados da empresa/ produto', 'disabled' => true, 'color' => 'light'], // 1
            ['id' => 3, 'title' => 'Duvidas', 'disabled' => true, 'color' => 'light'], // 3
            ['id' => 4, 'title' => 'Objeções', 'disabled' => true, 'color' => 'light'], // 4
        ];

        $company = Company::find(session('company_id'));

        if (!auth()->user()->hasRole('admin')) {
            $nicheId = $company->niche_id;
            $personalitieNiche = PersonalitiesNiche::where('niche_id', $nicheId)->get();
            $personalities = Personalitie::whereIn('id', $personalitieNiche->pluck('personality_id'))->get();
        }

        $personalToken = $company->getConfig('plain_token');

        if (is_null($company)) {
            return abort(404);
        }
        $allEstablishments = Establishment::with('agenda')->where('company_id', session('company_id'))->get();
        $agendas = Establishment::whereHas('agenda')->where('company_id', session('company_id'))->get();
        $numAgendas = sizeof($agendas);

        // se existir estabelecimentos e agendas cadastradas liberar dados da empresa / produto
        if ($allEstablishments->count() > 0 && $numAgendas > 0) {
            $items[0]['color'] = 'success';
            $items[1]['disabled'] = false;
            $items[1]['color'] = 'info';
        }

        // se existir dados da empresa / produto liberar regras de follow up
        if ($company->openai_assistant_id != null) {
            $items[1]['color'] = 'success';
            $items[2]['disabled'] = false;
            $items[2]['color'] = 'info';
            $items[3]['disabled'] = false;
            $items[3]['color'] = 'info';
        }

        $objections = Objection::where('company_id', $company->id)->get();

        if ($objections->count() > 0) {
            $items[2]['color'] = 'success';
        }

        return view('livewire.training-ai.index', compact('company', 'items', 'personalities', 'personalToken'));
    }
}
