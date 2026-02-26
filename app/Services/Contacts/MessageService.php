<?php

namespace App\Services\Messages;

use App\Models\Contact;
use Illuminate\Support\Facades\DB;
use Modules\Wpbox\Models\Message;

class MessageService
{
    public function saveMessages($companyId, $clientId, $dados) {
        $messages = $dados->data;
        $contactId = $dados->contact_id;
        $contact = Contact::where('company_id', $companyId)->where('id', $contactId)->first();

        if (!$contact) {
            return [
                'status' => 'erro',
                'message' => 'Contato nao encontrado',
                'code' => 404
            ];
        }

        $payload = [];

        foreach ($messages as $message) {
            $payload[] = [
                'contact_id' => $contactId,
                'company_id' => $companyId,
                'value' => $message['value'] ?? null,
                'header_image' => null,
                'header_document' => null,
                'header_video' => null,
                'header_location' => null,
                'message_type' => 2,
                'is_message_by_contact' => $message['is_lead'] ?? false,
                'is_campign_messages' => false,
                'status' => 1,
                'user_id' => $clientId,
                'buttons' => '[]',
                'components' => null,
                'fb_message_id' => null,
                'step' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::transaction(function () use ($payload) {
            Message::insert($payload);
        });

        return [
            'status' => 'sucesso'
        ];
    }
}
