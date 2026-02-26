<?php

namespace App\Livewire\Reminders\Edit;

use App\Models\Reminder;
use App\Models\TemplatesMeta;
use App\Models\TemplatesEvo;
use App\Enums\TemplateStatusEnum;
use App\Http\Requests\EditReminderRequest;
use App\Services\Reminder\ReminderService;
use Livewire\Component;

class Index extends Component
{
    public $templates;
    public $templatesEvo;
    public $types;
    public $templateId;
    public $channel;
    public Reminder $reminder;
    public $days_before;
    public $hours_before;
    public $description;

    public function updatedTypes($value)
    {
        $this->templateId = null;
        $this->loadTemplates();
    }

    public function save()
    {


        $rules = (new EditReminderRequest())->rules();
        $messages = (new EditReminderRequest())->messages();
        $this->validate($rules, $messages);

        $reminder = [
            'description' => $this->description,
            'types' => $this->types,
            'days_before' => $this->days_before,
            'hours_before' => $this->hours_before,
            'templateId' => $this->templateId,
        ];

        if ($this->channel === 'oficial') {
            $reminder['template_meta_id'] = $this->templateId;
            $reminder['template_evo_id'] = null;
        } else if ($this->channel === 'web') {
            $reminder['template_evo_id'] = $this->templateId;
            $reminder['template_meta_id'] = null;
        }
        $result = (new ReminderService)->updateReminder($reminder, $this->reminder);

        return redirect()->route('reminders.index')->with('success', 'Lembrete editado com sucesso');
    }

    public function loadTemplates()
    {

        $templates = TemplatesMeta::where('company_id', session('company_id'))
            ->where('meta_status', TemplateStatusEnum::APPROVED)
            ->where('template_types_id', $this->types)
            ->where('meta_name', 'not like', 'confirmacao_agendamento_%')
            ->where('status', 1)
            ->get();

        $templatesEvo = TemplatesEvo::where('company_id', session('company_id'))
            ->where('status', 1)
            ->where('template_types_id', $this->types)
            ->get();


        $this->templates = $templates;
        $this->templatesEvo = $templatesEvo;
    }

    public function mount(Reminder $reminder)
    {

        $this->reminder = $reminder;
        $this->channel = $this->reminder->template_meta_id ? 'oficial' : 'web';
        $this->types = $reminder->templatesMeta ? $reminder->templatesMeta->template_types_id : $reminder->templatesEvo->template_types_id;


        $this->loadTemplates();

        if ($this->channel === 'oficial') {
            $this->templateId = $reminder->template_meta_id;
        } else {
            $this->templateId = $reminder->template_evo_id;
        }
        $this->days_before = $reminder->days_before;
        $this->hours_before = $reminder->hours_before
            ? \Carbon\Carbon::parse($reminder->hours_before)->format('H:i')
            : null;
        $this->description = $reminder->description;
    }

    public function updated($propertyName)
    {
        $rules = (new EditReminderRequest())->rules();
        $messages = (new EditReminderRequest())->messages();
        $attributes = (new EditReminderRequest())->attributes();

        if (in_array($propertyName, ['hours_before', 'days_before'])) {
            $this->validate([
                'hours_before' => $rules['hours_before'],
                'days_before' => $rules['days_before'],
            ], $messages, $attributes);
        } else {
            $this->validateOnly($propertyName, $rules, $messages, $attributes);
        }
    }


    public function render()
    {

        return view('livewire.reminders.edit.index', [
            'reminder' => $this->reminder,
            'types' => $this->types,
            'channel' => $this->channel,
            'templates' => $this->templates,
        ]);
    }
}
