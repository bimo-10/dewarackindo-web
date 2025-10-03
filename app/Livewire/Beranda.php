<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\SchemaService;
use App\Models\Product;
use App\Models\Project;
use App\Models\BlogPost;
use App\Models\Testimonial;
use App\Models\Category;

class Beranda extends Component
{
    protected $layout = 'layouts.app';

    public $seoTitle = 'Dewarackindo - Pabrik Rak Minimarket #1 di Indonesia | Berkualitas Premium & Harga Terjangkau';
    public $seoDescription = 'Dewarackindo adalah pabrik rak minimarket #1 di Indonesia dengan 15+ tahun pengalaman. Menyediakan rak minimarket, rak supermarket, rak gudang premium berkualitas tinggi dengan harga langsung dari pabrik. Garansi 5 tahun, instalasi gratis, pengiriman ke seluruh Indonesia. Telah dipercaya 5000+ toko. Konsultasi gratis 24/7!';
    public $seoKeywords = 'rak minimarket, pabrik rak minimarket Indonesia, rak supermarket murah, rak gudang berkualitas, perlengkapan toko lengkap, rak display modern, rak gondola premium, fixtures minimarket, equipment toko, rak custom design, pabrik rak Gresik, jual rak minimarket termurah, rak toko berkualitas tinggi, supplier rak Indonesia';

    public function render()
    {
        // Get data from database
        $featuredProducts = Product::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('views', 'desc')
            ->limit(6)
            ->get();

        $recentProjects = Project::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('completion_date', 'desc')
            ->limit(4)
            ->get();

        $testimonials = Testimonial::where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $recentBlogs = BlogPost::where('is_published', true)
            ->where('is_featured', true)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        $productCategories = Category::whereHas('products', function ($query) {
            $query->where('is_active', true);
        })->limit(4)->get();

        $schemas = [
            SchemaService::generateOrganizationSchema(),
            SchemaService::generateWebsiteSchema(),
            SchemaService::generateServiceSchema(),
            SchemaService::generateBreadcrumbSchema([
                ['name' => 'Beranda', 'url' => url('/')]
            ]),
            $this->generateEnhancedLocalBusinessSchema(),
            $this->generateProductSchema($featuredProducts),
            $this->generateReviewSchema($testimonials),
            SchemaService::generateFAQSchema([
                [
                    'question' => 'Mengapa memilih Dewarackindo sebagai supplier rak minimarket?',
                    'answer' => 'Dewarackindo adalah pabrik rak minimarket #1 di Indonesia dengan 15+ tahun pengalaman. Kami menawarkan kualitas premium dengan harga langsung dari pabrik, garansi 5 tahun, instalasi gratis, dan telah dipercaya oleh 5000+ toko di seluruh Indonesia. Tim ahli kami siap memberikan konsultasi gratis 24/7.'
                ],
                [
                    'question' => 'Apakah rak minimarket bisa custom sesuai kebutuhan toko?',
                    'answer' => 'Ya, kami menyediakan layanan custom rak minimarket sesuai dengan kebutuhan dan ukuran ruangan Anda. Tim ahli kami akan membantu merancang layout yang optimal untuk memaksimalkan display produk dan meningkatkan omzet toko. Konsultasi design gratis!'
                ],
                [
                    'question' => 'Berapa lama waktu produksi dan pengiriman rak minimarket?',
                    'answer' => 'Waktu produksi rak minimarket standar 7-14 hari kerja. Untuk pesanan custom atau dalam jumlah besar 2-3 minggu. Pengiriman ke seluruh Indonesia dengan ekspedisi terpercaya. Untuk Jawa Timur dan sekitarnya tersedia layanan antar dan instalasi langsung.'
                ],
                [
                    'question' => 'Apa saja garansi yang diberikan untuk produk rak?',
                    'answer' => 'Semua produk rak minimarket bergaransi 5 tahun untuk kerusakan akibat cacat produksi. Garansi mencakup struktur utama, komponen hardware, dan finishing. Kami juga memberikan garansi kepuasan 100% dengan layanan after-sales terbaik.'
                ],
                [
                    'question' => 'Apakah tersedia paket lengkap untuk setup minimarket baru?',
                    'answer' => 'Ya, kami menyediakan paket lengkap setup minimarket termasuk rak display, kasir, trolley, keranjang belanja, dan perlengkapan toko lainnya. Tersedia juga layanan konsultasi layout toko gratis untuk memaksimalkan efisiensi ruangan dan meningkatkan penjualan.'
                ]
            ])
        ];

        return view('livewire.beranda')->with([
            'schemas' => $schemas,
            'featuredProducts' => $featuredProducts,
            'recentProjects' => $recentProjects,
            'testimonials' => $testimonials,
            'recentBlogs' => $recentBlogs,
            'productCategories' => $productCategories
        ]);
    }

