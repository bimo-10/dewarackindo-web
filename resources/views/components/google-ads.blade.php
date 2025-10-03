<!-- Google Ads Enhanced Conversion Tracking -->
<script async src="https://www.googletagmanager.com/gtag/js?id=AW-CONVERSION_ID"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());
    gtag('config', 'AW-CONVERSION_ID'); // Replace with your Google Ads Conversion ID

    // Enhanced Conversions for Leads
    function trackLeadConversion(userData = {}) {
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/LEAD_CONVERSION_LABEL', // Replace with your label
            'value': 1.0,
            'currency': 'IDR',
            'user_data': {
                'email_address': userData.email || '',
                'phone_number': userData.phone || '',
                'address': {
                    'first_name': userData.firstName || '',
                    'last_name': userData.lastName || '',
                    'street': userData.street || '',
                    'city': userData.city || '',
                    'region': userData.region || '',
                    'postal_code': userData.postalCode || '',
                    'country': 'ID'
                }
            }
        });
    }

    // Enhanced Conversions for Sales
    function trackSaleConversion(transactionId, value, userData = {}) {
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/SALE_CONVERSION_LABEL', // Replace with your label
            'value': value,
            'currency': 'IDR',
            'transaction_id': transactionId,
            'user_data': {
                'email_address': userData.email || '',
                'phone_number': userData.phone || '',
                'address': {
                    'first_name': userData.firstName || '',
                    'last_name': userData.lastName || '',
                    'street': userData.street || '',
                    'city': userData.city || '',
                    'region': userData.region || '',
                    'postal_code': userData.postalCode || '',
                    'country': 'ID'
                }
            }
        });
    }

    // Dynamic Remarketing for Products
    function trackProductView(productId, productName, category, price) {
        gtag('event', 'page_view', {
            'send_to': 'AW-CONVERSION_ID',
            'ecomm_prodid': productId,
            'ecomm_pagetype': 'product',
            'ecomm_totalvalue': price,
            'ecomm_category': category
        });
    }

    // Track Phone Calls
    function trackPhoneCall() {
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/PHONE_CONVERSION_LABEL' // Replace with your label
        });
    }

    // Track Form Submissions
    function trackFormSubmission(formType = 'contact') {
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/FORM_CONVERSION_LABEL', // Replace with your label
            'value': 1.0,
            'currency': 'IDR',
            'custom_parameters': {
                'form_type': formType
            }
        });
    }

    // Track WhatsApp Clicks
    function trackWhatsAppClick() {
        gtag('event', 'conversion', {
            'send_to': 'AW-CONVERSION_ID/WHATSAPP_CONVERSION_LABEL' // Replace with your label
        });
    }
</script>

<!-- Google Ads Remarketing Tag -->
<script>
    gtag('config', 'AW-CONVERSION_ID', {
        'custom_parameters': {
            'ecomm_prodid': 'REPLACE_WITH_VALUE',
            'ecomm_pagetype': 'REPLACE_WITH_VALUE',
            'ecomm_totalvalue': 'REPLACE_WITH_VALUE'
        }
    });
</script>

<!-- Smart Bidding Signals -->
<script>
    // Send audience signals for Smart Bidding
    function sendAudienceSignals(userData) {
        gtag('config', 'AW-CONVERSION_ID', {
            'user_data': {
                'email_address': userData.email,
                'phone_number': userData.phone,
                'address': {
                    'first_name': userData.firstName,
                    'last_name': userData.lastName,
                    'country': 'ID',
                    'postal_code': userData.postalCode
                }
            }
        });
    }

    // Auto-track outbound clicks
    document.addEventListener('click', function(e) {
        if (e.target.tagName === 'A' && e.target.href) {
            const href = e.target.href;

            // Track phone clicks
            if (href.startsWith('tel:')) {
                trackPhoneCall();
            }

            // Track WhatsApp clicks
            if (href.includes('whatsapp') || href.includes('wa.me')) {
                trackWhatsAppClick();
            }

            // Track email clicks
            if (href.startsWith('mailto:')) {
                gtag('event', 'conversion', {
                    'send_to': 'AW-CONVERSION_ID/EMAIL_CONVERSION_LABEL'
                });
            }
        }
    });
</script>
if (typeof gtag !== 'undefined') {
gtag('event', 'conversion', {
'send_to': 'AW-CONVERSION_ID/CONVERSION_LABEL', // Replace with your conversion ID
'value': 1.0,
'currency': 'IDR'
});
}

if (typeof fbq !== 'undefined') {
fbq('track', 'Lead');
}
}

function trackPageView(pageName) {
if (typeof gtag !== 'undefined') {
gtag('event', 'page_view', {
'page_title': pageName,
'page_location': window.location.href
});
}

if (typeof fbq !== 'undefined') {
fbq('track', 'PageView');
}
}

