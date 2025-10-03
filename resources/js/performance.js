// Performance Optimization JavaScript

// Lazy Loading Implementation
class LazyLoader {
    constructor() {
        this.imageObserver = null;
        this.init();
    }

    init() {
        if ("IntersectionObserver" in window) {
            this.imageObserver = new IntersectionObserver(
                (entries, observer) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            const img = entry.target;
                            this.loadImage(img);
                            observer.unobserve(img);
                        }
                    });
                },
                {
                    rootMargin: "50px 0px",
                    threshold: 0.01,
                }
            );

            this.observeImages();
        } else {
            // Fallback for older browsers
            this.loadAllImages();
        }
    }

    observeImages() {
        const lazyImages = document.querySelectorAll(
            'img[data-src], img[loading="lazy"]'
        );
        lazyImages.forEach((img) => {
            this.imageObserver.observe(img);
        });
    }

    loadImage(img) {
        if (img.dataset.src) {
            img.src = img.dataset.src;
            img.removeAttribute("data-src");
        }

        img.onload = () => {
            img.style.opacity = "1";
            img.classList.add("loaded");
        };
    }

    loadAllImages() {
        const lazyImages = document.querySelectorAll("img[data-src]");
        lazyImages.forEach((img) => this.loadImage(img));
    }
}

// Fade In Animation Observer
class FadeInObserver {
    constructor() {
        this.init();
    }

    init() {
        if ("IntersectionObserver" in window) {
            const observer = new IntersectionObserver(
                (entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add("visible");
                        }
                    });
                },
                {
                    threshold: 0.1,
                    rootMargin: "0px 0px -100px 0px",
                }
            );

            const elements = document.querySelectorAll(".fade-in");
            elements.forEach((el) => observer.observe(el));
        } else {
            // Fallback: show all elements immediately
            const elements = document.querySelectorAll(".fade-in");
            elements.forEach((el) => el.classList.add("visible"));
        }
    }
}

// WebP Support Detection
class WebPSupport {
    constructor() {
        this.testWebP();
    }

    testWebP() {
        const webP = new Image();
        webP.onload = webP.onerror = () => {
            const support = webP.height === 2;
            document.documentElement.classList.add(
                support ? "webp" : "no-webp"
            );
        };
        webP.src =
            "data:image/webp;base64,UklGRjoAAABXRUJQVlA4IC4AAACyAgCdASoCAAIALmk0mk0iIiIiIgBoSygABc6WWgAA/veff/0PP8bA//LwYAAA";
    }
}

// Critical CSS Loader
class CriticalCSSLoader {
    constructor() {
        this.loadNonCriticalCSS();
    }

    loadNonCriticalCSS() {
        const links = document.querySelectorAll(
            'link[rel="preload"][as="style"]'
        );
        links.forEach((link) => {
            link.onload = () => {
                link.rel = "stylesheet";
            };
        });
    }
}

// Performance Monitor
class PerformanceMonitor {
    constructor() {
        this.init();
    }

    init() {
        if ("PerformanceObserver" in window) {
            this.observeLCP();
            this.observeFID();
            this.observeCLS();
        }

        // Send Core Web Vitals to analytics
        window.addEventListener("load", () => {
            setTimeout(() => {
                this.sendWebVitals();
            }, 1000);
        });
    }

    observeLCP() {
        const observer = new PerformanceObserver((entryList) => {
            const entries = entryList.getEntries();
            const lastEntry = entries[entries.length - 1];

            if (typeof gtag !== "undefined") {
                gtag("event", "web_vitals", {
                    event_category: "performance",
                    event_label: "LCP",
                    value: Math.round(lastEntry.startTime),
                });
            }
        });

        observer.observe({ entryTypes: ["largest-contentful-paint"] });
    }

    observeFID() {
        const observer = new PerformanceObserver((entryList) => {
            const entries = entryList.getEntries();
            entries.forEach((entry) => {
                if (typeof gtag !== "undefined") {
                    gtag("event", "web_vitals", {
                        event_category: "performance",
                        event_label: "FID",
                        value: Math.round(
                            entry.processingStart - entry.startTime
                        ),
                    });
                }
            });
        });

        observer.observe({ entryTypes: ["first-input"] });
    }

    observeCLS() {
        let clsValue = 0;
        const observer = new PerformanceObserver((entryList) => {
            for (const entry of entryList.getEntries()) {
                if (!entry.hadRecentInput) {
                    clsValue += entry.value;
                }
            }
        });

        observer.observe({ entryTypes: ["layout-shift"] });

        window.addEventListener("beforeunload", () => {
            if (typeof gtag !== "undefined") {
                gtag("event", "web_vitals", {
                    event_category: "performance",
                    event_label: "CLS",
                    value: Math.round(clsValue * 1000),
                });
            }
        });
    }

    sendWebVitals() {
        if ("performance" in window) {
            const navigation = performance.getEntriesByType("navigation")[0];
            const paintEntries = performance.getEntriesByType("paint");

            const fcp = paintEntries.find(
                (entry) => entry.name === "first-contentful-paint"
            );
            const loadTime = navigation.loadEventEnd - navigation.fetchStart;

            if (typeof gtag !== "undefined") {
                if (fcp) {
                    gtag("event", "web_vitals", {
                        event_category: "performance",
                        event_label: "FCP",
                        value: Math.round(fcp.startTime),
                    });
                }

                gtag("event", "web_vitals", {
                    event_category: "performance",
                    event_label: "Load Time",
                    value: Math.round(loadTime),
                });
            }
        }
    }
}

// Service Worker Registration
class ServiceWorkerManager {
    constructor() {
        this.registerServiceWorker();
    }

    registerServiceWorker() {
        if ("serviceWorker" in navigator) {
            window.addEventListener("load", () => {
                navigator.serviceWorker
                    .register("/sw.js")
                    .then((registration) => {
                        console.log("SW registered: ", registration);
                    })
                    .catch((registrationError) => {
                        console.log(
                            "SW registration failed: ",
                            registrationError
                        );
                    });
            });
        }
    }
}

// Initialize all performance optimizations
document.addEventListener("DOMContentLoaded", () => {
    new LazyLoader();
    new FadeInObserver();
    new WebPSupport();
    new CriticalCSSLoader();
    new PerformanceMonitor();
    new ServiceWorkerManager();
});

// Preload critical resources
const preloadCriticalResources = () => {
    const criticalImages = ["/images/minimarket.jpg", "/images/logo.png"];

    criticalImages.forEach((src) => {
        const link = document.createElement("link");
        link.rel = "preload";
        link.as = "image";
        link.href = src;
        document.head.appendChild(link);
    });
};

// DNS Prefetch for external resources
const setupDNSPrefetch = () => {
    const domains = [
        "fonts.googleapis.com",
        "fonts.gstatic.com",
        "cdnjs.cloudflare.com",
        "www.googletagmanager.com",
        "www.google-analytics.com",
    ];

    domains.forEach((domain) => {
        const link = document.createElement("link");
        link.rel = "dns-prefetch";
        link.href = "//" + domain;
        document.head.appendChild(link);
    });
};

// Initialize critical optimizations immediately
preloadCriticalResources();
setupDNSPrefetch();
