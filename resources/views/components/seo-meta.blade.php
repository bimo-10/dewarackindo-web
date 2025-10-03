<!-- SEO Meta Tags -->
<meta name="title" content="{{ $title }}">
<meta name="description" content="{{ $description }}">
<meta name="keywords" content="{{ $keywords }}">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="language" content="Indonesian">
<meta name="author" content="Dewarackindo">
<meta name="copyright" content="Dewarackindo">
<meta name="rating" content="general">
<meta name="revisit-after" content="1 days">

<!-- Enhanced SEO Meta Tags -->
<meta name="theme-color" content="#1e40af">
<meta name="msapplication-TileColor" content="#1e40af">
<meta name="application-name" content="Dewarackindo">
<meta name="apple-mobile-web-app-title" content="Dewarackindo">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="mobile-web-app-capable" content="yes">

<!-- Business Information -->
<meta name="business:contact_data:street_address" content="Jl. Kepatihan Industri II No. 88A Menganti">
<meta name="business:contact_data:locality" content="Gresik">
<meta name="business:contact_data:region" content="Jawa Timur">
<meta name="business:contact_data:postal_code" content="61174">
<meta name="business:contact_data:country_name" content="Indonesia">
<meta name="business:contact_data:phone_number" content="+62-823-3659-0859">

<!-- Product Information -->
<meta name="product:price:amount" content="500000">
<meta name="product:price:currency" content="IDR">
<meta name="product:availability" content="in stock">
<meta name="product:condition" content="new">
<meta name="product:retailer_item_id" content="rak-minimarket-premium">

<!-- Open Graph Tags -->
<meta property="og:type" content="{{ $type }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ $description }}">
<meta property="og:image" content="{{ $image }}">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="Rak Minimarket Premium Dewarackindo - Berkualitas Tinggi">
<meta property="og:url" content="{{ $url }}">
<meta property="og:site_name" content="Dewarackindo">
<meta property="og:locale" content="id_ID">
<meta property="fb:app_id" content="YOUR_FACEBOOK_APP_ID">

<!-- Article specific Open Graph -->
@if ($type === 'article')
    <meta property="article:author" content="Dewarackindo">
    <meta property="article:publisher" content="https://www.facebook.com/dewarackindo">
    <meta property="article:section" content="Rak Minimarket">
    <meta property="article:tag" content="rak minimarket, perlengkapan toko, retail fixtures">
@endif

<!-- Twitter Card Tags -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@dewarackindo">
<meta name="twitter:creator" content="@dewarackindo">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ $description }}">
<meta name="twitter:image" content="{{ $image }}">
<meta name="twitter:image:alt" content="Rak Minimarket Premium Dewarackindo">

<!-- Additional SEO Tags -->
<meta name="geo.region" content="ID-JI">
<meta name="geo.placename" content="Gresik">
<meta name="geo.position" content="-7.1397, 112.6563">
<meta name="ICBM" content="-7.1397, 112.6563">

<!-- Canonical URL -->
<link rel="canonical" href="{{ $url }}">

<!-- Alternative URLs -->
<link rel="alternate" hreflang="id" href="{{ $url }}">
<link rel="alternate" hreflang="x-default" href="{{ $url }}">

<!-- Favicon and Icons -->
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="apple-touch-icon" sizes="57x57" href="{{ asset('apple-icon-57x57.png') }}">
<link rel="apple-touch-icon" sizes="60x60" href="{{ asset('apple-icon-60x60.png') }}">
<link rel="apple-touch-icon" sizes="72x72" href="{{ asset('apple-icon-72x72.png') }}">
<link rel="apple-touch-icon" sizes="76x76" href="{{ asset('apple-icon-76x76.png') }}">
<link rel="apple-touch-icon" sizes="114x114" href="{{ asset('apple-icon-114x114.png') }}">
<link rel="apple-touch-icon" sizes="120x120" href="{{ asset('apple-icon-120x120.png') }}">
<link rel="apple-touch-icon" sizes="144x144" href="{{ asset('apple-icon-144x144.png') }}">
<link rel="apple-touch-icon" sizes="152x152" href="{{ asset('apple-icon-152x152.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-icon-180x180.png') }}">
<link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-icon-192x192.png') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ asset('favicon-96x96.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<meta name="msapplication-TileImage" content="{{ asset('ms-icon-144x144.png') }}">