function trackAddToCart(itemName, value) {
if (typeof gtag !== 'undefined') {
gtag('event', 'add_to_cart', {
'currency': 'IDR',
'value': value,
'items': [{
'item_id': itemName.toLowerCase().replace(/\s+/g, '-'),
'item_name': itemName,
'category': 'Furniture',
'price': value
}]
});
}

if (typeof fbq !== 'undefined') {
fbq('track', 'AddToCart', {
value: value,
currency: 'IDR'
});
}
}

function trackViewContent(contentName, contentType = 'product') {
if (typeof gtag !== 'undefined') {
gtag('event', 'view_item', {
'currency': 'IDR',
'value': 0,
'items': [{
'item_name': contentName,
'item_category': contentType
}]
});
}

if (typeof fbq !== 'undefined') {
fbq('track', 'ViewContent', {
content_name: contentName,
content_type: contentType
});
}
}

function trackSearch(searchTerm) {
if (typeof gtag !== 'undefined') {
gtag('event', 'search', {
'search_term': searchTerm
});
}

if (typeof fbq !== 'undefined') {
fbq('track', 'Search', {
search_string: searchTerm
});
}
}

// Auto-track events
document.addEventListener('DOMContentLoaded', function() {
// Track all CTA button clicks
document.querySelectorAll('.btn, .cta-button, [data-track="cta"]').forEach(button => {
button.addEventListener('click', function(e) {
const buttonText = this.textContent.trim();
const buttonHref = this.href || this.dataset.href;

if (typeof gtag !== 'undefined') {
gtag('event', 'cta_click', {
'event_category': 'engagement',
'event_label': buttonText,
'page_location': window.location.href
});
}

// Track specific conversions
if (buttonText.includes('Hubungi') || buttonText.includes('Kontak')) {
trackLead();
}

if (buttonHref && buttonHref.includes('whatsapp')) {
if (typeof gtag !== 'undefined') {
gtag('event', 'whatsapp_click', {
'event_category': 'lead_generation',
'event_label': 'WhatsApp Contact'
});
}
}
});
});

// Track product views
const productElements = document.querySelectorAll('[data-product]');
if (productElements.length > 0) {
const observer = new IntersectionObserver((entries) => {
entries.forEach(entry => {
if (entry.isIntersecting) {
const productName = entry.target.dataset.product;
trackViewContent(productName, 'product');
observer.unobserve(entry.target);
}
});
}, {
threshold: 0.5
});

productElements.forEach(el => observer.observe(el));
}

// Track form submissions
document.querySelectorAll('form').forEach(form => {
form.addEventListener('submit', function(e) {
trackLead();
});
});

// Track time on page
let timeOnPage = 0;
const startTime = Date.now();

window.addEventListener('beforeunload', function() {
timeOnPage = Math.round((Date.now() - startTime) / 1000);

if (typeof gtag !== 'undefined' && timeOnPage > 10) {
gtag('event', 'timing_complete', {
'name': 'time_on_page',
'value': timeOnPage
});
}
});

// Track scroll engagement
let hasScrolled25 = false;
let hasScrolled50 = false;
let hasScrolled75 = false;

window.addEventListener('scroll', function() {
const scrollPercent = Math.round((window.scrollY / (document.body.scrollHeight - window
.innerHeight)) * 100);

if (scrollPercent >= 25 && !hasScrolled25) {
hasScrolled25 = true;
if (typeof gtag !== 'undefined') {
gtag('event', 'scroll', {
'event_category': 'engagement',
'event_label': '25%'
});
}
}

if (scrollPercent >= 50 && !hasScrolled50) {
hasScrolled50 = true;
if (typeof gtag !== 'undefined') {
gtag('event', 'scroll', {
'event_category': 'engagement',
'event_label': '50%'
});
}
}

if (scrollPercent >= 75 && !hasScrolled75) {
hasScrolled75 = true;
if (typeof gtag !== 'undefined') {
gtag('event', 'scroll', {
'event_category': 'engagement',
'event_label': '75%'
});
}
}
});
});

// Enhanced E-commerce tracking for Google Ads
function setupEnhancedEcommerce() {
if (typeof gtag !== 'undefined') {
// Track product impressions
const productCards = document.querySelectorAll('[data-product-id]');
productCards.forEach((card, index) => {
const productId = card.dataset.productId;
const productName = card.dataset.productName || 'Product';
const productCategory = card.dataset.productCategory || 'Furniture';
const productPrice = card.dataset.productPrice || 0;

gtag('event', 'view_item_list', {
'item_list_id': 'homepage_products',
'item_list_name': 'Homepage Products',
'items': [{
'item_id': productId,
'item_name': productName,
'item_category': productCategory,
'price': productPrice,
'index': index
}]
});
});
}
}

// Call enhanced ecommerce setup
if (document.readyState === 'loading') {
document.addEventListener('DOMContentLoaded', setupEnhancedEcommerce);
} else {
setupEnhancedEcommerce();
}
</script>

<!-- Remarketing Code -->
<script>
    // Google Ads Remarketing Parameters
    var google_tag_params = {
        ecomm_prodid: 'rak-minimarket',
        ecomm_pagetype: 'home',
        ecomm_totalvalue: ''
    };
</script>
