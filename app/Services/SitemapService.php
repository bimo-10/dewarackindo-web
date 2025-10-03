<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use App\Models\BlogPost;
use App\Models\Project;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cache;

class SitemapService
{
    /**
     * Generate comprehensive sitemap
     */
    public static function generateSitemap()
    {
        return Cache::remember('sitemap', 60 * 60 * 24, function () {
            $urls = [];

            // Static pages
            $urls = array_merge($urls, self::getStaticPages());

            // Dynamic content
            $urls = array_merge($urls, self::getProductPages());
            $urls = array_merge($urls, self::getCategoryPages());
            $urls = array_merge($urls, self::getBlogPages());
            $urls = array_merge($urls, self::getProjectPages());

            return $urls;
        });
    }

    /**
     * Get static pages for sitemap
     */
    private static function getStaticPages()
    {
        return [
            [
                'url' => url('/'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'daily',
                'priority' => '1.0'
            ],
            [
                'url' => route('tentang-kami'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.8'
            ],
            [
                'url' => route('produk'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'daily',
                'priority' => '0.9'
            ],
            [
                'url' => route('project'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'weekly',
                'priority' => '0.7'
            ],
            [
                'url' => route('blog'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'daily',
                'priority' => '0.8'
            ],
            [
                'url' => route('kontak'),
                'lastmod' => now()->toISOString(),
                'changefreq' => 'monthly',
                'priority' => '0.6'
            ]
        ];
    }

    /**
     * Get product pages for sitemap
     */
    private static function getProductPages()
    {
        return Product::where('is_active', true)
            ->with('category')
            ->get()
            ->map(function ($product) {
                return [
                    'url' => route('produk.detail', [$product->category->slug ?? 'kategori', $product->slug]),
                    'lastmod' => $product->updated_at->toISOString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                    'images' => self::getProductImages($product)
                ];
            })
            ->toArray();
    }

    /**
     * Get category pages for sitemap
     */
    private static function getCategoryPages()
    {
        return Category::where('is_active', true)
            ->withCount('products')
            ->get()
            ->map(function ($category) {
                return [
                    'url' => route('produk.kategori', $category->slug),
                    'lastmod' => $category->updated_at->toISOString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.7'
                ];
            })
            ->toArray();
    }

    /**
     * Get blog pages for sitemap
     */
    private static function getBlogPages()
    {
        return BlogPost::where('is_published', true)
            ->get()
            ->map(function ($post) {
                return [
                    'url' => route('blog.detail', $post->slug),
                    'lastmod' => $post->updated_at->toISOString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                    'images' => self::getBlogImages($post)
                ];
            })
            ->toArray();
    }

    /**
     * Get project pages for sitemap
     */
    private static function getProjectPages()
    {
        return Project::where('is_active', true)
            ->get()
            ->map(function ($project) {
                return [
                    'url' => route('project.detail', $project->slug),
                    'lastmod' => $project->updated_at->toISOString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                    'images' => self::getProjectImages($project)
                ];
            })
            ->toArray();
    }

    /**
     * Get product images for sitemap
     */
    private static function getProductImages($product)
    {
        $images = [];

        if ($product->image) {
            $images[] = [
                'url' => asset('storage/' . $product->image),
                'title' => $product->name,
                'caption' => $product->short_description ?: $product->name
            ];
        }

        if ($product->images) {
            foreach ($product->images as $image) {
                $images[] = [
                    'url' => asset('storage/' . $image),
                    'title' => $product->name,
                    'caption' => $product->name . ' - Additional Image'
                ];
            }
        }

        return $images;
    }

    /**
     * Get blog images for sitemap
     */
    private static function getBlogImages($post)
    {
        $images = [];

        if ($post->featured_image) {
            $images[] = [
                'url' => asset('storage/' . $post->featured_image),
                'title' => $post->title,
                'caption' => $post->excerpt ?: $post->title
            ];
        }

        return $images;
    }

    /**
     * Get project images for sitemap
     */
    private static function getProjectImages($project)
    {
        $images = [];

        if ($project->featured_image) {
            $images[] = [
                'url' => asset('storage/' . $project->featured_image),
                'title' => $project->title,
                'caption' => $project->description ?: $project->title
            ];
        }

        if ($project->images) {
            foreach ($project->images as $image) {
                $images[] = [
                    'url' => asset('storage/' . $image),
                    'title' => $project->title,
                    'caption' => $project->title . ' - Project Image'
                ];
            }
        }

        return $images;
    }

    /**
     * Generate robots.txt content
     */
    public static function generateRobotsTxt()
    {
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Disallow: /api/\n";
        $content .= "Disallow: /storage/\n";
        $content .= "Disallow: /vendor/\n";
        $content .= "Disallow: /*?*\n";
        $content .= "\n";
        $content .= "Sitemap: " . url('/sitemap.xml') . "\n";
        $content .= "Sitemap: " . url('/sitemap-images.xml') . "\n";
        $content .= "\n";
        $content .= "# Crawl-delay for politeness\n";
        $content .= "Crawl-delay: 1\n";

        return $content;
    }

    /**
     * Generate XML sitemap
     */
    public static function generateXmlSitemap()
    {
        $urls = self::generateSitemap();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"';
        $xml .= ' xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";

        foreach ($urls as $url) {
            $xml .= '<url>' . "\n";
            $xml .= '<loc>' . htmlspecialchars($url['url']) . '</loc>' . "\n";
            $xml .= '<lastmod>' . $url['lastmod'] . '</lastmod>' . "\n";
            $xml .= '<changefreq>' . $url['changefreq'] . '</changefreq>' . "\n";
            $xml .= '<priority>' . $url['priority'] . '</priority>' . "\n";

            // Add images if present
            if (isset($url['images']) && !empty($url['images'])) {
                foreach ($url['images'] as $image) {
                    $xml .= '<image:image>' . "\n";
                    $xml .= '<image:loc>' . htmlspecialchars($image['url']) . '</image:loc>' . "\n";
                    $xml .= '<image:title>' . htmlspecialchars($image['title']) . '</image:title>' . "\n";
                    $xml .= '<image:caption>' . htmlspecialchars($image['caption']) . '</image:caption>' . "\n";
                    $xml .= '</image:image>' . "\n";
                }
            }

            $xml .= '</url>' . "\n";
        }

        $xml .= '</urlset>';

        return $xml;
    }

    /**
     * Clear sitemap cache
     */
    public static function clearCache()
    {
        Cache::forget('sitemap');
    }
}
