<?php

namespace App\Livewire\Templates\Index;

use App\Enums\TemplateTypesEnum;
use App\Models\TemplatesEvo;
use Livewire\Component;
use Livewire\WithPagination;
use App\Models\TemplatesMeta;
use App\Services\Meta\TemplateEvoService;
use Livewire\Attributes\Computed;
use App\Services\Meta\TemplateService;
use Google\Service\CloudSearch\UserId;
use Illuminate\Support\Facades\DB;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    public $templateId;
    public $phoneNumber;
    public $choosedTemplate;

    // variaveis filtro
    public $type;
    public $search;
    public $channel = '';
    public $status = '';

    public function setModalTemplate($templateId, $type)
    {
        if($type == 'meta' || $type == 'Oficial'){
        $this->choosedTemplate = TemplatesMeta::find($templateId);
        };

        if($type == 'web' || $type == 'Web'){
            $this->choosedTemplate = TemplatesEvo::find($templateId);
        }

    }

    public function activeTemplate($templateId)
    {
        if($this->templateId == $templateId)
        {
            TemplatesMeta::find($templateId)->update(['status' => 1]);
            $this->templates->where('id', $templateId)->first()->status = 1;
        }
    }

    public function send()
    {
        $template = TemplatesMeta::find($this->choosedTemplate->id);

        if(is_null($template) || $template->company_id != session('company_id'))
        {
            session()->flash('errorMeta', 'Template inválido');
            return;
        }

        try {
            (new TemplateService)->sendTemplateMessageToNumber($template, $this->phoneNumber);
            session()->flash('successMeta', 'Mensagem enviada com sucesso');
        } catch (\Throwable $th) {
            session()->flash('errorMeta', 'Erro ao enviar a mensagem de teste');
        }
    }

    public function sendEvo()
    {
        $template = TemplatesEvo::find($this->choosedTemplate->id);

        if(is_null($template) || $template->company_id != session('company_id'))
        {
            session()->flash('errorMeta', 'Template inválido');
            return;
        }

        try {
            (new TemplateEvoService)->sendTemplateMessageToNumber($template, $this->phoneNumber);
            session()->flash('successMeta', 'Mensagem enviada com sucesso');
        } catch (\Throwable $th) {
            session()->flash('errorMeta', 'Erro ao enviar a mensagem de teste');
        }

    }

    public function replaceVariables($text) {
        return str_replace(
              [
            '{{nome_completo}}',
            '{{primeiro_nome}}',
            '{{data_consulta}}',
            '{{hora_consulta}}',
        ],
        [
            'Maria da Silva',
            'Maria',
            '29/01/2026',
            '12:00',
        ],
            $text
        );
    }

    public function getTemplates()
    {
        if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('owner') || (auth()->user()->hasRole('staff') && auth()->user()->manager == 1)) {
            $meta = TemplatesMeta::with('templateType', 'user')->where('company_id', session('company_id'))
                    ->select('id', 'description', 'company_id','user_id', 'reason','body_text', 'header_text','header_format', 'header_midia', 'status', 'meta_status', 'meta_category', 'template_types_id', DB::raw("'Oficial' as type"), 'created_at')
                    ->where(function ($query) {
                        $query->where('description', 'like', '%' . trim($this->search) . '%');
                    })
                    ->where('meta_name', 'not like', 'confirmacao_agendamento_%')
                    ->when($this->status !== '', function ($query) {
                        $query->where('status', intval($this->status));
                    })
                    ->when($this->type, function ($query) {
                        $query->where('template_types_id', $this->type);
                    });

            $evo = TemplatesEvo::with('templateType', 'user')->where('company_id', session('company_id'))
                    ->select('id', 'description', 'company_id', 'user_id', DB::raw("null as reason"), 'body_text','header_text','header_format', 'header_midia', 'status', DB::raw("null as meta_status"), DB::raw("null as meta_category"), 'template_types_id', DB::raw("'Web' as type"), 'created_at')
                    ->where(function ($query) {
                        $query->where('description', 'like', '%' . trim($this->search) . '%');
                    })
                    ->when($this->status !== '', function ($query) {
                        $query->where('status', intval($this->status));
                    })
                    ->when($this->type, function ($query) {
                        $query->where('template_types_id', $this->type);
                    });
        }

        if (auth()->user()->hasRole('staff') && auth()->user()->manager == 0) {
            $meta = TemplatesMeta::with('templateType', 'user')->where('company_id', session('company_id'))
                    ->where('template_types_id', TemplateTypesEnum::QUICK_MESSAGES->value)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%' . trim($this->search) . '%');
                    })
                    ->where('meta_name', 'not like', 'confirmacao_agendamento_%')
                    ->when($this->status !== '', function ($query) {
                        $query->where('status', intval($this->status));
                    })
                    ->when($this->type, function ($query) {
                        $query->where('template_types_id', $this->type);
                    })
                    ->select('id', 'description', 'company_id', 'user_id', 'reason','body_text', 'status', 'meta_status', 'meta_category', 'template_types_id', DB::raw("'Oficial' as type"), 'created_at');

            $evo = TemplatesEvo::with('templateType')->where('company_id', session('company_id'))
                    ->where('template_types_id', TemplateTypesEnum::QUICK_MESSAGES->value)
                    ->where(function ($query) {
                        $query->where('description', 'like', '%' . trim($this->search) . '%');
                    })
                    ->when($this->status !== '', function ($query) {
                        $query->where('status', $this->status);
                    })
                    ->when($this->type, function ($query) {
                        $query->where('template_types_id', $this->type);
                    })
                    ->select('id', 'description', 'company_id','user_id', DB::raw("null as reason"), 'body_text', 'status', DB::raw("null as meta_status"), DB::raw("null as meta_category"), 'template_types_id', DB::raw("'Web' as type"), 'created_at');
        }

        if ($this->channel == 0) {
            return $evo->orderBy('created_at', 'desc');
        }

        if ($this->channel == 1) {
            return $meta->orderBy('created_at', 'desc');
        }

        if ($this->channel == '') {
            return $meta->union($evo)->orderBy('created_at', 'desc');
        }
    }

    public function render()
    {
        return view('livewire.templates.index.index', ['templates' => $this->getTemplates()->paginate(10)]);
    }
}
