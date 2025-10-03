# Struktur Folder Livewire - Dewa Rackindo

## Struktur yang Sudah Dirapikan

```
resources/views/livewire/
├── pages/                              # Halaman utama
│   ├── beranda.blade.php              # Halaman beranda
│   ├── tentang-kami.blade.php         # Halaman tentang kami
│   ├── produk.blade.php               # Halaman daftar produk
│   ├── produk-detail.blade.php        # Halaman detail produk
│   ├── produk-kategori.blade.php      # Halaman kategori produk
│   ├── project.blade.php              # Halaman daftar project
│   ├── project-detail.blade.php       # Halaman detail project
│   ├── blog.blade.php                 # Halaman daftar blog
│   ├── blog-detail.blade.php          # Halaman detail blog
│   └── kontak.blade.php               # Halaman kontak
│
└── partials/                          # Komponen/section yang bisa digunakan ulang
    ├── beranda/                       # Section untuk halaman beranda
    │   ├── hero-section.blade.php
    │   ├── about-section.blade.php
    │   ├── products-section.blade.php
    │   ├── features-section.blade.php
    │   └── cta-section.blade.php
    │
    ├── tentang-kami/                  # Section untuk halaman tentang kami
    │   ├── hero-section.blade.php
    │   ├── company-overview-section.blade.php
    │   ├── values-section.blade.php
    │   ├── team-facility-section.blade.php
    │   └── cta-section.blade.php
    │
    ├── produk/                        # Section untuk halaman produk
    ├── project/                       # Section untuk halaman project
    ├── blog/                          # Section untuk halaman blog
    ├── kontak/                        # Section untuk halaman kontak
    │
    └── shared/                        # Komponen yang digunakan di banyak halaman
        ├── internal-linking.blade.php # Komponen internal linking
        ├── cta-section.blade.php      # Komponen call-to-action
        └── ...
```

## Keuntungan Struktur Baru

1. **Terorganisir**: Halaman utama terpisah dari komponen
2. **Reusable**: Komponen di `partials/` bisa digunakan ulang
3. **Maintainable**: Mudah untuk mencari dan mengedit file
4. **Scalable**: Mudah untuk menambah halaman atau komponen baru
5. **SEO Friendly**: Setiap halaman punya file terpisah yang mudah dioptimasi

## Cara Penggunaan

### Untuk Halaman Utama

```php
// File: pages/beranda.blade.php
<div>
    @include('livewire.partials.beranda.hero-section')
    @include('livewire.partials.beranda.about-section')
    @include('livewire.partials.shared.internal-linking')
    @include('livewire.partials.shared.cta-section')
</div>
```

### Untuk Komponen Baru

-   Komponen spesifik halaman: masukkan ke `partials/{nama-halaman}/`
-   Komponen yang digunakan di banyak halaman: masukkan ke `partials/shared/`

## Naming Convention

-   File halaman: `nama-halaman.blade.php`
-   File komponen: `nama-section.blade.php`
-   Folder: gunakan kebab-case (huruf kecil dengan tanda strip)
