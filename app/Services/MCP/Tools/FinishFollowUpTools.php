<?php

namespace App\Services\MCP\Tools;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;

class FinishFollowUpTools
{
    public static function finishFollowUp($arguments)
    {
        try {
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);
            $userId = $contact->company->user->id;
            $contact->update([
                'user_id' => $userId,
                'active_followup' => 0,
                'resolved_chat' => 1
            ]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'finish_follow_up',
                'message' => 'Contato ' . $contact->name . ' solicitou fim de acompanhamento (follow Up)',
                'read' => false,
            ]);

            return 'Follow Up desativado com sucesso';
        } catch (\Throwable $th) {
            Log::channel('finish_followup')->warning('Houve um erro ao encerrar o follow up e atribuir o contato para a company ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }
}
