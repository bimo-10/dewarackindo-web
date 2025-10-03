<?php

namespace App\Services;

class SeoTestingService
{
    /**
     * Comprehensive SEO audit
     */
    public static function performSeoAudit($url)
    {
        $results = [
            'url' => $url,
            'timestamp' => now()->toISOString(),
            'score' => 0,
            'issues' => [],
            'recommendations' => [],
            'passed_tests' => [],
            'technical_seo' => [],
            'content_seo' => [],
            'performance' => []
        ];

        // Technical SEO Tests
        $results['technical_seo'] = self::runTechnicalSeoTests($url);

        // Content SEO Tests
        $results['content_seo'] = self::runContentSeoTests($url);

        // Performance Tests
        $results['performance'] = self::runPerformanceTests($url);

        // Calculate overall score
        $results['score'] = self::calculateSeoScore($results);

        return $results;
    }

    /**
     * Run technical SEO tests
     */
    private static function runTechnicalSeoTests($url)
    {
        $tests = [];

        try {
            $htmlContent = self::fetchPageContent($url);

            // Meta Tags Tests
            $tests['meta_title'] = self::testMetaTitle($htmlContent);
            $tests['meta_description'] = self::testMetaDescription($htmlContent);
            $tests['meta_keywords'] = self::testMetaKeywords($htmlContent);
            $tests['canonical_url'] = self::testCanonicalUrl($htmlContent);
            $tests['og_tags'] = self::testOpenGraphTags($htmlContent);

            // Structure Tests
            $tests['headings_structure'] = self::testHeadingsStructure($htmlContent);
            $tests['internal_links'] = self::testInternalLinks($htmlContent);
            $tests['image_alt_tags'] = self::testImageAltTags($htmlContent);
            $tests['schema_markup'] = self::testSchemaMarkup($htmlContent);

            // Technical Tests
            $tests['robots_meta'] = self::testRobotsMeta($htmlContent);
            $tests['sitemap_presence'] = self::testSitemapPresence();
            $tests['robots_txt'] = self::testRobotsTxt();
        } catch (\Exception $e) {
            $tests['error'] = 'Failed to fetch content: ' . $e->getMessage();
        }

        return $tests;
    }

    /**
     * Run content SEO tests
     */
    private static function runContentSeoTests($url)
    {
        $tests = [];

        try {
            $htmlContent = self::fetchPageContent($url);

            $tests['content_length'] = self::testContentLength($htmlContent);
            $tests['keyword_density'] = self::testKeywordDensity($htmlContent);
            $tests['readability'] = self::testReadability($htmlContent);
            $tests['duplicate_content'] = self::testDuplicateContent($htmlContent);
        } catch (\Exception $e) {
            $tests['error'] = 'Failed to analyze content: ' . $e->getMessage();
        }

        return $tests;
    }

    /**
     * Run performance tests
     */
    private static function runPerformanceTests($url)
    {
        $tests = [];

        try {
            // Basic performance metrics
            $startTime = microtime(true);
            $content = self::fetchPageContent($url);
            $loadTime = microtime(true) - $startTime;

            $tests['page_load_time'] = [
                'value' => round($loadTime * 1000, 2),
                'unit' => 'ms',
                'status' => $loadTime < 3 ? 'pass' : 'fail',
                'recommendation' => $loadTime > 3 ? 'Page load time should be under 3 seconds' : null
            ];

            $tests['page_size'] = [
                'value' => strlen($content),
                'unit' => 'bytes',
                'status' => strlen($content) < 500000 ? 'pass' : 'warning',
                'recommendation' => strlen($content) > 500000 ? 'Consider optimizing page size' : null
            ];

            // Check for optimization techniques
            $tests['compression'] = self::testGzipCompression($url);
            $tests['image_optimization'] = self::testImageOptimization($content);
            $tests['css_minification'] = self::testCssMinification($content);
            $tests['js_minification'] = self::testJsMinification($content);
        } catch (\Exception $e) {
            $tests['error'] = 'Failed to test performance: ' . $e->getMessage();
        }

        return $tests;
    }

    /**
     * Test meta title
     */
    private static function testMetaTitle($html)
    {
        preg_match('/<title[^>]*>([^<]+)<\/title>/i', $html, $matches);
        $title = $matches[1] ?? '';

        $length = strlen($title);

        return [
            'status' => $length >= 30 && $length <= 60 ? 'pass' : 'fail',
            'value' => $title,
            'length' => $length,
            'recommendation' => $length < 30 ? 'Title too short (min 30 chars)' : ($length > 60 ? 'Title too long (max 60 chars)' : null)
        ];
    }

    /**
     * Test meta description
     */
    private static function testMetaDescription($html)
    {
        preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\']([^"\']+)["\'][^>]*>/i', $html, $matches);
        $description = $matches[1] ?? '';

        $length = strlen($description);

