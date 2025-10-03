<div class="min-h-screen bg-gray-50">
    <div class="container mx-auto px-4 py-8">
        <article class="max-w-4xl mx-auto">
            <!-- Blog Header -->
            <header class="mb-8">
                @if ($post->featured_image)
                    <div class="mb-6">
                        <img src="{{ $post->getFeaturedImage() }}" alt="{{ $post->title }}"
                            class="w-full h-64 md:h-96 object-cover rounded-lg shadow-lg">
                    </div>
                @endif

                <div class="bg-white rounded-lg shadow-md p-6">
                    <div class="flex items-center text-sm text-gray-600 mb-4">
                        <span>{{ $post->published_at->format('d M Y') }}</span>
                        @if ($post->category)
                            <span class="mx-2">•</span>
                            <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">
                                {{ $post->category->name }}
                            </span>
                        @endif
                        <span class="mx-2">•</span>
                        <span>{{ $post->reading_time }} menit baca</span>
                        <span class="mx-2">•</span>
                        <span>{{ $post->views }} views</span>
                    </div>

                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        {{ $post->title }}
                    </h1>

                    @if ($post->excerpt)
                        <p class="text-xl text-gray-600 leading-relaxed">
                            {{ $post->excerpt }}
                        </p>
                    @endif
                </div>
            </header>

            <!-- Blog Content -->
            <div class="bg-white rounded-lg shadow-md p-6 md:p-8 mb-8">
                <div class="prose prose-lg max-w-none">
                    {!! $post->content !!}
                </div>

                @if ($post->tags && count($post->tags) > 0)
                    <div class="mt-8 pt-8 border-t border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Tags</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($post->tags as $tag)
                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm">
                                    {{ $tag }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Related Posts -->
            @if ($relatedPosts->count() > 0)
                <section class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Artikel Terkait</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($relatedPosts as $relatedPost)
                            <article class="group">
                                <a href="{{ route('blog.detail', $relatedPost->slug) }}" class="block">
                                    @if ($relatedPost->featured_image)
                                        <div class="mb-4">
                                            <img src="{{ $relatedPost->getFeaturedImage() }}"
                                                alt="{{ $relatedPost->title }}"
                                                class="w-full h-48 object-cover rounded-lg group-hover:shadow-lg transition-shadow duration-300">
                                        </div>
                                    @endif

                                    <h4
                                        class="text-lg font-semibold text-gray-900 mb-2 group-hover:text-blue-600 transition-colors line-clamp-2">
                                        {{ $relatedPost->title }}
                                    </h4>

                                    @if ($relatedPost->excerpt)
                                        <p class="text-gray-600 text-sm line-clamp-3">
                                            {{ $relatedPost->excerpt }}
                                        </p>
                                    @endif

                                    <div class="mt-3 text-sm text-gray-500">
                                        {{ $relatedPost->published_at->format('d M Y') }}
                                    </div>
                                </a>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Back to Blog -->
            <div class="mt-8 text-center">
                <a href="{{ route('blog') }}"
                    class="inline-flex items-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7">
                        </path>
                    </svg>
                    Kembali ke Blog
                </a>
            </div>
        </article>
    </div>
</div>
