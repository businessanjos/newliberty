<?php

namespace App\Livewire\Campaigns\Create;

use App\Models\Tag;
use Livewire\Component;
use App\Models\KanbanTask;
use Livewire\WithPagination;
use App\Models\TemplatesMeta;
use App\Enums\KanbanListStatus;
use App\Enums\TemplateTypesEnum;
use Livewire\Attributes\Validate;
use App\Enums\TemplateStatusEnum;
use App\Models\Campaign;
use App\Models\TemplatesEvo;
use App\Services\Campaign\CampaignService;
use Modules\Contacts\Models\Contact;
// use Opcodes\LogViewer\Logs\Log;
use Illuminate\Support\Facades\Log;

class Index extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';
    
    public string $canal = 'oficial'; // oficial | web
    public $templateId = "";
    public $tagId = "";
    #[Validate('required|min:5', as: 'Descrição', onUpdate: false)]
    public $description;
    #[Validate('required_if:typeCampaign,1|date|nullable', as: 'Data', onUpdate: false)]
    public $startDate;
    #[Validate('required|boolean', as: 'Execução da campanha', onUpdate: false)]
    public $typeCampaign = 0;
    public $kanbanId;
    public $baseContacts = 1;
    public $templates;
    public $templatesEvo;
    public $nElements;
    public $elementsInPage = [];
    #[Validate([
            'selectedContacts' => 'required|array|min:1|max:1000',
            'selectedContacts.*' => 'exists:contacts,id'
        ],
        as: 'Contatos',
        onUpdate: false
    )]
    public $selectedContacts = [];
    public $allContactsInSelection;
    public $search = '';

    public function changeSelected()
    {
        if($this->allContactsInSelection){
            $this->selectedContacts = $this->filterContacts()->get()->pluck('id')->toArray();
        }

        if(!$this->allContactsInSelection){
            $this->selectedContacts = [];
        }
    }

    public function save()
    {
        Log::channel('queue-send-campaign-error')->info($this->canal, $this->selectedContacts, $this->description, $this->startDate, $this->typeCampaign ?? 0 );
        $this->validate();
        Log::channel('queue-send-campaign-error')->info('Template Evo não encontrado para a campanha ');
        $campaignData = [
            'description' => $this->description,
            'start' => $this->typeCampaign == 0 ? now() : $this->startDate,
            'user_id' => auth()->user()->id,
            'company_id' => session('company_id'),
            'contacts' => $this->selectedContacts,
            'channel' => $this->canal
        ];

        if ($this->canal === 'oficial') {
            $campaignData['template_meta_id'] = $this->templateId;
        }

        if ($this->canal === 'web') {
            $campaignData['template_evo_id'] = $this->templateId;
        }

        $result = (new CampaignService)->createCampaign($campaignData);

        if($result['status']){
            return redirect()->route('campaigns.index')->with('success', 'Campanha '. $this->description . ' criada com sucesso');
        }

        return session()->flash('error', 'Houve um erro ao salvar a campanha.');
    }

    public function updatedKanbanId()
    {
        $this->resetPage();
    }

    public function updatedTagId()
    {
        $this->resetPage();
    }

    public function filterContacts()
    {
        return Contact::with(['tags','KanbanTasks', 'KanbanTasks.list'])
                ->where('company_id', session('company_id'))
                ->when(is_null($this->baseContacts) || $this->baseContacts == 1 , function($q) {
                    $q->where('is_oficial', 1);
                })
                ->when(!is_null($this->baseContacts) && $this->baseContacts == 0 , function($q) {
                    $q->where('is_oficial', 0);
                })
                ->when(!is_null($this->kanbanId) && trim($this->kanbanId) != "" && KanbanListStatus::tryFrom($this->kanbanId), function($q) {
                    $q->whereHas('KanbanTasks.list', function($sub) {
                        $sub->where('id', $this->kanbanId);
                    });
                })
                ->when($this->search, function ($query) {
                    $query->where(function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('phone', 'like', '%' . $this->search . '%');
                    });
                })
                ->when(!is_null($this->tagId) && trim($this->tagId) != "", function($q){
                    $q->whereHas('tags', function($sub){
                        $sub->where('tags.id', $this->tagId);
                    });
                });
    }

    public function mount()
    {
        $templates = TemplatesMeta::where('company_id', session('company_id'))
        ->where('meta_status', TemplateStatusEnum::APPROVED)
        ->where('status', 1)
        ->where('template_types_id', TemplateTypesEnum::CAMPAIGN)
        ->get();

        $templatesEvo = TemplatesEvo::where('company_id', session('company_id'))
        ->where('status', 1)
        ->where('template_types_id', TemplateTypesEnum::CAMPAIGN)
        ->get();

        $this->templates = $templates;
        $this->templatesEvo = $templatesEvo;
        $this->nElements = 10;
    }

    public function render()
    {
        $contacts = $this->filterContacts()->paginate($this->nElements);
        $tags = Tag::where('company_id', session('company_id'))->get();

        return view('livewire.campaigns.create.index', [
            'contacts' => $contacts,
            'kanbans' => KanbanListStatus::cases(),
            'tags' => $tags
        ]);
    }
}
