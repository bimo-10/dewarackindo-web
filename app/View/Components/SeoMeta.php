<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SeoMeta extends Component
{
    public $title;
    public $description;
    public $keywords;
    public $image;
    public $url;
    public $type;

    public function __construct(
        $title = 'Dewarackindo - Pabrik Rak Minimarket & Perlengkapan Toko Terpercaya',
        $description = 'Dewarackindo adalah pabrik rak minimarket dan perlengkapan toko terpercaya dengan harga langsung dari pabrik. Kami menyediakan rak minimarket, rak supermarket, rak gudang dan perlengkapan toko berkualitas tinggi di Gresik, Jawa Timur.',
        $keywords = 'rak minimarket, pabrik rak, rak supermarket, rak gudang, perlengkapan toko, rak display, rak murah, rak berkualitas, pabrik rak gresik, rak minimarket murah, rak toko',
        $image = null,
        $url = null,
        $type = 'website'
    ) {
        $this->title = $title;
        $this->description = $description;
        $this->keywords = $keywords;
        $this->image = $image ?: asset('images/minimarket.jpg');
        $this->url = $url ?: request()->url();
        $this->type = $type;
    }

    public function render()
    {
        return view('components.seo-meta');
    }
}
