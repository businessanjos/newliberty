<?php

namespace App\Livewire\Companies;

use App\Helpers\Date\FormatMinutesToText as DateFormatMinutesToText;
use Livewire\Component;
use Illuminate\Support\Facades\DB;

class KanbanMetrics extends Component
{
    // Recebe do componente pai
    public $kanbanBoardId;
    public $averages = [];

    public function placeholder()
    {
        return view('placeholders.companies.kanban-metrics');
    }

    // O Livewire re-executa este método automaticamente quando a prop muda
    public function render()
    {
        $this->getAverageKanbanCustomHistory();

        return view('livewire.companies.kanban-metrics');
    }

    public function getAverageKanbanCustomHistory()
    {
        if (!$this->kanbanBoardId) {
            $this->averages = [];
            return;
        }

        $companyId = session('company_id');

        // 1. Buscamos todas as colunas do board para garantir a estrutura
        // 2. Calculamos a média de entrada apenas de quem tem histórico
        $results = DB::select("
            WITH colunas_board AS (
                SELECT id, description, `order`
                FROM kanban_column
                WHERE kanban_board_id = :boardId
            ),
            historico_entrada AS (
                SELECT
                    next_column_id,
                    AVG(UNIX_TIMESTAMP(created_at)) AS media_unix_entrada
                FROM kanban_history
                WHERE company_id = :companyId
                GROUP BY next_column_id
            ),
            consolidado AS (
                SELECT
                    c.id AS coluna_id,
                    c.description AS nome_coluna,
                    c.`order` AS ordem_coluna,
                    h.media_unix_entrada
                FROM colunas_board c
                LEFT JOIN historico_entrada h ON c.id = h.next_column_id
            )
            SELECT
                atual.coluna_id AS id_origem,
                atual.nome_coluna AS nome_origem,
                proxima.nome_coluna AS nome_destino,
                -- Se não houver dados de histórico em uma das pontas, retornará NULL
                ROUND((proxima.media_unix_entrada - atual.media_unix_entrada) / 60, 2) AS media_minutos
            FROM consolidado atual
            -- LEFT JOIN aqui garante que a coluna de origem apareça mesmo sem uma próxima
            LEFT JOIN consolidado proxima ON proxima.ordem_coluna = (
                SELECT MIN(ordem_coluna)
                FROM consolidado
                WHERE ordem_coluna > atual.ordem_coluna
            )
            WHERE proxima.coluna_id IS NOT NULL -- Remove a última coluna que não tem destino
            ORDER BY atual.ordem_coluna ASC
        ", [
            'companyId' => $companyId,
            'boardId'   => $this->kanbanBoardId
        ]);

        $this->averages = [];
        foreach ($results as $row) {
            // Se media_minutos for NULL ou <= 0 (movimentação inconsistente), exibe texto padrão
            $mediaFormatada = ($row->media_minutos && $row->media_minutos > 0)
                ? DateFormatMinutesToText::formatMinutesToText($row->media_minutos)
                : "Sem histórico";

            $this->averages[$row->id_origem] = [
                'from'  => $row->nome_origem,
                'to'    => $row->nome_destino,
                'media' => $mediaFormatada
            ];
        }
    }

    // public function getAverageKanbanCustomHistory()
    // {
    //     if (!$this->kanbanBoardId) {
    //         $this->averages = [];
    //         return;
    //     }

    //     $companyId = session('company_id');

    //     $results = DB::select("
    //         WITH entradas_consolidadas AS (
    //             SELECT
    //                 kb.id AS coluna_id,
    //                 kb.description AS nome_coluna,
    //                 kb.order AS ordem_coluna,
    //                 AVG(UNIX_TIMESTAMP(kh.created_at)) AS media_unix_entrada
    //             FROM kanban_history kh
    //             JOIN kanban_column kb ON kh.next_column_id = kb.id
    //             WHERE kh.company_id = :companyId
    //             AND kb.kanban_board_id = :boardId
    //             GROUP BY kb.id, kb.description, kb.order
    //         )
    //         SELECT
    //             atual.coluna_id AS id_origem,
    //             atual.nome_coluna AS nome_origem,
    //             proxima.nome_coluna AS nome_destino,
    //             ROUND((proxima.media_unix_entrada - atual.media_unix_entrada) / 60, 2) AS media_minutos
    //         FROM entradas_consolidadas atual
    //         JOIN entradas_consolidadas proxima ON proxima.ordem_coluna = atual.ordem_coluna + 1
    //         ORDER BY atual.ordem_coluna
    //     ", [
    //         'companyId' => $companyId,
    //         'boardId'   => $this->kanbanBoardId
    //     ]);

    //     $this->averages = [];
    //     foreach ($results as $row) {
    //         $this->averages[$row->id_origem] = [
    //             'from'  => $row->nome_origem,
    //             'to'    => $row->nome_destino,
    //             'media' => DateFormatMinutesToText::formatMinutesToText($row->media_minutos) ?? "Sem informação"
    //         ];
    //     }
    // }
}
