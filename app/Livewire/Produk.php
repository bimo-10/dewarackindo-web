<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Services\SeoService;
use Livewire\Component;
use Livewire\WithPagination;

class Produk extends Component
{
    use WithPagination;

    protected $layout = 'layouts.app';

    public $selectedCategory = '';
    public $search = '';
    public $sortBy = 'name';
    public $sortDirection = 'asc';

    protected $queryString = [
        'selectedCategory' => ['except' => ''],
        'search' => ['except' => ''],
        'sortBy' => ['except' => 'name'],
        'sortDirection' => ['except' => 'asc'],
    ];

    public function mount()
    {
        // SEO setup is now handled in render method
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortBy === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortBy = $field;
            $this->sortDirection = 'asc';
        }
        $this->resetPage();
    }

    public function render()
    {
        // Initialize SEO service
        $seoService = app(SeoService::class);
        $seoService->setTitle('Produk Rak Minimarket, Supermarket & Gudang Berkualitas')
            ->setDescription('Koleksi lengkap rak minimarket, rak supermarket, rak gudang dan perlengkapan toko berkualitas tinggi. Harga langsung dari pabrik, pengiriman seluruh Indonesia.')
            ->setKeywords(['produk rak minimarket', 'rak supermarket', 'rak gudang', 'perlengkapan toko', 'jual rak', 'harga rak minimarket', 'katalog rak'])
            ->setType('website');

        $categories = Category::active()->ordered()->get();

        $products = Product::with('category')
            ->active()
            ->when($this->selectedCategory, function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', $this->selectedCategory);
                });
            })
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%')
                        ->orWhere('short_description', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate(12);

        // Generate structured data for product catalog
        $structuredData = $seoService->generateJsonLd([
            '@type' => 'ItemList',
            'name' => 'Katalog Produk Rak Minimarket dan Perlengkapan Toko',
            'description' => 'Koleksi lengkap rak minimarket, rak supermarket, rak gudang dari Dewa Rackindo',
            'numberOfItems' => $products->total(),
            'itemListElement' => $products->getCollection()->map(function ($product, $index) {
                return [
                    '@type' => 'ListItem',
                    'position' => $index + 1,
                    'item' => $product->getStructuredData()
                ];
            })->toArray()
        ]);

        return view('livewire.produk', [
            'categories' => $categories,
            'products' => $products,
            'seoService' => $seoService,
            'structuredData' => $structuredData
        ]);
    }
}
