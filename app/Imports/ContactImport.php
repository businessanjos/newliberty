<?php

namespace App\Imports;

use App\Enums\ContactPhoneTypesEnum;
use App\Models\ContactPhones;
use Illuminate\Contracts\Queue\ShouldQueue;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Validators\Failure;
use Modules\Contacts\Models\Contact;

class ContactImport implements ToModel, WithHeadingRow, SkipsOnFailure, WithValidation,  WithChunkReading , WithBatchInserts
{
    use Importable, SkipsFailures;
    protected $failures = [];
    protected $currentRow = 1;

    protected $tagIds;
    protected $companyId;
    protected $isOficial;
    protected $attendantId;

    public function __construct(array $tagIds, $companyId, $isOficial, $attendantId)
    {
        $this->tagIds = $tagIds;
        $this->companyId = $companyId;
        $this->isOficial = $isOficial;
        $this->attendantId = $attendantId;
    }

    public function model(array $row)
    {
        $phone = $this->formatPhone($row['telefone']);

        if ($this->isOficial == 0) {
            $phone .= '@s.whatsapp.net';
        }

        $contact = Contact::updateOrCreate(
            [
                'phone' => $phone,
                'is_oficial' => $this->isOficial
            ],
            [
                'name' => $row['nome'],
                'company_id' => $this->companyId,
                'has_chat' => true,
                'last_reply_at' => now(),
                'avatar' => '',
                'transferred_to' => $this->attendantId,
                'user_id' => $this->attendantId
            ]
        );

        ContactPhones::create([
            'contact_id' => $contact->id,
            'phone' => $row['telefone'],
            'type' => ContactPhoneTypesEnum::WHATSAPP
        ]);

        if (!empty($this->tagIds)) {
            $contact->tags()->syncWithoutDetaching($this->tagIds);
        }
    }

    private function formatPhone(string $telefone): string
    {
        // Remove tudo que não é número
        $telefone = preg_replace('/\D/', '', $telefone);

        // Adiciona 9 se tiver 10 dígitos (DDD + número sem 9)
        if (strlen($telefone) === 10) {
            $telefone = substr($telefone, 0, 2) . '9' . substr($telefone, 2);
        }

        return $telefone;
    }

    public function rules(): array
    {
        return [
            '*.nome' => ['required'],    
            '*.telefone' => ['required'],
        ];
    }

    public function customValidationMessages()
    {
        return [
            '*.nome.required' => 'O nome é obrigatório.',
            '*.telefone.required' => 'O telefone é obrigatório.',
        ];
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->failures[] = $failure;
        }
    }

    public function getFailures()
    {
        return $this->failures;
    }

    public function chunkSize(): int
    {
        return 100; 
    }

    public function batchSize(): int
    {
        return 100;
    }

    public function headingRow(): int
    {
        return 1;
    }

    

}