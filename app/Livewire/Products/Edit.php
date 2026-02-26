<?php

namespace App\Livewire\Products;

use App\Models\Company;
use App\Models\Product;
use App\Services\Pipedrive\PipedriveService;
use Livewire\Attributes\On;
use Livewire\Component;

class Edit extends Component
{
    public $productId;
    public $name;
    public $price;
    public $active;

    #[On('openEditProductModal')]
    public function loadProduct($id)
    {
        $product = Product::findOrFail($id);
        $this->productId = $product->id;
        $this->name = $product->name;
        $this->active = (bool) $product->active;

        $this->price = number_format($product->price / 100, 2, ',', '.');
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|min:3',
            'price' => 'required',
        ],
        [
            'price.required' => 'O campo preço é obrigatório',
            'name.required' => 'O campo nome é obrigatório',
            'name.min' => 'O nome dever ter no mínimo 3 caracteres'
        ]);

        $product = Product::find($this->productId);

        $priceClean = str_replace(['.', ','], ['', '.'], $this->price);
        $priceInCents = (int) (round((float) $priceClean * 100));

        $product->update([
            'name' => $this->name,
            'price' => $priceInCents,
            'active' => $this->active,
        ]);

        $company = Company::find(session('company_id'));

        if ($company->pipedrive_token) {
            $pipedrive = new PipedriveService($product->company);

            $pipedrive->updateProduct($product->pipedrive_id, [
                'name' => $product->name,
                'prices' => [
                    [
                        'price'    => $product->price / 100,
                        'currency' => 'BRL'
                    ]
                ]
            ]);
        }

        $this->dispatch('showEditProductSuccessMessage');
        $this->dispatch('productUpdated');
    }

    public function render()
    {
        return view('livewire.products.edit');
    }
}
