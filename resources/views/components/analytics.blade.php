<!-- Google Tag Manager -->
<script>
    (function(w, d, s, l, i) {
        w[l] = w[l] || [];
        w[l].push({
            'gtm.start': new Date().getTime(),
            event: 'gtm.js'
        });
        var f = d.getElementsByTagName(s)[0],
            j = d.createElement(s),
            dl = l != 'dataLayer' ? '&l=' + l : '';
        j.async = true;
        j.src =
            'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
        f.parentNode.insertBefore(j, f);
    })(window, document, 'script', 'dataLayer', '{{ $gtmId ?? 'GTM-XXXXXXX' }}');
</script>
<!-- End Google Tag Manager -->

<!-- Google Analytics 4 -->
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId ?? 'G-XXXXXXXXXX' }}"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    // Enhanced ecommerce and conversion tracking
    gtag('config', '{{ $gaId ?? 'G-XXXXXXXXXX' }}', {
        page_title: document.title,
        page_location: window.location.href,
        content_group1: 'Rak Minimarket',
        custom_map: {
            'custom_parameter_1': 'product_category'
        }
    });

    // Track page views
    gtag('event', 'page_view', {
        page_title: document.title,
        page_location: window.location.href,
        page_path: window.location.pathname
    });
</script>

<!-- Facebook Pixel -->
<script>
    ! function(f, b, e, v, n, t, s) {
        if (f.fbq) return;
        n = f.fbq = function() {
            n.callMethod ?
                n.callMethod.apply(n, arguments) : n.queue.push(arguments)
        };
        if (!f._fbq) f._fbq = n;
        n.push = n;
        n.loaded = !0;
        n.version = '2.0';
        n.queue = [];
        t = b.createElement(e);
        t.async = !0;
        t.src = v;
        s = b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t, s)
    }(window, document, 'script',
        'https://connect.facebook.net/en_US/fbevents.js');
    fbq('init', '{{ $facebookPixelId ?? 'YOUR_PIXEL_ID' }}');
    fbq('track', 'PageView');
</script>
<noscript><img height="1" width="1" style="display:none"
        src="https://www.facebook.com/tr?id={{ $facebookPixelId ?? 'YOUR_PIXEL_ID' }}&ev=PageView&noscript=1" /></noscript>

<!-- WhatsApp Click Tracking -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Track WhatsApp clicks
        document.querySelectorAll('a[href*="wa.me"], a[href*="whatsapp"]').forEach(function(link) {
            link.addEventListener('click', function() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'whatsapp_click', {
                        event_category: 'engagement',
                        event_label: 'WhatsApp Contact'
                    });
                }
                if (typeof fbq !== 'undefined') {
                    fbq('track', 'Contact');
                }
            });
        });

        // Track phone clicks
        document.querySelectorAll('a[href^="tel:"]').forEach(function(link) {
            link.addEventListener('click', function() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'phone_click', {
                        event_category: 'engagement',
                        event_label: 'Phone Contact'
                    });
                }
                if (typeof fbq !== 'undefined') {
                    fbq('track', 'Contact');
                }
            });
        });

        // Track email clicks
        document.querySelectorAll('a[href^="mailto:"]').forEach(function(link) {
            link.addEventListener('click', function() {
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'email_click', {
                        event_category: 'engagement',
                        event_label: 'Email Contact'
                    });
                }
                if (typeof fbq !== 'undefined') {
                    fbq('track', 'Contact');
                }
            });
        });

        // Track scroll depth
        let scrollDepth = 0;
        let maxScroll = 0;

        window.addEventListener('scroll', function() {
            scrollDepth = Math.round((window.scrollY / (document.body.scrollHeight - window
                .innerHeight)) * 100);

            if (scrollDepth > maxScroll) {
                maxScroll = scrollDepth;

                if (maxScroll >= 25 && maxScroll < 50) {
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'scroll_depth', {
                            event_category: 'engagement',
                            event_label: '25%'
                        });
                    }
                } else if (maxScroll >= 50 && maxScroll < 75) {
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'scroll_depth', {
                            event_category: 'engagement',
                            event_label: '50%'
                        });
                    }
                } else if (maxScroll >= 75 && maxScroll < 90) {
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'scroll_depth', {
                            event_category: 'engagement',
                            event_label: '75%'
                        });
                    }
                } else if (maxScroll >= 90) {
                    if (typeof gtag !== 'undefined') {
                        gtag('event', 'scroll_depth', {
                            event_category: 'engagement',
                            event_label: '90%'
                        });
                    }
                }
            }
        });
    });
</script>
