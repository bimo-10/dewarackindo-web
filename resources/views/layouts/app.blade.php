<!DOCTYPE html>
<html lang="id" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Critical CSS for Core Web Vitals -->
    {!! App\Services\CoreWebVitalsService::generateCriticalCSS() !!}

    <!-- SEO Meta Tags -->
    <x-seo-meta :title="$seoTitle ?? 'Dewarackindo - Pabrik Rak Minimarket & Perlengkapan Toko Terpercaya'" :description="$seoDescription ??
        'Dewarackindo adalah pabrik rak minimarket dan perlengkapan toko terpercaya dengan harga langsung dari pabrik. Kami menyediakan rak minimarket, rak supermarket, rak gudang dan perlengkapan toko berkualitas tinggi di Gresik, Jawa Timur.'" :keywords="$seoKeywords ??
        'rak minimarket, pabrik rak, rak supermarket, rak gudang, perlengkapan toko, rak display, rak murah, rak berkualitas, pabrik rak gresik, rak minimarket murah, rak toko'" :image="$seoImage ?? asset('images/minimarket.jpg')" :type="$seoType ?? 'website'" />

    <title>{{ $seoTitle ?? '@yield("title", "Dewarackindo - Pabrik Rak Minimarket & Perlengkapan Toko Terpercaya")' }}
    </title>

    <!-- Resource Hints for Performance -->
    <link rel="dns-prefetch" href="//fonts.googleapis.com">
    <link rel="dns-prefetch" href="//www.googletagmanager.com">
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com">

    <!-- Preload critical resources -->
    <link rel="preload" href="{{ asset('css/app.css') }}" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <link rel="preload" href="{{ asset('js/app.js') }}" as="script">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Defer non-critical CSS -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style"
        onload="this.onload=null;this.rel='stylesheet'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </noscript>

    <!-- Defer jQuery loading -->
    <script defer src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- Analytics and Tracking -->
    @include('components.analytics', [
        'gtmId' => 'GTM-XXXXXXX', // Replace with your GTM ID
        'gaId' => 'G-XXXXXXXXXX', // Replace with your GA4 ID
        'facebookPixelId' => 'YOUR_PIXEL_ID', // Replace with your Facebook Pixel ID
    ])

    <!-- Google Ads Tracking -->
    @include('components.google-ads')

    <!-- Conversion Tracking -->
    @include('components.conversion-tracking')

    <!-- Schema Markup -->
    @if (isset($schemas) && !empty($schemas))
        <x-schema-markup :schemas="$schemas" />
    @endif

    @stack('head')

    <!-- Google Maps API -->
    <script async defer
        src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY', 'YOUR_API_KEY') }}&callback=initMap">
    </script>
</head>

