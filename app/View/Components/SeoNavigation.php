<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Services\InternalLinkingService;

class SeoNavigation extends Component
{
    public $categories;
    public $popularProducts;
    public $recentBlogPosts;

    public function __construct()
    {
        $this->categories = InternalLinkingService::getCategoryNavigation();
        $this->popularProducts = InternalLinkingService::getPopularProducts(3);
        $this->recentBlogPosts = InternalLinkingService::getRecentBlogPosts(3);
    }

    public function render()
    {
        return view('components.seo-navigation');
    }
}
