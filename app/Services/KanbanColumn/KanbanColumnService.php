<?php

namespace App\Services\KanbanColumn;

use App\Models\Company;
use Illuminate\Support\Facades\Log;
use App\Models\KanbanColumn;
use App\Services\OpenAI\AssistantService;

class KanbanColumnService 
{
    public function save($kanbanColumnData)
    {
        try {
            $column = KanbanColumn::create($kanbanColumnData);

            $columns = KanbanColumn::where('kanban_board_id', $column->kanban_board_id)
                                    ->where('id', '!=', $column->id)
                                    ->where('is_conversion', true)
                                    ->pluck('id')->toArray();

            KanbanColumn::whereIn('id', $columns)->update(['is_conversion' => false]);

            $this->appendKanban($column->kanbanBoard->company);
            $this->updatePrompt();
            Log::channel('kanban-column')->info('Coluna do Kanban criada', $kanbanColumnData);
            
        } catch (\Throwable $th) {
            throw $th;
            Log::channel('kanban-column')->error('Coluna do Kanban não criada', $th->getMessage());
        }
    }

    public function update(int $id, array $data)
    {
        $column = KanbanColumn::find($id);

        if (!$column) {
            return null;
        }

        if (isset($data['order']) && $data['order'] !== $column->order) {
            $oldOrder = $column->order;
            $newOrder = $data['order'];

            $query = KanbanColumn::where('kanban_board_id', $column->kanban_board_id)
                                ->where('id', '!=', $id);

            if ($newOrder < $oldOrder) {
                $query->whereBetween('order', [$newOrder, $oldOrder - 1])
                    ->increment('order');

            } else {
                $query->whereBetween('order', [$oldOrder + 1, $newOrder])
                    ->decrement('order');
            }
        }

        $column->update($data);
        
        $conversionColumn = $column->is_conversion;
        if ($conversionColumn == 1) {
            $columns = KanbanColumn::where('kanban_board_id', $column->kanban_board_id)
                                    ->where('id', '!=', $column->id)
                                    ->where('is_conversion', true)
                                    ->pluck('id')->toArray();

            KanbanColumn::whereIn('id', $columns)->update(['is_conversion' => false]);
        }

        $this->updatePrompt();
        $this->appendKanban($column->kanbanBoard->company);
        Log::channel('kanban-column')->info('Coluna do Kanban atualizada', $data);

        return $column;
    }

    public function delete(int $id)
    {
        $column = KanbanColumn::find($id);
        if ($column) {
            $column->delete();
            Log::channel('kanban-column')->info('Coluna do Kanban deletada');
            $this->updatePrompt();
        }
    }

    public function updatePrompt(){
        $companyId = session('company_id');
        $company = Company::find($companyId);
        
        if (!is_null($company->openai_assistant_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getPromptAttribute());
        }

        if (!is_null($company->openai_assistant_insta_id)) {
            (new AssistantService)->editCompanyAssistant($company, $company->getInstaPromptAttribute());
        }
    }

    public function appendKanban($company)
    {
        $prompt = $company->ai_prompt;

        // 1. Inserir KANBAN se ainda não existir
        if (!strpos($prompt, '__KANBAN__')) {
            
            $find = '## Chamadas de funções';
            $injection = "\r\n## KANBAN\r\n__KANBAN__\r\n\r\n";

            $pos = strpos($prompt, $find);
            if ($pos !== false) {
                $before = substr($prompt, 0, $pos);
                $after = substr($prompt, $pos);
                $prompt = $before . $injection . $after;

                $company->ai_prompt = $prompt;
                $company->save();

                // ATUALIZA O PROMPT AQUI
                $prompt = $company->ai_prompt;
            }
        }

        // 2. Inserir instruções de funções se ainda não existir
        // -> use um texto-chave curto e único
        if (!strpos($prompt, 'CHAME A FUNÇÃO \'assignKanbanColumn\'')) {

            $find = '## Chamadas de funções';
            $injection = "\r\n- Você deve chamar a função `countMessages` a todo momento, para contar as mensagens dos leads. Se não fizer isso será demitida.\r\n- Sempre que o contexto das mensagens corresponder com as instruções contidas em ## KANBAN, CHAME A FUNÇÃO 'assignKanbanColumn'. ";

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
    }

}