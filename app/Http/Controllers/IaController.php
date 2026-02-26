<?php

namespace App\Http\Controllers;

use App\Helpers\OpenAiHelper;
use App\Models\Company;
use App\Models\CompanyNiche;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\CompanyAssistantRequest;
use App\Models\Establishment;
use App\Services\OpenAI\AssistantService;
use App\Models\Personalitie;
use App\Models\PersonalitiesNiche;

class IaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        $company = Company::with('establishments')->find(session('company_id'));
        if (!auth()->user()->hasRole('admin')) {
            $nicheId = $company->niche_id;
            $personalitieNiche = PersonalitiesNiche::where('niche_id', $nicheId)->get();
            $personalities = Personalitie::whereIn('id', $personalitieNiche->pluck('personality_id'))->get();
        }

        if (is_null($company)) {
            return abort(404);
        }

        $allEstablishments = Establishment::with('agenda')->where('company_id', session('company_id'))->get();
        $agendas = Establishment::whereHas('agenda')->where('company_id', session('company_id'))->get();
        $numAgendas = sizeof($agendas);

        if (is_null($allEstablishments) || sizeof($company->establishments) == 0 || $numAgendas == 0) {
            return redirect()->route('ai-training.index');
        }

        return view('ia.index', compact('company', 'nicheId', 'personalities'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Company  $company
     */
    public function update(CompanyAssistantRequest $request): RedirectResponse
    {
        $company = Company::find(session('company_id'));
       
        if (is_null($company)) {
            return abort(404);
        }

        try {
            DB::beginTransaction();

            $personality = Personalitie::find($request->personality_id);
            $company->update(
               
                [
                    'name' => $request->company_name,
                    'ai_config' => [
                        'name' => $request->name,
                        'link_schedule' => $request->link_schedule,
                        'methods' => $request->methods ?? null,
                        'price' => $request->price ?? null,
                        'treatment_price' => $request->treatment_price ?? null,
                        'doctor' => $request->doctor ?? null,
                        'description' => $request->description,
                        'lead_profile' => $request->lead_profile,
                        'instructions' => $request->instructions,
                        'address' => $request->address,
                        'business_hours' => $request->business_hours,
                    ],
                ]
            );

            if (is_null($company->openai_assistant_id)) {
                $company->personality_id = $personality->id;
                $company->ai_prompt = $personality->prompt;
                $company->save();
                $assistant = (new AssistantService)->createCompanyAssistant($company, $company->getPromptAttribute());
                $company->update([
                    'openai_assistant_id' => $assistant,
                ]);
            } else {
                (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
            }

            DB::commit();

            return redirect()->route('ai-training.index')->with('success', __('Configurações da IA atualizadas com sucesso.'));
        } catch (\Throwable $th) {
            dump($th);
            DB::rollBack();
            return redirect()->route('ai-training.index')->with('error', 'Houve um erro ao registrar as informações no assistente IA');
        }


        /*         if ($request->upload_file) {
            foreach ($request->upload_file as $file) {
                $path = $file->store('OpenAIFiles', 'public_uploads');

                $storedFile = $item->files()->create([
                    'name' => $file->getClientOriginalName(),
                    'url' => $path
                ]);

                $this->openAI->uploadFile($storedFile, $item);
            }
        }
        */
    }

    private function handlePrompt(Company $company, Request $request)
    {
        $niche = CompanyNiche::find($request->niche_id);
        $configs = $company->ai_config;

        $variaveis = [
            '__EMPRESA__' => $company->name,
            '__NOMEAI__' => $configs->name_ai ?? "",
            '__METODOS__' => $configs->methods ?? "",

            '__SOBRE__' => $configs->about_us ?? "",
            '__PRECOCONSULTA__' => $configs->price ?? "",
            '__PRECOTRATAMENTO__' => $configs->treatment_price ?? "",
            '__DOUTOR__' => $configs->doctor ?? "",
        ];

        return str_replace(array_keys($variaveis), array_values($variaveis), $niche->prompt);
    }
}
