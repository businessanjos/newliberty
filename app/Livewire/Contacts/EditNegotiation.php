<?php

namespace App\Livewire\Contacts;

use App\Models\Contact;
use App\Models\Product;
use App\Models\User;
use App\Models\Negotiation;
use App\Models\KanbanList;
use App\Models\KanbanBoard;
use App\Models\KanbanColumn;
use App\Services\Negotiation\EditRelationWithKanban;
use App\Services\Pipedrive\PipedriveService;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

class EditNegotiation extends Component
{
    public $negotiationId;
    public $users;
    public $allPipelines = [];
    public $defaultStages = [];

    public $title;
    public $value;
    public $kanban_id;
    public $kanban_column_id;
    public $user_id;
    public array $selected_products = [];
    public $notes;

    public function mount()
    {
        $this->users = User::where('company_id', session('company_id'))->get();

        $this->defaultStages = DB::table('kanban_lists')
            ->whereNull('deleted_at')
            ->orderBy('order')
            ->get(['id', 'title'])
            ->map(fn($item) => (object)['id' => $item->id, 'title' => $item->title])
            ->toArray();
        $boards = DB::table('kanban_board')->where('company_id', session('company_id'))->get();
        $columns = DB::table('kanban_column')->whereIn('kanban_board_id', $boards->pluck('id'))->orderBy('order')->get();

        foreach ($boards as $board) {
            $this->allPipelines[$board->id] = [
                'name' => $board->name,
                'stages' => $columns->where('kanban_board_id', $board->id)->map(fn($col) => (object)['id' => $col->id, 'title' => $col->description])->values()->all()
            ];
        }
    }

    #[On('openEditNegotiationModal')]
    public function loadNegotiation($id)
    {
        $negotiation = Negotiation::with('products')->findOrFail($id);

        $this->negotiationId = $id;
        $this->title = $negotiation->name;

        $this->value = number_format($negotiation->estimated_value / 100, 2, ',', '.');

        if ($negotiation->kanban_type === KanbanList::class) {
            $this->kanban_id = 'default';
        } else {
            $this->kanban_id = $negotiation->kanban_id;
        }

        $this->kanban_column_id = $negotiation->kanban_column_id;
        $this->user_id = $negotiation->user_id;
        $this->notes = $negotiation->observations;
        $this->selected_products = $negotiation->products->pluck('id')->toArray();

        $this->dispatch('trigger-show-modal-edit-negotiation');
    }

    public function update()
    {
        $this->validate([
            'title' => 'required|min:3',
            'value' => 'required',
            'kanban_id' => 'required',
            'kanban_column_id' => 'required',
            'user_id' => 'required',
        ]);

        try {
            DB::beginTransaction();
            $negotiation = Negotiation::findOrFail($this->negotiationId);
            $old_kanban_type = $negotiation->kanban_type;
            $old_column_id = $negotiation->kanban_column_id;
            $cleanValue = (int) str_replace([',', '.'], '', $this->value);

            $kanbanType = $this->kanban_id === 'default' ? KanbanList::class : KanbanBoard::class;
            $columnType = $this->kanban_id === 'default' ? KanbanList::class : KanbanColumn::class;

            $negotiation->update([
                'name' => $this->title,
                'estimated_value' => $cleanValue,
                'kanban_type' => $kanbanType,
                'kanban_id'   => $this->kanban_id === 'default' ? $this->kanban_column_id : $this->kanban_id,
                'kanban_column_type' => $columnType,
                'kanban_column_id'   => $this->kanban_column_id,
                'user_id' => $this->user_id,
                'observations' => trim($this->notes),
            ]);

            $negotiation->products()->sync($this->selected_products);
            DB::commit();

            if($old_column_id != $this->kanban_column_id || $old_kanban_type != $kanbanType) {
                (new EditRelationWithKanban)->edit($old_kanban_type, $kanbanType, $this->kanban_column_id, $negotiation->id, $negotiation->contact_id);
            }

            $this->updateNegotiationPipeDrive($negotiation);

            $this->dispatch('negotiation-updated');
            $this->dispatch('hide-edit-modal');

            $this->dispatch('swal:toast', [
                'title' => 'Negociação atualizada com sucesso!',
                'icon'  => 'success',
            ]);
        } catch (\Exception $e) {
            dump($e);
            DB::rollBack();
            $this->dispatch('swal:toast', [
                'title' => 'Erro ao atualizar negociação!',
                'icon'  => 'error',
            ]);
        }
    }

    #[Computed]
    public function currentStages() {
        if (!$this->kanban_id) return [];

        if ($this->kanban_id === 'default') {
            return $this->defaultStages;
        }

        return $this->allPipelines[$this->kanban_id]['stages'] ?? [];
    }
    #[Computed]
    public function allProducts() {
        return Product::where('company_id', session('company_id'))->where('active', true)->get();
    }
    #[Computed]
    public function availableProducts() {
        return $this->allProducts->whereNotIn('id', $this->selected_products);
    }

    public function toggleProduct($id) {
        if(!in_array($id, $this->selected_products)) $this->selected_products[] = (int)$id;
    }

    public function removeProduct($id) {
        $this->selected_products = array_values(array_diff($this->selected_products, [$id]));
    }

    public function updateNegotiationPipeDrive($negotiation) {
        $pipedrive = new PipedriveService($negotiation->company);
        
        $pipeLineId = KanbanBoard::find($this->kanban_id)->pipeline_id;
        $stageId = KanbanColumn::find($this->kanban_column_id)->stage_pipedrive;
        
        $dealId = $negotiation->pipedrive_deal_id;

        // 1. Atualiza os dados básicos do Deal
        try {
            $pipedrive->updateDeal($dealId, [
                'title' => $negotiation->name,
                'status' => 'open',  
                'stage_id' => $stageId,
                'pipeline_id' => $pipeLineId
            ]);
        } catch (\Exception $e) {
            return; 
        }

        // 2. Remove produtos antigos (Limpeza)
        $currentAttachedProducts = $pipedrive->getDealProducts($dealId);

        if (isset($currentAttachedProducts['data']) && is_array($currentAttachedProducts['data'])) {
            foreach ($currentAttachedProducts['data'] as $attachedItem) {
                try {
                    $pipedrive->deleteProductFromDeal($dealId, $attachedItem['id']);
                } catch (\Exception $e) {
                     return; 
                }
            }
        }

        // 3. Insere os novos produtos 
        if ($negotiation->products->isNotEmpty()) { 
            
            foreach ($negotiation->products as $product) {
                
                // VERIFICAÇÃO 1: O produto tem o ID do Pipedrive vinculado?
                if (empty($product->pipedrive_id)) {
                    continue; // Pula para o próximo produto sem quebrar o loop
                }

                // Tenta enviar para o Pipedrive
                try {
                    $pipedrive->attachProductToDeal($dealId, [
                        'product_id'   => $product->pipedrive_id,          
                        'item_price'   => $product->price / 100, 
                        'quantity'     => 1, 
                        'enabled_flag' => 1                  
                    ]);
                    
                    
                } catch (\Exception $e) {
                    return; 
                }
            }
        }

        if ($negotiation->observations) {
            try {
                $pipedrive->attachNotesToDeal([
                    'content' => "Atualização: " . $negotiation->observations,
                    'deal_id' => $dealId
                ]);
            } catch (\Exception $e) {
                return; 
            }
        }
    }

    public function render() {
        return view('livewire.contacts.edit-negotiation');
    }
}
