<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Question;
use App\Models\Tag;
use App\Services\OpenAI\AssistantService;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('companies.questions.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.questions.create_edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required',
            'response' => 'required',
        ], [
            'question.required' => 'Questão é obrigatório',
            'response.required' => 'A resposta é obrigatória',
        ]);

        $companyId = session('company_id');
        $company = Company::find($companyId);
        Question::create([
            'question' => $request->question,
            'response' => $request->response,
            'company_id' => $companyId,
        ]);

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
        $question = Question::find($id);

        return view('companies.questions.create_edit', compact('question'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $question = Question::findOrFail($id);

        $request->validate([
            'question' => 'required',
            'response' => 'required',
        ], [
            'question.required' => 'Questão é obrigatório',
            'response.required' => 'A resposta é obrigatória',
        ]);

        $question->question = $request->question;
        $question->response = $request->response;
        $question->save();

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
