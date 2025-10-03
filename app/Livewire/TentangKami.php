<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\View;

class TentangKami extends Component
{
    public function mount()
    {
        // Comprehensive SEO optimization for "Tentang Kami" page
        $this->setSeoData();
    }

    private function setSeoData()
    {
        // Primary SEO data optimized for ranking #1
        $seoData = [
            'title' => 'Tentang Dewa Rack Indo - Produsen Rak Minimarket & Supermarket Terpercaya #1 Indonesia',
            'description' => 'Dewa Rack Indo adalah produsen rak minimarket, supermarket, dan gondola terpercaya sejak 2010. Dengan 8000m² fasilitas modern, 15+ engineer ahli, dan 1000+ proyek sukses. ISO certified, garansi 2 tahun, konsultasi gratis. Solusi terlengkap untuk bisnis retail modern di seluruh Indonesia.',
            'keywords' => 'rak minimarket, rak supermarket, gondola, rak toko, produsen rak indonesia, dewa rack indo, rak retail, rak display, shelving system, minimarket equipment, supermarket fixture, rak gudang, rak warehouse, custom rack, rak besi, rak baja, retail solution indonesia',
            'canonical' => url('/tentang-kami'),
            'og_title' => 'Dewa Rack Indo - Produsen Rak Retail Terpercaya #1 Indonesia | 1000+ Proyek Sukses',
            'og_description' => 'Produsen rak minimarket & supermarket terdepan di Indonesia. 15+ tahun pengalaman, fasilitas 8000m², tim engineer ahli, ISO certified. Konsultasi gratis & garansi 2 tahun!',
            'og_image' => asset('images/tentang-kami-og.jpg'),
            'og_url' => url('/tentang-kami'),
            'twitter_title' => 'Dewa Rack Indo - Produsen Rak Retail Terpercaya Indonesia',
            'twitter_description' => 'Solusi lengkap rak minimarket & supermarket. 1000+ proyek sukses, fasilitas modern 8000m², tim ahli berpengalaman. Konsultasi gratis!',
            'twitter_image' => asset('images/tentang-kami-twitter.jpg'),
            'schema_data' => $this->getSchemaData(),
            'breadcrumbs' => [
                ['name' => 'Beranda', 'url' => url('/')],
                ['name' => 'Tentang Kami', 'url' => url('/tentang-kami')]
            ]
        ];

        // Share SEO data with view
        View::share('seo', $seoData);
    }

    private function getSchemaData()
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => 'Dewa Rack Indo',
            'alternateName' => 'PT Dewa Rack Indonesia',
            'description' => 'Produsen rak minimarket, supermarket, dan gondola terpercaya di Indonesia sejak 2010 dengan 1000+ proyek sukses',
            'url' => url('/'),
            'logo' => asset('images/logo.png'),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+62-21-1234567',
                'contactType' => 'customer service',
                'availableLanguage' => ['Indonesian', 'English']
            ],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => 'Jl. Industri Raya No. 123',
                'addressLocality' => 'Jakarta',
                'addressRegion' => 'DKI Jakarta',
                'postalCode' => '12345',
                'addressCountry' => 'ID'
            ],
            'foundingDate' => '2010',
            'numberOfEmployees' => '50+',
            'makesOffer' => [
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Product',
                        'name' => 'Rak Minimarket',
                        'description' => 'Rak display untuk minimarket dengan kualitas premium'
                    ]
                ],
                [
                    '@type' => 'Offer',
                    'itemOffered' => [
                        '@type' => 'Product',
                        'name' => 'Rak Supermarket',
                        'description' => 'Sistem rak gondola untuk supermarket modern'
                    ]
                ]
            ],
            'hasCredential' => [
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'certification',
                    'name' => 'ISO 9001:2015 Quality Management System'
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'certification',
                    'name' => 'SNI Certified Manufacturing'
                ]
            ],
            'award' => [
                'Best Manufacturer - Indonesia Retail Awards 2023',
                'Green Industry Certification - Sustainable Manufacturing'
            ],
            'sameAs' => [
                'https://www.facebook.com/dewarackindo',
                'https://www.instagram.com/dewarackindo',
                'https://www.linkedin.com/company/dewarackindo',
                'https://www.youtube.com/channel/dewarackindo'
            ]
        ];
    }

    public function render()
    {
        return view('livewire.tentang-kami');
    }
}
