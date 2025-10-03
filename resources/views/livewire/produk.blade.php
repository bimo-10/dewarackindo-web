<div>
    @section('title', 'Produk Rak Minimarket & Supermarket Terbaik Indonesia - Dewa Rack Indo')
    @section('description',
        'Jual rak minimarket, rak supermarket, rak gudang & perlengkapan toko berkualitas tinggi.
        Harga pabrik, pengiriman seluruh Indonesia. Konsultasi gratis dengan expert.')
    @section('keywords',
        'rak minimarket, rak supermarket, rak gudang, rak toko, rak display, rak gondola, rak single
        side, rak double side, perlengkapan toko, trolley supermarket, keranjang belanja, harga rak minimarket, jual rak
        toko')

        {{-- Hero Section --}}
        <section class="relative py-20 lg:py-28 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 overflow-hidden">
            <!-- Background Pattern -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60"
                xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff"
                fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]
                opacity-30"></div>

            <!-- Floating Elements -->
            <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute top-1/2 right-20 w-32 h-32 bg-blue-400/20 rounded-full blur-2xl animate-pulse delay-1000">
            </div>
            <div
                class="absolute bottom-20 left-1/4 w-16 h-16 bg-indigo-400/20 rounded-full blur-xl animate-pulse delay-500">
            </div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-5xl mx-auto">
                    <!-- Trust Badge -->
                    <div
                        class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6 border border-white/20">
                        <svg class="w-4 h-4 mr-2 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd" />
                        </svg>
                        Dipercaya 1000+ Toko & Minimarket Indonesia
                    </div>

                    <!-- Main Headlines -->
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                        <span class="block">Rak Minimarket &</span>
                        <span class="block bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
                            Perlengkapan Toko Terbaik
                        </span>
                    </h1>

                    <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-4xl mx-auto leading-relaxed">
                        Koleksi lengkap rak minimarket, rak supermarket, dan perlengkapan toko berkualitas tinggi. Harga
                        langsung dari pabrik dengan jaminan kualitas terbaik dan pengiriman ke seluruh Indonesia
                    </p>

                    <!-- Stats Bar -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="text-2xl font-bold text-white">{{ $products->total() ?? '500+' }}</div>
                            <div class="text-blue-200 text-sm">Produk Tersedia</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="text-2xl font-bold text-white">1000+</div>
                            <div class="text-blue-200 text-sm">Toko Terlayani</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="text-2xl font-bold text-white">15+</div>
                            <div class="text-blue-200 text-sm">Tahun Pengalaman</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                            <div class="text-2xl font-bold text-white">98%</div>
                            <div class="text-blue-200 text-sm">Kepuasan Client</div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-8">
                        <a href="#produk-terbaru"
                            class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-semibold rounded-2xl hover:from-yellow-300 hover:to-orange-400 transform hover:scale-105 transition-all duration-300 shadow-xl">
                            <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 2L3 7v11a2 2 0 002 2h4v-6h2v6h4a2 2 0 002-2V7l-7-5z"
                                    clip-rule="evenodd" />
                            </svg>
                            Lihat Produk Kami
                        </a>
                        <a href="https://api.whatsapp.com/send?phone=6282336590859&text=Halo%20Mas%20Haris....%20Saya%20Ingin%20Konsultasi%20Produk%20Rak%20di%20Dewa%20Rackindo%20😊%20Terimakasih....."
                            target="_blank"
                            class="group inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-2xl hover:bg-white/20 border border-white/20 transform hover:scale-105 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2 group-hover:animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            Konsultasi Gratis
                        </a>
                    </div>

                    <!-- Quick Features -->
                    <div
                        class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500/20 to-emerald-500/20 backdrop-blur-sm rounded-full text-green-100 border border-green-400/30">
                        <div class="w-2 h-2 bg-green-400 rounded-full mr-3 animate-pulse"></div>
                        <span class="text-sm font-medium">✓ Gratis Ongkir Jawa • ✓ Garansi 1 Tahun • ✓ Harga
                            Pabrik</span>
                    </div>
                </div>
            </div>
        </section>

        <div class="bg-gray-50 py-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" id="produk-terbaru">

                {{-- Modern Breadcrumb --}}
                <nav class="mb-8" aria-label="Breadcrumb">
                    <div class="bg-white/50 backdrop-blur-sm rounded-2xl px-6 py-4 shadow-sm border border-gray-200/50">
                        <ol class="flex items-center space-x-3 text-sm">
                            <li>
                                <a href="{{ route('beranda') }}"
                                    class="flex items-center text-blue-600 hover:text-blue-800 transition-colors">
                                    <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z" />
                                    </svg>
                                    Beranda
                                </a>
                            </li>
                            <li>
                                <svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </li>
                            <li class="text-gray-900 font-medium flex items-center">
                                <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                                Produk
                            </li>
                        </ol>
                    </div>
                </nav>

                {{-- Modern Filter dan Search --}}
                <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 mb-12 relative overflow-hidden">
                    <!-- Background Pattern -->
                    <div
                        class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-blue-50 to-transparent rounded-full -mr-32 -mt-32 opacity-50">
                    </div>
                    <div
                        class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-purple-50 to-transparent rounded-full -ml-24 -mb-24 opacity-50">
                    </div>

                    <div class="relative z-10">
                        <!-- Section Header -->
                        <div class="text-center mb-8">
                            <div
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-100 to-purple-100 rounded-full text-blue-800 text-sm font-medium mb-4">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                        clip-rule="evenodd" />
                                </svg>
                                Pencarian & Filter Cerdas
                            </div>
                            <h2 class="text-2xl font-bold text-gray-900 mb-2">Temukan Produk Impian Anda</h2>
                            <p class="text-gray-600">Gunakan filter canggih untuk menemukan produk yang tepat sesuai
                                kebutuhan toko Anda</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <!-- Advanced Search -->
                            <div class="group">
                                <label for="search" class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                    Cari Produk
                                </label>
                                <div class="relative">
                                    <input type="text" wire:model.live.debounce.300ms="search" id="search"
                                        placeholder="Ketik nama produk, SKU, atau deskripsi..."
                                        class="w-full bg-gray-50 border-0 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300 text-gray-700 placeholder-gray-500 group-hover:bg-white">
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Category Filter -->
                            <div class="group">
                                <label for="category" class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    Kategori
                                </label>
                                <div class="relative">
                                    <select wire:model.live="selectedCategory" id="category"
                                        class="w-full bg-gray-50 border-0 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-green-500 focus:bg-white transition-all duration-300 text-gray-700 group-hover:bg-white appearance-none">
                                        <option value="">Semua Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->slug }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Sort By -->
                            <div class="group">
                                <label for="sortBy" class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 4h13M3 8h9m-9 4h9m5-4v12m0 0l-4-4m4 4l4-4" />
                                    </svg>
                                    Urutkan Berdasarkan
                                </label>
                                <div class="relative">
                                    <select wire:model.live="sortBy" id="sortBy"
                                        class="w-full bg-gray-50 border-0 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-purple-500 focus:bg-white transition-all duration-300 text-gray-700 group-hover:bg-white appearance-none">
                                        <option value="name">Nama Produk</option>
                                        <option value="price">Harga</option>
                                        <option value="created_at">Terbaru</option>
                                        <option value="views">Populer</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Sort Direction -->
                            <div class="group">
                                <label for="sortDirection"
                                    class="flex items-center text-sm font-semibold text-gray-700 mb-3">
                                    <svg class="w-4 h-4 mr-2 text-orange-500" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                                    </svg>
                                    Urutan
                                </label>
                                <div class="relative">
                                    <select wire:model.live="sortDirection" id="sortDirection"
                                        class="w-full bg-gray-50 border-0 rounded-2xl px-6 py-4 focus:ring-2 focus:ring-orange-500 focus:bg-white transition-all duration-300 text-gray-700 group-hover:bg-white appearance-none">
                                        <option value="asc">A-Z / Rendah-Tinggi</option>
                                        <option value="desc">Z-A / Tinggi-Rendah</option>
                                    </select>
                                    <div class="absolute inset-y-0 right-0 pr-6 flex items-center pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Filter Tags -->
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-sm font-semibold text-gray-700">Filter Cepat:</h3>
                                @if ($search || $selectedCategory)
                                    <button wire:click="$set('search', '')" wire:click="$set('selectedCategory', '')"
                                        class="text-xs text-blue-600 hover:text-blue-800 font-medium">
                                        Reset Filter
                                    </button>
                                @endif
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <button wire:click="$set('selectedCategory', 'rak-minimarket')"
                                    class="px-4 py-2 bg-gradient-to-r from-blue-50 to-blue-100 hover:from-blue-100 hover:to-blue-200 text-blue-700 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105">
                                    🏪 Rak Minimarket
                                </button>
                                <button wire:click="$set('selectedCategory', 'rak-supermarket')"
                                    class="px-4 py-2 bg-gradient-to-r from-green-50 to-green-100 hover:from-green-100 hover:to-green-200 text-green-700 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105">
                                    🛒 Rak Supermarket
                                </button>
                                <button wire:click="$set('selectedCategory', 'rak-gudang')"
                                    class="px-4 py-2 bg-gradient-to-r from-purple-50 to-purple-100 hover:from-purple-100 hover:to-purple-200 text-purple-700 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105">
                                    📦 Rak Gudang
                                </button>
                                <button wire:click="$set('sortBy', 'price')"
                                    class="px-4 py-2 bg-gradient-to-r from-orange-50 to-orange-100 hover:from-orange-100 hover:to-orange-200 text-orange-700 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105">
                                    💰 Termurah
                                </button>
                                <button wire:click="$set('sortBy', 'views')"
                                    class="px-4 py-2 bg-gradient-to-r from-red-50 to-red-100 hover:from-red-100 hover:to-red-200 text-red-700 rounded-full text-sm font-medium transition-all duration-300 transform hover:scale-105">
                                    🔥 Terpopuler
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Modern Products Grid --}}
                <div class="mb-12">
                    <!-- Section Header -->
                    <div class="text-center mb-12">
                        <div
                            class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full text-green-800 text-sm font-medium mb-4">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                                    clip-rule="evenodd" />
                            </svg>
                            Koleksi Produk Terlengkap
                        </div>
                        <h2 class="text-3xl font-bold text-gray-900 mb-4">Produk Berkualitas Tinggi</h2>
                        <p class="text-gray-600 max-w-2xl mx-auto">Temukan berbagai pilihan rak dan perlengkapan toko
                            terbaik yang telah dipercaya ribuan pelanggan di seluruh Indonesia</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                        @forelse($products as $product)
                            <article
                                class="group bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                                <div class="relative overflow-hidden">
                                    <!-- Product Image -->
                                    <div
                                        class="aspect-w-4 aspect-h-3 bg-gradient-to-br from-gray-100 to-gray-200 relative">
                                        @if ($product->featured_image)
                                            <img src="{{ asset('storage/' . $product->featured_image) }}"
                                                alt="{{ $product->name }}"
                                                class="w-full h-56 object-cover group-hover:scale-110 transition-transform duration-700">
                                        @else
                                            <div
                                                class="w-full h-56 bg-gradient-to-br from-blue-100 via-purple-50 to-blue-200 flex items-center justify-center group-hover:from-blue-200 group-hover:to-purple-100 transition-all duration-500">
                                                <svg class="w-20 h-20 text-blue-400 group-hover:text-blue-500 transition-colors"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="1.5"
                                                        d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                                </svg>
                                            </div>
                                        @endif

                                        <!-- Overlay Gradient -->
                                        <div
                                            class="absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                        </div>

                                        <!-- Category Badge -->
                                        <div class="absolute top-4 left-4">
                                            <span
                                                class="px-3 py-1 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-xs font-semibold rounded-full shadow-lg backdrop-blur-sm">
                                                {{ $product->category->name }}
                                            </span>
                                        </div>

                                        <!-- Popular Badge -->
                                        @if ($product->views > 100)
                                            <div class="absolute top-4 right-4">
                                                <div
                                                    class="flex items-center px-2 py-1 bg-gradient-to-r from-orange-400 to-red-500 text-white text-xs font-semibold rounded-full shadow-lg">
                                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                    </svg>
                                                    Hot
                                                </div>
                                            </div>
                                        @endif

                                        <!-- Quick Actions -->
                                        <div
                                            class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-y-2 group-hover:translate-y-0">
                                            <div class="flex space-x-2">
                                                <button
                                                    class="p-2 bg-white/90 backdrop-blur-sm text-gray-700 rounded-full hover:bg-white hover:text-blue-600 transition-all duration-200 shadow-lg">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                </button>
                                                <button
                                                    class="p-2 bg-white/90 backdrop-blur-sm text-gray-700 rounded-full hover:bg-white hover:text-green-600 transition-all duration-200 shadow-lg">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Product Info -->
                                    <div class="p-6">
                                        <!-- Product Title -->
                                        <h3
                                            class="text-xl font-bold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors duration-300 leading-tight">
                                            {{ $product->name }}
                                        </h3>

                                        <!-- Description -->
                                        <p class="text-gray-600 text-sm mb-4 leading-relaxed line-clamp-2">
                                            {{ $product->short_description }}
                                        </p>

                                        <!-- Price & SKU -->
                                        <div class="flex items-center justify-between mb-4">
                                            @if ($product->price)
                                                <div
                                                    class="text-2xl font-bold bg-gradient-to-r from-green-600 to-emerald-600 bg-clip-text text-transparent">
                                                    Rp {{ number_format($product->price, 0, ',', '.') }}
                                                </div>
                                            @else
                                                <div class="text-lg font-semibold text-blue-600">
                                                    Hubungi Kami
                                                </div>
                                            @endif

                                            <div class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full">
                                                SKU: {{ $product->sku }}
                                            </div>
                                        </div>

                                        <!-- Features/Benefits -->
                                        <div class="flex items-center space-x-4 text-xs text-gray-500 mb-4">
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1 text-green-500" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Berkualitas Tinggi
                                            </div>
                                            <div class="flex items-center">
                                                <svg class="w-3 h-3 mr-1 text-blue-500" fill="currentColor"
                                                    viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd"
                                                        d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                                Gratis Ongkir
                                            </div>
                                        </div>

                                        <!-- Action Buttons -->
                                        <div class="flex space-x-3">
                                            <a href="{{ route('produk.detail', [$product->category->slug, $product->slug]) }}"
                                                class="flex-1 group inline-flex items-center justify-center px-4 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-2xl hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                                                <span class="mr-2">Lihat Detail</span>
                                                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </a>

                                            <a href="https://api.whatsapp.com/send?phone=6282336590859&text=Halo%20Mas%20Haris....%20Saya%20Tertarik%20dengan%20{{ urlencode($product->name) }}%20di%20Dewa%20Rackindo%20😊%20Terimakasih....."
                                                target="_blank"
                                                class="p-3 bg-green-600 hover:bg-green-700 text-white rounded-2xl transition-all duration-300 transform hover:scale-105 shadow-lg">
                                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full">
                                <div class="text-center py-16 bg-white rounded-3xl shadow-lg border border-gray-100">
                                    <div class="max-w-md mx-auto">
                                        <div
                                            class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-6">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Tidak Ada Produk Ditemukan
                                        </h3>
                                        <p class="text-gray-600 mb-6">Maaf, tidak ada produk yang sesuai dengan
                                            kriteria pencarian Anda. Coba ubah filter atau kata kunci pencarian.</p>
                                        <div class="flex flex-col sm:flex-row gap-3 justify-center">
                                            <button wire:click="$set('search', '')"
                                                class="px-6 py-3 bg-blue-600 text-white rounded-2xl hover:bg-blue-700 transition-colors font-medium">
                                                Reset Pencarian
                                            </button>
                                            <a href="https://api.whatsapp.com/send?phone=6282336590859&text=Halo%20Mas%20Haris....%20Saya%20Mencari%20Produk%20Khusus%20di%20Dewa%20Rackindo%20😊%20Terimakasih....."
                                                target="_blank"
                                                class="px-6 py-3 bg-green-600 text-white rounded-2xl hover:bg-green-700 transition-colors font-medium">
                                                Hubungi Kami
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Modern Pagination --}}
                <div class="flex justify-center mt-12">
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-2">
                        {{ $products->links() }}
                    </div>
                </div>
            </div>
        </div>

        {{-- Enhanced CTA Section --}}
        <section class="py-20 bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900 relative overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60"
                xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff"
                fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]
                opacity-40"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-4xl mx-auto mb-16">
                    <div
                        class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6 border border-white/20">
                        <svg class="w-4 h-4 mr-2 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        Konsultasi Expert Terpercaya
                    </div>

                    <h2 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                        Wujudkan Toko Impian Anda Bersama
                        <span class="bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">Dewa
                            Rack Indo</span>
                    </h2>

                    <p class="text-xl text-blue-100 mb-10 max-w-3xl mx-auto leading-relaxed">
                        Dari konsultasi hingga instalasi, kami siap membantu merealisasikan toko impian Anda dengan
                        produk berkualitas tinggi dan layanan expert terpercaya
                    </p>

                    <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-12">
                        <a href="https://api.whatsapp.com/send?phone=6282336590859&text=Halo%20Mas%20Haris....%20Saya%20Ingin%20Konsultasi%20Produk%20Rak%20di%20Dewa%20Rackindo%20😊%20Terimakasih....."
                            target="_blank"
                            class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-semibold rounded-2xl hover:from-yellow-300 hover:to-orange-400 transform hover:scale-105 transition-all duration-300 shadow-xl">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z" />
                            </svg>
                            WhatsApp Konsultasi Gratis
                        </a>
                        <a href="{{ route('kontak') }}"
                            class="group inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-2xl hover:bg-white/20 border border-white/20 transform hover:scale-105 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Hubungi Tim Expert
                        </a>
                    </div>
                </div>

                <!-- Trust Indicators -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
                        <div class="text-3xl font-bold text-white">1000+</div>
                        <div class="text-blue-200 text-sm">Toko Terlayani</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
                        <div class="text-3xl font-bold text-white">15+</div>
                        <div class="text-blue-200 text-sm">Tahun Pengalaman</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
                        <div class="text-3xl font-bold text-white">98%</div>
                        <div class="text-blue-200 text-sm">Kepuasan Client</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20 text-center">
                        <div class="text-3xl font-bold text-white">24/7</div>
                        <div class="text-blue-200 text-sm">Support Team</div>
                    </div>
                </div>

                <!-- Testimonial Preview -->
                <div class="bg-white/10 backdrop-blur-sm rounded-3xl p-8 border border-white/20">
                    <div class="text-center">
                        <svg class="w-12 h-12 text-yellow-400 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        <blockquote class="text-xl text-white mb-4 italic">
                            "Pelayanan sangat memuaskan, produk berkualitas tinggi dan harga sangat kompetitif. Tim Dewa
                            Rack Indo sangat profesional dalam memberikan solusi terbaik untuk toko kami."
                        </blockquote>
                        <div class="text-blue-200">
                            <div class="font-semibold">Budi Santoso</div>
                            <div class="text-sm">Owner Minimarket Berkah Jaya</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- SEO Schema Markup handled by service --}}
        @push('head')
            {!! $structuredData !!}
        @endpush
    </div>
