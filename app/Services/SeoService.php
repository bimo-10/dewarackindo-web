<?php

namespace App\Services;

class SeoService
{
    protected $title;
    protected $description;
    protected $keywords;
    protected $image;
    protected $url;
    protected $type = 'website';
    protected $siteName = 'Dewa Rackindo - Pabrik Rak Minimarket dan Perlengkapan Toko';

    public function setTitle($title)
    {
        $this->title = $title;
        return $this;
    }

    public function setDescription($description)
    {
        $this->description = $description;
        return $this;
    }

    public function setKeywords($keywords)
    {
        $this->keywords = is_array($keywords) ? implode(', ', $keywords) : $keywords;
        return $this;
    }

    public function setImage($image)
    {
        $this->image = $image;
        return $this;
    }

    public function setUrl($url)
    {
        $this->url = $url;
        return $this;
    }

    public function setType($type)
    {
        $this->type = $type;
        return $this;
    }

    public function getTitle()
    {
        return $this->title ? $this->title . ' | ' . $this->siteName : $this->siteName;
    }

    public function getDescription()
    {
        return $this->description ?: 'Pabrik Rak Minimarket, Rak Supermarket, Rak Gudang dan Perlengkapan Toko. Melayani seluruh Indonesia dengan harga terjangkau dan kualitas terbaik.';
    }

    public function getKeywords()
    {
        return $this->keywords ?: 'rak minimarket, rak supermarket, rak gudang, perlengkapan toko, rak gondola, jual rak toko, harga rak minimarket';
    }

    public function getImage()
    {
        return $this->image ?: asset('images/logo-dewa-rackindo.jpg');
    }

    public function getUrl()
    {
        return $this->url ?: url()->current();
    }

    public function getType()
    {
        return $this->type;
    }

    public function getSiteName()
    {
        return $this->siteName;
    }

    public function generateJsonLd($data = [])
    {
        $defaultData = [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => $this->siteName,
            'url' => config('app.url'),
            'logo' => $this->getImage(),
            'description' => $this->getDescription(),
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Kepatihan Industri II No. 88A Menganti',
                'addressLocality' => 'Gresik',
                'addressRegion' => 'Jawa Timur',
                'addressCountry' => 'ID'
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+62-823-3659-0859',
                'contactType' => 'customer service'
            ]
        ];

        return json_encode(array_merge($defaultData, $data));
    }
}