<!-- Performance and Core Web Vitals -->
<link rel="dns-prefetch" href="//fonts.googleapis.com">
<link rel="dns-prefetch" href="//www.googletagmanager.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<!-- Preload Critical Resources -->
<link rel="preload"
    href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" as="style"
    onload="this.onload=null;this.rel='stylesheet'">
<noscript>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap">
</noscript>

<!-- Enhanced Organization Schema -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Dewarackindo",
  "alternateName": "Dewa Rack Indo",
  "legalName": "PT. Dewa Rack Indonesia",
  "url": "{{ config('app.url') }}",
  "logo": {
    "@type": "ImageObject",
    "url": "{{ asset('images/logo-dewarackindo.png') }}",
    "width": 300,
    "height": 100
  },
  "image": "{{ asset('images/logo-dewarackindo.png') }}",
  "description": "{{ $description }}",
  "foundingDate": "2008",
  "founder": {
    "@type": "Person",
    "name": "Founder Dewarackindo"
  },
  "numberOfEmployees": {
    "@type": "QuantitativeValue",
    "value": "50-100"
  },
  "slogan": "Solusi Rak Minimarket Terpercaya #1 di Indonesia",
  "contactPoint": [
    {
      "@type": "ContactPoint",
      "telephone": "+62-823-3659-0859",
      "contactType": "customer service",
      "availableLanguage": ["Indonesian"],
      "areaServed": "ID",
      "contactOption": "TollFree"
    },
    {
      "@type": "ContactPoint",
      "telephone": "+62-823-3659-0859",
      "contactType": "sales",
      "availableLanguage": ["Indonesian"],
      "areaServed": "ID"
    }
  ],
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Jl. Kepatihan Industri II No. 88A",
    "addressLocality": "Menganti",
    "addressRegion": "Gresik",
    "postalCode": "61174",
    "addressCountry": "ID"
  },
  "geo": {
    "@type": "GeoCoordinates",
    "latitude": -7.1397,
    "longitude": 112.6563
  },
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "Katalog Rak Minimarket Premium",
    "itemListElement": [
      {
        "@type": "OfferCatalog",
        "name": "Rak Minimarket",
        "itemListElement": [
          {
            "@type": "Offer",
            "itemOffered": {
              "@type": "Product",
              "name": "Rak Minimarket Single Side"
            }
          },
          {
            "@type": "Offer", 
            "itemOffered": {
              "@type": "Product",
              "name": "Rak Minimarket Double Side"
            }
          }
        ]
      }
    ]
  },
  "sameAs": [
    "https://www.facebook.com/dewarackindo",
    "https://www.instagram.com/dewarackindo", 
    "https://wa.me/6282336590859",
    "https://goo.gl/maps/dewarackindo",
    "https://www.youtube.com/channel/dewarackindo"
  ],
  "knowsAbout": [
    "Rak Minimarket",
    "Rak Supermarket", 
    "Rak Gudang",
    "Perlengkapan Toko",
    "Display Rack",
    "Retail Fixtures",
    "Equipment Minimarket",
    "Furniture Toko",
    "Interior Design Toko"
  ],
  "serviceArea": {
    "@type": "Country",
    "name": "Indonesia"
  },
  "areaServed": [
    {
      "@type": "Country",
      "name": "Indonesia"
    }
  ],
  "award": [
    "Supplier Terpercaya Rak Minimarket 2023",
    "Best Quality Product Award 2022"
  ]
}
</script>

@if ($type === 'article')
    <script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "{{ $title }}",
  "description": "{{ $description }}",
  "image": "{{ $image }}",
  "author": {
    "@type": "Organization",
    "name": "Dewarackindo"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Dewarackindo",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('images/logo.png') }}"
    }
  },
  "datePublished": "{{ now()->toISOString() }}",
  "dateModified": "{{ now()->toISOString() }}"
}
</script>
@endif
