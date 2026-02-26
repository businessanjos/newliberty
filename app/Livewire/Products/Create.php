<?php

namespace App\Livewire\Products;

use App\Models\Company;
use App\Models\Product;
use App\Services\Pipedrive\PipedriveService;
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
            $product = Product::create([
                'company_id' => session('company_id'),
                'name'       => $this->name,
                'price'      => $this->parsePriceToCents($this->price),
            ]);

            $company = Company::find(session('company_id'));
            
            if ($company->pipedrive_token) {
                $this->createProductPipedrive($product);
            }

            $this->dispatch('productCreated');

            $this->dispatch('productUpdated')->to(Index::class);

            $this->reset(['name', 'price']);

        } catch (\Exception $e) {
            session()->flash('error', 'Ocorreu um erro ao salvar o produto.');
        }
    }

    public function createProductPipedrive(Product $product)
    {   
        if ($product->pipedrive_id) {
            return; 
        }
        
        try {
            $company = Company::find(session('company_id'));
            $pipedrive = new PipedriveService($company);

            // 1. cria produto
            $productResponse = $pipedrive->createProduct([
                'name'   => $product->name,
                'prices' => [
                    [
                        'price'    => $product->price / 100,
                        'currency' => 'BRL'
                    ]
                ]
            ]);

            $productId = $productResponse->json()['data']['id'];
            
            $product->pipedrive_id = $productId;
            $product->save();


        } catch (\Exception $e) {
            session()->flash(
                'error',
                'Ocorreu um erro ao salvar o produto no Pipedrive.'
            );
            throw $e;
        }
    }

    public function render()
    {
        return view('livewire.products.create');
    }
}