    private function generateEnhancedLocalBusinessSchema()
    {
        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/') . '#localbusiness',
            'name' => 'Dewarackindo - Pabrik Rak Minimarket',
            'alternateName' => 'Dewa Rack Indo',
            'description' => $this->seoDescription,
            'url' => config('app.url'),
            'telephone' => '+62-823-3659-0859',
            'email' => 'info@dewarackindo.com',
            'priceRange' => 'Rp 500.000 - Rp 10.000.000',
            'paymentAccepted' => 'Cash, Bank Transfer, Credit Card',
            'currenciesAccepted' => 'IDR',
            'foundingDate' => '2008',
            'logo' => asset('images/logo-dewarackindo.png'),
            'image' => [
                asset('images/pabrik-dewarackindo.jpg'),
                asset('images/showroom-rak-minimarket.jpg'),
                asset('images/instalasi-rak-toko.jpg')
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Kepatihan Industri II No. 88A Menganti',
                'addressLocality' => 'Gresik',
                'addressRegion' => 'Jawa Timur',
                'postalCode' => '61174',
                'addressCountry' => 'ID'
            ],
            'geo' => [
                '@type' => 'GeoCoordinates',
                'latitude' => -7.1397,
                'longitude' => 112.6563
            ],
            'openingHours' => [
                'Mo-Sa 08:00-17:00',
                'Su 08:00-15:00'
            ],
            'serviceArea' => [
                '@type' => 'Country',
                'name' => 'Indonesia'
            ],
            'areaServed' => 'Indonesia',
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Katalog Rak Minimarket & Perlengkapan Toko',
                'itemListElement' => [
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Product',
                            'name' => 'Rak Minimarket Single Side',
                            'description' => 'Rak gondola single side untuk dinding toko dengan kapasitas 50kg per shelf'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Product',
                            'name' => 'Rak Minimarket Double Side',
                            'description' => 'Rak gondola double side untuk area tengah toko dengan akses dari kedua sisi'
                        ]
                    ],
                    [
                        '@type' => 'Offer',
                        'itemOffered' => [
                            '@type' => 'Product',
                            'name' => 'Rak Supermarket Heavy Duty',
                            'description' => 'Rak gondola heavy duty untuk supermarket dengan kapasitas beban tinggi'
                        ]
                    ]
                ]
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.9',
                'reviewCount' => '2847',
                'bestRating' => '5',
                'worstRating' => '1'
            ],
            'review' => [
                [
                    '@type' => 'Review',
                    'author' => [
                        '@type' => 'Person',
                        'name' => 'Budi Santoso'
                    ],
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => '5',
                        'bestRating' => '5'
                    ],
                    'reviewBody' => 'Kualitas rak dari Dewa Rackindo sangat bagus! Toko saya jadi lebih rapi dan omzet meningkat 40%. Pelayanan ramah dan instalasi cepat. Sangat recommended!'
                ],
                [
                    '@type' => 'Review',
                    'author' => [
                        '@type' => 'Person',
                        'name' => 'Sari Wijaya'
                    ],
                    'reviewRating' => [
                        '@type' => 'Rating',
                        'ratingValue' => '5',
                        'bestRating' => '5'
                    ],
                    'reviewBody' => 'Tim profesional dan hasil kerja memuaskan! Rak heavy duty nya tahan sampai sekarang, sudah 3 tahun. Investasi yang sangat menguntungkan untuk bisnis saya.'
                ]
            ],
            'sameAs' => [
                'https://www.facebook.com/dewarackindo',
                'https://www.instagram.com/dewarackindo',
                'https://wa.me/6282336590859',
                'https://goo.gl/maps/dewarackindo'
            ]
        ]);
    }

    private function generateProductSchema($products)
    {
        $productItems = [];
        foreach ($products->take(3) as $product) {
            $productItems[] = [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Product',
                    'name' => $product->name,
                    'description' => $product->short_description ?: strip_tags($product->description),
                    'price' => $product->price ? number_format($product->price, 0, '', '') : null,
                    'priceCurrency' => 'IDR',
                    'url' => route('produk.detail', $product->slug)
                ]
            ];
        }

        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            '@id' => url('/') . '#product',
            'name' => 'Rak Minimarket Premium Dewarackindo',
            'description' => 'Rak minimarket berkualitas premium dengan konstruksi baja kuat, finishing powder coating anti karat, dan desain modern. Tersedia dalam berbagai ukuran dan konfigurasi sesuai kebutuhan toko.',
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Dewarackindo'
            ],
            'manufacturer' => [
                '@type' => 'Organization',
                'name' => 'Dewarackindo'
            ],
            'image' => [
                asset('images/rak-minimarket-single.jpg'),
                asset('images/rak-minimarket-double.jpg'),
                asset('images/rak-supermarket-heavy-duty.jpg')
            ],
            'offers' => [
                '@type' => 'AggregateOffer',
                'priceCurrency' => 'IDR',
                'lowPrice' => '500000',
                'highPrice' => '10000000',
                'offerCount' => $products->count(),
                'availability' => 'https://schema.org/InStock',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'Dewarackindo'
                ],
                'warranty' => 'P5Y'
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.9',
                'reviewCount' => '2847',
                'bestRating' => '5',
                'worstRating' => '1'
            ],
            'category' => 'Retail Equipment',
            'keywords' => 'rak minimarket, rak toko, rak display, retail fixtures, perlengkapan toko',
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Katalog Rak Minimarket & Perlengkapan Toko',
                'itemListElement' => $productItems
            ],
            'additionalProperty' => [
                [
                    '@type' => 'PropertyValue',
                    'name' => 'Material',
                    'value' => 'Baja Berkualitas Tinggi'
                ],
                [
                    '@type' => 'PropertyValue',
                    'name' => 'Finishing',
                    'value' => 'Powder Coating Anti Karat'
                ],
                [
                    '@type' => 'PropertyValue',
                    'name' => 'Garansi',
                    'value' => '5 Tahun'
                ],
                [
                    '@type' => 'PropertyValue',
                    'name' => 'Kapasitas',
                    'value' => '50-100 kg per shelf'
                ]
            ]
        ]);
    }

    private function generateReviewSchema($testimonials)
    {
        $reviewItems = [];
        foreach ($testimonials->take(3) as $index => $testimonial) {
            $reviewItems[] = [
                '@type' => 'Review',
                'position' => $index + 1,
                'author' => [
                    '@type' => 'Person',
                    'name' => $testimonial->client_name,
                    'jobTitle' => $testimonial->client_position ? $testimonial->client_position . ' - ' . $testimonial->client_company : $testimonial->client_company
                ],
                'reviewRating' => [
                    '@type' => 'Rating',
                    'ratingValue' => (string) $testimonial->rating,
                    'bestRating' => '5'
                ],
                'reviewBody' => $testimonial->content,
                'itemReviewed' => [
                    '@type' => 'Product',
                    'name' => 'Produk Rak Dewarackindo'
                ]
            ];
        }

        return json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            '@id' => url('/') . '#reviews',
            'name' => 'Review Pelanggan Dewarackindo',
            'description' => 'Testimoni dan ulasan dari pelanggan yang telah menggunakan produk rak minimarket Dewarackindo',
            'itemListElement' => $reviewItems
        ]);
    }
}
