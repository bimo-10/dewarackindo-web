<div>
    {{-- SEO-Optimized Page Structure --}}
    @section('title', 'Tentang Dewa Rack Indo - Produsen Rak Minimarket & Supermarket Terpercaya #1 Indonesia')
    @section('description',
        'Dewa Rack Indo adalah produsen rak minimarket, supermarket, dan gondola terpercaya sejak
        2010. Dengan 8000m² fasilitas modern, 15+ engineer ahli, dan 1000+ proyek sukses. ISO certified, garansi 2 tahun,
        konsultasi gratis.')
    @section('keywords',
        'rak minimarket, rak supermarket, gondola, rak toko, produsen rak indonesia, dewa rack indo,
        rak retail, rak display, shelving system, minimarket equipment, supermarket fixture')

        {{-- Structured Data for SEO --}}
        @push('structured-data')
            {{-- <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Dewa Rack Indo",
        "alternateName": "PT Dewa Rack Indonesia",
        "description": "Produsen rak minimarket, supermarket, dan gondola terpercaya di Indonesia sejak 2010 dengan 1000+ proyek sukses",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('images/logo.png') }}",
        "image": "{{ asset('images/tentang-kami-hero.jpg') }}",
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+62-21-1234567",
            "contactType": "customer service",
            "availableLanguage": ["Indonesian", "English"],
            "areaServed": "ID"
        },
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Jl. Industri Raya No. 123",
            "addressLocality": "Jakarta",
            "addressRegion": "DKI Jakarta",
            "postalCode": "12345",
            "addressCountry": "ID"
        },
        "foundingDate": "2010",
        "numberOfEmployees": "50+",
        "makesOffer": [
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Product",
                    "name": "Rak Minimarket Premium",
                    "description": "Rak display untuk minimarket dengan kualitas premium dan desain modern",
                    "category": "Retail Equipment"
                }
            },
            {
                "@type": "Offer",
                "itemOffered": {
                    "@type": "Product",
                    "name": "Sistem Rak Supermarket",
                    "description": "Sistem rak gondola untuk supermarket modern dengan kapasitas tinggi",
                    "category": "Retail Equipment"
                }
            }
        ],
        "hasCredential": [
            {
                "@type": "EducationalOccupationalCredential",
                "credentialCategory": "certification",
                "name": "ISO 9001:2015 Quality Management System"
            },
            {
                "@type": "EducationalOccupationalCredential",
                "credentialCategory": "certification",
                "name": "SNI Certified Manufacturing"
            }
        ],
        "award": [
            "Best Manufacturer - Indonesia Retail Awards 2023",
            "Green Industry Certification - Sustainable Manufacturing"
        ],
        "sameAs": [
            "https://www.facebook.com/dewarackindo",
            "https://www.instagram.com/dewarackindo",
            "https://www.linkedin.com/company/dewarackindo"
        ]
    }
    </script> --}}

            {{-- Breadcrumb Structured Data --}}
            {{-- <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Beranda",
                "item": "{{ url('/') }}"
            },
            {
                "@type": "ListItem",
                "position": 2,
                "name": "Tentang Kami",
                "item": "{{ url('/tentang-kami') }}"
            }
        ]
    }
    </script> --}}

            {{-- FAQ Structured Data for better SEO --}}
            {{-- <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "Apa itu Dewa Rack Indo?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Dewa Rack Indo adalah produsen rak minimarket, supermarket, dan gondola terpercaya di Indonesia sejak 2010. Kami memiliki fasilitas produksi seluas 8000m² dengan tim engineer ahli dan telah menyelesaikan 1000+ proyek sukses."
                }
            },
            {
                "@type": "Question",
                "name": "Mengapa memilih Dewa Rack Indo?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Kami menawarkan kualitas premium dengan sertifikasi ISO 9001:2015, garansi 2 tahun, konsultasi gratis, dan instalasi profesional. Tim kami terdiri dari 15+ engineer berpengalaman dengan fasilitas modern Industry 4.0."
                }
            },
            {
                "@type": "Question",
                "name": "Apa saja produk yang tersedia?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Kami memproduksi berbagai jenis rak retail termasuk rak minimarket, rak supermarket, gondola, rak display, dan custom rack sesuai kebutuhan bisnis retail modern."
                }
            }
        ]
    }
    </script> --}}
        @endpush

        {{-- Open Graph & Twitter Cards --}}
        @push('meta-tags')
            <meta property="og:title"
                content="Dewa Rack Indo - Produsen Rak Retail Terpercaya #1 Indonesia | 1000+ Proyek Sukses">
            <meta property="og:description"
                content="Produsen rak minimarket & supermarket terdepan di Indonesia. 15+ tahun pengalaman, fasilitas 8000m², tim engineer ahli, ISO certified. Konsultasi gratis & garansi 2 tahun!">
            <meta property="og:image" content="{{ asset('images/tentang-kami-og.jpg') }}">
            <meta property="og:url" content="{{ url('/tentang-kami') }}">
            <meta property="og:type" content="website">
            <meta property="og:site_name" content="Dewa Rack Indo">

            <meta name="twitter:card" content="summary_large_image">
            <meta name="twitter:title" content="Dewa Rack Indo - Produsen Rak Retail Terpercaya Indonesia">
            <meta name="twitter:description"
                content="Solusi lengkap rak minimarket & supermarket. 1000+ proyek sukses, fasilitas modern 8000m², tim ahli berpengalaman. Konsultasi gratis!">
            <meta name="twitter:image" content="{{ asset('images/tentang-kami-twitter.jpg') }}">

            <link rel="canonical" href="{{ url('/tentang-kami') }}">

            {{-- Enhanced SEO Meta Tags --}}
            <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
            <meta name="author" content="Dewa Rack Indo">
            <meta name="publisher" content="Dewa Rack Indo">
            <meta name="language" content="Indonesian">
            <meta name="geo.region" content="ID">
            <meta name="geo.placename" content="Jakarta, Indonesia">
        @endpush

        {{-- Breadcrumb Navigation for SEO --}}
        {{-- <nav aria-label="Breadcrumb" class="bg-gray-50 py-3">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <ol class="flex items-center space-x-2 text-sm">
                    <li>
                        <a href="{{ url('/') }}" class="text-gray-500 hover:text-indigo-600 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                            </svg>
                            <span class="sr-only">Beranda</span>
                        </a>
                    </li>
                    <li class="flex items-center">
                        <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                clip-rule="evenodd" />
                        </svg>
                        <span class="ml-2 text-gray-900 font-medium">Tentang Kami</span>
                    </li>
                </ol>
            </div>
        </nav> --}}

        {{-- Main Content with SEO-optimized structure --}}
        <main role="main" aria-label="Tentang Dewa Rack Indo">
            {{-- Page sections with proper semantic HTML --}}
            <article itemscope itemtype="https://schema.org/AboutPage">
                <meta itemprop="name" content="Tentang Dewa Rack Indo">
                <meta itemprop="description"
                    content="Profil lengkap Dewa Rack Indo sebagai produsen rak retail terpercaya di Indonesia">

                @include('livewire.tentang-kami.hero-section')
                @include('livewire.tentang-kami.company-overview-section')
                @include('livewire.tentang-kami.values-section')
                @include('livewire.tentang-kami.team-facility-section')
                @include('livewire.tentang-kami.cta-section')
            </article>
        </main>

        {{-- Internal Linking for SEO --}}
        <section class="py-12 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Jelajahi Lebih Lanjut</h2>
                    <p class="text-gray-600">Temukan informasi lengkap tentang produk dan layanan kami</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <a href="/produk"
                        class="group bg-white rounded-xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100">
                        <div
                            class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-indigo-200 transition-colors">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-indigo-600 transition-colors">
                            Produk Kami</h3>
                        <p class="text-gray-600">Koleksi lengkap rak minimarket, supermarket, dan gondola berkualitas
                            premium</p>
                    </a>

                    <a href="/project"
                        class="group bg-white rounded-xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100">
                        <div
                            class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-green-200 transition-colors">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-4m-5 0H9m0 0H5m4 0V9a2 2 0 012-2h2a2 2 0 012 2v12" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-green-600 transition-colors">
                            Portfolio Project</h3>
                        <p class="text-gray-600">Lihat 1000+ proyek sukses yang telah kami kerjakan di seluruh Indonesia</p>
                    </a>

                    <a href="/kontak"
                        class="group bg-white rounded-xl p-6 shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100">
                        <div
                            class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-4 group-hover:bg-orange-200 transition-colors">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-orange-600 transition-colors">
                            Hubungi Kami</h3>
                        <p class="text-gray-600">Dapatkan konsultasi gratis dan penawaran terbaik untuk kebutuhan bisnis
                            Anda</p>
                    </a>
                </div>
            </div>
        </section>
    </div>
