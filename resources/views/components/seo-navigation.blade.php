<nav class="seo-navigation bg-gray-50 py-8">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- Categories Navigation -->
            <div class="category-nav">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Kategori Produk</h3>
                <ul class="space-y-2">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('produk.kategori', $category->slug) }}"
                                class="flex items-center justify-between text-gray-700 hover:text-blue-600 transition-colors duration-200">
                                <span class="flex items-center">
                                    @if ($category->icon)
                                        <i class="{{ $category->icon }} mr-2 text-blue-600"></i>
                                    @endif
                                    {{ $category->name }}
                                </span>
                                <span class="text-sm text-gray-500 bg-gray-200 px-2 py-1 rounded-full">
                                    {{ $category->products_count }}
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="mt-4">
                    <a href="{{ route('produk') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                        Lihat Semua Produk →
                    </a>
                </div>
            </div>

            <!-- Popular Products -->
            <div class="popular-products">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Produk Populer</h3>
                <div class="space-y-3">
                    @foreach ($popularProducts as $product)
                        <article class="flex items-start space-x-3">
                            <a href="{{ route('produk.detail', [$product->category->slug ?? 'kategori', $product->slug]) }}"
                                class="flex-shrink-0">
                                <img src="{{ $product->getFeaturedImage() }}" alt="{{ $product->name }}"
                                    class="w-16 h-12 object-cover rounded" loading="lazy">
                            </a>

                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-gray-900 line-clamp-2">
                                    <a href="{{ route('produk.detail', [$product->category->slug ?? 'kategori', $product->slug]) }}"
                                        class="hover:text-blue-600 transition-colors">
                                        {{ $product->name }}
                                    </a>
                                </h4>

                                @if ($product->price)
                                    <p class="text-sm font-semibold text-blue-600 mt-1">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </p>
                                @else
                                    <p class="text-xs text-gray-600 mt-1">
                                        Hubungi untuk harga
                                    </p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-4">
                    <a href="{{ route('produk') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                        Produk Lainnya →
                    </a>
                </div>
            </div>

            <!-- Recent Blog Posts -->
            <div class="recent-blog">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Artikel Terbaru</h3>
                <div class="space-y-3">
                    @foreach ($recentBlogPosts as $post)
                        <article class="flex items-start space-x-3">
                            @if ($post->featured_image)
                                <a href="{{ route('blog.detail', $post->slug) }}" class="flex-shrink-0">
                                    <img src="{{ $post->getFeaturedImage() }}" alt="{{ $post->title }}"
                                        class="w-16 h-12 object-cover rounded" loading="lazy">
                                </a>
                            @endif

                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-gray-900 line-clamp-2">
                                    <a href="{{ route('blog.detail', $post->slug) }}"
                                        class="hover:text-blue-600 transition-colors">
                                        {{ $post->title }}
                                    </a>
                                </h4>

                                <p class="text-xs text-gray-600 mt-1">
                                    {{ $post->published_at->diffForHumans() }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-4">
                    <a href="{{ route('blog') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                        Artikel Lainnya →
                    </a>
                </div>
            </div>

        </div>
    </div>
</nav>