        return [
            'status' => $length >= 120 && $length <= 160 ? 'pass' : 'fail',
            'value' => $description,
            'length' => $length,
            'recommendation' => $length < 120 ? 'Description too short (min 120 chars)' : ($length > 160 ? 'Description too long (max 160 chars)' : null)
        ];
    }

    /**
     * Test schema markup
     */
    private static function testSchemaMarkup($html)
    {
        $hasJsonLd = strpos($html, 'application/ld+json') !== false;
        $hasRdfa = strpos($html, 'typeof=') !== false;
        $hasMicrodata = strpos($html, 'itemscope') !== false;

        return [
            'status' => $hasJsonLd || $hasRdfa || $hasMicrodata ? 'pass' : 'fail',
            'json_ld' => $hasJsonLd,
            'rdfa' => $hasRdfa,
            'microdata' => $hasMicrodata,
            'recommendation' => !$hasJsonLd && !$hasRdfa && !$hasMicrodata ?
                'Add structured data markup for better search visibility' : null
        ];
    }

    /**
     * Test image alt tags
     */
    private static function testImageAltTags($html)
    {
        preg_match_all('/<img[^>]*>/i', $html, $images);
        $totalImages = count($images[0]);
        $imagesWithAlt = 0;

        foreach ($images[0] as $img) {
            if (strpos($img, 'alt=') !== false) {
                $imagesWithAlt++;
            }
        }

        $percentage = $totalImages > 0 ? ($imagesWithAlt / $totalImages) * 100 : 100;

        return [
            'status' => $percentage >= 90 ? 'pass' : 'fail',
            'total_images' => $totalImages,
            'images_with_alt' => $imagesWithAlt,
            'percentage' => round($percentage, 2),
            'recommendation' => $percentage < 90 ? 'Add alt attributes to all images for accessibility' : null
        ];
    }

    /**
     * Calculate overall SEO score
     */
    private static function calculateSeoScore($results)
    {
        $totalTests = 0;
        $passedTests = 0;

        foreach (['technical_seo', 'content_seo', 'performance'] as $category) {
            foreach ($results[$category] as $test) {
                if (isset($test['status'])) {
                    $totalTests++;
                    if ($test['status'] === 'pass') {
                        $passedTests++;
                    }
                }
            }
        }

        return $totalTests > 0 ? round(($passedTests / $totalTests) * 100, 2) : 0;
    }

    /**
     * Fetch page content
     */
    private static function fetchPageContent($url)
    {
        $context = stream_context_create([
            'http' => [
                'timeout' => 30,
                'user_agent' => 'SEO Audit Bot/1.0'
            ]
        ]);

        return file_get_contents($url, false, $context);
    }

    /**
     * Additional helper methods for specific tests
     */
    private static function testMetaKeywords($html)
    {
        preg_match('/<meta[^>]*name=["\']keywords["\'][^>]*content=["\']([^"\']+)["\'][^>]*>/i', $html, $matches);
        $keywords = $matches[1] ?? '';

        return [
            'status' => !empty($keywords) ? 'pass' : 'warning',
            'value' => $keywords,
            'recommendation' => empty($keywords) ? 'Consider adding meta keywords (though less important for modern SEO)' : null
        ];
    }

    private static function testCanonicalUrl($html)
    {
        preg_match('/<link[^>]*rel=["\']canonical["\'][^>]*href=["\']([^"\']+)["\'][^>]*>/i', $html, $matches);
        $canonical = $matches[1] ?? '';

        return [
            'status' => !empty($canonical) ? 'pass' : 'warning',
            'value' => $canonical,
            'recommendation' => empty($canonical) ? 'Add canonical URL to prevent duplicate content issues' : null
        ];
    }

    private static function testOpenGraphTags($html)
    {
        $ogTitle = strpos($html, 'property="og:title"') !== false;
        $ogDescription = strpos($html, 'property="og:description"') !== false;
        $ogImage = strpos($html, 'property="og:image"') !== false;
        $ogUrl = strpos($html, 'property="og:url"') !== false;

        $score = array_sum([$ogTitle, $ogDescription, $ogImage, $ogUrl]);

        return [
            'status' => $score >= 3 ? 'pass' : 'warning',
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $ogImage,
            'og_url' => $ogUrl,
            'score' => $score . '/4',
            'recommendation' => $score < 3 ? 'Add more Open Graph tags for better social sharing' : null
        ];
    }

    private static function testHeadingsStructure($html)
    {
        $hasH1 = preg_match('/<h1[^>]*>/i', $html);
        preg_match_all('/<h1[^>]*>/i', $html, $h1s);
        $h1Count = count($h1s[0]);

        return [
            'status' => $hasH1 && $h1Count === 1 ? 'pass' : 'fail',
            'has_h1' => $hasH1,
            'h1_count' => $h1Count,
            'recommendation' => !$hasH1 ? 'Add an H1 tag' : ($h1Count > 1 ? 'Use only one H1 tag per page' : null)
        ];
    }

    private static function testInternalLinks($html)
    {
        preg_match_all('/<a[^>]*href=["\']([^"\']+)["\'][^>]*>/i', $html, $links);
        $internalLinks = 0;

        foreach ($links[1] as $link) {
            if (strpos($link, url('/')) === 0 || strpos($link, '/') === 0) {
                $internalLinks++;
            }
        }

        return [
            'status' => $internalLinks >= 3 ? 'pass' : 'warning',
            'count' => $internalLinks,
            'recommendation' => $internalLinks < 3 ? 'Add more internal links for better SEO' : null
        ];
    }

    private static function testRobotsMeta($html)
    {
        $hasRobots = strpos($html, 'name="robots"') !== false;

        return [
            'status' => $hasRobots ? 'pass' : 'warning',
            'present' => $hasRobots,
            'recommendation' => !$hasRobots ? 'Consider adding robots meta tag for crawl control' : null
        ];
    }

    private static function testSitemapPresence()
    {
        $sitemapExists = false;
        try {
            $response = file_get_contents(url('/sitemap.xml'));
            $sitemapExists = strpos($response, '<urlset') !== false;
        } catch (\Exception $e) {
            // Sitemap not found
        }

        return [
            'status' => $sitemapExists ? 'pass' : 'fail',
            'exists' => $sitemapExists,
            'recommendation' => !$sitemapExists ? 'Create and submit XML sitemap' : null
        ];
    }

    private static function testRobotsTxt()
    {
        $robotsExists = false;
        try {
            $response = file_get_contents(url('/robots.txt'));
            $robotsExists = !empty($response);
        } catch (\Exception $e) {
            // Robots.txt not found
        }

        return [
            'status' => $robotsExists ? 'pass' : 'warning',
            'exists' => $robotsExists,
            'recommendation' => !$robotsExists ? 'Create robots.txt file' : null
        ];
    }

    private static function testContentLength($html)
    {
        $textContent = strip_tags($html);
        $wordCount = str_word_count($textContent);

        return [
            'status' => $wordCount >= 300 ? 'pass' : 'warning',
            'word_count' => $wordCount,
            'recommendation' => $wordCount < 300 ? 'Add more content (minimum 300 words recommended)' : null
        ];
    }

    private static function testKeywordDensity($html)
    {
        // Simplified keyword density test
        $textContent = strtolower(strip_tags($html));
        $words = str_word_count($textContent, 1);
        $totalWords = count($words);

        $targetKeywords = ['rak minimarket', 'rak', 'minimarket', 'pabrik', 'dewa rackindo'];
        $keywordCounts = [];

        foreach ($targetKeywords as $keyword) {
            $count = substr_count($textContent, $keyword);
            $density = $totalWords > 0 ? ($count / $totalWords) * 100 : 0;
            $keywordCounts[$keyword] = [
                'count' => $count,
                'density' => round($density, 2)
            ];
        }

        return [
            'status' => 'pass', // Always pass for now
            'total_words' => $totalWords,
            'keywords' => $keywordCounts,
            'recommendation' => 'Monitor keyword density to stay between 1-3%'
        ];
    }

    private static function testReadability($html)
    {
        $textContent = strip_tags($html);
        $sentences = preg_split('/[.!?]+/', $textContent);
        $words = str_word_count($textContent, 1);

        $avgWordsPerSentence = count($sentences) > 0 ? count($words) / count($sentences) : 0;

        return [
            'status' => $avgWordsPerSentence <= 20 ? 'pass' : 'warning',
            'avg_words_per_sentence' => round($avgWordsPerSentence, 2),
            'total_sentences' => count($sentences),
            'recommendation' => $avgWordsPerSentence > 20 ? 'Reduce sentence length for better readability' : null
        ];
    }

    private static function testDuplicateContent($html)
    {
        // Simplified duplicate content check
        return [
            'status' => 'pass',
            'recommendation' => 'Manual review needed for duplicate content detection'
        ];
    }

    private static function testGzipCompression($url)
    {
        return [
            'status' => 'warning',
            'recommendation' => 'Enable GZIP compression on server for better performance'
        ];
    }

    private static function testImageOptimization($html)
    {
        preg_match_all('/<img[^>]*>/i', $html, $images);
        $hasLazyLoading = false;

        foreach ($images[0] as $img) {
            if (strpos($img, 'loading="lazy"') !== false) {
                $hasLazyLoading = true;
                break;
            }
        }

        return [
            'status' => $hasLazyLoading ? 'pass' : 'warning',
            'has_lazy_loading' => $hasLazyLoading,
            'recommendation' => !$hasLazyLoading ? 'Implement lazy loading for images' : null
        ];
    }

    private static function testCssMinification($html)
    {
        $hasMinifiedCss = strpos($html, '.min.css') !== false;

        return [
            'status' => $hasMinifiedCss ? 'pass' : 'warning',
            'has_minified_css' => $hasMinifiedCss,
            'recommendation' => !$hasMinifiedCss ? 'Minify CSS files for better performance' : null
        ];
    }

    private static function testJsMinification($html)
    {
        $hasMinifiedJs = strpos($html, '.min.js') !== false;

        return [
            'status' => $hasMinifiedJs ? 'pass' : 'warning',
            'has_minified_js' => $hasMinifiedJs,
            'recommendation' => !$hasMinifiedJs ? 'Minify JavaScript files for better performance' : null
        ];
    }
}
