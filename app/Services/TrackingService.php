<?php

namespace App\Services;

class TrackingService
{
    /**
     * Track contact form submission
     */
    public static function trackContactFormSubmission($formData = [])
    {
        return [
            'event' => 'contact_form_submit',
            'category' => 'lead_generation',
            'action' => 'form_submission',
            'label' => 'contact_form',
            'value' => 1,
            'custom_parameters' => [
                'form_type' => 'contact',
                'lead_source' => 'website',
                'page_url' => url()->current()
            ]
        ];
    }

    /**
     * Track phone call click
     */
    public static function trackPhoneClick($phoneNumber)
    {
        return [
            'event' => 'phone_click',
            'category' => 'contact',
            'action' => 'phone_call',
            'label' => $phoneNumber,
            'value' => 1,
            'custom_parameters' => [
                'contact_method' => 'phone',
                'phone_number' => $phoneNumber
            ]
        ];
    }

    /**
     * Track WhatsApp click
     */
    public static function trackWhatsAppClick($message = '')
    {
        return [
            'event' => 'whatsapp_click',
            'category' => 'contact',
            'action' => 'whatsapp_message',
            'label' => 'whatsapp_button',
            'value' => 1,
            'custom_parameters' => [
                'contact_method' => 'whatsapp',
                'message_type' => $message ? 'custom' : 'default'
            ]
        ];
    }

    /**
     * Track product view
     */
    public static function trackProductView($product)
    {
        return [
            'event' => 'view_item',
            'category' => 'ecommerce',
            'action' => 'product_view',
            'label' => $product->name,
            'value' => $product->price ?: 0,
            'ecommerce' => [
                'currency' => 'IDR',
                'value' => $product->price ?: 0,
                'items' => [
                    [
                        'item_id' => $product->sku,
                        'item_name' => $product->name,
                        'item_category' => $product->category->name ?? 'Uncategorized',
                        'item_category2' => $product->category->parent->name ?? '',
                        'price' => $product->price ?: 0,
                        'quantity' => 1
                    ]
                ]
            ]
        ];
    }

    /**
     * Track product inquiry
     */
    public static function trackProductInquiry($product)
    {
        return [
            'event' => 'generate_lead',
            'category' => 'lead_generation',
            'action' => 'product_inquiry',
            'label' => $product->name,
            'value' => $product->price ?: 100000, // Default value for inquiry
            'custom_parameters' => [
                'product_id' => $product->sku,
                'product_name' => $product->name,
                'product_category' => $product->category->name ?? 'Uncategorized',
                'inquiry_type' => 'product_quote'
            ]
        ];
    }

    /**
     * Track quote request
     */
    public static function trackQuoteRequest($products = [])
    {
        $totalValue = collect($products)->sum('price') ?: 500000; // Default value

        return [
            'event' => 'begin_checkout',
            'category' => 'ecommerce',
            'action' => 'quote_request',
            'label' => 'quote_form',
            'value' => $totalValue,
            'ecommerce' => [
                'currency' => 'IDR',
                'value' => $totalValue,
                'items' => collect($products)->map(function ($product) {
                    return [
                        'item_id' => $product['sku'] ?? 'unknown',
                        'item_name' => $product['name'] ?? 'Unknown Product',
                        'item_category' => $product['category'] ?? 'Uncategorized',
                        'price' => $product['price'] ?: 0,
                        'quantity' => $product['quantity'] ?? 1
                    ];
                })->toArray()
            ]
        ];
    }

    /**
     * Track brochure download
     */
    public static function trackBrochureDownload($brochureType = 'general')
    {
        return [
            'event' => 'file_download',
            'category' => 'engagement',
            'action' => 'brochure_download',
            'label' => $brochureType . '_brochure',
            'value' => 1,
            'custom_parameters' => [
                'file_type' => 'pdf',
                'brochure_type' => $brochureType,
                'download_source' => 'website'
            ]
        ];
    }

    /**
     * Track newsletter subscription
     */
    public static function trackNewsletterSubscription($email)
    {
        return [
            'event' => 'sign_up',
            'category' => 'engagement',
            'action' => 'newsletter_signup',
            'label' => 'newsletter_form',
            'value' => 1,
            'custom_parameters' => [
                'signup_method' => 'newsletter',
                'email_provided' => !empty($email)
            ]
        ];
    }

    /**
     * Track video play
     */
    public static function trackVideoPlay($videoTitle)
    {
        return [
            'event' => 'video_start',
            'category' => 'engagement',
            'action' => 'video_play',
            'label' => $videoTitle,
            'value' => 1,
            'custom_parameters' => [
                'video_title' => $videoTitle,
                'video_provider' => 'youtube'
            ]
        ];
    }

    /**
     * Track search
     */
    public static function trackSearch($searchTerm, $resultsCount = 0)
    {
        return [
            'event' => 'search',
            'category' => 'site_search',
            'action' => 'search_query',
            'label' => $searchTerm,
            'value' => $resultsCount,
            'search_term' => $searchTerm,
            'custom_parameters' => [
                'search_term' => $searchTerm,
                'search_results' => $resultsCount,
                'search_type' => 'product_search'
            ]
        ];
    }

    /**
     * Track page scroll depth
     */
    public static function trackScrollDepth($depth)
    {
        return [
            'event' => 'scroll',
            'category' => 'engagement',
            'action' => 'scroll_depth',
            'label' => $depth . '_percent',
            'value' => $depth,
            'custom_parameters' => [
                'scroll_depth' => $depth,
                'page_url' => url()->current()
            ]
        ];
    }

    /**
     * Track page timing
     */
    public static function trackPageTiming($timeOnPage)
    {
        return [
            'event' => 'timing_complete',
            'category' => 'engagement',
            'action' => 'time_on_page',
            'label' => 'page_timing',
            'value' => $timeOnPage,
            'custom_parameters' => [
                'time_on_page' => $timeOnPage,
                'page_url' => url()->current()
            ]
        ];
    }

    /**
     * Track order completion (for actual sales)
     */
    public static function trackOrderCompletion($orderId, $orderValue, $products = [])
    {
        return [
            'event' => 'purchase',
            'category' => 'ecommerce',
            'action' => 'order_complete',
            'label' => 'order_' . $orderId,
            'value' => $orderValue,
            'ecommerce' => [
                'transaction_id' => $orderId,
                'value' => $orderValue,
                'currency' => 'IDR',
                'tax' => 0,
                'shipping' => 0,
                'items' => collect($products)->map(function ($product) {
                    return [
                        'item_id' => $product['sku'] ?? 'unknown',
                        'item_name' => $product['name'] ?? 'Unknown Product',
                        'item_category' => $product['category'] ?? 'Uncategorized',
                        'price' => $product['price'] ?: 0,
                        'quantity' => $product['quantity'] ?? 1
                    ];
                })->toArray()
            ]
        ];
    }
}
