<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Beranda;
use App\Livewire\TentangKami;
use App\Livewire\Produk;
use App\Livewire\ProdukKategori;
use App\Livewire\ProdukDetail;
use App\Livewire\Project;
use App\Livewire\ProjectDetail;
use App\Livewire\Blog;
use App\Livewire\BlogDetail;
use App\Livewire\Kontak;
use App\Http\Controllers\SitemapController;
use App\Services\SitemapService;
use App\Services\SeoTestingService;

Route::get('/', Beranda::class)->name('beranda');
Route::get('/tentang-kami', TentangKami::class)->name('tentang-kami');

// Produk routes
Route::get('/produk', Produk::class)->name('produk');
Route::get('/produk/kategori/{slug}', ProdukKategori::class)->name('produk.kategori');
Route::get('/produk/{slug}', ProdukDetail::class)->name('produk.detail');

// Project routes
Route::get('/project', Project::class)->name('project');
Route::get('/project/{slug}', ProjectDetail::class)->name('project.detail');

// Blog routes  
Route::get('/blog', Blog::class)->name('blog');
Route::get('/blog/category/{slug}', Blog::class)->name('blog.category');
Route::get('/blog/tag/{tag}', Blog::class)->name('blog.tag');
Route::get('/blog/{slug}', BlogDetail::class)->name('blog.detail');

// Kontak route
Route::get('/kontak', Kontak::class)->name('kontak');

// SEO and Sitemap routes
Route::get('/sitemap.xml', function () {
    return response(SitemapService::generateXmlSitemap())
        ->header('Content-Type', 'application/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    return response(SitemapService::generateRobotsTxt())
        ->header('Content-Type', 'text/plain');
})->name('robots');

// SEO Testing route (development only)
Route::get('/seo-test', function () {
    if (!app()->environment('local')) {
        abort(404);
    }

    $url = url('/');
    $results = SeoTestingService::performSeoAudit($url);

    return view('seo-test-results', compact('results'));
})->name('seo-test');

// SEO Routes
Route::get('/sitemap.xml', [SitemapController::class, 'index']);

Route::get('/robots.txt', function () {
    return response()->view('robots')->header('Content-Type', 'text/plain');
});
