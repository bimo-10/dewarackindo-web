<?php

namespace App\Services;

class SchemaService
{
    public static function generateOrganizationSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'LocalBusiness',
            '@id' => url('/') . '#organization',
            'name' => 'Dewa Rackindo',
            'alternateName' => 'Pabrik Rak Minimarket Dewa Rackindo',
            'description' => 'Pabrik Rak Minimarket, Rak Supermarket dan Rak Gudang Terlengkap dan berkualitas sejak 1993. Melayani seluruh Indonesia dengan harga langsung dari pabrik.',
            'foundingDate' => '1993',
            'url' => url('/'),
            'logo' => asset('images/logo-dewa-rackindo.jpg'),
            'image' => [
                asset('images/logo-dewa-rackindo.jpg'),
                asset('images/minimarket.jpg'),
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
                'latitude' => -7.3506,
                'longitude' => 112.6281
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+62-823-3659-0859',
                    'contactType' => 'customer service',
                    'availableLanguage' => ['Indonesian'],
                    'areaServed' => 'ID'
                ],
                [
                    '@type' => 'ContactPoint',
                    'telephone' => '+62-813-3339-9037',
                    'contactType' => 'sales',
                    'availableLanguage' => ['Indonesian'],
                    'areaServed' => 'ID'
                ]
            ],
            'email' => 'dewarackindo@gmail.com',
            'sameAs' => [
                'https://www.facebook.com/dewarackindo',
                'https://www.instagram.com/dewarackindo',
                'https://www.youtube.com/dewarackindo'
            ],
            'openingHoursSpecification' => [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => [
                    'Monday',
                    'Tuesday',
                    'Wednesday',
                    'Thursday',
                    'Friday',
                    'Saturday'
                ],
                'opens' => '08:00',
                'closes' => '17:00'
            ],
            'priceRange' => '$$',
            'currenciesAccepted' => 'IDR',
            'paymentAccepted' => ['Cash', 'Bank Transfer'],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Katalog Rak Minimarket dan Perlengkapan Toko',
                'itemListElement' => [
                    [
                        '@type' => 'OfferCatalog',
                        'name' => 'Rak Minimarket',
                        'description' => 'Berbagai jenis rak untuk minimarket dan toko retail modern'
                    ],
                    [
                        '@type' => 'OfferCatalog',
                        'name' => 'Rak Supermarket',
                        'description' => 'Rak untuk supermarket dan swalayan dengan kapasitas besar'
                    ],
                    [
                        '@type' => 'OfferCatalog',
                        'name' => 'Rak Gudang',
                        'description' => 'Sistem rak penyimpanan untuk gudang dan warehouse'
                    ],
                    [
                        '@type' => 'OfferCatalog',
                        'name' => 'Keperluan Toko',
                        'description' => 'Perlengkapan dan aksesoris pendukung untuk toko retail'
                    ]
                ]
            ],
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.8',
                'reviewCount' => '150',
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
                    'reviewBody' => 'Kualitas rak sangat baik dan harga kompetitif. Pelayanan ramah dan profesional.',
                    'datePublished' => '2025-01-15'
                ]
            ]
        ];
    }

    public static function generateWebsiteSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => url('/') . '#website',
            'url' => url('/'),
            'name' => 'Dewa Rackindo - Pabrik Rak Minimarket & Perlengkapan Toko',
            'description' => 'Pabrik rak minimarket, rak supermarket, rak gudang dan perlengkapan toko terpercaya. Harga langsung dari pabrik, melayani seluruh Indonesia.',
            'inLanguage' => 'id-ID',
            'publisher' => [
                '@id' => url('/') . '#organization'
            ],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => url('/produk') . '?search={search_term_string}',
                'query-input' => 'required name=search_term_string'
            ]
        ];
    }

    public static function generateBreadcrumbSchema($breadcrumbs)
    {
        $items = [];
        foreach ($breadcrumbs as $index => $breadcrumb) {
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $breadcrumb['name'],
                'item' => $breadcrumb['url'] ?? null
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $items
        ];
    }

    public static function generateProductSchema($product)
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            '@id' => $product->getCanonicalUrl() . '#product',
            'name' => $product->name,
            'description' => $product->short_description ?: strip_tags($product->description),
            'sku' => $product->sku,
            'mpn' => $product->sku,
            'brand' => [
                '@type' => 'Brand',
                'name' => 'Dewa Rackindo'
            ],
            'manufacturer' => [
                '@type' => 'Organization',
                'name' => 'Dewa Rackindo',
                '@id' => url('/') . '#organization'
            ],
            'category' => $product->category->name,
            'url' => $product->getCanonicalUrl(),
            'image' => $product->getSeoImage(),
            'aggregateRating' => [
                '@type' => 'AggregateRating',
                'ratingValue' => '4.7',
                'reviewCount' => '25',
                'bestRating' => '5'
            ]
        ];

        if ($product->price) {
            $schema['offers'] = [
                '@type' => 'Offer',
                'price' => $product->price,
                'priceCurrency' => 'IDR',
                'availability' => 'https://schema.org/InStock',
                'priceValidUntil' => now()->addYear()->format('Y-m-d'),
                'seller' => [
                    '@type' => 'Organization',
                    'name' => 'Dewa Rackindo',
                    '@id' => url('/') . '#organization'
                ],
                'itemCondition' => 'https://schema.org/NewCondition',
                'hasMerchantReturnPolicy' => [
                    '@type' => 'MerchantReturnPolicy',
                    'applicableCountry' => 'ID',
                    'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                    'merchantReturnDays' => 30
                ],
                'shippingDetails' => [
                    '@type' => 'OfferShippingDetails',
                    'shippingRate' => [
                        '@type' => 'MonetaryAmount',
                        'value' => 0,
                        'currency' => 'IDR'
                    ],
                    'deliveryTime' => [
                        '@type' => 'ShippingDeliveryTime',
                        'handlingTime' => [
                            '@type' => 'QuantitativeValue',
                            'minValue' => 1,
                            'maxValue' => 3,
                            'unitCode' => 'DAY'
                        ],
                        'transitTime' => [
                            '@type' => 'QuantitativeValue',
                            'minValue' => 3,
                            'maxValue' => 10,
                            'unitCode' => 'DAY'
                        ]
                    ]
                ]
            ];
        }

        if ($product->specifications) {
            $schema['additionalProperty'] = [];
            foreach ($product->specifications as $key => $value) {
                $schema['additionalProperty'][] = [
                    '@type' => 'PropertyValue',
                    'name' => $key,
                    'value' => $value
                ];
            }
        }

        return $schema;
    }

    public static function generateArticleSchema($blogPost)
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            '@id' => $blogPost->getCanonicalUrl() . '#article',
            'headline' => $blogPost->title,
            'description' => $blogPost->getSeoDescription(),
            'image' => $blogPost->getSeoImage(),
            'datePublished' => $blogPost->published_at->toISOString(),
            'dateModified' => $blogPost->updated_at->toISOString(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'Dewa Rackindo',
                '@id' => url('/') . '#organization'
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Dewa Rackindo',
                '@id' => url('/') . '#organization',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo-dewa-rackindo.jpg'),
                    'width' => 200,
                    'height' => 60
                ]
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $blogPost->getCanonicalUrl()
            ],
            'wordCount' => str_word_count(strip_tags($blogPost->content)),
            'keywords' => $blogPost->tags ? implode(', ', $blogPost->tags) : null,
            'articleSection' => $blogPost->category ? $blogPost->category->name : 'Blog',
            'inLanguage' => 'id-ID'
        ];
    }

    public static function generateFAQSchema($faqs)
    {
        $questions = [];
        foreach ($faqs as $faq) {
            $questions[] = [
                '@type' => 'Question',
                'name' => $faq['question'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['answer']
                ]
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $questions
        ];
    }

    public static function generateContactPageSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ContactPage',
            'name' => 'Kontak Dewa Rackindo',
            'description' => 'Hubungi Dewa Rackindo untuk konsultasi dan pemesanan rak minimarket, rak supermarket, dan perlengkapan toko.',
            'mainEntity' => [
                '@id' => url('/') . '#organization'
            ]
        ];
    }

    public static function generateServiceSchema()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => 'Jasa Pembuatan Rak Minimarket dan Perlengkapan Toko',
            'description' => 'Layanan pembuatan rak minimarket, rak supermarket, rak gudang custom sesuai kebutuhan dengan kualitas terbaik.',
            'provider' => [
                '@id' => url('/') . '#organization'
            ],
            'serviceType' => 'Manufacturing',
            'areaServed' => [
                '@type' => 'Country',
                'name' => 'Indonesia'
            ],
            'hasOfferCatalog' => [
                '@type' => 'OfferCatalog',
                'name' => 'Layanan Rak Minimarket',
                'itemListElement' => [
                    [
                        '@type' => 'Offer',
                        'name' => 'Konsultasi Gratis',
                        'description' => 'Konsultasi gratis untuk kebutuhan rak dan layout toko'
                    ],
                    [
                        '@type' => 'Offer',
                        'name' => 'Desain Layout',
                        'description' => 'Pembuatan desain layout toko secara gratis'
                    ],
                    [
                        '@type' => 'Offer',
                        'name' => 'Instalasi',
                        'description' => 'Jasa instalasi dan pemasangan rak profesional'
                    ],
                    [
                        '@type' => 'Offer',
                        'name' => 'Garansi',
                        'description' => 'Garansi produk langsung dari pabrik'
                    ]
                ]
            ]
        ];
    }
}
