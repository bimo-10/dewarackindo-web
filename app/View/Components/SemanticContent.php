<?php

namespace App\View\Components;

use Illuminate\View\Component;

class SemanticContent extends Component
{
    public $content;
    public $withAnchorNavigation;

    public function __construct($content = '', $withAnchorNavigation = false)
    {
        $this->content = $content;
        $this->withAnchorNavigation = $withAnchorNavigation;
    }

    public function render()
    {
        // Process content for semantic HTML
        $processedContent = $this->processSemanticContent($this->content);

        return view('components.semantic-content', [
            'processedContent' => $processedContent
        ]);
    }

    private function processSemanticContent($content)
    {
        // Add semantic structure to content
        $content = $this->addImageAltTags($content);
        $content = $this->addSkipLinks($content);
        $content = $this->addLandmarks($content);

        return $content;
    }

    private function addImageAltTags($content)
    {
        // Ensure all images have proper alt tags
        return preg_replace_callback(
            '/<img([^>]*?)src="([^"]*)"([^>]*?)>/i',
            function ($matches) {
                $attributes = $matches[1] . $matches[3];
                $src = $matches[2];

                // Check if alt attribute already exists
                if (!preg_match('/alt\s*=/i', $attributes)) {
                    // Generate alt text based on filename or add default
                    $filename = basename($src, '.' . pathinfo($src, PATHINFO_EXTENSION));
                    $altText = ucwords(str_replace(['-', '_'], ' ', $filename));
                    $attributes .= ' alt="' . $altText . '"';
                }

                // Add loading="lazy" if not present
                if (!preg_match('/loading\s*=/i', $attributes)) {
                    $attributes .= ' loading="lazy"';
                }

                return '<img' . $attributes . ' src="' . $src . '">';
            },
            $content
        );
    }

    private function addSkipLinks($content)
    {
        // Add skip navigation for accessibility
        $skipLinks = '
        <div class="skip-links sr-only">
            <a href="#main-content" class="skip-link">Skip to main content</a>
            <a href="#navigation" class="skip-link">Skip to navigation</a>
        </div>';

        return $skipLinks . $content;
    }

    private function addLandmarks($content)
    {
        // Wrap content in semantic landmarks
        return '<main id="main-content" role="main">' . $content . '</main>';
    }
}
