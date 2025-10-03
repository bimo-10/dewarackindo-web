<div>
    @section('title', 'Kontak Kami - Dewa Rack Indo')

    @section('description',
        'Hubungi Dewa Rack Indo untuk konsultasi dan pemesanan rak minimarket berkualitas. Tim ahli
        kami siap membantu kebutuhan display toko Anda dengan solusi rak terbaik.')

    @section('keywords',
        'kontak dewa rack indo, hubungi kami, konsultasi rak minimarket, pemesanan rak toko, customer
        service')

        <div class="min-h-screen bg-gray-50">
            {{-- Modern Hero Section --}}
            <div class="relative bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-900 text-white overflow-hidden">
                {{-- Background Pattern --}}
                <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width="40" height="40" viewBox="0 0 40 40"
                    xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="%23ffffff" fill-opacity="0.1"%3E%3Cpath
                    d="M20 20c0 11.046-8.954 20-20 20v20h40V20H20zM0 0h20v20H0V0z" /%3E%3C/g%3E%3C/svg%3E')] opacity-20">
                </div>

                {{-- Gradient Overlay --}}
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600/20 to-purple-600/20"></div>

                <div class="relative z-10 container mx-auto px-4 py-20">
                    <div class="max-w-4xl mx-auto text-center">
                        {{-- Badge --}}
                        <div
                            class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500/20 backdrop-blur-sm border border-blue-400/30 rounded-full mb-6">
                            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                            <span class="text-sm font-medium text-blue-100">Tim Expert Siap Melayani</span>
                        </div>

                        {{-- Main Heading --}}
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                            Konsultasi <span
                                class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-cyan-400">Gratis</span><br>
                            <span class="text-white">Rak Minimarket Terbaik</span>
                        </h1>

                        {{-- Description --}}
                        <p class="text-xl md:text-2xl text-gray-300 mb-8 leading-relaxed max-w-3xl mx-auto">
                            Dapatkan solusi rak minimarket premium dari <span class="text-blue-400 font-semibold">30+ tahun
                                pengalaman</span>.
                            Tim ahli kami siap membantu mewujudkan toko impian Anda.
                        </p>

                        {{-- Stats Grid --}}
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
                            <div class="text-center">
                                <div class="text-3xl font-bold text-blue-400 mb-1">1000+</div>
                                <div class="text-sm text-gray-300">Klien Puas</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-green-400 mb-1">30+</div>
                                <div class="text-sm text-gray-300">Tahun Pengalaman</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-yellow-400 mb-1">24/7</div>
                                <div class="text-sm text-gray-300">Customer Support</div>
                            </div>
                            <div class="text-center">
                                <div class="text-3xl font-bold text-purple-400 mb-1">99%</div>
                                <div class="text-sm text-gray-300">Satisfaction Rate</div>
                            </div>
                        </div>

                        {{-- CTA Buttons --}}
                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a href="tel:+622165456789"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 rounded-lg font-semibold text-white shadow-xl hover:shadow-blue-500/25 transform hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                Telepon Sekarang
                            </a>
                            <a href="https://wa.me/6281234567890"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-green-600 hover:bg-green-700 rounded-lg font-semibold text-white shadow-xl hover:shadow-green-500/25 transform hover:scale-105 transition-all duration-300">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488">
                                    </path>
                                </svg>
                                Chat WhatsApp
                            </a>
                        </div>

                        {{-- Trust Indicators --}}
                        <div class="mt-8 flex flex-wrap justify-center items-center gap-6 text-sm text-gray-400">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span>Respon < 5 Menit</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                                <span>Garansi Kualitas</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <span>Trusted Partner</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modern Contact Content --}}
            <div class="container mx-auto px-4 py-20">
                <div class="grid lg:grid-cols-2 gap-16">
                    {{-- Contact Information Cards --}}
                    <div>
                        <div class="text-center lg:text-left mb-12">
                            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Hubungi Tim Expert Kami</h2>
                            <p class="text-lg text-gray-600 leading-relaxed">
                                Dapatkan konsultasi gratis dari tim berpengalaman 30+ tahun dalam industri rak minimarket
                            </p>
                        </div>

                        <div class="grid gap-6">
                            {{-- Address Card --}}
                            <div
                                class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-blue-200">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Alamat Kantor Pusat</h3>
                                        <p class="text-gray-600 leading-relaxed">
                                            Jl. Industri Raya No. 123<br>
                                            Kawasan Industri Pulogadung<br>
                                            Jakarta Timur 13930, Indonesia
                                        </p>
                                        <div class="mt-3">
                                            <span class="inline-flex items-center gap-1 text-sm text-blue-600 font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                                </svg>
                                                Lihat di Maps
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Phone Card --}}
                            <div
                                class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-green-200">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Telepon Langsung</h3>
                                        <div class="space-y-2">
                                            <a href="tel:+622165456789"
                                                class="block text-gray-600 hover:text-green-600 transition-colors font-medium">
                                                📞 +62 21 6545 6789 (Kantor)
                                            </a>
                                            <a href="tel:+6281234567890"
                                                class="block text-gray-600 hover:text-green-600 transition-colors font-medium">
                                                📱 +62 812 3456 7890 (Mobile)
                                            </a>
                                        </div>
                                        <div class="mt-3">
                                            <span
                                                class="inline-flex items-center gap-1 text-sm text-green-600 font-medium">
                                                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
                                                Respon Cepat Garanteed
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Email Card --}}
                            <div
                                class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-purple-200">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Email Profesional</h3>
                                        <div class="space-y-2">
                                            <a href="mailto:info@dewarackindo.com"
                                                class="block text-gray-600 hover:text-purple-600 transition-colors font-medium">
                                                📧 info@dewarackindo.com
                                            </a>
                                            <a href="mailto:sales@dewarackindo.com"
                                                class="block text-gray-600 hover:text-purple-600 transition-colors font-medium">
                                                💼 sales@dewarackindo.com
                                            </a>
                                        </div>
                                        <div class="mt-3">
                                            <span
                                                class="inline-flex items-center gap-1 text-sm text-purple-600 font-medium">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                24 jam response time
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Working Hours Card --}}
                            <div
                                class="group bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-all duration-300 border border-gray-100 hover:border-orange-200">
                                <div class="flex items-start gap-4">
                                    <div
                                        class="flex-shrink-0 w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="text-lg font-bold text-gray-900 mb-2">Jam Operasional</h3>
                                        <div class="space-y-1 text-gray-600">
                                            <div class="flex justify-between">
                                                <span>Senin - Jumat</span>
                                                <span class="font-medium">08:00 - 17:00 WIB</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Sabtu</span>
                                                <span class="font-medium">08:00 - 12:00 WIB</span>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Minggu</span>
                                                <span class="font-medium text-red-500">Tutup</span>
                                            </div>
                                        </div>
                                        <div class="mt-3">
                                            <span
                                                class="inline-flex items-center gap-1 text-sm text-orange-600 font-medium">
                                                <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                                                Buka Hari Ini
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Modern Contact Form --}}
                    <div class="lg:sticky lg:top-8">
                        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-gray-100">
                            <div class="text-center mb-8">
                                <div
                                    class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl mb-4">
                                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                        </path>
                                    </svg>
                                </div>
                                <h2 class="text-2xl font-bold text-gray-900 mb-2">Konsultasi Gratis</h2>
                                <p class="text-gray-600">Dapatkan penawaran terbaik untuk kebutuhan rak minimarket Anda</p>
                            </div>

                            <form wire:submit.prevent="submit" class="space-y-6">
                                {{-- Name Field --}}
                                <div class="relative">
                                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nama Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text" id="name" wire:model="name"
                                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                            placeholder="Masukkan nama lengkap Anda">
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('name')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Email Field --}}
                                <div class="relative">
                                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Email Address <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="email" id="email" wire:model="email"
                                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                            placeholder="nama@email.com">
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('email')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Phone Field --}}
                                <div class="relative">
                                    <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Nomor WhatsApp
                                    </label>
                                    <div class="relative">
                                        <input type="tel" id="phone" wire:model="phone"
                                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-green-500 focus:ring-4 focus:ring-green-500/10 transition-all duration-300 text-gray-900 placeholder-gray-400"
                                            placeholder="08123456789">
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('phone')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Subject Field --}}
                                <div class="relative">
                                    <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Kebutuhan Anda <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <select id="subject" wire:model="subject"
                                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-gray-900 appearance-none bg-white">
                                            <option value="">Pilih kebutuhan Anda</option>
                                            <option value="konsultasi">💡 Konsultasi Produk</option>
                                            <option value="quotation">💰 Permintaan Penawaran</option>
                                            <option value="after_sales">🔧 Layanan Purna Jual</option>
                                            <option value="partnership">🤝 Kemitraan Bisnis</option>
                                            <option value="other">📝 Lainnya</option>
                                        </select>
                                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 9l-7 7-7-7"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('subject')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Message Field --}}
                                <div class="relative">
                                    <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                                        Detail Kebutuhan <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <textarea id="message" wire:model="message" rows="5"
                                            class="w-full pl-12 pr-4 py-4 border-2 border-gray-200 rounded-xl focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 text-gray-900 placeholder-gray-400 resize-none"
                                            placeholder="Jelaskan ukuran toko, jenis produk, budget, timeline, atau kebutuhan khusus lainnya..."></textarea>
                                        <div class="absolute left-4 top-4">
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                    @error('message')
                                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                            {{ $message }}
                                        </p>
                                    @enderror
                                </div>

                                {{-- Submit Button --}}
                                <button type="submit" wire:loading.attr="disabled"
                                    class="group relative w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 px-8 rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed overflow-hidden">

                                    {{-- Button Background Animation --}}
                                    <div
                                        class="absolute inset-0 bg-gradient-to-r from-purple-600 to-blue-600 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    </div>

                                    {{-- Button Content --}}
                                    <span class="relative flex items-center justify-center gap-3 text-lg">
                                        <span wire:loading.remove wire:target="submit">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                            </svg>
                                            Kirim Konsultasi Gratis
                                        </span>
                                        <span wire:loading wire:target="submit" class="flex items-center gap-3">
                                            <svg class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="m4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                            Mengirim Pesan...
                                        </span>
                                    </span>
                                </button>

                                {{-- Trust Indicators --}}
                                <div class="text-center space-y-3 pt-4 border-t border-gray-100">
                                    <div class="flex items-center justify-center gap-6 text-sm text-gray-500">
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            <span>Respon < 5 menit</span>
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                                </path>
                                            </svg>
                                            <span>Data aman</span>
                                        </div>
                                    </div>
                                    <p class="text-xs text-gray-400">Data Anda akan dijaga kerahasiaannya dan tidak akan
                                        disalahgunakan</p>
                                </div>
                            </form>

                            {{-- Success Message --}}
                            @if (session()->has('message'))
                                <div
                                    class="mt-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-xl">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="flex-shrink-0 w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-green-800 font-semibold">Pesan Berhasil Dikirim!</p>
                                            <p class="text-green-700 text-sm">{{ session('message') }}</p>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Trust & Social Proof Section --}}
            <div class="bg-gradient-to-br from-gray-50 to-white py-20">
                <div class="container mx-auto px-4">
                    {{-- Trust Statistics --}}
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                            Dipercaya Ribuan <span class="text-blue-600">Klien Seluruh Indonesia</span>
                        </h2>
                        <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                            Bergabunglah dengan ribuan pemilik toko yang telah merasakan pelayanan terbaik dari Dewa Rack
                            Indo
                        </p>
                    </div>

                    {{-- Statistics Grid --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8 mb-16">
                        <div class="text-center">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <div class="text-4xl font-bold text-blue-600 mb-2">1000+</div>
                                <div class="text-gray-600">Project Selesai</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <div class="text-4xl font-bold text-green-600 mb-2">30+</div>
                                <div class="text-gray-600">Tahun Pengalaman</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <div class="text-4xl font-bold text-purple-600 mb-2">99%</div>
                                <div class="text-gray-600">Kepuasan Klien</div>
                            </div>
                        </div>
                        <div class="text-center">
                            <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300">
                                <div class="text-4xl font-bold text-orange-600 mb-2">34</div>
                                <div class="text-gray-600">Kota di Indonesia</div>
                            </div>
                        </div>
                    </div>

                    {{-- Testimonials --}}
                    <div class="grid md:grid-cols-3 gap-8 mb-16">
                        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center gap-1 mb-4">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-gray-600 mb-4 italic">
                                "Pelayanan yang sangat memuaskan! Tim Dewa Rack Indo sangat profesional dan hasil
                                pemasangannya rapi. Toko saya jadi terlihat lebih modern dan penjualan meningkat drastis."
                            </p>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                    <span class="text-blue-600 font-bold text-lg">A</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">Ahmad Susanto</div>
                                    <div class="text-sm text-gray-500">Minimarket Berkah, Jakarta</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center gap-1 mb-4">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-gray-600 mb-4 italic">
                                "Kualitas raknya sangat bagus dan awet. Sudah 3 tahun pakai dan masih kokoh. Harga juga
                                sangat kompetitif dibanding yang lain. Sangat recommended!"
                            </p>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                                    <span class="text-green-600 font-bold text-lg">S</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">Siti Mariam</div>
                                    <div class="text-sm text-gray-500">Supermarket Sari, Bandung</div>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-shadow duration-300">
                            <div class="flex items-center gap-1 mb-4">
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                            </div>
                            <p class="text-gray-600 mb-4 italic">
                                "Proses instalasi cepat dan rapi. Tim teknisinya berpengalaman dan sangat membantu
                                memberikan saran layout terbaik. Hasilnya melebihi ekspektasi!"
                            </p>
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                                    <span class="text-purple-600 font-bold text-lg">B</span>
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">Budi Hartono</div>
                                    <div class="text-sm text-gray-500">Toko Modern, Surabaya</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Trust Badges --}}
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                        <div class="text-center">
                            <div class="w-16 h-16 mx-auto mb-3 bg-blue-100 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-1">Garansi Kualitas</h3>
                            <p class="text-sm text-gray-600">Jaminan produk berkualitas tinggi</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 mx-auto mb-3 bg-green-100 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-1">Respon Cepat</h3>
                            <p class="text-sm text-gray-600">Balasan dalam 5 menit</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 mx-auto mb-3 bg-purple-100 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-1">Harga Terbaik</h3>
                            <p class="text-sm text-gray-600">Kompetitif dengan cicilan 0%</p>
                        </div>
                        <div class="text-center">
                            <div class="w-16 h-16 mx-auto mb-3 bg-orange-100 rounded-2xl flex items-center justify-center">
                                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z">
                                    </path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"></path>
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900 mb-1">Profesional</h3>
                            <p class="text-sm text-gray-600">Tim berpengalaman 30+ tahun</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Modern Map Section --}}
            <div class="bg-white py-20">
                <div class="container mx-auto px-4">
                    <div class="text-center mb-12">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Lokasi Kantor Pusat</h2>
                        <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                            Kunjungi showroom kami untuk melihat langsung kualitas produk dan mendiskusikan kebutuhan Anda
                        </p>
                    </div>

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
            </div>

            {{-- Final CTA Section --}}
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 py-20">
                <div class="container mx-auto px-4">
                    <div class="max-w-4xl mx-auto text-center text-white">
                        <h2 class="text-3xl md:text-4xl font-bold mb-6">
                            Siap Memulai Project Rak Minimarket Impian Anda?
                        </h2>
                        <p class="text-xl md:text-2xl opacity-90 mb-8 leading-relaxed">
                            Jangan tunggu lagi! Hubungi kami sekarang dan dapatkan konsultasi gratis untuk
                            wujudkan toko minimarket modern yang akan meningkatkan penjualan Anda.
                        </p>

                        {{-- Urgency Elements --}}
                        <div class="grid md:grid-cols-3 gap-6 mb-10">
                            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-yellow-300 mb-1">⚡ 5 Menit</div>
                                <div class="text-sm opacity-90">Respon Konsultasi</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-green-300 mb-1">🎁 Gratis</div>
                                <div class="text-sm opacity-90">Survei & Desain Layout</div>
                            </div>
                            <div class="bg-white/10 backdrop-blur-sm rounded-xl p-4 border border-white/20">
                                <div class="text-2xl font-bold text-orange-300 mb-1">💰 Hemat</div>
                                <div class="text-sm opacity-90">Harga Pabrik Langsung</div>
                            </div>
                        </div>

                        {{-- CTA Buttons --}}
                        <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                            <a href="https://wa.me/6281234567890?text=Halo,%20saya%20tertarik%20untuk%20konsultasi%20gratis%20tentang%20rak%20minimarket.%20Mohon%20informasinya."
                                class="group inline-flex items-center gap-3 px-8 py-4 bg-green-600 hover:bg-green-700 rounded-xl font-bold text-lg shadow-2xl hover:shadow-green-500/25 transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488">
                                    </path>
                                </svg>
                                💬 Chat WhatsApp Sekarang
                            </a>

                            <a href="tel:+622165456789"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-white/20 backdrop-blur-sm hover:bg-white/30 border-2 border-white/30 hover:border-white/50 rounded-xl font-bold text-lg transform hover:scale-105 transition-all duration-300">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                    </path>
                                </svg>
                                📞 Telepon Langsung
                            </a>
                        </div>

                        {{-- Trust Signal --}}
                        <div class="mt-8 flex items-center justify-center gap-4 text-sm opacity-80">
                            <div class="flex items-center gap-1">
                                <svg class="w-4 h-4 text-yellow-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z">
                                    </path>
                                </svg>
                                <span>4.9/5 Rating dari 1000+ Klien</span>
                            </div>
                            <span>•</span>
                            <span>🏆 Trusted Partner Sejak 1993</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Schema.org Structured Data for Contact Page SEO --}}
        {{-- <script type="application/ld+json">
        {
            "@context": "https://schema.org",
            "@type": "ContactPage",
            "name": "Kontak Kami - Dewa Rack Indo | Konsultasi Gratis Rak Minimarket Terbaik",
            "description": "Hubungi Dewa Rack Indo untuk konsultasi gratis dan pemesanan rak minimarket berkualitas premium. Tim ahli kami siap membantu kebutuhan display toko Anda dengan solusi rak terbaik di Indonesia.",
            "url": {{ json_encode(url('/kontak')) }},
            "mainEntity": {
                "@type": "Organization",
                "name": "Dewa Rack Indo",
                "alternateName": ["Dewarackindo", "Dewa Rack Indonesia"],
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "Jl. Industri Raya No. 123",
                    "addressLocality": "Pulogadung",
                    "addressRegion": "Jakarta Timur",
                    "postalCode": "13930",
                    "addressCountry": "ID"
                },
                "telephone": ["+622165456789", "+6281234567890"],
                "email": ["info@dewarackindo.com", "sales@dewarackindo.com"],
                "url": {{ json_encode(url('/')) }},
                "logo": {{ json_encode(asset('images/logo.png')) }},
                "image": {{ json_encode(asset('images/showroom.jpg')) }},
                "sameAs": [
                    "https://www.facebook.com/dewarackindo",
                    "https://www.instagram.com/dewarackindo",
                    "https://www.linkedin.com/company/dewarackindo"
                ],
                "geo": {
                    "@type": "GeoCoordinates",
                    "latitude": -6.18946,
                    "longitude": 106.895
                },
                "openingHours": [
                    "Mo-Fr 08:00-17:00",
                    "Sa 08:00-12:00"
                ],
                "priceRange": "$$",
                "paymentAccepted": ["Cash", "Credit Card", "Bank Transfer", "Installment"],
                "currenciesAccepted": "IDR",
                "areaServed": {
                    "@type": "Country",
                    "name": "Indonesia"
                },
                "serviceArea": {
                    "@type": "GeoCircle",
                    "geoMidpoint": {
                        "@type": "GeoCoordinates",
                        "latitude": -6.18946,
                        "longitude": 106.895
                    },
                    "geoRadius": 50000
                },
                "hasOfferCatalog": {
                    "@type": "OfferCatalog",
                    "name": "Katalog Produk Rak Minimarket Premium",
                    "itemListElement": [
                        {
                            "@type": "Offer",
                            "itemOffered": {
                                "@type": "Product",
                                "name": "Rak Minimarket Premium",
                                "category": "Retail Display Equipment",
                                "description": "Rak minimarket berkualitas tinggi dengan desain modern"
                            }
                        },
                        {
                            "@type": "Offer", 
                            "itemOffered": {
                                "@type": "Product",
                                "name": "Rak Supermarket",
                                "category": "Retail Display Equipment",
                                "description": "Rak supermarket heavy duty untuk beban berat"
                            }
                        },
                        {
                            "@type": "Offer",
                            "itemOffered": {
                                "@type": "Product",
                                "name": "Rak Gudang Industrial",
                                "category": "Warehouse Storage",
                                "description": "Sistem rak gudang industrial untuk penyimpanan optimal"
                            }
                        }
                    ]
                },
                "aggregateRating": {
                    "@type": "AggregateRating",
                    "ratingValue": "4.9",
                    "reviewCount": "1000",
                    "bestRating": "5",
                    "worstRating": "1"
                },
                "foundingDate": "1993",
                "numberOfEmployees": "50-100"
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
                        "name": "Kontak Kami",
                        "item": {{ json_encode(url('/kontak')) }}
                    }
                ]
            },
            "potentialAction": [
                {
                    "@type": "ContactAction",
                    "target": "tel:+622165456789",
                    "name": "Telepon Langsung"
                },
                {
                    "@type": "ContactAction", 
                    "target": "mailto:info@dewarackindo.com",
                    "name": "Kirim Email"
                },
                {
                    "@type": "ContactAction",
                    "target": "https://wa.me/6281234567890",
                    "name": "Chat WhatsApp"
                }
            ]
        }
        </script> --}}
    </div>
