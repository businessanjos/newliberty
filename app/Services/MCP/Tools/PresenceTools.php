<?php

namespace App\Services\MCP\Tools;

use App\Enums\KanbanListStatus;
use App\Models\KanbanTask;
use Illuminate\Support\Facades\Log;

class PresenceTools
{
    public static function presence($arguments)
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
