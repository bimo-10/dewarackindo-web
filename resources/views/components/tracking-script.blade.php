@props([
    'trackingScript' => true,
    'conversionEvent' => 'homepage_view',
    'conversionType' => 'engagement',
    'conversionValue' => 'homepage'
])

@if($trackingScript)
<script>
    $(document).ready(function() {
        // Track page engagement
        setTimeout(function() {
            if (typeof trackConversion !== 'undefined') {
                trackConversion('{{ $conversionEvent }}', '{{ $conversionType }}', '{{ $conversionValue }}');
            }
        }, 3000);
    })
</script>
@endif