<!-- Conversion Tracking Scripts -->
<script>
    // Advanced event tracking for business goals
    function trackConversion(action, category = 'engagement', label = '', value = 0) {
        // Google Analytics 4 Event
        if (typeof gtag !== 'undefined') {
            gtag('event', action, {
                event_category: category,
                event_label: label,
                value: value,
                custom_parameter_1: 'rak_minimarket'
            });
        }

        // Facebook Pixel Event
        if (typeof fbq !== 'undefined') {
            fbq('track', action, {
                content_category: category,
                content_name: label,
                value: value,
                currency: 'IDR'
            });
        }

        // Google Tag Manager Event
        if (typeof dataLayer !== 'undefined') {
            dataLayer.push({
                'event': 'conversion_event',
                'action': action,
                'category': category,
                'label': label,
                'value': value
            });
        }
    }

    // Track phone number clicks
    function trackPhoneClick(phoneNumber) {
        trackConversion('phone_click', 'contact', phoneNumber);
    }

    // Track WhatsApp clicks
    function trackWhatsAppClick() {
        trackConversion('whatsapp_click', 'contact', 'whatsapp_button');
    }

    // Track contact form submissions
    function trackContactForm() {
        trackConversion('contact_form_submit', 'lead', 'contact_form');
    }

    // Track product inquiries
    function trackProductInquiry(productName) {
        trackConversion('product_inquiry', 'lead', productName);
    }

    // Track quote requests
    function trackQuoteRequest() {
        trackConversion('quote_request', 'lead', 'quote_form');
    }

    // Track brochure downloads
    function trackBrochureDownload() {
        trackConversion('brochure_download', 'engagement', 'product_brochure');
    }

    // Track page engagement (scroll depth)
    let scrollTracked = false;
    window.addEventListener('scroll', function() {
        if (!scrollTracked && window.scrollY > document.body.scrollHeight * 0.75) {
            trackConversion('scroll_75_percent', 'engagement', 'page_scroll');
            scrollTracked = true;
        }
    });

    // Track time on page
    let timeOnPageTracked = false;
    setTimeout(function() {
        if (!timeOnPageTracked) {
            trackConversion('time_on_page_60s', 'engagement', 'page_time');
            timeOnPageTracked = true;
        }
    }, 60000);
</script>

<!-- Google Ads Conversion Tracking -->
<script>
    function gtag_report_conversion(url) {
        var callback = function() {
            if (typeof(url) != 'undefined') {
                window.location = url;
            }
        };
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/CONVERSION_LABEL', // Replace with your conversion ID
            'event_callback': callback
        });
        return false;
    }
</script>

<!-- Enhanced E-commerce Tracking -->
<script>
    // Track product views
    function trackProductView(productId, productName, category, price) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'view_item', {
                currency: 'IDR',
                value: price,
                items: [{
                    item_id: productId,
                    item_name: productName,
                    item_category: category,
                    price: price,
                    quantity: 1
                }]
            });
        }
    }

    // Track add to cart (for quote/inquiry)
    function trackAddToCart(productId, productName, category, price) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'add_to_cart', {
                currency: 'IDR',
                value: price,
                items: [{
                    item_id: productId,
                    item_name: productName,
                    item_category: category,
                    price: price,
                    quantity: 1
                }]
            });
        }
    }

    // Track purchase/order completion
    function trackPurchase(orderId, value, items) {
        if (typeof gtag !== 'undefined') {
            gtag('event', 'purchase', {
                transaction_id: orderId,
                value: value,
                currency: 'IDR',
                items: items
            });
        }
    }
</script>
