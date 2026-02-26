<?php

namespace App\Services\IntegrationMake;

use App\Models\KanbanColumnContacts;
use Illuminate\Support\Facades\Http;
use Modules\Contacts\Models\Contact;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;

// Integração - Maykon Moura
class IntegrationMakeService
{
    public function getContactInformation($contactId) {
        $contact = Contact::with(['fields', 'complements', 'customFieldValues.customField:id,label', 'emails'])
            ->find($contactId);

        $customData = $contact->customFieldValues->pluck('value', 'customField.label')->toArray();

        $url = config('services.make.webhook_url');

        $body = [
            "nome"             => $contact->name,
            "email"            => $contact->emails[0]->email ?? null,
            "telefone"         => Str::before($contact->phone, '@'),
            "documento"        => $contact->complements->cpf_cnpj ?? null,
            "data_nascimento"  => $contact->complements->dob ?? null,
            "produto"          => $customData['Produto'] ?? null,
            "valor_venda"      => $customData['Valor da Venda'] ?? null,
            "valor_entrada"    => $customData['Valor de Entrada (R$)'] ?? null,
            "profissao"        => $customData['Profissão'] ?? null,
            "endereco"         => $customData['Endereço'] ?? null,
            "estado_civil"     => $customData['Estado Civil'] ?? null,
            "nacionalidade"    => $customData['Nacionalidade'] ?? null,
            "num_parcelas"     => $customData['Número de Parcelas'] ?? 1,
            "valor_parcela"    => $customData['Valor da Parcela'] ?? null,
            "forma_pagamento"  => $customData['Forma de Pagamento Acordada'] ?? null,
        ];

        try {
            $response = Http::post($url, $body);

            if ($response->successful()) {
                KanbanColumnContacts::updateOrCreate(
                    [
                        'contact_id' => $contact->id,
                    ],
                    [
                        'kanban_column_id' => 79,
                    ]
                );

                return [
                    "status" => "success",
                    "title" => "Requisição enviada com sucesso!"
                ];
            }
        } catch(\Throwable $th) {
            Log::channel('integration-maycon-make')->warning('Erro na request: ' . $th->getMessage());
            return [
                "status" => "error",
                "title" => "Erro ao enviar requisição"
            ];
        }
    }
}
