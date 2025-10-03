<?php

namespace App\Services;

class CoreWebVitalsService
{
    /**
     * Generate performance optimization script
     */
    public static function generateOptimizationScript()
    {
        return '
        <!-- Core Web Vitals Optimization -->
        <script>
            // Critical Resource Hints
            function addResourceHints() {
                // DNS prefetch for external domains
                const dnsHints = [
                    "//fonts.googleapis.com",
                    "//www.googletagmanager.com",
                    "//www.google-analytics.com",
                    "//connect.facebook.net"
                ];
                
                dnsHints.forEach(domain => {
                    const link = document.createElement("link");
                    link.rel = "dns-prefetch";
                    link.href = domain;
                    document.head.appendChild(link);
                });
            }

            // Preload critical resources
            function preloadCriticalResources() {
                const criticalResources = [
                    {href: "/css/app.css", as: "style"},
                    {href: "/js/app.js", as: "script"},
                    {href: "/fonts/inter.woff2", as: "font", type: "font/woff2", crossorigin: "anonymous"}
                ];
                
                criticalResources.forEach(resource => {
                    const link = document.createElement("link");
                    link.rel = "preload";
                    link.href = resource.href;
                    link.as = resource.as;
                    if (resource.type) link.type = resource.type;
                    if (resource.crossorigin) link.crossOrigin = resource.crossorigin;
                    document.head.appendChild(link);
                });
            }

            // Measure Core Web Vitals
            function measureCoreWebVitals() {
                // Largest Contentful Paint (LCP)
                new PerformanceObserver((entryList) => {
                    for (const entry of entryList.getEntries()) {
                        if (typeof gtag !== "undefined") {
                            gtag("event", "LCP", {
                                custom_parameter_1: entry.startTime,
                                event_category: "Core Web Vitals"
                            });
                        }
                    }
                }).observe({entryTypes: ["largest-contentful-paint"]});

                // First Input Delay (FID)
                new PerformanceObserver((entryList) => {
                    for (const entry of entryList.getEntries()) {
                        if (typeof gtag !== "undefined") {
                            gtag("event", "FID", {
                                custom_parameter_1: entry.processingStart - entry.startTime,
                                event_category: "Core Web Vitals"
                            });
                        }
                    }
                }).observe({entryTypes: ["first-input"]});

                // Cumulative Layout Shift (CLS)
                let clsValue = 0;
                let clsEntries = [];
                new PerformanceObserver((entryList) => {
                    for (const entry of entryList.getEntries()) {
                        if (!entry.hadRecentInput) {
                            clsValue += entry.value;
                            clsEntries.push(entry);
                        }
                    }
                    
                    if (typeof gtag !== "undefined") {
                        gtag("event", "CLS", {
                            custom_parameter_1: clsValue,
                            event_category: "Core Web Vitals"
                        });
                    }
                }).observe({entryTypes: ["layout-shift"]});
            }

            // Image lazy loading optimization
            function optimizeImages() {
                const images = document.querySelectorAll("img[data-src]");
                
                const imageObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            img.src = img.dataset.src;
                            img.classList.remove("lazy");
                            imageObserver.unobserve(img);
                        }
                    });
                });

                images.forEach(img => imageObserver.observe(img));
            }

            // Defer non-critical CSS
            function deferNonCriticalCSS() {
                const deferredStyles = [
                    "/css/non-critical.css",
                    "https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
                ];
                
                deferredStyles.forEach(href => {
                    const link = document.createElement("link");
                    link.rel = "stylesheet";
                    link.href = href;
                    link.media = "print";
                    link.onload = function() { this.media = "all"; };
                    document.head.appendChild(link);
                });
            }

            // Service Worker for caching
            function registerServiceWorker() {
                if ("serviceWorker" in navigator) {
                    navigator.serviceWorker.register("/sw.js")
                        .then(registration => {
                            console.log("SW registered: ", registration);
                        })
                        .catch(registrationError => {
                            console.log("SW registration failed: ", registrationError);
                        });
                }
            }

            // Initialize optimizations
            document.addEventListener("DOMContentLoaded", function() {
                addResourceHints();
                preloadCriticalResources();
                measureCoreWebVitals();
                optimizeImages();
                deferNonCriticalCSS();
                registerServiceWorker();
            });

            // Performance monitoring
            window.addEventListener("load", function() {
                setTimeout(function() {
                    const perfData = performance.getEntriesByType("navigation")[0];
                    
                    if (typeof gtag !== "undefined") {
                        gtag("event", "page_load_time", {
                            custom_parameter_1: perfData.loadEventEnd - perfData.fetchStart,
                            event_category: "Performance",
                            event_label: window.location.pathname
                        });
                    }
                }, 0);
            });
        </script>';
    }

    /**
     * Generate critical CSS inline
     */
    public static function generateCriticalCSS()
    {
        return '
        <style>
            /* Critical CSS for above-the-fold content */
            body {
                font-family: Inter, -apple-system, BlinkMacSystemFont, sans-serif;
                margin: 0;
                padding: 0;
                line-height: 1.6;
            }
            
            .container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 1rem;
            }
            
            /* Header critical styles */
            header {
                background: #fff;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                position: relative;
                z-index: 100;
            }
            
            .header-nav {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 1rem 0;
            }
            
            .logo {
                font-size: 1.5rem;
                font-weight: bold;
                color: #1e40af;
            }
            
            /* Hero section critical styles */
            .hero {
                background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%);
                color: white;
                padding: 4rem 0;
                text-align: center;
            }
            
            .hero h1 {
                font-size: 3rem;
                margin-bottom: 1rem;
                font-weight: bold;
            }
            
            .hero p {
                font-size: 1.25rem;
                margin-bottom: 2rem;
                opacity: 0.9;
            }
            
            .cta-button {
                background: #ef4444;
                color: white;
                padding: 1rem 2rem;
                border-radius: 0.5rem;
                text-decoration: none;
                font-weight: 600;
                transition: background 0.3s ease;
            }
            
            .cta-button:hover {
                background: #dc2626;
            }
            
            /* Layout helpers */
            .sr-only {
                position: absolute;
                width: 1px;
                height: 1px;
                padding: 0;
                margin: -1px;
                overflow: hidden;
                clip: rect(0,0,0,0);
                border: 0;
            }
            
            .lazy {
                opacity: 0;
                transition: opacity 0.3s;
            }
            
            .lazy.loaded {
                opacity: 1;
            }
            
            /* Grid system */
            .grid {
                display: grid;
                gap: 1.5rem;
            }
            
            .grid-cols-1 { grid-template-columns: repeat(1, 1fr); }
            .grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
            .grid-cols-3 { grid-template-columns: repeat(3, 1fr); }
            .grid-cols-4 { grid-template-columns: repeat(4, 1fr); }
            
            @media (min-width: 768px) {
                .md\\:grid-cols-2 { grid-template-columns: repeat(2, 1fr); }
                .md\\:grid-cols-3 { grid-template-columns: repeat(3, 1fr); }
                .md\\:grid-cols-4 { grid-template-columns: repeat(4, 1fr); }
            }
            
            @media (min-width: 1024px) {
                .lg\\:grid-cols-3 { grid-template-columns: repeat(3, 1fr); }
                .lg\\:grid-cols-4 { grid-template-columns: repeat(4, 1fr); }
            }
        </style>';
    }

    /**
     * Generate optimized service worker
     */
    public static function generateServiceWorker()
    {
        return "
const CACHE_NAME = 'dewarackindo-v1';
const urlsToCache = [
    '/',
    '/css/app.css',
    '/js/app.js',
    '/images/minimarket.jpg',
    '/offline.html'
];

// Install event
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                return cache.addAll(urlsToCache);
            })
    );
});

// Fetch event
self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                // Return cached version or fetch from network
                return response || fetch(event.request);
            }
        )
    );
});

// Activate event
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});";
    }
}
