<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\BlogPost;
use App\Models\Category;

class Blog extends Component
{
    use WithPagination;

    public $search = '';
    public $selectedCategory = '';
    public $selectedTag = '';
    public $slug = null; // For category route parameter
    public $tag = null;  // For tag route parameter

    protected $queryString = [
        'search' => ['except' => ''],
        'selectedCategory' => ['except' => ''],
        'selectedTag' => ['except' => '']
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function updatingSelectedTag()
    {
        $this->resetPage();
    }

    public function mount($slug = null, $tag = null)
    {
        // If we're on category route, set selectedCategory
        if ($slug) {
            $this->selectedCategory = $slug;
        }

        // If we're on tag route, set selectedTag
        if ($tag) {
            $this->selectedTag = $tag;
        }
    }

    public function filterByCategory($categorySlug)
    {
        $this->selectedCategory = $categorySlug;
        $this->resetPage();
    }

    public function render()
    {
        $query = BlogPost::where('is_published', true)
            ->where('published_at', '<=', now())
            ->with(['category']);

        // Apply search filter
        if ($this->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->search . '%')
                    ->orWhere('excerpt', 'like', '%' . $this->search . '%')
                    ->orWhere('content', 'like', '%' . $this->search . '%');
            });
        }

        // Apply category filter
        if ($this->selectedCategory) {
            $query->whereHas('category', function ($q) {
                $q->where('slug', $this->selectedCategory);
            });
        }

        // Apply tag filter
        if ($this->selectedTag) {
            $query->where('tags', 'like', '%' . $this->selectedTag . '%');
        }

        $posts = $query->latest('published_at')->paginate(6);

        // Get featured post (latest featured or first post)
        $featuredPost = BlogPost::where('is_published', true)
            ->where('published_at', '<=', now())
            ->where('is_featured', true)
            ->latest('published_at')
            ->first();

        if (!$featuredPost) {
            $featuredPost = BlogPost::where('is_published', true)
                ->where('published_at', '<=', now())
                ->latest('published_at')
                ->first();
        }

        // Remove featured post from regular posts if it exists
        if ($featuredPost && !$this->search && !$this->selectedCategory && !$this->selectedTag) {
            $posts = BlogPost::where('is_published', true)
                ->where('published_at', '<=', now())
                ->where('id', '!=', $featuredPost->id)
                ->with(['category'])
                ->latest('published_at')
                ->paginate(6);
        }

        $categories = Category::whereHas('blogPosts', function ($q) {
            $q->where('is_published', true);
        })
            ->withCount(['blogPosts' => function ($q) {
                $q->where('is_published', true);
            }])
            ->get();

        $popularPosts = BlogPost::where('is_published', true)
            ->where('published_at', '<=', now())
            ->orderBy('views', 'desc')
            ->limit(5)
            ->get();

        // Get popular tags
        $popularTags = BlogPost::where('is_published', true)
            ->where('published_at', '<=', now())
            ->whereNotNull('tags')
            ->get()
            ->pluck('tags')
            ->flatten()
            ->countBy()
            ->sortDesc()
            ->take(10)
            ->keys();

        return view('livewire.blog', compact(
            'posts',
            'featuredPost',
            'categories',
            'popularPosts',
            'popularTags'
        ));
    }
}
