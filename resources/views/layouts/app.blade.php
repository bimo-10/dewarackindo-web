<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dewarackindo - Pabrik Rak Minimarket')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body class="font-['Inter'] overflow-x-hidden">
    <!-- Top Header -->
    <header class="hidden md:bg-gray-900 md:text-white md:py-2 md:text-sm md:block">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center">
                <div class="flex items-center gap-6">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-envelope text-sm"></i>
                        dewarackindo@gmail.com
                    </span>
                    <span class="flex items-center gap-2">
                        <i class="fas fa-map-marker-alt text-sm"></i>
                        Jl. Kepatihan Industri II No. 88A Menganti, Gresik
                    </span>
                </div>
                <div class="flex items-center gap-4">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-phone text-sm"></i>
                        +62 812-3456-7890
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
                    <h1 class="text-2xl font-bold text-gray-800">
                        <span class="text-primary">DEWA</span>RACKINDO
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
                            <a href="#" class="block text-gray-600 hover:text-orange-500 py-1">Rak Supermarket</a>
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

    @stack('scripts')
</body>

</html>
