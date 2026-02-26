<?php

namespace App\Exports;

use App\Models\Animal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Modules\Contacts\Models\Contact;

class ContactsExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    protected $is_oficial;
    protected $companyId;
    protected $tagIds;

    public function __construct(array $tagIds,$is_oficial, $companyId)
    {
        $this->tagIds = $tagIds;
        $this->is_oficial = $is_oficial;
        $this->companyId = $companyId;
    }

    /**
     * Retorna os dados para a exportação.
     */
    public function collection()
    {
        return Contact::where('is_oficial', $this->is_oficial)
            ->where('company_id', $this->companyId)
            ->when(!empty($this->tagIds), function ($query) {
                $query->whereHas('tags', function ($query) {
                    $query->whereIn('tags.id', $this->tagIds);
                });
            })
            ->get(['name', 'phone']);
    }

    /**
     * Define os cabeçalhos da planilha.
     */
    public function headings(): array
    {
        // Cabeçalhos da planilha
        return [
            'Nome',
            'Telefone',
        ];
    }

    public function map($contact): array
    {
        return [
            $contact->name,
            $contact->phone
        ];
    }
}
