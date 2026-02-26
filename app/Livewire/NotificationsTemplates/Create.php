<?php

namespace App\Livewire\NotificationsTemplates;

use App\Enums\TemplateStatusEnum;
use App\Enums\TemplateTypesEnum;
use App\Models\NotificationTemplate;
use App\Models\TemplatesMeta;
use App\Services\NotificationTemplate\NotificationTemplateService;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Create extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $templateId = null; 
    
    #[Validate('required', as: 'Tipo')] 
    public $type; 
    public $days = 0;
    public $timeInput = "00:00"; 

    public $templates = [];

    public function updatedType()
    {
        $this->templateId = null; 
        $this->loadTemplates();
    }

    private function loadTemplates()
    {
        // Garante que o array de templates comece vazio antes de carregar
        $this->templates = []; 
        if ($this->type == 'reminder') {
            $this->templates = TemplatesMeta::with('templateType')
                                            ->where('company_id', session('company_id'))
                                            ->whereHas('templateType', function ($query) {
                                                $query->where('id', TemplateTypesEnum::APPOINTMENT_REMINDER);
                                            })
                                            ->where('meta_status', TemplateStatusEnum::APPROVED)
                                            ->where('status', 1)
                                            ->get();
        }

        if ($this->type == 'confirmation') {
            $this->templates = TemplatesMeta::with('templateType')
                                            ->where('company_id', session('company_id'))
                                            ->whereHas('templateType', function ($query) {
                                                $query->where('id', TemplateTypesEnum::APPOINTMENT_CONFIRMATION);
                                            })
                                            ->where('meta_status', TemplateStatusEnum::APPROVED)
                                            ->where('status', 1)
                                            ->get();
        }
    }

    public function saveConfig()
    {
        try {
            (new NotificationTemplateService)->saveConfig($this->templateId, $this->days, $this->timeInput);

            session()->flash('success', 'Configuração salva com sucesso!');
            $this->reset(['templateId', 'days', 'timeInput', 'type']);
            $this->timeInput = "00:00";
        } catch (\Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }


    public function render()
    {
        return view('livewire.notifications_templates.create');
    }
}