<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSeo;

class Product extends Model
{
    use HasFactory, HasSeo;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'specifications',
        'price',
        'images',
        'sku',
        'category_id',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_featured',
        'is_active',
        'sort_order',
        'views',
    ];

    protected $casts = [
        'specifications' => 'array',
        'images' => 'array',
        'meta_keywords' => 'array',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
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
        return "produk/{$this->slug}";
    }

    public function getFeaturedImageAttribute()
    {
        return $this->images[0] ?? null;
    }

    public function getFeaturedImage()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return asset('storage/product-images/' . $this->images[0]);
        }
        return asset('images/placeholder-product.jpg');
    }

    public function getSeoImage()
    {
        return $this->getFeaturedImage();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopePopular($query)
    {
        return $query->orderBy('views', 'desc');
    }

    // Generate structured data for product
    public function getStructuredData()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $this->name,
            'description' => $this->short_description ?: strip_tags($this->description),
            'image' => $this->getSeoImage(),
            'sku' => $this->sku,
            'category' => $this->category->name,
            'url' => route('produk.detail', $this->slug),
            'offers' => [
                '@type' => 'Offer',
                'price' => $this->price ? number_format($this->price, 0, '', '') : null,
                'priceCurrency' => 'IDR',
                'availability' => 'https://schema.org/InStock',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'Dewa Rackindo'
                ]
            ]
        ];
    }
}
