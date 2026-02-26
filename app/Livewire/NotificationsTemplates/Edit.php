<?php

namespace App\Livewire\NotificationsTemplates;

use App\Enums\TemplateStatusEnum;
use App\Models\NotificationTemplate;
use App\Models\TemplatesMeta;
use App\Services\NotificationTemplate\NotificationTemplateService;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class Edit extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $templateId = null;
    public $notificationTemplateId;
    
    #[Validate('required', as: 'Tipo')] 
    public $type; 
    public $days = 0;
    public $timeInput = "00:00";

    public $templates = [];


    public function mount($notificationTemplateId)
    {
        $this->notificationTemplateId = $notificationTemplateId;
        $this->loadTemplate();
    }

    public function updatedType()
    {
        $this->templateId = null;
        $this->loadTemplates();
    }

    /**
     * Carrega o template de notificação existente na ordem correta para preencher o formulário.
     */
    private function loadTemplate()
    {
        // Carrega o modelo com as relações necessárias
        $notificationTemplate = NotificationTemplate::with('templateMeta')->find($this->notificationTemplateId);

        if ($notificationTemplate) {
            // PASSO 1: Descobrir o tipo com base no ID do banco de dados
            // ID 3 = Lembrete (reminder)
            // ID 4 = Confirmação (confirmation)
            $templateTypeId = $notificationTemplate->templateMeta->template_types_id ?? null;

            if ($templateTypeId == 3) {
                $this->type = 'reminder';
            } elseif ($templateTypeId == 4) {
                $this->type = 'confirmation';
            } else {
                $this->type = null; // Tipo desconhecido
            }

            // PASSO 2: Com o tipo definido, carregar a lista de templates correta para o dropdown
            $this->loadTemplates();

            // PASSO 3: Agora que o dropdown de templates está populado,
            // definimos qual opção deve ser a selecionada.
            $this->templateId = $notificationTemplate->template_meta_id;

            // PASSO 4: Preencher os campos restantes
            $totalMinutes = $notificationTemplate->time;
            $this->days = floor($totalMinutes / 1440);
            $remainingMinutes = $totalMinutes % 1440;
            $this->timeInput = gmdate('H:i', $remainingMinutes * 60);
        }
    }

    /**
     * Carrega a lista de templates disponíveis baseado no $this->type selecionado.
     */
    private function loadTemplates()
    {
        $this->templates = []; 

        if (empty($this->type)) {
            return;
        }

        $templateTypeId = ($this->type == 'reminder') ? 3 : 4;

        $this->templates = TemplatesMeta::query()
            ->where('company_id', session('company_id'))
            ->where('template_types_id', $templateTypeId) 
            ->where('meta_status', TemplateStatusEnum::APPROVED)
            ->where('status', 1)
            ->get();
    }

    public function saveConfig()
    {
        $this->validate(); 

        try {
            (new NotificationTemplateService)->updateConfig($this->notificationTemplateId, $this->templateId, $this->days, $this->timeInput);

            session()->flash('success', 'Configuração atualizada com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao atualizar a configuração: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.notifications_templates.edit');
    }
}