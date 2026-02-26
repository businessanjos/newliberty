<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Objection;
use App\Services\OpenAI\AssistantService;
use Illuminate\Http\Request;

class ObjectionsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('companies.objections.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.objections.create_edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'objection' => 'required',
            'response' => 'required',
        ], [
            'objection.required' => 'Objeção é obrigatório',
            'response.required' => 'A resposta é obrigatória',
        ]);

        $companyId = session('company_id');

        Objection::create([
            'objection' => $request->objection,
            'response' => $request->response,
            'company_id' => $companyId,
        ]);

        $company = Company::find($companyId);
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }

        return redirect()->route('ai-training.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // não utilizado
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $objection = Objection::find($id);

        return view('companies.objections.create_edit', compact('objection'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $objection = Objection::findOrFail($id);

        $request->validate([
            'objection' => 'required',
            'response' => 'required',
        ], [
            'objection.required' => 'Questão é obrigatório',
            'response.required' => 'A resposta é obrigatória',
        ]);

        $objection->objection = $request->objection;
        $objection->response = $request->response;
        $objection->save();

        $companyId = session('company_id');
        $company = Company::find($companyId);
        
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }

        return redirect()->route('ai-training.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Utiliazando pelo livewire
    }

}
