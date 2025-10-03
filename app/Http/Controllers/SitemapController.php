<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function index()
    {
        $urls = [
            [
                'url' => url('/'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'daily',
                'priority' => '1.0'
            ],
            [
                'url' => url('/tentang-kami'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'url' => url('/produk/rak-minimarket'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => url('/produk/rak-supermarket'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => url('/produk/rak-gudang'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => url('/produk/perlengkapan-toko'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.9'
            ],
            [
                'url' => url('/project'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ],
            [
                'url' => url('/blog'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'daily',
                'priority' => '0.8'
            ],
            [
                'url' => url('/kontak'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.6'
            ]
        ];

        return response()->view('sitemap.xml', compact('urls'))
            ->header('Content-Type', 'application/xml');
    }
}
