<div>
    <!-- SEO Optimized Content with Internal Linking -->
    @include('livewire.beranda.hero-section')
    @include('livewire.beranda.about-section')
    @include('livewire.beranda.features-section')
    @include('livewire.beranda.products-section')

    <!-- Related Products Section for Internal Linking -->
    <x-related-products title="Produk Unggulan Kami" />

    <!-- SEO Navigation for Internal Linking -->
    <x-seo-navigation />

    @include('livewire.beranda.cta-section')

    <!-- Schema Markup -->
    @if (isset($schemas) && !empty($schemas))
        <x-schema-markup :schemas="$schemas" />
    @endif

    <!-- Page Engagement Tracking -->
    <script>
        $(document).ready(function() {
            // Track page engagement
            setTimeout(function() {
                if (typeof trackConversion !== 'undefined') {
                    trackConversion('homepage_view', 'engagement', 'homepage');
                }
            }, 3000);
        });
    </script>
</div>