<body class="font-['Inter'] overflow-x-hidden">
    <!-- Google Tag Manager (noscript) -->
    @include('components.gtm-noscript', [
        'gtmId' => 'GTM-XXXXXXX', // Replace with your GTM ID
    ])
    <!-- End Google Tag Manager (noscript) -->

    <!-- Top Header -->
    <header class="hidden md:bg-secondary md:text-white md:py-2 md:text-sm md:block">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-6">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-envelope text-sm text-primary"></i>
                        <span class="text-gray-200">dewarackindo@gmail.com</span>
                    </span>
                    <span class="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-sm text-primary"></i>
                        <span class="text-gray-200">Jl. Kepatihan Industri II No. 88A Menganti, Gresik</span>
                    </span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-phone text-sm text-primary"></i>
                        <span class="text-gray-200">+62 812-3456-7890</span>
                    </span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold text-neutral-dark">
                        <span class="text-white elegant-shine-text">DEWA</span><span
                            class="text-secondary">RACKINDO</span>
                    </h1>
                </div>

                <!-- Navigation Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="/"
                        class="{{ request()->is('/') ? 'text-orange-500 font-semibold' : 'text-gray-700 hover:text-orange-500' }} transition-colors">Beranda</a>
                    <a href="/tentang-kami"
                        class="{{ request()->is('tentang-kami') ? 'text-orange-500 font-semibold' : 'text-gray-700 hover:text-orange-500' }} transition-colors">Tentang
                        Kami</a>

                    <!-- Produk Dropdown -->
                    <div class="dropdown dropdown-hover">
                        <div tabindex="0" role="button"
                            class="text-gray-700 hover:text-orange-500 transition-colors flex items-center gap-1">
                            Produk
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                        <ul tabindex="0"
                            class="dropdown-content menu bg-white rounded-box z-[1] w-52 p-2 shadow-lg border">
                            <li><a href="#" class="text-gray-700 hover:text-orange-500">Rak Minimarket</a></li>
                            <li><a href="#" class="text-gray-700 hover:text-orange-500">Rak Supermarket</a></li>
                            <li><a href="#" class="text-gray-700 hover:text-orange-500">Rak Gudang</a></li>
                            <li><a href="#" class="text-gray-700 hover:text-orange-500">Perlengkapan Toko</a></li>
                        </ul>
                    </div>

                    <a href="/project" class="text-gray-700 hover:text-orange-500 transition-colors">Project</a>
                    <a href="/kontak" class="text-gray-700 hover:text-orange-500 transition-colors">Kontak</a>
                    <a href="/blog" class="text-gray-700 hover:text-orange-500 transition-colors">Blog</a>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button class="btn btn-ghost" onclick="toggleMobileMenu()">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden pb-4">
                <div class="flex flex-col space-y-2">
                    <a href="/"
                        class="{{ request()->is('/') ? 'text-orange-500 font-semibold' : 'text-gray-700 hover:text-orange-500' }} py-2">Beranda</a>
                    <a href="/tentang-kami"
                        class="{{ request()->is('tentang-kami') ? 'text-orange-500 font-semibold' : 'text-gray-700 hover:text-orange-500' }} py-2">Tentang
                        Kami</a>
                    <div class="collapse collapse-arrow">
                        <input type="checkbox" />
                        <div class="collapse-title text-gray-700 hover:text-orange-500 py-2 min-h-0">Produk</div>
                        <div class="collapse-content pl-4">
                            <a href="#" class="block text-gray-600 hover:text-orange-500 py-1">Rak Minimarket</a>
                            <a href="#" class="block text-gray-600 hover:text-orange-500 py-1">Rak
                                Supermarket</a>
                            <a href="#" class="block text-gray-600 hover:text-orange-500 py-1">Rak Gudang</a>
                            <a href="#" class="block text-gray-600 hover:text-orange-500 py-1">Perlengkapan
                                Toko</a>
                        </div>
                    </div>
                    <a href="/project" class="text-gray-700 hover:text-orange-500 py-2">Project</a>
                    <a href="/kontak" class="text-gray-700 hover:text-orange-500 py-2">Kontak</a>
                    <a href="/blog" class="text-gray-700 hover:text-orange-500 py-2">Blog</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">
                        <span class="text-primary">DEWA</span>RACKINDO
                    </h3>
                    <p class="text-gray-300 mb-4">
                        Pabrik rak minimarket dan perlengkapan toko terpercaya dengan kualitas terbaik dan harga
                        langsung dari pabrik.
                    </p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Produk</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-orange-500">Rak Minimarket</a></li>
                        <li><a href="#" class="hover:text-orange-500">Rak Supermarket</a></li>
                        <li><a href="#" class="hover:text-orange-500">Rak Gudang</a></li>
                        <li><a href="#" class="hover:text-orange-500">Perlengkapan Toko</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Perusahaan</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><a href="#" class="hover:text-orange-500">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-orange-500">Project</a></li>
                        <li><a href="#" class="hover:text-orange-500">Blog</a></li>
                        <li><a href="#" class="hover:text-orange-500">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <div class="text-gray-300 space-y-2">
                        <p>dewarackindo@gmail.com</p>
                        <p>+62 812-3456-7890</p>
                        <p>Jl. Kepatihan Industri II No. 88A<br>Menganti, Gresik</p>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="mt-12 pt-8 border-t border-gray-700">
                <h4 class="font-semibold mb-6 text-center">Lokasi Pabrik Kami</h4>
                <div class="grid lg:grid-cols-3 gap-8 items-center">
                    {{-- Map --}}
                    <div class="lg:col-span-2">
                        <div class="bg-gray-100 rounded-3xl shadow-2xl overflow-hidden border border-gray-200">
                            <div class="aspect-w-16 aspect-h-10">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.666!2d106.895!3d-6.18946!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTEnMjIuMSJTIDEwNsKwNTMnNDIuMCJF!5e0!3m2!1sen!2sid!4v1234567890"
                                    width="100%" height="400" style="border:0;" allowfullscreen=""
                                    loading="lazy" class="rounded-3xl"></iframe>
                            </div>
                        </div>
                    </div>

                    {{-- Location Info --}}
                    <div class="space-y-6">
                        <div
                            class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-100">
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-blue-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-2">Alamat Lengkap</h3>
                                    <p class="text-gray-700">
                                        Jl. Industri Raya No. 123<br>
                                        Kawasan Industri Pulogadung<br>
                                        Jakarta Timur 13930, Indonesia
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-6 border border-green-100">
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-green-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-2">Jam Kunjungan</h3>
                                    <div class="space-y-1 text-gray-700">
                                        <div class="flex justify-between">
                                            <span>Senin - Jumat</span>
                                            <span class="font-medium">08:00 - 17:00</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Sabtu</span>
                                            <span class="font-medium">08:00 - 12:00</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>Minggu</span>
                                            <span class="font-medium text-red-500">Tutup</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div
                            class="bg-gradient-to-br from-purple-50 to-violet-50 rounded-2xl p-6 border border-purple-100">
                            <div class="flex items-start gap-4">
                                <div
                                    class="flex-shrink-0 w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-bold text-gray-900 mb-2">Tips Kunjungan</h3>
                                    <ul class="text-gray-700 space-y-1 text-sm">
                                        <li>• Hubungi kami terlebih dahulu</li>
                                        <li>• Bawa ukuran/gambar toko Anda</li>
                                        <li>• Konsultasi gratis tersedia</li>
                                        <li>• Parkir luas dan aman</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        {{-- Quick Action Buttons --}}
                        <div class="grid grid-cols-2 gap-4">
                            <a href="https://maps.google.com/?q=Jl.+Industri+Raya+No.+123+Jakarta+Timur"
                                target="_blank"
                                class="flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-colors text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-1.447-.894L15 4m0 13V4m-6 3l6-3" />
                                </svg>
                                Buka Maps
                            </a>
                            <a href="tel:+622165456789"
                                class="flex items-center justify-center gap-2 px-4 py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-colors text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                Telepon
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; {{ date('Y') }} Dewarackindo. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <div>
        <button id="scrollToTop"
            class="fixed bottom-6 right-6 bg-orange-500 hover:bg-orange-600 text-white p-3 rounded-full shadow-lg transition-all duration-300 transform translate-y-16 opacity-0 z-50 group w-14 h-14">
            <i class="fas fa-chevron-up text-lg group-hover:scale-110 transition-transform duration-300"></i>
        </button>
    </div>
    <script>
        $(document).ready(function() {
            // Scroll to Top functionality
            const $scrollToTopBtn = $('#scrollToTop');
            let hasAnimated = false;

            // Show/hide button based on scroll position
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 300) {
                    $scrollToTopBtn.removeClass('translate-y-16 opacity-0').addClass(
                        'translate-y-0 opacity-100');

                    // Add pulse animation when first appearing
                    if (!hasAnimated) {
                        $scrollToTopBtn.addClass('animate-pulse');
                        setTimeout(function() {
                            $scrollToTopBtn.removeClass('animate-pulse');
                        }, 2000);
                        hasAnimated = true;
                    }
                } else {
                    $scrollToTopBtn.removeClass('translate-y-0 opacity-100').addClass(
                        'translate-y-16 opacity-0');
                }
            });

            // Smooth scroll to top
            $scrollToTopBtn.on('click', function() {
                $('html, body').animate({
                    scrollTop: 0
                }, 600);
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            window.toggleMobileMenu = function() {
                $('#mobile-menu').toggleClass('hidden');
            };
        });
    </script>

    <!-- Core Web Vitals Optimization -->
    {!! App\Services\CoreWebVitalsService::generateOptimizationScript() !!}

    <!-- Google Maps Initialization -->
    <script>
        function initMap() {
            // Koordinat lokasi pabrik (Gresik, Jawa Timur)
            const location = {
                lat: -7.1234567,
                lng: 112.6123456
            }; // Sesuaikan dengan koordinat sebenarnya

            // Opsi untuk peta
            const map = new google.maps.Map(document.getElementById("map"), {
                zoom: 15,
                center: location,
                mapTypeControl: true,
                streetViewControl: true,
                fullscreenControl: true,
                zoomControl: true,
                styles: [{
                        "featureType": "all",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "weight": "2.00"
                        }]
                    },
                    {
                        "featureType": "all",
                        "elementType": "geometry.stroke",
                        "stylers": [{
                            "color": "#9c9c9c"
                        }]
                    },
                    {
                        "featureType": "all",
                        "elementType": "labels.text",
                        "stylers": [{
                            "visibility": "on"
                        }]
                    },
                    {
                        "featureType": "landscape",
                        "elementType": "all",
                        "stylers": [{
                            "color": "#f2f2f2"
                        }]
                    },
                    {
                        "featureType": "landscape",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "color": "#ffffff"
                        }]
                    },
                    {
                        "featureType": "landscape.man_made",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "color": "#ffffff"
                        }]
                    },
                    {
                        "featureType": "poi",
                        "elementType": "all",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "road",
                        "elementType": "all",
                        "stylers": [{
                                "saturation": -100
                            },
                            {
                                "lightness": 45
                            }
                        ]
                    },
                    {
                        "featureType": "road",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "color": "#eeeeee"
                        }]
                    },
                    {
                        "featureType": "road",
                        "elementType": "labels.text.fill",
                        "stylers": [{
                            "color": "#7b7b7b"
                        }]
                    },
                    {
                        "featureType": "road",
                        "elementType": "labels.text.stroke",
                        "stylers": [{
                            "color": "#ffffff"
                        }]
                    },
                    {
                        "featureType": "road.highway",
                        "elementType": "all",
                        "stylers": [{
                            "visibility": "simplified"
                        }]
                    },
                    {
                        "featureType": "road.arterial",
                        "elementType": "labels.icon",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "transit",
                        "elementType": "all",
                        "stylers": [{
                            "visibility": "off"
                        }]
                    },
                    {
                        "featureType": "water",
                        "elementType": "all",
                        "stylers": [{
                                "color": "#46bcec"
                            },
                            {
                                "visibility": "on"
                            }
                        ]
                    },
                    {
                        "featureType": "water",
                        "elementType": "geometry.fill",
                        "stylers": [{
                            "color": "#c8d7d4"
                        }]
                    },
                    {
                        "featureType": "water",
                        "elementType": "labels.text.fill",
                        "stylers": [{
                            "color": "#070707"
                        }]
                    },
                    {
                        "featureType": "water",
                        "elementType": "labels.text.stroke",
                        "stylers": [{
                            "color": "#ffffff"
                        }]
                    }
                ]
            });

            // Menambahkan marker untuk lokasi pabrik
            const marker = new google.maps.Marker({
                position: location,
                map: map,
                title: "PT Dewanata Rack Indo - Pabrik Gresik",
                icon: {
                    url: "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 24 24' fill='%23dc2626'%3E%3Cpath d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E",
                    scaledSize: new google.maps.Size(40, 40),
                    anchor: new google.maps.Point(20, 40)
                }
            });

            // Info window untuk marker
            const infoWindow = new google.maps.InfoWindow({
                content: `
                    <div style="max-width: 300px; padding: 10px;">
                        <h3 style="margin: 0 0 10px 0; color: #1f2937; font-size: 16px; font-weight: 600;">PT Dewanata Rack Indo</h3>
                        <p style="margin: 0 0 8px 0; color: #4b5563; font-size: 14px;">
                            <strong>Alamat:</strong><br>
                            Jl. Kepatihan Industri II No. 88A<br>
                            Menganti, Gresik, Jawa Timur
                        </p>
                        <p style="margin: 0 0 8px 0; color: #4b5563; font-size: 14px;">
                            <strong>Telepon:</strong> +62 812-3456-7890
                        </p>
                        <div style="margin-top: 10px;">
                            <a href="https://maps.google.com/?q=Jl.+Kepatihan+Industri+II+No.+88A+Menganti+Gresik" 
                               target="_blank" 
                               style="display: inline-block; background: #dc2626; color: white; padding: 8px 16px; text-decoration: none; border-radius: 6px; font-size: 13px; font-weight: 500;">
                                Buka di Google Maps
                            </a>
                        </div>
                    </div>
                `
            });

            // Event listener untuk marker
            marker.addListener("click", () => {
                infoWindow.open(map, marker);
            });

            // Buka info window secara default
            infoWindow.open(map, marker);
        }

        // Fallback jika Google Maps API gagal dimuat
        window.addEventListener('load', function() {
            if (typeof google === 'undefined') {
                console.warn('Google Maps API failed to load');
                document.getElementById('map').innerHTML =
                    '<div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #f3f4f6; color: #6b7280;">' +
                    '<p>Maps tidak dapat dimuat. <a href="https://maps.google.com/?q=Jl.+Kepatihan+Industri+II+No.+88A+Menganti+Gresik" target="_blank" style="color: #dc2626;">Lihat di Google Maps</a></p>' +
                    '</div>';
            }
        });
    </script>

    @stack('scripts')

    <!-- WhatsApp Floating Button -->
    <x-whatsapp-float />
</body>

</html>
