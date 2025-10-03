<?php

namespace App\Traits;

trait HasSeo
{
    public function getSeoTitle()
    {
        return $this->meta_title ?: $this->title ?? $this->name;
    }

    public function getSeoDescription()
    {
        return $this->meta_description ?: $this->excerpt ?? $this->short_description ?? str($this->description)->limit(160);
    }

    public function getSeoKeywords()
    {
        return $this->meta_keywords;
    }

    public function getCanonicalUrl()
    {
        return url($this->getRouteUrl());
    }

    public function getSeoImage()
    {
        if ($this->featured_image) {
            return asset('storage/' . $this->featured_image);
        }

        if ($this->image) {
            return asset('storage/' . $this->image);
        }

        if (isset($this->images) && is_array($this->images) && count($this->images) > 0) {
            return asset('storage/' . $this->images[0]);
        }

        return asset('images/logo-dewa-rackindo.jpg');
    }

    public function incrementViews()
    {
        $this->increment('views');
    }
}
