<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSeo;
use Carbon\Carbon;

class BlogPost extends Model
{
    use HasFactory, HasSeo;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'content',
        'featured_image',
        'gallery_images',
        'category_id',
        'tags',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_published',
        'is_featured',
        'published_at',
        'views',
        'reading_time',
    ];

    protected $casts = [
        'gallery_images' => 'array',
        'tags' => 'array',
        'meta_keywords' => 'array',
        'is_published' => 'boolean',
        'is_featured' => 'boolean',
        'published_at' => 'datetime',
        'views' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getRouteUrl()
    {
        return "blog/{$this->slug}";
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true)
            ->where('published_at', '<=', now());
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    public function scopePopular($query)
    {
        return $query->orderBy('views', 'desc');
    }

    public function getFeaturedImage()
    {
        if ($this->featured_image) {
            return asset('storage/blog/' . $this->featured_image);
        }
        return asset('images/placeholder-blog.jpg');
    }

    public function getReadingTimeAttribute($value)
    {
        if ($value) {
            return $value;
        }

        $wordCount = str_word_count(strip_tags($this->content));
        return max(1, ceil($wordCount / 200)); // Average reading speed
    }

    public function getExcerptAttribute($value)
    {
        if ($value) {
            return $value;
        }

        return str($this->content)->stripTags()->limit(160);
    }

    // Generate structured data for blog post
    public function getStructuredData()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->title,
            'description' => $this->getSeoDescription(),
            'image' => $this->getSeoImage(),
            'datePublished' => $this->published_at->toISOString(),
            'dateModified' => $this->updated_at->toISOString(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'Dewa Rackindo'
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Dewa Rackindo',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo-dewa-rackindo.jpg')
                ]
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $this->getCanonicalUrl()
            ]
        ];
    }
}
