<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HasSeo;

class Project extends Model
{
    use HasFactory, HasSeo;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'short_description',
        'client_name',
        'location',
        'completion_date',
        'images',
        'before_after_images',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'is_featured',
        'is_active',
        'sort_order',
        'views',
    ];

    protected $casts = [
        'completion_date' => 'date',
        'images' => 'array',
        'before_after_images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'views' => 'integer',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    public function getRouteUrl()
    {
        return "project/{$this->slug}";
    }

    public function getFeaturedImageAttribute()
    {
        return $this->images[0] ?? null;
    }

    public function getFeaturedImage()
    {
        if (!empty($this->images) && is_array($this->images)) {
            return asset('storage/projects/' . $this->images[0]);
        }
        return asset('images/placeholder-project.jpg');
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
        return $query->orderBy('sort_order')->orderBy('completion_date', 'desc');
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('completion_date', 'desc');
    }
}
