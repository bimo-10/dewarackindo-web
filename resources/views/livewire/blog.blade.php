<div>
    @section('title', 'Blog Dewa Rack Indo - Tips, Panduan, dan Tren Terbaru Dunia Retail')

    @section('description',
        'Dapatkan tips, panduan, dan tren terbaru dunia retail untuk mengembangkan bisnis minimarket
        dan supermarket Anda bersama Dewa Rack Indo.')

    @section('keywords',
        'blog retail, tips minimarket, panduan supermarket, tren retail indonesia, bisnis retail, dewa
        rack indo blog')

        <div class="min-h-screen bg-gray-50">
            {{-- Hero Section --}}
            <section
                class="relative py-20 lg:py-28 bg-gradient-to-br from-blue-900 via-blue-800 to-indigo-900 overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60"
                    xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff"
                    fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]
                    opacity-30"></div>

                <!-- Floating Elements -->
                <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-pulse"></div>
                <div
                    class="absolute top-1/2 right-20 w-32 h-32 bg-blue-400/20 rounded-full blur-2xl animate-pulse delay-1000">
                </div>
                <div
                    class="absolute bottom-20 left-1/4 w-16 h-16 bg-indigo-400/20 rounded-full blur-xl animate-pulse delay-500">
                </div>

                <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center max-w-4xl mx-auto">
                        <!-- Trust Badge -->
                        <div
                            class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6 border border-white/20">
                            <svg class="w-4 h-4 mr-2 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            Terpercaya oleh 500+ Perusahaan Indonesia
                        </div>

                        <!-- Main Headlines -->
                        <h1 class="text-5xl md:text-7xl font-bold text-white mb-6 leading-tight">
                            <span class="block">Blog &</span>
                            <span
                                class="block bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">
                                Wawasan Teknis
                            </span>
                        </h1>

                        <p class="text-xl md:text-2xl text-blue-100 mb-8 max-w-3xl mx-auto leading-relaxed">
                            Dapatkan panduan mendalam, tips praktis, dan insight industri terbaru dari para expert teknologi
                            terdepan di Indonesia
                        </p>

                        <!-- Stats Bar -->
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-white">150+</div>
                                <div class="text-blue-200 text-sm">Artikel Teknis</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-white">50K+</div>
                                <div class="text-blue-200 text-sm">Pembaca Aktif</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-white">12</div>
                                <div class="text-blue-200 text-sm">Kategori</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-white">4.9/5</div>
                                <div class="text-blue-200 text-sm">Rating Konten</div>
                            </div>
                        </div>

                        <!-- CTA Buttons -->
                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center mb-8">
                            <a href="#artikel-terbaru"
                                class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-semibold rounded-2xl hover:from-yellow-300 hover:to-orange-400 transform hover:scale-105 transition-all duration-300 shadow-xl">
                                <svg class="w-5 h-5 mr-2 group-hover:rotate-12 transition-transform" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M12.586 4.586a2 2 0 112.828 2.828l-3 3a2 2 0 01-2.828 0 1 1 0 00-1.414 1.414 4 4 0 005.656 0l3-3a4 4 0 00-5.656-5.656l-1.5 1.5a1 1 0 101.414 1.414l1.5-1.5zm-5 5a2 2 0 012.828 0 1 1 0 101.414-1.414 4 4 0 00-5.656 0l-3 3a4 4 0 105.656 5.656l1.5-1.5a1 1 0 10-1.414-1.414l-1.5 1.5a2 2 0 11-2.828-2.828l3-3z"
                                        clip-rule="evenodd" />
                                </svg>
                                Baca Artikel Terbaru
                            </a>
                            <a href="#newsletter"
                                class="group inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-2xl hover:bg-white/20 border border-white/20 transform hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5 mr-2 group-hover:animate-pulse" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 002 2v10a2 2 0 002 2z" />
                                </svg>
                                Subscribe Newsletter
                            </a>
                        </div>

                        <!-- Weekly Update Badge -->
                        <div
                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-green-500/20 to-emerald-500/20 backdrop-blur-sm rounded-full text-green-100 border border-green-400/30">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-3 animate-pulse"></div>
                            <span class="text-sm font-medium">Update artikel setiap Selasa & Jumat</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Main Content --}}
            <div class="container mx-auto px-4 py-16" id="artikel-terbaru">
                <div class="grid lg:grid-cols-3 gap-12">
                    {{-- Main Blog Content --}}
                    <div class="lg:col-span-2">
                        {{-- Section Header --}}
                        <div class="text-center mb-12">
                            <div
                                class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-100 to-indigo-100 rounded-full text-blue-800 text-sm font-medium mb-4">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                                        clip-rule="evenodd" />
                                </svg>
                                Artikel Unggulan
                            </div>
                            <h2 class="text-3xl font-bold text-gray-900 mb-4">Bacaan Wajib Minggu Ini</h2>
                            <p class="text-gray-600 max-w-2xl mx-auto">Artikel terpilih dengan insight mendalam dan solusi
                                praktis untuk mengembangkan bisnis teknologi Anda</p>
                        </div>

                        {{-- Featured Post --}}
                        <article
                            class="group relative bg-white rounded-3xl shadow-xl overflow-hidden mb-12 hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2">
                            <div
                                class="absolute inset-0 bg-gradient-to-br from-blue-600/5 to-purple-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                            </div>

                            <div class="relative">
                                <div class="aspect-w-16 aspect-h-9 lg:aspect-h-6">
                                    <img src="/images/blog/featured-ai-automation.jpg"
                                        alt="AI dan Otomatisasi dalam Industri IT"
                                        class="w-full h-80 object-cover group-hover:scale-105 transition-transform duration-700">
                                </div>

                                <!-- Featured Badge -->
                                <div class="absolute top-6 left-6">
                                    <div
                                        class="flex items-center px-4 py-2 bg-gradient-to-r from-yellow-400 to-orange-500 text-black text-sm font-semibold rounded-full shadow-lg">
                                        <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                        </svg>
                                        Featured
                                    </div>
                                </div>

                                <!-- Reading Time -->
                                <div class="absolute top-6 right-6">
                                    <div
                                        class="flex items-center px-3 py-2 bg-black/50 backdrop-blur-sm text-white text-sm rounded-full">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        10 min
                                    </div>
                                </div>
                            </div>

                            <div class="p-8">
                                <!-- Meta Information -->
                                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        20 Jan 2024
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                        </svg>
                                        Artificial Intelligence
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-purple-500" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        4,580 views
                                    </div>
                                </div>

                                <!-- Title -->
                                <h2
                                    class="text-3xl lg:text-4xl font-bold text-gray-900 mb-4 leading-tight group-hover:text-blue-600 transition-colors duration-300">
                                    <a href="#" class="hover:underline">
                                        Transformasi Digital: AI dan Otomatisasi dalam Industri IT Modern
                                    </a>
                                </h2>

                                <!-- Excerpt -->
                                <p class="text-lg text-gray-600 mb-6 leading-relaxed">
                                    Eksplorasi mendalam tentang bagaimana kecerdasan buatan dan otomatisasi mengubah
                                    landscape industri teknologi informasi, menciptakan peluang baru untuk inovasi dan
                                    efisiensi yang belum pernah ada sebelumnya.
                                </p>

                                <!-- Tags -->
                                <div class="flex flex-wrap gap-2 mb-6">
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                        #AI
                                    </span>
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                        #Automation
                                    </span>
                                    <span
                                        class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                        #Innovation
                                    </span>
                                </div>

                                <!-- CTA Button -->
                                <div class="flex items-center justify-between">
                                    <a href="#"
                                        class="group inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white font-semibold rounded-2xl hover:from-blue-700 hover:to-purple-700 transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl">
                                        Baca Selengkapnya
                                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </a>

                                    <!-- Social Share -->
                                    <div class="flex items-center space-x-3">
                                        <span class="text-sm text-gray-500">Share:</span>
                                        <button
                                            class="p-2 bg-blue-50 text-blue-600 rounded-full hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                                            </svg>
                                        </button>
                                        <button
                                            class="p-2 bg-blue-50 text-blue-600 rounded-full hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z" />
                                            </svg>
                                        </button>
                                        <button
                                            class="p-2 bg-blue-50 text-blue-600 rounded-full hover:bg-blue-100 transition-colors">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </article>

                        {{-- Blog Posts Grid --}}
                        <div class="space-y-8">
                            <!-- Section Header -->
                            <div class="text-center mb-12">
                                <h2 class="text-3xl font-bold text-gray-900 mb-4">Artikel Terbaru</h2>
                                <p class="text-gray-600 max-w-2xl mx-auto">Eksplorasi insight terbaru dan solusi inovatif
                                    untuk mengembangkan bisnis teknologi Anda</p>
                            </div>

                            <!-- Article 1 -->
                            <article
                                class="group bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                                <div class="md:flex">
                                    <!-- Image Section -->
                                    <div class="md:flex-shrink-0 relative overflow-hidden">
                                        <div class="h-64 w-full md:w-80 relative">
                                            <img src="/images/blog/web-development.jpg"
                                                alt="Panduan Lengkap Web Development 2024"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                            <!-- Category Badge -->
                                            <div class="absolute top-4 left-4">
                                                <span
                                                    class="px-3 py-1 bg-gradient-to-r from-blue-500 to-purple-500 text-white text-sm font-medium rounded-full shadow-lg">
                                                    Web Development
                                                </span>
                                            </div>

                                            <!-- Reading Time -->
                                            <div class="absolute top-4 right-4">
                                                <div
                                                    class="flex items-center px-2 py-1 bg-black/60 backdrop-blur-sm text-white text-xs rounded-full">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    8m
                                                </div>
                                            </div>

                                            <!-- Hover Overlay -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Content Section -->
                                    <div class="p-8 flex-1 flex flex-col justify-between">
                                        <!-- Meta Information -->
                                        <div>
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    15 Jan 2024
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-purple-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    2,340 views
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                                    </svg>
                                                    12 komentar
                                                </div>
                                            </div>

                                            <!-- Title -->
                                            <h3
                                                class="text-2xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-blue-600 transition-colors duration-300">
                                                <a href="#" class="hover:underline">
                                                    Panduan Lengkap Web Development Modern dengan Laravel & React
                                                </a>
                                            </h3>

                                            <!-- Excerpt -->
                                            <p class="text-gray-600 mb-6 leading-relaxed">
                                                Pelajari framework terdepan untuk membangun aplikasi web modern. Mulai dari
                                                setup Laravel hingga integrasi React untuk frontend yang responsif.
                                            </p>

                                            <!-- Tags -->
                                            <div class="flex flex-wrap gap-2 mb-6">
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #Laravel
                                                </span>
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #React
                                                </span>
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #Tutorial
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Action Row -->
                                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                            <a href="#"
                                                class="group inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold transition-colors duration-300">
                                                Baca Artikel
                                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </a>

                                            <!-- Engagement Actions -->
                                            <div class="flex items-center space-x-3">
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-red-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                    <span class="ml-1 text-sm">24</span>
                                                </button>
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-blue-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                                                    </svg>
                                                </button>
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-green-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>

                            <!-- Article 2 -->
                            <article
                                class="group bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                                <div class="md:flex">
                                    <!-- Image Section -->
                                    <div class="md:flex-shrink-0 relative overflow-hidden">
                                        <div class="h-64 w-full md:w-80 relative">
                                            <img src="/images/blog/mobile-app.jpg"
                                                alt="Mobile App Development dengan Flutter"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                            <!-- Category Badge -->
                                            <div class="absolute top-4 left-4">
                                                <span
                                                    class="px-3 py-1 bg-gradient-to-r from-green-500 to-emerald-500 text-white text-sm font-medium rounded-full shadow-lg">
                                                    Mobile Development
                                                </span>
                                            </div>

                                            <!-- Reading Time -->
                                            <div class="absolute top-4 right-4">
                                                <div
                                                    class="flex items-center px-2 py-1 bg-black/60 backdrop-blur-sm text-white text-xs rounded-full">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    6m
                                                </div>
                                            </div>

                                            <!-- Hover Overlay -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Content Section -->
                                    <div class="p-8 flex-1 flex flex-col justify-between">
                                        <!-- Meta Information -->
                                        <div>
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    12 Jan 2024
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-purple-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    1,850 views
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                                    </svg>
                                                    8 komentar
                                                </div>
                                            </div>

                                            <!-- Title -->
                                            <h3
                                                class="text-2xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-blue-600 transition-colors duration-300">
                                                <a href="#" class="hover:underline">
                                                    Membangun Aplikasi Mobile Cross-Platform dengan Flutter
                                                </a>
                                            </h3>

                                            <!-- Excerpt -->
                                            <p class="text-gray-600 mb-6 leading-relaxed">
                                                Pelajari cara membuat aplikasi mobile yang dapat berjalan di iOS dan Android
                                                dengan satu codebase menggunakan Flutter framework Google.
                                            </p>

                                            <!-- Tags -->
                                            <div class="flex flex-wrap gap-2 mb-6">
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #Flutter
                                                </span>
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #Dart
                                                </span>
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #Mobile
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Action Row -->
                                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                            <a href="#"
                                                class="group inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold transition-colors duration-300">
                                                Baca Artikel
                                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </a>

                                            <!-- Engagement Actions -->
                                            <div class="flex items-center space-x-3">
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-red-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                    <span class="ml-1 text-sm">19</span>
                                                </button>
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-blue-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                                                    </svg>
                                                </button>
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-green-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>

                            <!-- Article 3 -->
                            <article
                                class="group bg-white rounded-3xl shadow-lg overflow-hidden hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-1">
                                <div class="md:flex">
                                    <!-- Image Section -->
                                    <div class="md:flex-shrink-0 relative overflow-hidden">
                                        <div class="h-64 w-full md:w-80 relative">
                                            <img src="/images/blog/ui-design.jpg" alt="UI/UX Design Trends 2024"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                                            <!-- Category Badge -->
                                            <div class="absolute top-4 left-4">
                                                <span
                                                    class="px-3 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white text-sm font-medium rounded-full shadow-lg">
                                                    UI/UX Design
                                                </span>
                                            </div>

                                            <!-- Reading Time -->
                                            <div class="absolute top-4 right-4">
                                                <div
                                                    class="flex items-center px-2 py-1 bg-black/60 backdrop-blur-sm text-white text-xs rounded-full">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                    5m
                                                </div>
                                            </div>

                                            <!-- Hover Overlay -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Content Section -->
                                    <div class="p-8 flex-1 flex flex-col justify-between">
                                        <!-- Meta Information -->
                                        <div>
                                            <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 mb-4">
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    10 Jan 2024
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-purple-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 616 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    1,420 views
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 mr-2 text-green-500" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                                    </svg>
                                                    5 komentar
                                                </div>
                                            </div>

                                            <!-- Title -->
                                            <h3
                                                class="text-2xl font-bold text-gray-900 mb-3 leading-tight group-hover:text-blue-600 transition-colors duration-300">
                                                <a href="#" class="hover:underline">
                                                    Tren UI/UX Design 2024: Minimalis, Interaktif, dan User-Centric
                                                </a>
                                            </h3>

                                            <!-- Excerpt -->
                                            <p class="text-gray-600 mb-6 leading-relaxed">
                                                Eksplorasi tren terbaru dalam dunia UI/UX design yang akan mendominasi tahun
                                                2024, mulai dari desain minimalis hingga interaksi micro yang menarik.
                                            </p>

                                            <!-- Tags -->
                                            <div class="flex flex-wrap gap-2 mb-6">
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #UIDesign
                                                </span>
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #UXDesign
                                                </span>
                                                <span
                                                    class="px-3 py-1 bg-gray-100 text-gray-700 text-sm rounded-full hover:bg-blue-100 hover:text-blue-700 transition-colors cursor-pointer">
                                                    #Trends
                                                </span>
                                            </div>
                                        </div>

                                        <!-- Action Row -->
                                        <div class="flex items-center justify-between pt-4 border-t border-gray-100">
                                            <a href="#"
                                                class="group inline-flex items-center text-blue-600 hover:text-blue-800 font-semibold transition-colors duration-300">
                                                Baca Artikel
                                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform"
                                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                                </svg>
                                            </a>

                                            <!-- Engagement Actions -->
                                            <div class="flex items-center space-x-3">
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-red-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                    </svg>
                                                    <span class="ml-1 text-sm">15</span>
                                                </button>
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-blue-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z" />
                                                    </svg>
                                                </button>
                                                <button
                                                    class="group flex items-center text-gray-400 hover:text-green-500 transition-colors">
                                                    <svg class="w-5 h-5 group-hover:scale-110 transition-transform"
                                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        </div>

                        {{-- Pagination --}}
                        <div class="mt-8 text-center">
                            <div
                                class="inline-flex items-center justify-center space-x-4 bg-white rounded-2xl shadow-lg px-8 py-4">
                                <button class="px-4 py-2 text-gray-400 hover:text-blue-600 transition-colors" disabled>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 19l-7-7 7-7" />
                                    </svg>
                                </button>
                                <span class="px-4 py-2 bg-blue-600 text-white rounded-xl font-medium">1</span>
                                <span
                                    class="px-4 py-2 text-gray-600 hover:bg-blue-50 rounded-xl transition-colors cursor-pointer">2</span>
                                <span
                                    class="px-4 py-2 text-gray-600 hover:bg-blue-50 rounded-xl transition-colors cursor-pointer">3</span>
                                <button class="px-4 py-2 text-blue-600 hover:text-blue-800 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 5l7 7-7 7" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Sidebar --}}
                    <div class="lg:col-span-1 space-y-8">
                        {{-- Search --}}
                        <div
                            class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center mb-6">
                                <div class="p-3 bg-gradient-to-r from-blue-500 to-purple-500 rounded-2xl mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Cari Artikel</h3>
                            </div>
                            <div class="relative">
                                <input type="text" placeholder="Apa yang ingin Anda pelajari?"
                                    class="w-full px-6 py-4 bg-gray-50 border-0 rounded-2xl focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300 text-gray-700 placeholder-gray-500">
                                <div class="absolute inset-y-0 right-0 pr-6 flex items-center">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                            </div>
                        </div>

                        {{-- Categories --}}
                        <div
                            class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center mb-6">
                                <div class="p-3 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl mr-4">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Kategori</h3>
                            </div>
                            <div class="space-y-3">
                                <a href="#"
                                    class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                    <span class="text-gray-700 group-hover:text-blue-700 font-medium transition-colors">Web
                                        Development</span>
                                    <div class="flex items-center">
                                        <span
                                            class="bg-gradient-to-r from-blue-500 to-purple-500 text-white text-sm px-3 py-1 rounded-full font-semibold">
                                            25
                                        </span>
                                        <svg class="w-4 h-4 ml-2 text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="#"
                                    class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                    <span
                                        class="text-gray-700 group-hover:text-blue-700 font-medium transition-colors">Mobile
                                        Development</span>
                                    <div class="flex items-center">
                                        <span
                                            class="bg-gradient-to-r from-blue-500 to-purple-500 text-white text-sm px-3 py-1 rounded-full font-semibold">
                                            18
                                        </span>
                                        <svg class="w-4 h-4 ml-2 text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="#"
                                    class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                    <span
                                        class="text-gray-700 group-hover:text-blue-700 font-medium transition-colors">UI/UX
                                        Design</span>
                                    <div class="flex items-center">
                                        <span
                                            class="bg-gradient-to-r from-blue-500 to-purple-500 text-white text-sm px-3 py-1 rounded-full font-semibold">
                                            12
                                        </span>
                                        <svg class="w-4 h-4 ml-2 text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="#"
                                    class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                    <span
                                        class="text-gray-700 group-hover:text-blue-700 font-medium transition-colors">Digital
                                        Marketing</span>
                                    <div class="flex items-center">
                                        <span
                                            class="bg-gradient-to-r from-blue-500 to-purple-500 text-white text-sm px-3 py-1 rounded-full font-semibold">
                                            8
                                        </span>
                                        <svg class="w-4 h-4 ml-2 text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                                <a href="#"
                                    class="group flex items-center justify-between p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-blue-50 hover:to-purple-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                    <span
                                        class="text-gray-700 group-hover:text-blue-700 font-medium transition-colors">Cloud
                                        Technology</span>
                                    <div class="flex items-center">
                                        <span
                                            class="bg-gradient-to-r from-blue-500 to-purple-500 text-white text-sm px-3 py-1 rounded-full font-semibold">
                                            15
                                        </span>
                                        <svg class="w-4 h-4 ml-2 text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </a>
                            </div>
                        </div>

                        {{-- Popular Posts --}}
                        <div
                            class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center mb-6">
                                <div class="p-3 bg-gradient-to-r from-orange-500 to-red-500 rounded-2xl mr-4">
                                    <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                    </svg>
                                </div>
                                <h3 class="text-xl font-bold text-gray-900">Artikel Populer</h3>
                            </div>
                            <div class="space-y-4">
                                <!-- Static Popular Posts -->
                                <article class="group cursor-pointer">
                                    <a href="#"
                                        class="flex space-x-4 p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-orange-50 hover:to-red-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                        <div class="flex-shrink-0 relative overflow-hidden rounded-xl">
                                            <img src="https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                                alt="AI dalam Bisnis"
                                                class="w-20 h-20 object-cover group-hover:scale-110 transition-transform duration-300">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4
                                                class="text-sm font-semibold text-gray-900 group-hover:text-orange-600 transition-colors leading-tight mb-2">
                                                Implementasi AI dalam Optimalisasi Bisnis Modern
                                            </h4>
                                            <div class="flex items-center text-xs text-gray-500 space-x-3">
                                                <div class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    15 Nov
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    3,200
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </article>

                                <!-- Popular Post 2 -->
                                <article class="group cursor-pointer">
                                    <a href="#"
                                        class="flex space-x-4 p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-orange-50 hover:to-red-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                        <div class="flex-shrink-0 relative overflow-hidden rounded-xl">
                                            <img src="https://images.unsplash.com/photo-1563206767-5b18f218e8de?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                                alt="Data Analytics"
                                                class="w-20 h-20 object-cover group-hover:scale-110 transition-transform duration-300">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4
                                                class="text-sm font-semibold text-gray-900 group-hover:text-orange-600 transition-colors leading-tight mb-2">
                                                Big Data Analytics: Mengubah Informasi Menjadi Insight
                                            </h4>
                                            <div class="flex items-center text-xs text-gray-500 space-x-3">
                                                <div class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    10 Nov
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    2,850
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </article>

                                <!-- Popular Post 3 -->
                                <article class="group cursor-pointer">
                                    <a href="#"
                                        class="flex space-x-4 p-4 bg-gray-50 hover:bg-gradient-to-r hover:from-orange-50 hover:to-red-50 rounded-2xl transition-all duration-300 transform hover:scale-105">
                                        <div class="flex-shrink-0 relative overflow-hidden rounded-xl">
                                            <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                                                alt="IoT Technology"
                                                class="w-20 h-20 object-cover group-hover:scale-110 transition-transform duration-300">
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity">
                                            </div>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4
                                                class="text-sm font-semibold text-gray-900 group-hover:text-orange-600 transition-colors leading-tight mb-2">
                                                Internet of Things: Revolusi Konektivitas Digital
                                            </h4>
                                            <div class="flex items-center text-xs text-gray-500 space-x-3">
                                                <div class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    5 Nov
                                                </div>
                                                <div class="flex items-center">
                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                    1,950
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </article>
                                <!-- End Static Popular Posts -->
                            </div>
                        </div>
                    </div>

                    {{-- Tags --}}
                    <div
                        class="bg-white rounded-3xl shadow-lg p-8 border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                        <div class="flex items-center mb-6">
                            <div class="p-3 bg-gradient-to-r from-purple-500 to-pink-500 rounded-2xl mr-4">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900">Tag Populer</h3>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #Laravel
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #React
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #JavaScript
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #PHP
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #Vue
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #Mobile
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #Cloud
                            </a>
                            <a href="#"
                                class="group px-4 py-2 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 text-purple-700 hover:text-purple-900 rounded-full text-sm font-medium border border-purple-200 hover:border-purple-300 transition-all duration-300 transform hover:scale-105">
                                #AI
                            </a>
                        </div>
                    </div>

                    {{-- Newsletter Signup --}}
                    <div id="newsletter"
                        class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-3xl shadow-xl p-8 text-white">
                        <div class="text-center">
                            <div class="inline-flex items-center justify-center w-16 h-16 bg-white/20 rounded-full mb-6">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h3 class="text-2xl font-bold mb-3">Newsletter Eksklusif</h3>
                            <p class="text-blue-100 mb-6">Dapatkan tips dan insight terbaru langsung di inbox Anda setiap
                                minggu</p>
                            <form class="space-y-4">
                                <input type="email" placeholder="Email Anda"
                                    class="w-full px-6 py-4 bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl text-white placeholder-white/70 focus:outline-none focus:ring-2 focus:ring-white/50 transition-all">
                                <button type="submit"
                                    class="w-full px-6 py-4 bg-white text-blue-600 font-semibold rounded-2xl hover:bg-gray-100 transform hover:scale-105 transition-all duration-300 shadow-lg">
                                    Subscribe Sekarang
                                </button>
                            </form>
                            <p class="text-xs text-blue-200 mt-4">
                                <svg class="w-3 h-3 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                                        clip-rule="evenodd" />
                                </svg>
                                Kami menghormati privasi Anda. Unsubscribe kapan saja.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Newsletter & CTA Section --}}
        <section class="py-20 bg-gradient-to-br from-gray-900 via-blue-900 to-purple-900 relative overflow-hidden">
            <!-- Background Elements -->
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60"
                xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff"
                fill-opacity="0.05"%3E%3Ccircle cx="30" cy="30" r="2" /%3E%3C/g%3E%3C/g%3E%3C/svg%3E')]
                opacity-40"></div>

            <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center max-w-4xl mx-auto">
                    <div
                        class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white/90 text-sm font-medium mb-6 border border-white/20">
                        <svg class="w-4 h-4 mr-2 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                        </svg>
                        Siap Tingkatkan Bisnis Anda?
                    </div>

                    <h2 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight">
                        Wujudkan Visi Teknologi Anda Bersama
                        <span class="bg-gradient-to-r from-yellow-400 to-orange-400 bg-clip-text text-transparent">Dewa
                            Rack Indo</span>
                    </h2>

                    <p class="text-xl text-blue-100 mb-10 max-w-3xl mx-auto leading-relaxed">
                        Dari konsep hingga implementasi, kami siap membantu merealisasikan proyek teknologi impian Anda
                        dengan solusi terdepan dan dukungan expert terpercaya
                    </p>

                    <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-12">
                        <a href="{{ route('kontak') }}"
                            class="group inline-flex items-center px-8 py-4 bg-gradient-to-r from-yellow-400 to-orange-500 text-black font-semibold rounded-2xl hover:from-yellow-300 hover:to-orange-400 transform hover:scale-105 transition-all duration-300 shadow-xl">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            Konsultasi Gratis
                        </a>
                        <a href="{{ route('produk') }}"
                            class="group inline-flex items-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-2xl hover:bg-white/20 border border-white/20 transform hover:scale-105 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            Lihat Produk Kami
                        </a>
                    </div>

                    <!-- Success Stories -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                            <div class="text-3xl font-bold text-white">500+</div>
                            <div class="text-blue-200 text-sm">Proyek Sukses</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                            <div class="text-3xl font-bold text-white">15+</div>
                            <div class="text-blue-200 text-sm">Tahun Pengalaman</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                            <div class="text-3xl font-bold text-white">98%</div>
                            <div class="text-blue-200 text-sm">Kepuasan Klien</div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-6 border border-white/20">
                            <div class="text-3xl font-bold text-white">24/7</div>
                            <div class="text-blue-200 text-sm">Support Expert</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- SEO Schema Markup --}}
    {{-- <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Blog",
            "name": "Blog Dewa Rack Indo - Wawasan Teknologi Terdepan",
            "description": "Dapatkan panduan mendalam, tips praktis, dan insight industri terbaru dari para expert teknologi terdepan di Indonesia untuk mengembangkan bisnis teknologi Anda",
            "url": "{{ url()->current() }}",
            "inLanguage": "id-ID",
            "publisher": {
                "@type": "Organization",
                "name": "Dewa Rack Indo",
                "description": "Perusahaan teknologi terdepan Indonesia dengan spesialisasi solusi rack server, data center, dan infrastruktur IT enterprise",
                "url": "{{ config('app.url') }}",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('images/logo.png') }}",
                    "width": 200,
                    "height": 60
                },
                "sameAs": [
                    "https://www.linkedin.com/company/dewa-rack-indo",
                    "https://www.instagram.com/dewarackindo",
                    "https://www.facebook.com/dewarackindo"
                ],
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+62-21-1234567",
                    "contactType": "customer service",
                    "availableLanguage": ["Indonesian", "English"]
                }
            },
            "mainEntityOfPage": {
                "@type": "WebPage",
                "@id": "{{ url()->current() }}"
            },
            "mainEntity": {
                "@type": "BlogPosting",
                "headline": "Transformasi Digital: AI dan Otomatisasi dalam Industri IT Modern",
                "description": "Eksplorasi mendalam tentang bagaimana kecerdasan buatan dan otomatisasi mengubah landscape industri teknologi informasi, menciptakan peluang baru untuk inovasi dan efisiensi.",
                "image": "/images/blog/featured-ai-automation.jpg",
                "author": {
                    "@type": "Organization",
                    "name": "Dewa Rack Indo Expert Team"
                },
                "publisher": {
                    "@type": "Organization",
                    "name": "Dewa Rack Indo",
                    "logo": {
                        "@type": "ImageObject",
                        "url": "{{ asset('images/logo.png') }}"
                    }
                },
                "datePublished": "2024-01-20T08:00:00Z",
                "dateModified": "2024-01-20T08:00:00Z",
                "url": "#",
                "wordCount": 1200,
                "timeRequired": "PT10M",
                "articleSection": "Artificial Intelligence",
                "keywords": [
                    "AI", "Automation", "Innovation", "teknologi", "digital transformation"
                ]
            },
            "blogPost": [
                {
                    "@type": "BlogPosting",
                    "headline": "Transformasi Digital: AI dan Otomatisasi dalam Industri IT Modern",
                    "description": "Pelajari bagaimana AI dan otomatisasi mengubah landscape industri IT modern, membawa efisiensi dan inovasi ke berbagai sektor bisnis.",
                    "image": "https://images.unsplash.com/photo-1677442136019-21780ecad995?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80",
                    "url": "#",
                    "datePublished": "2024-12-01T08:00:00Z",
                    "dateModified": "2024-12-01T08:00:00Z",
                    "author": {
                        "@type": "Organization",
                        "name": "Dewa Rack Indo Expert Team"
                    },
                    "publisher": {
                        "@type": "Organization",
                        "name": "Dewa Rack Indo"
                    },
                    "articleSection": "Technology",
                    "wordCount": 850,
                    "timeRequired": "PT4M"
                },
                {
                    "@type": "BlogPosting",
                    "headline": "Keamanan Cyber: Strategi Proteksi Data di Era Digital",
                    "description": "Tips dan strategi komprehensif untuk melindungi data perusahaan dari ancaman cyber yang semakin canggih di era digital.",
                    "image": "https://images.unsplash.com/photo-1550751827-4bd374c3f58b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80",
                    "url": "#",
                    "datePublished": "2024-11-28T10:00:00Z",
                    "dateModified": "2024-11-28T10:00:00Z",
                    "author": {
                        "@type": "Organization",
                        "name": "Dewa Rack Indo Expert Team"
                    },
                    "publisher": {
                        "@type": "Organization",
                        "name": "Dewa Rack Indo"
                    },
                    "articleSection": "Security",
                    "wordCount": 720,
                    "timeRequired": "PT3M"
                },
                {
                    "@type": "BlogPosting",
                    "headline": "Cloud Computing: Solusi Infrastruktur IT Masa Depan",
                    "description": "Eksplorasi mendalam tentang teknologi cloud computing dan bagaimana mengoptimalkan infrastruktur IT untuk efisiensi maksimal.",
                    "image": "https://images.unsplash.com/photo-1451187580459-43490279c0fa?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80",
                    "url": "#",
                    "datePublished": "2024-11-25T14:00:00Z",
                    "dateModified": "2024-11-25T14:00:00Z",
                    "author": {
                        "@type": "Organization",
                        "name": "Dewa Rack Indo Expert Team"
                    },
                    "publisher": {
                        "@type": "Organization",
                        "name": "Dewa Rack Indo"
                    },
                    "articleSection": "Infrastructure",
                    "wordCount": 950,
                    "timeRequired": "PT5M"
                }
            ],
            "about": {
                "@type": "Thing",
                "name": "Teknologi Indonesia",
                "description": "Pengembangan teknologi dan infrastruktur IT di Indonesia"
            },
            "audience": {
                "@type": "Audience",
                "audienceType": "IT Professionals, Business Owners, Technology Enthusiasts",
                "geographicArea": {
                    "@type": "Country",
                    "name": "Indonesia"
                }
            }
        }
        </script> --}}

    {{-- Organization Schema --}}
    {{-- <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "Organization",
            "name": "Dewa Rack Indo",
            "alternateName": "PT Dewa Rack Indonesia",
            "description": "Penyedia solusi rack server, data center, dan infrastruktur IT terdepan di Indonesia dengan pengalaman 15+ tahun melayani enterprise dan pemerintahan",
            "url": "{{ config('app.url') }}",
            "logo": "{{ asset('images/logo.png') }}",
            "foundingDate": "2008",
            "numberOfEmployees": "50-100",
            "industry": "Information Technology",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "Jl. Teknologi Raya No. 123",
                "addressLocality": "Jakarta",
                "addressRegion": "DKI Jakarta",
                "postalCode": "12345",
                "addressCountry": "ID"
            },
            "contactPoint": {
                "@type": "ContactPoint",
                "telephone": "+62-21-1234567",
                "contactType": "customer service",
                "availableLanguage": ["Indonesian", "English"],
                "hoursAvailable": "Mo-Fr 08:00-17:00"
            },
            "sameAs": [
                "https://www.linkedin.com/company/dewa-rack-indo",
                "https://www.instagram.com/dewarackindo",
                "https://www.facebook.com/dewarackindo"
            ],
            "hasOfferCatalog": {
                "@type": "OfferCatalog",
                "name": "Dewa Rack Indo Products & Services",
                "itemListElement": [
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Rack Server Solutions"
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "Data Center Infrastructure"
                        }
                    },
                    {
                        "@type": "Offer",
                        "itemOffered": {
                            "@type": "Service",
                            "name": "IT Consulting Services"
                        }
                    }
                ]
            }
        }
        </script> --}}

    {{-- BreadcrumbList Schema --}}
    {{-- <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "BreadcrumbList",
            "itemListElement": [
                {
                    "@type": "ListItem",
                    "position": 1,
                    "name": "Home",
                    "item": "{{ route('beranda') }}"
                },
                {
                    "@type": "ListItem",
                    "position": 2,
                    "name": "Blog",
                    "item": "{{ route('blog') }}"
                }
            ]
        }
        </script> --}}

    {{-- Website Schema --}}
    {{-- <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "WebSite",
            "name": "Dewa Rack Indo",
            "alternateName": "Blog Dewa Rack Indo",
            "url": "{{ config('app.url') }}",
            "description": "Website resmi Dewa Rack Indo - penyedia solusi teknologi terdepan di Indonesia",
            "inLanguage": "id-ID",
            "publisher": {
                "@type": "Organization",
                "name": "Dewa Rack Indo"
            },
            "potentialAction": {
                "@type": "SearchAction",
                "target": {
                    "@type": "EntryPoint",
                    "urlTemplate": "{{ route('blog') }}?search={search_term_string}"
                },
                "query-input": "required name=search_term_string"
            }
        }
        </script> --}}
    </div>
