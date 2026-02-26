<?php

namespace App\Livewire\Reminders\Create;

use App\Enums\TemplateStatusEnum;
use App\Http\Requests\ReminderRequest;
use App\Models\TemplatesMeta;
use App\Models\TemplatesEvo;
use App\Services\Reminder\ReminderService;

use Livewire\Component;

class Index extends Component
{
    public string $canal = 'oficial';
    public $types;
    public $channels;
    public $reminder;
    public $description = "";
    public $templates = [];
    public $templatesEvo = [];
    public $templateId = "";
    public $hours_before;
    public $days_before;

    public function save()
    {
        $request = $this->getValidatedRequest();
        $this->validate($request->rules(), $request->messages(), $request->attributes());

        $reminder = [
            'description' => $this->description,
            'template_type_id' => $this->types,
            'template_meta_id' => $this->templates,
            'template_evo_id' => $this->templatesEvo,
            'days_before' => $this->days_before,
            'hours_before' => $this->hours_before,
            'canal' => $this->canal,
        ];

        if ($this->canal === 'oficial') {
            $reminder['template_meta_id'] = $this->templateId;
            $reminder['template_evo_id'] = null;
        } else if ($this->canal === 'web') {
            $reminder['template_evo_id'] = $this->templateId;
            $reminder['template_meta_id'] = null;
        }
        $result = (new ReminderService)->createReminder($reminder);

        return redirect()->route('reminders.index')->with('success', 'Lembrete criado com sucesso');
    }


    public function loadTemplates()
    {

        // Manager vê todos os templates da company
        $templates = TemplatesMeta::where('company_id', session('company_id'))
            ->where('meta_status', TemplateStatusEnum::APPROVED)
            ->where('meta_name', 'not like', 'confirmacao_agendamento_%')
            ->where('template_types_id', $this->types)
            ->where('status', 1)
            ->get();

        $templatesEvo = TemplatesEvo::where('company_id', session('company_id'))
            ->where('status', 1)
            ->where('template_types_id', $this->types)
            ->get();


        $this->templates = $templates;
        $this->templatesEvo = $templatesEvo;
    }

    public function mount()
    {

        $this->templates = [];
        $this->templatesEvo = [];
    }

    private function getValidatedRequest()
    {
        $request = new ReminderRequest();

        $request->merge([
            'canal' => $this->canal,
            'templateId' => $this->templateId,
        ]);
        return $request;
    }

    public function updated($propertyName)
    {
        $request = $this->getValidatedRequest();
        $rules = $request->rules();

        if ($propertyName === 'canal') {
            $this->validateOnly('templateId', $rules, $request->messages(), $request->attributes());
        }

        if (in_array($propertyName, ['hours_before', 'days_before'])) {
            $this->validate([
                'hours_before' => $rules['hours_before'],
                'days_before' => $rules['days_before'],
            ], $request->messages(), $request->attributes());
        } else {
            $this->validateOnly($propertyName, $rules, $request->messages(), $request->attributes());
        }
    }

    public function render()
    {
        return view('livewire.reminders.create.index');
    }
}
