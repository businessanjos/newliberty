<?php

namespace App\Services\MCP\Tools;

use App\Models\Notification;
use Illuminate\Support\Facades\Log;
use Modules\Contacts\Models\Contact;

class TransferHumanTools
{
    public static function transferHuman($arguments)
    {
        try {
            $contact = Contact::with('company')->findOrFail($arguments['contact_id']);
            $userId = $contact->company->user->id;
            $contact->update(['user_id' => $userId]);

            Notification::create([
                'user_id' => $userId,
                'type' => 'transfer_contact',
                'message' => 'Contato ' . $contact->name . ' transferido para você :)',
                'read' => false,
            ]);

            return 'Contato transferido com sucesso';
        } catch (\Throwable $th) {
            Log::channel('transfer-human')->warning('Houve um erro ao transferir o contato para um humano ' . json_encode($arguments) . ' -> erro ' . $th->getMessage());
            throw $th;
        }
    }
}
