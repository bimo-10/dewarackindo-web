<div>
    @section('title', 'Portofolio Project Rak Minimarket Terbaik Indonesia - Dewa Rack Indo')

    @section('description',
        'Lihat 1000+ project rak minimarket, supermarket, dan gudang terbaik yang telah diselesaikan
        Dewa Rack Indo di seluruh Indonesia dengan kualitas premium dan desain modern.')

    @section('keywords',
        'portofolio project rak minimarket, gallery project rak toko, showcase rak supermarket, project
        rak gudang Indonesia, galeri rak display terbaik, portfolio dewa rack indo')

        <div class="min-h-screen bg-white">
            {{-- Hero Section - Clean & Modern --}}
            <section class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 overflow-hidden">
                {{-- Background Pattern --}}
                <div class="absolute inset-0 opacity-10">
                    <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">
                        <defs>
                            <pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse">
                                <path d="M 10 0 L 0 0 0 10" fill="none" stroke="white" stroke-width="0.5" />
                            </pattern>
                        </defs>
                        <rect width="100%" height="100%" fill="url(#grid)" />
                    </svg>
                </div>

                {{-- Hero Content --}}
                <div class="relative z-10 container mx-auto px-4 py-20 lg:py-32">
                    <div class="max-w-4xl mx-auto text-center">
                        {{-- Badge --}}
                        <div
                            class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600/20 backdrop-blur-sm border border-blue-400/30 rounded-full mb-8">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-blue-100 font-medium">1000+ Project Berhasil Diselesaikan</span>
                        </div>

                        {{-- Main Title --}}
                        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold text-white mb-6 leading-tight">
                            Portfolio
                            <span class="block text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-300">
                                Project Terbaik
                            </span>
                        </h1>

                        {{-- Subtitle --}}
                        <p class="text-xl md:text-2xl text-blue-100 mb-12 leading-relaxed max-w-3xl mx-auto">
                            Showcase <span class="text-yellow-300 font-semibold">1000+ project premium</span> rak
                            minimarket,
                            supermarket, dan gudang yang telah mengubah bisnis retail di seluruh Indonesia
                        </p>

                        {{-- CTA Buttons --}}
                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a href="{{ route('kontak') }}"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                    </path>
                                </svg>
                                Konsultasi Project
                            </a>

                            <a href="#portfolio"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-white/10 hover:bg-white/20 text-white border border-white/20 hover:border-white/30 rounded-xl font-semibold transition-all duration-300 backdrop-blur-sm">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 9l-7 7-7-7"></path>
                                </svg>
                                Lihat Portfolio
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Stats Section - Clean Layout --}}
            <section class="py-16 bg-gray-50">
                <div class="container mx-auto px-4">
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-8 max-w-4xl mx-auto">
                        {{-- Stat 1 --}}
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-100 rounded-2xl mb-4">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="text-3xl font-bold text-gray-900 mb-2">1000+</div>
                            <div class="text-gray-600 font-medium">Project Selesai</div>
                        </div>

                        {{-- Stat 2 --}}
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-purple-100 rounded-2xl mb-4">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                    </path>
                                </svg>
                            </div>
                            <div class="text-3xl font-bold text-gray-900 mb-2">34</div>
                            <div class="text-gray-600 font-medium">Provinsi</div>
                        </div>

                        {{-- Stat 3 --}}
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-green-100 rounded-2xl mb-4">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="text-3xl font-bold text-gray-900 mb-2">30+</div>
                            <div class="text-gray-600 font-medium">Tahun Pengalaman</div>
                        </div>

                        {{-- Stat 4 --}}
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-yellow-100 rounded-2xl mb-4">
                                <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                    </path>
                                </svg>
                            </div>
                            <div class="text-3xl font-bold text-gray-900 mb-2">99%</div>
                            <div class="text-gray-600 font-medium">Kepuasan Klien</div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Portfolio Section - Clean & Organized --}}
            <section id="portfolio" class="py-16 bg-white">
                <div class="container mx-auto px-4">
                    {{-- Section Header --}}
                    <div class="text-center mb-12 max-w-3xl mx-auto">
                        <div
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-50 text-blue-700 rounded-full font-medium mb-4">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                </path>
                            </svg>
                            Portfolio Terpilih
                        </div>
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                            Project <span class="text-blue-600">Terbaik Kami</span>
                        </h2>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            Setiap project menggabungkan <span class="font-semibold text-blue-600">inovasi desain</span>,
                            <span class="font-semibold text-purple-600">kualitas premium</span>, dan
                            <span class="font-semibold text-green-600">kepuasan pelanggan</span>
                        </p>
                    </div>

                    {{-- Filter Tabs --}}
                    <div class="flex flex-wrap justify-center gap-3 mb-12">
                        <button class="px-6 py-3 bg-blue-600 text-white rounded-lg font-medium shadow-sm">
                            Semua Project
                        </button>
                        <button
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                            Minimarket
                        </button>
                        <button
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                            Supermarket
                        </button>
                        <button
                            class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition-colors">
                            Gudang
                        </button>
                    </div>

                    {{-- Projects Grid --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @forelse($projects as $project)
                            <article
                                class="group bg-white rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
                                {{-- Image --}}
                                <div class="relative overflow-hidden h-64">
                                    <img src="{{ $project->getFeaturedImage() }}" alt="{{ $project->title }}"
                                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">

                                    {{-- Category Badge --}}
                                    <div class="absolute top-4 left-4">
                                        <span
                                            class="inline-flex items-center gap-1 px-3 py-1 bg-white/90 backdrop-blur-sm text-gray-800 rounded-full text-sm font-medium shadow-sm">
                                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                            {{ $project->category ?? 'Project Premium' }}
                                        </span>
                                    </div>

                                    {{-- Status Badge --}}
                                    @if ($project->status === 'completed')
                                        <div class="absolute top-4 right-4">
                                            <span
                                                class="inline-flex items-center gap-1 px-3 py-1 bg-green-500 text-white rounded-full text-sm font-medium">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Selesai
                                            </span>
                                        </div>
                                    @endif
                                </div>

                                {{-- Content --}}
                                <div class="p-6">
                                    {{-- Title --}}
                                    <h3
                                        class="text-xl font-bold text-gray-900 mb-3 group-hover:text-blue-600 transition-colors">
                                        <a href="{{ route('project.detail', $project->slug) }}">
                                            {{ $project->title }}
                                        </a>
                                    </h3>

                                    {{-- Description --}}
                                    <p class="text-gray-600 mb-4 line-clamp-2">
                                        {{ $project->excerpt ?? Str::limit($project->description, 120) }}
                                    </p>

                                    {{-- Meta Info --}}
                                    <div class="space-y-2 mb-6">
                                        @if ($project->completion_date)
                                            <div class="flex items-center text-sm text-gray-500">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                {{ $project->completion_date->format('F Y') }}
                                            </div>
                                        @endif

                                        @if ($project->project_value)
                                            <div class="flex items-center text-sm text-gray-500">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                                    </path>
                                                </svg>
                                                {{ $project->project_value }}
                                            </div>
                                        @endif

                                        <div class="flex items-center text-sm text-gray-500">
                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                                </path>
                                            </svg>
                                            {{ $project->client_name ?? ($project->location ?? 'Indonesia') }}
                                        </div>
                                    </div>

                                    {{-- CTA --}}
                                    <a href="{{ route('project.detail', $project->slug) }}"
                                        class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-semibold transition-colors group/link">
                                        <span>Lihat Detail</span>
                                        <svg class="w-4 h-4 group-hover/link:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </a>
                                </div>
                            </article>
                        @empty
                            {{-- Empty State --}}
                            <div class="col-span-full text-center py-16">
                                <div class="max-w-sm mx-auto">
                                    <div
                                        class="w-20 h-20 mx-auto mb-6 bg-gray-100 rounded-2xl flex items-center justify-center">
                                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                            </path>
                                        </svg>
                                    </div>
                                    <h3 class="text-xl font-semibold text-gray-700 mb-3">Project Sedang Dalam Pengembangan
                                    </h3>
                                    <p class="text-gray-500 mb-6">Tim kami sedang mempersiapkan showcase project terbaik
                                        untuk Anda.</p>
                                    <a href="{{ route('kontak') }}"
                                        class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-lg font-medium hover:bg-blue-700 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                            </path>
                                        </svg>
                                        Konsultasi Project
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    {{-- Pagination --}}
                    @if ($projects->hasPages())
                        <div class="mt-12 flex justify-center">
                            {{ $projects->links() }}
                        </div>
                    @endif
                </div>
            </section>

            {{-- Call to Action - Simple & Effective --}}
            <section class="py-16 bg-gray-900">
                <div class="container mx-auto px-4 text-center">
                    <div class="max-w-3xl mx-auto">
                        <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">
                            Siap Memulai Project Anda?
                        </h2>
                        <p class="text-xl text-gray-300 mb-8 leading-relaxed">
                            Bergabunglah dengan <span class="text-blue-400 font-semibold">1000+ klien sukses</span> yang
                            telah
                            mempercayakan project rak toko mereka kepada Dewa Rack Indo.
                        </p>

                        {{-- Features --}}
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                            <div class="flex items-center justify-center gap-3 text-gray-300">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                                <span>Konsultasi Gratis</span>
                            </div>
                            <div class="flex items-center justify-center gap-3 text-gray-300">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span>Garansi Kualitas</span>
                            </div>
                            <div class="flex items-center justify-center gap-3 text-gray-300">
                                <svg class="w-5 h-5 text-yellow-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                    </path>
                                </svg>
                                <span>Harga Terbaik</span>
                            </div>
                        </div>

                        {{-- CTA Buttons --}}
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('kontak') }}"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition-colors shadow-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                    </path>
                                </svg>
                                Konsultasi Gratis
                            </a>

                            <a href="tel:+622165456789"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-gray-800 hover:bg-gray-700 text-white border border-gray-700 rounded-lg font-semibold transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                Telepon Langsung
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Schema.org Structured Data --}}
            {{-- <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "CollectionPage",
            "name": "Portofolio Project Rak Minimarket Terbaik Indonesia - Dewa Rack Indo",
            "description": "Lihat 1000+ project rak minimarket, supermarket, dan gudang terbaik yang telah diselesaikan Dewa Rack Indo di seluruh Indonesia dengan kualitas premium dan desain modern.",
            "url": {{ json_encode(url('/project')) }},
            "mainEntity": {
                "@type": "ItemList",
                "name": "Portfolio Project Dewa Rack Indo",
                "description": "Koleksi project rak terbaik yang telah diselesaikan",
                "numberOfItems": "1000+",
                "itemListElement": [
                    {
                        "@type": "CreativeWork",
                        "name": "Project Rak Minimarket Premium",
                        "description": "Desain dan instalasi rak minimarket berkualitas tinggi",
                        "creator": {
                            "@type": "Organization",
                            "name": "Dewa Rack Indo"
                        }
                    }
                ]
            },
            "provider": {
                "@type": "Organization",
                "name": "Dewa Rack Indo",
                "alternateName": "Dewarackindo",
                "url": {{ json_encode(url('/')) }},
                "logo": {{ json_encode(asset('images/logo.png')) }},
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+622165456789",
                    "contactType": "Customer Service",
                    "availableLanguage": "Indonesian"
                },
                "areaServed": {
                    "@type": "Country",
                    "name": "Indonesia"
                },
                "hasOfferCatalog": {
                    "@type": "OfferCatalog",
                    "name": "Katalog Rak Minimarket",
                    "itemListElement": [
                        {
                            "@type": "Offer",
                            "itemOffered": {
                                "@type": "Product",
                                "name": "Rak Minimarket Premium",
                                "category": "Retail Display"
                            }
                        },
                        {
                            "@type": "Offer",
                            "itemOffered": {
                                "@type": "Product", 
                                "name": "Rak Supermarket",
                                "category": "Retail Display"
                            }
                        },
                        {
                            "@type": "Offer",
                            "itemOffered": {
                                "@type": "Product",
                                "name": "Rak Gudang",
                                "category": "Warehouse Storage"
                            }
                        }
                    ]
                }
            },
            "breadcrumb": {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Home",
                        "item": {{ json_encode(url('/')) }}
                    },
                    {
                        "@type": "ListItem", 
                        "position": 2,
                        "name": "Portfolio Project",
                        "item": {{ json_encode(url('/project')) }}
                    }
                ]
            }
        }
        </script> --}}
        </div>
