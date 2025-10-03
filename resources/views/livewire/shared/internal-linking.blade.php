<!-- Internal Linking Component -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">
            Jelajahi Produk Kami
        </h2>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            <a href="{{ route('produk.kategori', 'rak-minimarket') }}"
                class="group bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-lg text-center hover:shadow-lg transition-all">
                <div class="text-4xl mb-4">🏪</div>
                <h3 class="font-semibold text-gray-900 group-hover:text-blue-600">Rak Minimarket</h3>
                <p class="text-sm text-gray-600 mt-2">Solusi display terbaik untuk minimarket</p>
            </a>

            <a href="{{ route('produk.kategori', 'rak-supermarket') }}"
                class="group bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-lg text-center hover:shadow-lg transition-all">
                <div class="text-4xl mb-4">🛒</div>
                <h3 class="font-semibold text-gray-900 group-hover:text-green-600">Rak Supermarket</h3>
                <p class="text-sm text-gray-600 mt-2">Sistem rak untuk supermarket besar</p>
            </a>

            <a href="{{ route('produk.kategori', 'rak-gudang') }}"
                class="group bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-lg text-center hover:shadow-lg transition-all">
                <div class="text-4xl mb-4">📦</div>
                <h3 class="font-semibold text-gray-900 group-hover:text-orange-600">Rak Gudang</h3>
                <p class="text-sm text-gray-600 mt-2">Penyimpanan efisien untuk gudang</p>
            </a>

            <a href="{{ route('produk.kategori', 'keperluan-toko') }}"
                class="group bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-lg text-center hover:shadow-lg transition-all">
                <div class="text-4xl mb-4">🛍️</div>
                <h3 class="font-semibold text-gray-900 group-hover:text-purple-600">Keperluan Toko</h3>
                <p class="text-sm text-gray-600 mt-2">Aksesoris dan perlengkapan toko</p>
            </a>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('produk') }}"
                class="inline-flex items-center px-8 py-3 bg-gray-200 text-gray-800 font-semibold rounded-lg hover:bg-gray-300 transition-colors">
                Lihat Semua Produk
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                    </path>
                </svg>
            </a>
        </div>
    </div>
</section>
