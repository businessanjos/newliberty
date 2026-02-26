<?php

namespace App\Http\Controllers;

use App\Models\Template;
use App\Models\TemplateType;
use App\Models\TemplateChannel;
use App\Enums\TemplateTypesEnum;
use App\Enums\TemplateChannelsEnum;
use App\Enums\TemplateCategoriesEnum;
use App\Http\Requests\EditTemplateEvoRequest;
use App\Services\Meta\TemplateService;
use App\Http\Requests\TemplateRequest;
use App\Models\TemplatesEvo;
use App\Models\TemplatesMeta;
use App\Services\Meta\TemplateEvoService;

class TemplateController extends Controller
{
    public function __construct(protected TemplateService $templateService, protected TemplateEvoService $templateEvoService)
    {}

    public function create()
    {
        $hasDate = [TemplateTypesEnum::APPOINTMENT_REMINDER->value, TemplateTypesEnum::APPOINTMENT_CONFIRMATION->value];

        return view('template.create', [
            'types' => auth()->user()->hasRole('staff') && auth()->user()->manager == 0 ? TemplateType::where('id', TemplateTypesEnum::QUICK_MESSAGES->value)->get() :  TemplateType::all(),
            'channels' => TemplateChannel::all(),
            'channel_official' => TemplateChannelsEnum::WHATSAPP_OFICIAL,
            'categories' => TemplateCategoriesEnum::cases(),
            'hasDate' => $hasDate
        ]);
    }

    public function store(TemplateRequest $request)
    {
        try {
            if($request->channelMessage == TemplateChannelsEnum::WHATSAPP_EVOLUTION->value){
                $request->merge(['user_id' => auth()->user()->id]);
                $this->templateEvoService->createTemplate($request->all());
            }
            if($request->channelMessage == TemplateChannelsEnum::WHATSAPP_OFICIAL->value){
                $request->merge(['user_id' => auth()->user()->id]);
                $this->templateService->createTemplate($request->all());
            }
            return redirect()->route('templates.index')->with('success', 'Template cadastrado com sucesso!');
        } catch (\Throwable $th) {
            dump($th);
            return redirect()->route('templates.create')->with('error', 'Houve um erro ao cadastrar o seu template!');
        }
    }

    public function index()
    {
        return view('template.index');
    }

    public function edit(TemplatesEvo $template)
    {
        if($template->company_id != session('company_id'))
        {
            return redirect()->back();
        }

        $hasDate = [TemplateTypesEnum::APPOINTMENT_REMINDER->value, TemplateTypesEnum::APPOINTMENT_CONFIRMATION->value];

        return view('template.edit', [
            'types' => TemplateType::all(),
            'hasDate' => $hasDate,
            'templateEvo' => $template
        ]);
    }

    public function update(TemplatesEvo $template, EditTemplateEvoRequest $request)
    {
        if($template->company_id != session('company_id'))
        {
            return redirect()->back();
        }

        try {
            $this->templateEvoService->updateTemplate($request->all(), $template);
            return redirect()->route('templates.edit', $template->id)->with('success', 'Template '. $template->id. ' editado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->route('templates.edit', $template->id)->with('error', 'Houve um erro ao editar o template '.$template->id);
        }
    }

    public function destroy(TemplatesMeta $template)
    {
        try {
            $templateId = $this->templateService->deleteTemplateMeta($template);
            return redirect()->route('templates.index', $template->id)->with('success', 'Template '.$templateId.' deletado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->route('templates.index', $template->id)->with('error', 'Houve um erro ao deletar o template '.$template->id);
        }
    }

    public function destroyEvo($template)
    {
        
        try {
            $template = TemplatesEvo::find($template);
            $templateId = $this->templateService->deleteTemplateEvo($template);
            return redirect()->route('templates.index', $template->id)->with('success', 'Template '.$templateId.' deletado com sucesso!');
        } catch (\Throwable $th) {
            return redirect()->route('templates.index', $template->id)->with('error', 'Houve um erro ao deletar o template '.$template->id);
        }
    }
}
