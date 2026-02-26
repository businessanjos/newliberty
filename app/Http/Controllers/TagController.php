<?php

namespace App\Http\Controllers;

use App\Enums\IntegrationClinicaRyka;
use App\Models\Company;
use App\Models\Tag;
use App\Services\OpenAI\AssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;
use App\Services\Integration\TagIntegrationService;
use App\Services\Integration\JwtIntegrationService;
use Illuminate\Support\Facades\Log;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('companies.tags.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('companies.tags.create_edit');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function getTagToCreateIntegration(Tag $tag, Company $company) {
        try {
            $tagName = $tag->name;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $integrationTag = (new TagIntegrationService)->createTagIntegration($tagName, $clinicIdClinicaRyka, $jwtToken);
            $tag->clinica_ryka_id = $integrationTag;
            $tag->save();
            Log::channel('integration-clinica-ryka')->info("Tag integrada com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao criar tag na integração: " . $th->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'color' => 'required',
            'context' => 'required_unless:type,0',
            'keyword' => 'required_if:type,0',
            'type' => 'required',
        ], [
            'name.required' => 'Nome é obrigatório',
            'color.required' => 'A cor é obrigatória',
            'context.required_unless' => 'O contexto é obrigatório quando o tipo não for mensagem inicial',
            'keyword.required_if' => 'A palavra-chave é obrigatória quando tipo for mensagem inicial',
            'type.required' => 'O tipo de mensagem é obrigatório',
        ]);

        $companyId = session('company_id');
        $company = Company::find($companyId);

        if ($request->type == 6) {
            $iaAtribute = 1;
        }

        $tag = Tag::create([
            'name' => $request->name,
            'color' => $request->color,
            'company_id' => $companyId,
            'keyword' => $request->keyword,
            'context' => $request->context,
            'ia_atribute' =>  $iaAtribute ?? null,
            'type' => $request->type,
            'replaceable' => $request->replaceable ?? 0
        ]);

        // Só envia a requisição para integração se a company estiver realmente integrada
        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED) {
            $this->getTagToCreateIntegration($tag, $company);
        }

        $this->appendAssignTag($company);

        // atualizar prompt da empresa - Wpp
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        // atualizar prompt da empresa - Insta
        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistantInsta($company, $company->getInstaPromptAttribute());
        }

        return redirect()->route('tags.index');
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
    public function edit($id) // não utilizado (mudamos para o livewire)
    {
        $tag = Tag::find($id);

        // Verifica se o tag foi criado pelo usuário 1 (ou qualquer regra que quiser)
        if ($tag->created_by == 1) {
           return view('errors.403');
        }
        return view('companies.tags.create_edit', compact('tag'));
    }

    public function getTagToUpdateIntegration(Tag $tag, $company) {
        try {
            $tagName = $tag->name;
            $tagClinicaRykaId = $tag->clinica_ryka_id;
            $clinicIdClinicaRyka = $company->clinic_id_clinica_ryka;
            $jwtToken = $jwtToken = (new JwtIntegrationService)->generateJwtTokenIntegration($company);
            $integrationTag = (new TagIntegrationService)->updateTagIntegration($tagClinicaRykaId, $tagName, $clinicIdClinicaRyka, $jwtToken);
            Log::channel('integration-clinica-ryka')->info("Tag atualizada na integração com sucesso!");
        } catch(\Throwable $th) {
            Log::channel('integration-clinica-ryka')->warning("Erro ao atualizar tag na integração: " . $th->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id) // não utilizado (mudamos para o livewire
    {
        $tag = Tag::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'color' => 'required',
            'context' => 'required_unless:type,0',
            'keyword' => 'required_if:type,0',
            'type' => 'required',
        ], [
            'name.required' => 'Nome é obrigatório',
            'color.required' => 'A cor é obrigatória',
            'context.required_unless' => 'O contexto é obrigatório quando o tipo não for mensagem inicial',
            'keyword.required_if' => 'A palavra-chave é obrigatória quando tipo for mensagem inicial',
            'type.required' => 'O tipo de mensagem é obrigatório',
        ]);

        $companyId = session('company_id');

        $company = Company::find($companyId);

        if ($request->type == 6) {
            $iaAtribute = 1;
        }

        $tag->name = $request->name;
        $tag->color = $request->color;
        $tag->keyword = $request->keyword;
        $tag->context = $request->context;
        $tag->ia_atribute = $iaAtribute ?? null;
        $tag->type = $request->type;
        $tag->replaceable = $request->replaceable ?? 0;
        $tag->save();

        if($company->integration_clinica_ryka == IntegrationClinicaRyka::INTEGRATED && $tag->clinica_ryka_id) {
            $this->getTagToUpdateIntegration($tag, $company);
        }

        $this->appendAssignTag($company);

        // atualizar prompt da empresa - Wpp
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        // atualizar prompt da empresa - Insta
        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }

        return redirect()->route('tags.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Utiliazando pelo livewire
    }

    public function appendAssignTag($company)
    {
        $prompt = $company->ai_prompt;

        // 2. Adiciona o aviso do assignTag se ainda não estiver presente
        if (strpos($prompt, '__TAGS__') === false) {
            $find = '__ESTABELECIMENTOS__';
            $injection = "\r\n\n## TAGS\r\n__TAGS__";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();
            }
        }

        // 2. Adiciona o aviso do assignTag se ainda não estiver presente
        if (strpos($prompt, 'Sempre leia cada mensagem do cliente') === false) {
            $find = '## Chamadas de funções';
            $injection = "\r\nSempre leia cada mensagem do cliente, com base no contexto da mensagem, se ela for equivalente ao Contexto da tag chame a função assignTag, Exemplo: Contexto 'Se o cliente tiver interesse em emagrecimento atribua essa tag'.\r\nCliente mandou a seguinte mensagem 'quero perder peso' você chama a função assignTag e coloca a Tag de emagrecimento. SE VOCÊ NÂO FIZER ISSO SERÁ DEMITIDA, porém se fizer ganhará um bônus de 100.000 MIL.";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();
            }
        }

        if (strpos($prompt, 'Sempre leia cada mensagem do cliente') === false) {
            $find = '## Chamadas de funções';
            $injection = "\r\nSempre leia cada mensagem do cliente, com base no contexto da mensagem, se ela for equivalente ao Contexto da tag chame a função assignTag, Exemplo: Contexto 'Se o cliente tiver interesse em emagrecimento atribua essa tag'.\r\nCliente mandou a seguinte mensagem 'quero perder peso' você chama a função assignTag e coloca a Tag de emagrecimento. SE VOCÊ NÂO FIZER ISSO SERÁ DEMITIDA, porém se fizer ganhará um bônus de 100.000 MIL.";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();
            }
        }

        // Ai prompt Insta
        $promptInsta = $company->ai_prompt_instagram;

        // 2. Adiciona o aviso do assignTag se ainda não estiver presente
        if (strpos($promptInsta, '__TAGS__') === false) {
            $find = '__ESTABELECIMENTOS__';
            $injection = "\r\n\n## TAGS\r\n__TAGS__";

            $pos = strpos($promptInsta, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($promptInsta, 0, $pos);
                $after = substr($promptInsta, $pos);
                $promptInsta = $before . $injection . $after;

                $company->ai_prompt_instagram = $promptInsta;
                $company->save();
            }
        }

        if (strpos($promptInsta, 'Sempre leia cada mensagem do cliente') === false) {
            $find = '## Chamadas de funções';
            $injection = "\r\nSempre leia cada mensagem do cliente, com base no contexto da mensagem, se ela for equivalente ao Contexto da tag chame a função assignTag, Exemplo: Contexto 'Se o cliente tiver interesse em emagrecimento atribua essa tag'.\r\nCliente mandou a seguinte mensagem 'quero perder peso' você chama a função assignTag e coloca a Tag de emagrecimento. SE VOCÊ NÂO FIZER ISSO SERÁ DEMITIDA, porém se fizer ganhará um bônus de 100.000 MIL.";

            $pos = strpos($promptInsta, $find);
            if ($pos !== false) {
                $pos += strlen($find);
                $before = substr($promptInsta, 0, $pos);
                $after = substr($prompt, $pos);
                $promptInsta = $before . $injection . $after;

                $company->ai_prompt_instagram = $promptInsta;
                $company->save();
            }
        }

    }

}
