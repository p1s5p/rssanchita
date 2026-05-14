<?php
/**
 * Advanced SEO & Schema Engine
 * Generates dynamic metadata, OpenGraph tags, and JSON-LD structured data.
 */

function get_seo_meta($page_data = []) {
    $seo = require 'config/seo.php';
    
    $title = $page_data['title'] ?? $seo['default_title'];
    $desc = $page_data['desc'] ?? $seo['default_desc'];
    $url = $seo['site_url'] . $_SERVER['REQUEST_URI'];
    $image = $seo['site_url'] . ($page_data['image'] ?? $seo['default_image']);
    
    $html = "\n    <!-- Technical SEO -->\n";
    $html .= "    <title>" . htmlspecialchars($title) . "</title>\n";
    $html .= "    <meta name=\"description\" content=\"" . htmlspecialchars($desc) . "\">\n";
    $html .= "    <link rel=\"canonical\" href=\"" . htmlspecialchars($url) . "\">\n";
    
    // Verification
    $html .= "    <meta name=\"google-site-verification\" content=\"" . $seo['verification']['google'] . "\">\n";
    
    // Open Graph / Facebook
    $html .= "    <meta property=\"og:type\" content=\"" . ($page_data['type'] ?? 'website') . "\">\n";
    $html .= "    <meta property=\"og:url\" content=\"" . htmlspecialchars($url) . "\">\n";
    $html .= "    <meta property=\"og:title\" content=\"" . htmlspecialchars($title) . "\">\n";
    $html .= "    <meta property=\"og:description\" content=\"" . htmlspecialchars($desc) . "\">\n";
    $html .= "    <meta property=\"og:image\" content=\"" . htmlspecialchars($image) . "\">\n";
    
    // Twitter
    $html .= "    <meta name=\"twitter:card\" content=\"summary_large_image\">\n";
    $html .= "    <meta name=\"twitter:site\" content=\"" . $seo['social']['twitter'] . "\">\n";
    $html .= "    <meta name=\"twitter:title\" content=\"" . htmlspecialchars($title) . "\">\n";
    $html .= "    <meta name=\"twitter:description\" content=\"" . htmlspecialchars($desc) . "\">\n";
    $html .= "    <meta name=\"twitter:image\" content=\"" . htmlspecialchars($image) . "\">\n";
    
    return $html;
}

function get_schema_jsonld($page_data = []) {
    $seo = require 'config/seo.php';
    
    // Base Organization Schema
    $schemas = [
        [
            "@context" => "https://schema.org",
            "@type" => "Organization",
            "name" => $seo['site_name'],
            "url" => $seo['site_url'],
            "logo" => $seo['site_url'] . "/assets/images/logo.png",
            "sameAs" => [
                "https://twitter.com/" . str_replace('@', '', $seo['social']['twitter']),
                "https://linkedin.com/in/" . $seo['social']['linkedin']
            ]
        ],
        [
            "@context" => "https://schema.org",
            "@type" => "WebSite",
            "name" => $seo['site_name'],
            "url" => $seo['site_url'],
            "potentialAction" => [
                "@type" => "SearchAction",
                "target" => $seo['site_url'] . "/insights.php?s={search_term_string}",
                "query-input" => "required name=search_term_string"
            ]
        ]
    ];

    // Article/Insight Schema
    if (isset($page_data['type']) && $page_data['type'] == 'article') {
        $schemas[] = [
            "@context" => "https://schema.org",
            "@type" => "Article",
            "headline" => $page_data['title'],
            "image" => $seo['site_url'] . $page_data['image'],
            "author" => [
                "@type" => "Person",
                "name" => "R. S. Sanchita",
                "url" => $seo['site_url'] . "/about"
            ],
            "publisher" => [
                "@type" => "Organization",
                "name" => $seo['site_name'],
                "logo" => [
                    "@type" => "ImageObject",
                    "url" => $seo['site_url'] . "/assets/images/logo.png"
                ]
            ],
            "datePublished" => $page_data['date'],
            "description" => $page_data['desc']
        ];
    }

    $json = "";
    foreach ($schemas as $s) {
        $json .= "\n    <script type=\"application/ld+json\">" . json_encode($s, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) . "</script>\n";
    }
    
    return $json;
}
