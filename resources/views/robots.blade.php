User-agent: *
Allow: /

# Prioritas tinggi untuk halaman utama
Allow: /
Allow: /tentang-kami
Allow: /produk/
Allow: /project/
Allow: /blog/
Allow: /kontak

# Block halaman admin dan development
Disallow: /admin/
Disallow: /filament/
Disallow: /livewire/
Disallow: /_debugbar/
Disallow: /telescope/

# Block file-file yang tidak perlu di-crawl
Disallow: *.pdf$
Disallow: /storage/
Disallow: /vendor/

# Sitemap location
Sitemap: {{ url('/sitemap.xml') }}

# Crawl delay (optional)
Crawl-delay: 1
