<?php

namespace App\Livewire\Contacts;

use App\Models\Contact;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Reactive;
use Livewire\Attributes\Computed;
use App\Models\KanbanList;
use App\Models\KanbanColumn;
use App\Models\Negotiation;
use App\Models\KanbanBoard;
use App\Services\Negotiation\CreateRelationWithKanban;
use App\Services\Pipedrive\PipedriveService;
use Livewire\Attributes\On;

class NewNegotiation extends Component
{
    #[Reactive]
    public ?Contact $contact = null;

    public $users;
    public $allPipelines = [];
    public $defaultStages = [];

    public $contact_id;
    public $name;
    public $kanban_id = '';
    public $kanban_column_id = '';
    public array $selected_products = [];
    public $title;
    public $value;
    public $user_id;
    public $notes;

    public function store()
    {
        $this->validate([
            'title' => 'required|min:3',
            'value' => 'required',
            'kanban_id' => 'required',
            'kanban_column_id' => 'required',
            'kanban_column_id' => 'required',
            'user_id' => 'required',
        ], [
            'title.required' => 'O nome do negócio é obrigatório.',
            'value.required' => 'O valor estimado é obrigatório.',
            'kanban_id.required' => 'Selecione um kanban.',
            'kanban_column_id.required' => 'Selecione um estágio.',
            'user_id.required' => 'Selecione um responsável.',
        ]);

        try {
            DB::beginTransaction();

            $cleanValue = (int) str_replace([',', '.'], '', $this->value);

            $kanbanType = $this->kanban_id === 'default'
                ? KanbanList::class
                : KanbanBoard::class;


            $columnType = $this->kanban_id === 'default'
                ? KanbanList::class
                : KanbanColumn::class;


            $negotiation = Negotiation::create([
                'name' => $this->title,
                'estimated_value' => $cleanValue,

                'kanban_type' => $kanbanType,
                'kanban_id'   => $this->kanban_id === 'default' ? $this->kanban_column_id : $this->kanban_id,

                'kanban_column_type' => $columnType,
                'kanban_column_id'   => $this->kanban_column_id,

                'user_id' => $this->user_id,
                'company_id' => session('company_id'),
                'contact_id' => $this->contact->id,
                'observations' => trim($this->notes),
            ]);
            

            if(!empty($this->selected_products)) {
                $negotiation->products()->attach($this->selected_products);
            }
            
            if($negotiation->company->pipedrive_token){
                $this->negotiationPipeDrive($negotiation);
            }

            DB::commit();

            (new CreateRelationWithKanban)->save($kanbanType, $this->kanban_column_id, $negotiation->id, $this->contact->id);

            $this->dispatch('closeModalNewNegotiation');

            $this->dispatch('swal:toast', [
                'title' => 'Negociação criada com sucesso!',
                'icon'  => 'success',
            ]);

            $this->dispatch('negotiation-created');

            $this->reset(['title', 'value', 'kanban_id', 'kanban_column_id', 'user_id', 'notes', 'selected_products']);

        } catch (\Exception $e) {
            dump($e);
            DB::rollBack();
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao criar negociação',
                'icon'  => 'error',
            ]);
        }
    }

    public function negotiationPipeDrive($negotiation) {
        $contact = Contact::where('id', $this->contact_id)->first();
        $pipedrive = new PipedriveService($contact->company);
        
        $pipeLineId = KanbanBoard::where('id', $this->kanban_id)->first()->pipeline_id ?? null;
        if (is_null($pipeLineId)) {
            return;
        }
        $stageId = KanbanColumn::find($this->kanban_column_id)->stage_pipedrive;
        $deal_id = null;
        if ($contact->pipedrive_lead_id) {
            $person = $pipedrive->getLead($contact->pipedrive_lead_id);
            
            if ($person && $pipeLineId && $stageId) {
                $personId = $person['data']['person_id'];  
                $dealResponse = $pipedrive->createDeal([
                    'title' => "{$negotiation->name}", 
                    'person_id' => $personId,                
                    'value' => $negotiation->estimated_value / 100,                           
                    'currency' => 'BRL',
                    'status' => 'open',  
                    'stage_id' => $stageId ,
                    'pipeline_id' => $pipeLineId 
                ]);
                $deal_id = $dealResponse['data']['id'] ?? null;  
                $negotiation->update(['pipedrive_deal_id' => $deal_id]);
            }

            if ($negotiation->products) {
                $products = Product::whereIn('id', $this->selected_products)->get();
                if ($deal_id) {
                    foreach ($products as $product) {
                        $pipedrive->attachProductToDeal($deal_id, [
                            'product_id' => $product->pipedrive_id,          
                            'item_price' => $product->price / 100, 
                            'quantity'   => 1,                   
                            'enabled_flag' => 1                  
                        ]); 
                    }
                }
            }

            if ($negotiation->observations) {
                $pipedrive->attachNotesToDeal([
                    'content' => $negotiation->observations,
                    'deal_id' => $deal_id
                ]);
            }
        }

        if (!$contact->pipedrive_dead_id ) {
            $person = $pipedrive->createPerson([
                'name' => $contact->name,
                'phone' => $contact->phone,
            ]);

            // Verificação de segurança: checar se a pessoa foi criada com sucesso
            if (!isset($person['data']['id'])) {
                throw new \Exception('Erro ao criar pessoa no Pipedrive: ' . json_encode($person));
            }

            $personId = $person['data']['id'];    
            $lead= $pipedrive->createLead([
                'title' => $contact->name,
                'person_id' => $personId,
            ]);

            $dealResponse = $pipedrive->createDeal([
                'title' => "{$negotiation->name}", 
                'person_id' => $personId,                
                'value' => $negotiation->estimated_value / 100,                           
                'currency' => 'BRL',
                'status' => 'open',  
                'stage_id' => $stageId ,
                'pipeline_id' => $pipeLineId
            ]);
            $deal_id = $dealResponse['data']['id'] ?? null;  
            $negotiation->update(['pipedrive_deal_id' => $deal_id]);

            if ($negotiation->products) {
                $products = Product::whereIn('id', $this->selected_products)->get();
                if ($deal_id) {
                    foreach ($products as $product) {
                        $pipedrive->attachProductToDeal($deal_id, [
                            'product_id' => $product->pipedrive_id,          
                            'item_price' => $product->price / 100, 
                            'quantity'   => 1,                   
                            'enabled_flag' => 1                  
                        ]); 
                    }
                }
            }

            if ($negotiation->observations) {
                $pipedrive->attachNotesToDeal([
                    'content' => $negotiation->observations,
                    'deal_id' => $deal_id
                ]);
            }

            $contact->update([
                'pipedrive_lead_id' => $lead['data']['id'],
                'pipedrive_dead_id' => $deal_id
            ]);
        }
        
    }

    public function resetFields() {
        $this->reset(['title', 'value', 'kanban_id', 'kanban_column_id', 'user_id', 'notes', 'selected_products']);
    }

    public function mount()
    {
        $this->users = User::where('company_id', session('company_id'))->get();

        $authUserId = auth()->user()->id;

        if($authUserId) {
            $this->user_id = $authUserId;
        }

        $this->defaultStages = DB::table('kanban_lists')
            ->whereNull('deleted_at')
            ->orderBy('order')
            ->get(['id', 'title'])
            ->toArray();

        $boards = DB::table('kanban_board')
            ->where('company_id', session('company_id'))
            ->get();

        $columns = DB::table('kanban_column')
            ->whereIn('kanban_board_id', $boards->pluck('id'))
            ->orderBy('order')
            ->get();

        foreach ($boards as $board) {
            $this->allPipelines[$board->id] = [
                'name' => $board->name,
                'stages' => $columns->where('kanban_board_id', $board->id)
                                    ->map(function($col) {
                                        return (object) [
                                            'id' => $col->id,
                                            'title' => $col->description
                                        ];
                                    })
                                    ->values()
                                    ->all()
            ];
        }

        if ($this->contact) {
            $this->fillContactData($this->contact);
        }
    }

    #[Computed]
    public function currentStages()
    {
        if (!$this->kanban_id) return [];

        if ($this->kanban_id === 'default') {
            return $this->defaultStages;
        }

        return $this->allPipelines[$this->kanban_id]['stages'] ?? [];
    }

    public function updatedPipelineId()
    {
        $this->kanban_column_id = '';
    }

    #[Computed]
    public function allProducts()
    {
        return Product::where('company_id', session('company_id'))->where('active', true)->get();
    }

    #[Computed]
    public function availableProducts()
    {
        return $this->allProducts->whereNotIn('id', $this->selected_products);
    }

    public function removeProduct($productId)
    {
        $this->selected_products = array_values(array_diff($this->selected_products, [$productId]));
    }

    public function toggleProduct($productId)
    {
        if (!$productId) return;

        if (!in_array($productId, $this->selected_products)) {
            $this->selected_products[] = (int) $productId;
        }
    }

    public function updatedContact()
    {
        if ($this->contact) {
            $this->fillContactData($this->contact);
        }
    }

    protected function fillContactData($contact)
    {
        $this->contact_id = $contact->id;
        $this->name = $contact->name;
    }

    #[On('openModal')]
    public function open()
    {
        $this->dispatch('trigger-show-modal-negotiation');
    }

    public function render()
    {
        return view('livewire.contacts.new-negotiation');
    }
}
