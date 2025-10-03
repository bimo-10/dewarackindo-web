<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Services\InternalLinkingService;

class ProdukDetail extends Component
{
    public Product $product;

    public function mount($slug)
    {
        $this->product = Product::where('slug', $slug)
            ->where('is_active', true)
            ->with('category')
            ->firstOrFail();

        // Increment views
        $this->product->increment('views');
    }

    public function render()
    {
        $relatedProducts = InternalLinkingService::getRelatedProducts($this->product, 4);

        return view('livewire.produk-detail', compact('relatedProducts'));
    }
}
