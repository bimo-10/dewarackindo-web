<section class="related-products py-8">
    <div class="container mx-auto px-4">
        <h3 class="text-2xl font-bold text-gray-900 mb-6">{{ $title }}</h3>

        @if ($products->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($products as $product)
                    <article class="bg-white rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                        <a href="{{ route('produk.detail', [$product->category->slug ?? 'kategori', $product->slug]) }}"
                            class="block">
                            <div class="aspect-w-4 aspect-h-3">
                                <img src="{{ $product->getFeaturedImage() }}" alt="{{ $product->name }}"
                                    class="w-full h-48 object-cover rounded-t-lg" loading="lazy">
                            </div>

                            <div class="p-4">
                                <h4 class="font-semibold text-gray-900 mb-2 line-clamp-2">
                                    {{ $product->name }}
                                </h4>

                                @if ($product->short_description)
                                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">
                                        {{ $product->short_description }}
                                    </p>
                                @endif

                                @if ($product->price)
                                    <p class="text-lg font-bold text-blue-600">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-sm text-gray-600">
                                        Hubungi untuk harga
                                    </p>
                                @endif

                                <div class="mt-3 flex items-center justify-between">
                                    <span class="text-xs text-gray-500">
                                        {{ $product->category->name ?? 'Uncategorized' }}
                                    </span>

                                    <span class="text-blue-600 text-sm font-medium">
                                        Lihat Detail →
                                    </span>
                                </div>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>

            <!-- Call to Action -->
            <div class="text-center mt-8">
                <a href="{{ route('produk') }}"
                    class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors duration-300">
                    Lihat Semua Produk
                </a>
            </div>
        @else
            <div class="text-center py-8">
                <p class="text-gray-600 mb-4">Tidak ada produk terkait ditemukan.</p>
                <a href="{{ route('produk') }}"
                    class="inline-block bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors duration-300">
                    Jelajahi Semua Produk
                </a>
            </div>
        @endif
    </div>
</section>
