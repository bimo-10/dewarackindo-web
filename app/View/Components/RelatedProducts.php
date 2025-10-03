<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Services\InternalLinkingService;

class RelatedProducts extends Component
{
    public $products;
    public $title;

    public function __construct($product = null, $title = 'Produk Terkait', $limit = 4)
    {
        $this->title = $title;

        if ($product) {
            $this->products = InternalLinkingService::getRelatedProducts($product, $limit);
        } else {
            $this->products = InternalLinkingService::getPopularProducts($limit);
        }
    }

    public function render()
    {
        return view('components.related-products');
    }
}
