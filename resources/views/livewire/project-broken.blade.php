<div class="min-h-screen bg-gray-50">
    <!-- SEO-Optimized Hero Section -->
    <section class="bg-gradient-to-r from-green-600 to-green-800 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Portofolio Project Dewa Rackindo
                </h1>
                <p class="text-xl md:text-2xl text-green-100 mb-8">
                    Ribuan project
                    <a href="{{ route('produk.kategori', 'rak-minimarket') }}"
                        class="text-white underline hover:text-green-200">rak minimarket</a>,
                    <a href="{{ route('produk.kategori', 'rak-supermarket') }}"
                        class="text-white underline hover:text-green-200">rak supermarket</a>,
                    dan <a href="{{ route('produk.kategori', 'rak-gudang') }}"
                        class="text-white underline hover:text-green-200">rak gudang</a>
                    yang telah kami selesaikan di seluruh Indonesia
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('kontak') }}"
                        class="bg-white text-green-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                        Konsultasi Project
                    </a>
                    <a href="{{ route('produk') }}"
                        class="border border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-green-600 transition-colors">
                        Lihat Produk
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Stats -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div>
                    <div class="text-4xl font-bold text-green-600 mb-2">1000+</div>
                    <div class="text-gray-600">Project Selesai</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-600 mb-2">34</div>
                    <div class="text-gray-600">Provinsi Terjangkau</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-orange-600 mb-2">30+</div>
                    <div class="text-gray-600">Tahun Pengalaman</div>
                </div>
                <div>
                    <div class="text-4xl font-bold text-purple-600 mb-2">99%</div>
                    <div class="text-gray-600">Kepuasan Klien</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Project Gallery -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <!-- Filter Section -->
            <div class="mb-12">
                <div class="flex flex-wrap justify-center gap-4">
                    <button wire:click="filterProjects('')"
                        class="px-6 py-2 rounded-full transition-colors {{ $selectedCategory === '' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Semua Project
                    </button>
                    <button wire:click="filterProjects('minimarket')"
                        class="px-6 py-2 rounded-full transition-colors {{ $selectedCategory === 'minimarket' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Minimarket
                    </button>
                    <button wire:click="filterProjects('supermarket')"
                        class="px-6 py-2 rounded-full transition-colors {{ $selectedCategory === 'supermarket' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Supermarket
                    </button>
                    <button wire:click="filterProjects('gudang')"
                        class="px-6 py-2 rounded-full transition-colors {{ $selectedCategory === 'gudang' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Gudang
                    </button>
                    <button wire:click="filterProjects('toko')"
                        class="px-6 py-2 rounded-full transition-colors {{ $selectedCategory === 'toko' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                        Toko Retail
                    </button>
                </div>
            </div>

            <!-- Projects Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($projects as $project)
                    <article
                        class="bg-white rounded-lg shadow-lg overflow-hidden group hover:shadow-xl transition-shadow">
                        <div class="relative overflow-hidden">
                            <img src="{{ $project->getFeaturedImage() }}" alt="{{ $project->title }}"
                                class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">

                            <!-- Project Category Badge -->
                            <div class="absolute top-4 left-4">
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                    {{ $project->category ?? 'Project' }}
                                </span>
                            </div>

                            <!-- Project Status -->
                            @if ($project->status === 'completed')
                                <div class="absolute top-4 right-4">
                                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">
                                        ✓ Selesai
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="p-6">
                            <h3
                                class="text-xl font-bold text-gray-900 mb-3 group-hover:text-green-600 transition-colors">
                                <a href="{{ route('project.detail', $project->slug) }}">
                                    {{ $project->title }}
                                </a>
                            </h3>

                            <p class="text-gray-600 mb-4 line-clamp-3">
                                {{ $project->description }}
                            </p>

                            <div class="flex items-center justify-between text-sm text-gray-500 mb-4">
                                <span>📍 {{ $project->location }}</span>
                                @if ($project->completion_date)
                                    <span>📅 {{ $project->completion_date->format('M Y') }}</span>
                                @endif
                            </div>

                            @if ($project->project_value)
                                <div class="text-sm text-gray-600 mb-4">
                                    <strong>Nilai Project:</strong> {{ $project->project_value }}
                                </div>
                            @endif

                            <div class="flex items-center justify-between">
                                <a href="{{ route('project.detail', $project->slug) }}"
                                    class="inline-flex items-center text-green-600 font-semibold hover:text-green-800 transition-colors">
                                    Lihat Detail
                                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>

                                @if ($project->client_name)
                                    <span class="text-sm text-gray-500">{{ $project->client_name }}</span>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-6xl text-gray-300 mb-4">📁</div>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum Ada Project</h3>
                        <p class="text-gray-500">Project kategori ini sedang dalam proses. Nantikan update terbaru!</p>
                    </div>
                @endforelse
            </div>

            <!-- Load More / Pagination -->
            @if ($projects->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $projects->links() }}
                </div>
            @endif
        </div>
    </section>

    <!-- Call to Action Section -->
    <section class="py-16 bg-gradient-to-r from-green-600 to-green-800 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-6">
                Siap Memulai Project Anda?
            </h2>
            <p class="text-xl text-green-100 mb-8 max-w-3xl mx-auto">
                Bergabunglah dengan ribuan klien yang telah mempercayakan project
                <a href="{{ route('produk') }}" class="text-white underline hover:text-green-200">rak toko</a>
                mereka kepada Dewa Rackindo. Konsultasi gratis dan estimasi project tersedia!
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('kontak') }}"
                    class="bg-white text-green-600 px-8 py-4 rounded-lg font-semibold hover:bg-gray-100 transition-colors">
                    💬 Konsultasi Gratis
                </a>
                <a href="tel:+62318941234"
                    class="border border-white text-white px-8 py-4 rounded-lg font-semibold hover:bg-white hover:text-green-600 transition-colors">
                    📞 Telepon Langsung
                </a>
            </div>
        </div>
    </section>

    <!-- Related Services -->
    <section class="py-12 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">
                Layanan Kami
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6">
                    <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Konsultasi & Desain</h3>
                    <p class="text-gray-600 mb-4">
                        Konsultasi gratis layout toko dan desain custom sesuai kebutuhan bisnis Anda
                    </p>
                    <a href="{{ route('kontak') }}" class="text-blue-600 hover:text-blue-800 font-semibold">
                        Konsultasi Sekarang →
                    </a>
                </div>

                <div class="text-center p-6">
                    <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Produksi & Kustomisasi</h3>
                    <p class="text-gray-600 mb-4">
                        Produksi rak berkualitas tinggi dengan material premium dan finishing sempurna
                    </p>
                    <a href="{{ route('produk') }}" class="text-green-600 hover:text-green-800 font-semibold">
                        Lihat Produk →
                    </a>
                </div>

                <div class="text-center p-6">
                    <div class="bg-orange-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-900 mb-3">Instalasi & Support</h3>
                    <p class="text-gray-600 mb-4">
                        Tim professional untuk instalasi dan layanan after-sales dengan garansi resmi
                    </p>
                    <a href="{{ route('tentang-kami') }}"
                        class="text-orange-600 hover:text-orange-800 font-semibold">
                        Tentang Layanan →
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Schema Markup for Projects -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ItemList",
        "name": "Portofolio Project Dewa Rackindo",
        "description": "Koleksi project rak minimarket, supermarket, dan gudang yang telah diselesaikan oleh Dewa Rackindo",
        "url": "{{ route('project') }}",
        "numberOfItems": {{ $projects->total() ?? 0 }},
        "itemListElement": [
            @foreach($projects->take(5) as $index => $project)
            {
                "@type": "ListItem",
                "position": {{ $index + 1 }},
                "name": "{{ $project->title }}",
                "description": "{{ $project->description }}",
                "url": "{{ route('project.detail', $project->slug) }}",
                "image": "{{ $project->getFeaturedImage() }}"
            }{{ !$loop->last ? ',' : '' }}
            @endforeach
        ]
    }
    </script>
</div>
