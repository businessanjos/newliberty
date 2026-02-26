<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Attributes\Validate;
use Livewire\Component;

class Create extends Component
{
    #[Validate([
        'name' => 'required|min:3',
        'price' => 'required',
    ], attribute: [
        'name' => 'Nome do Produto',
        'price' => 'Preço',
    ])]
    public $name = '';

    public $price = '';

    private function parsePriceToCents($value): int
    {
        $cleanValue = str_replace('.', '', $value);
        $cleanValue = str_replace(',', '.', $cleanValue);

        return (int) round((float) $cleanValue * 100);
    }

    public function save()
    {
        $this->validate();

        try {
            Product::create([
                'company_id' => session('company_id'),
                'name'       => $this->name,
                'price'      => $this->parsePriceToCents($this->price),
            ]);

            $this->dispatch('productCreated');

            $this->dispatch('productUpdated')->to(Index::class);

            $this->reset(['name', 'price']);

        } catch (\Exception $e) {
            session()->flash('error', 'Ocorreu um erro ao salvar o produto.');
        }
    }

    public function render()
    {
        return view('livewire.products.create');
    }
}
