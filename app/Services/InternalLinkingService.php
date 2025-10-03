<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Category;
use App\Models\BlogPost;

class InternalLinkingService
{
    /**
     * Generate related products for internal linking
     */
    public static function getRelatedProducts($product, $limit = 4)
    {
        return Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit($limit)
            ->get();
    }

    /**
     * Generate related blog posts for internal linking
     */
    public static function getRelatedBlogPosts($blogPost, $limit = 3)
    {
        $keywords = explode(',', $blogPost->meta_keywords ?? '');
        $keywords = array_map('trim', $keywords);

        $query = BlogPost::where('id', '!=', $blogPost->id)
            ->where('is_published', true);

        // Find posts with similar keywords
        if (!empty($keywords)) {
            $query->where(function ($q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('meta_keywords', 'like', '%' . $keyword . '%')
                        ->orWhere('title', 'like', '%' . $keyword . '%')
                        ->orWhere('content', 'like', '%' . $keyword . '%');
                }
            });
        }

        return $query->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Generate breadcrumb navigation for SEO
     */
    public static function generateBreadcrumbs($type, $data = null)
    {
        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => url('/')]
        ];

        switch ($type) {
            case 'product':
                $breadcrumbs[] = ['name' => 'Produk', 'url' => route('produk')];
                if ($data && $data->category) {
                    $breadcrumbs[] = [
                        'name' => $data->category->name,
                        'url' => route('produk.kategori', $data->category->slug)
                    ];
                }
                if ($data) {
                    $breadcrumbs[] = ['name' => $data->name, 'url' => null];
                }
                break;

            case 'category':
                $breadcrumbs[] = ['name' => 'Produk', 'url' => route('produk')];
                if ($data) {
                    $breadcrumbs[] = ['name' => $data->name, 'url' => null];
                }
                break;

            case 'blog':
                $breadcrumbs[] = ['name' => 'Blog', 'url' => route('blog')];
                if ($data) {
                    $breadcrumbs[] = ['name' => $data->title, 'url' => null];
                }
                break;

            case 'project':
                $breadcrumbs[] = ['name' => 'Project', 'url' => route('project')];
                if ($data) {
                    $breadcrumbs[] = ['name' => $data->title, 'url' => null];
                }
                break;

            case 'tentang-kami':
                $breadcrumbs[] = ['name' => 'Tentang Kami', 'url' => null];
                break;

            case 'kontak':
                $breadcrumbs[] = ['name' => 'Kontak', 'url' => null];
                break;
        }

        return $breadcrumbs;
    }

    /**
     * Generate contextual internal links for content
     */
    public static function generateContextualLinks($content)
    {
        $links = [
            // Product-related keywords
            'rak minimarket' => route('produk.kategori', 'rak-minimarket'),
            'rak supermarket' => route('produk.kategori', 'rak-supermarket'),
            'rak gudang' => route('produk.kategori', 'rak-gudang'),
            'perlengkapan toko' => route('produk.kategori', 'keperluan-toko'),
            'rak display' => route('produk'),
            'fixtures toko' => route('produk'),

            // Service-related keywords
            'konsultasi gratis' => route('kontak'),
            'desain layout' => route('kontak'),
            'instalasi rak' => route('kontak'),
            'custom rak' => route('kontak'),

            // Company-related keywords
            'pabrik rak' => route('tentang-kami'),
            'dewa rackindo' => route('tentang-kami'),
            'pengalaman' => route('tentang-kami'),
            'kualitas' => route('tentang-kami'),

            // Location-related keywords
            'gresik' => route('kontak'),
            'jawa timur' => route('kontak'),
            'surabaya' => route('kontak'),
        ];

        foreach ($links as $keyword => $url) {
            $pattern = '/\b' . preg_quote($keyword, '/') . '\b/i';
            $replacement = '<a href="' . $url . '" class="text-blue-600 hover:text-blue-800 underline" title="' . ucfirst($keyword) . '">' . $keyword . '</a>';

            // Only replace if not already within an anchor tag
            $content = preg_replace_callback($pattern, function ($matches) use ($replacement, $content) {
                $pos = strpos($content, $matches[0]);
                $before = substr($content, 0, $pos);

                // Check if already within an anchor tag
                if (preg_match('/<a[^>]*>(?:[^<]|<(?!\/a>))*$/i', $before)) {
                    return $matches[0]; // Don't replace if already in a link
                }

                return $replacement;
            }, $content, 1); // Only replace first occurrence
        }

        return $content;
    }

    /**
     * Generate anchor navigation for long content
     */
    public static function generateAnchorNavigation($content)
    {
        $headings = [];
        preg_match_all('/<h([2-6])[^>]*>([^<]+)<\/h[2-6]>/i', $content, $matches, PREG_SET_ORDER);

        foreach ($matches as $match) {
            $level = $match[1];
            $text = strip_tags($match[2]);
            $anchor = \Illuminate\Support\Str::slug($text);

            $headings[] = [
                'level' => $level,
                'text' => $text,
                'anchor' => $anchor
            ];

            // Add anchor to heading
            $content = str_replace(
                $match[0],
                '<h' . $level . ' id="' . $anchor . '">' . $text . '</h' . $level . '>',
                $content
            );
        }

        return [
            'content' => $content,
            'headings' => $headings
        ];
    }

    /**
     * Generate popular products for sidebar/footer
     */
    public static function getPopularProducts($limit = 5)
    {
        return Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('views', 'desc')
            ->limit($limit)
            ->get(['id', 'name', 'slug', 'price', 'images']);
    }

    /**
     * Generate recent blog posts for sidebar
     */
    public static function getRecentBlogPosts($limit = 5)
    {
        return BlogPost::where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get(['id', 'title', 'slug', 'published_at', 'featured_image']);
    }

    /**
     * Generate category navigation with product counts
     */
    public static function getCategoryNavigation()
    {
        return Category::where('is_active', true)
            ->withCount(['products' => function ($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('sort_order')
            ->get(['id', 'name', 'slug', 'icon']);
    }

    /**
     * Generate site-wide footer links for SEO
     */
    public static function getFooterLinks()
    {
        return [
            'products' => [
                'title' => 'Produk Kami',
                'links' => [
                    ['name' => 'Rak Minimarket', 'url' => route('produk.kategori', 'rak-minimarket')],
                    ['name' => 'Rak Supermarket', 'url' => route('produk.kategori', 'rak-supermarket')],
                    ['name' => 'Rak Gudang', 'url' => route('produk.kategori', 'rak-gudang')],
                    ['name' => 'Keperluan Toko', 'url' => route('produk.kategori', 'keperluan-toko')],
                    ['name' => 'Semua Produk', 'url' => route('produk')],
                ]
            ],
            'services' => [
                'title' => 'Layanan',
                'links' => [
                    ['name' => 'Konsultasi Gratis', 'url' => route('kontak')],
                    ['name' => 'Desain Layout', 'url' => route('kontak')],
                    ['name' => 'Instalasi', 'url' => route('kontak')],
                    ['name' => 'Custom Rak', 'url' => route('kontak')],
                    ['name' => 'Project', 'url' => route('project')],
                ]
            ],
            'company' => [
                'title' => 'Perusahaan',
                'links' => [
                    ['name' => 'Tentang Kami', 'url' => route('tentang-kami')],
                    ['name' => 'Kontak', 'url' => route('kontak')],
                    ['name' => 'Blog', 'url' => route('blog')],
                    ['name' => 'Sitemap', 'url' => route('sitemap')],
                ]
            ]
        ];
    }
}
