<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\BlogPost;

class BlogDetail extends Component
{
    public BlogPost $post;

    public function mount($slug)
    {
        $this->post = BlogPost::where('slug', $slug)
            ->where('is_published', true)
            ->firstOrFail();

        // Increment views
        $this->post->increment('views');
    }

    public function render()
    {
        $relatedPosts = BlogPost::where('id', '!=', $this->post->id)
            ->where('category_id', $this->post->category_id)
            ->where('is_published', true)
            ->limit(3)
            ->get();

        return view('livewire.blog-detail', compact('relatedPosts'));
    }
}
