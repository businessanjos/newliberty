<?php

namespace App\Services\MCP\Tools;


use Illuminate\Support\Facades\Log;

class ResponseObjectionsTools
{
    public static function getObjections($arguments)
    {
        try {
            $Kanbantask = KanbanTask::where('contact_id', $arguments['contact_id'])->first();

            $Kanbantask->update([
                'list_id' => KanbanListStatus::CONSULTATIONS,
            ]);

            return 'Presença marcada com sucesso';
        } catch (\Throwable $th) {
            Log::channel('confirm-presence')->warning('Houve um erro ao confirmar a presença ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }
}
