<?php
/**
 * Dynamic XML Sitemap Generator
 * Supports Pages, Insights, and Categories.
 */

header("Content-Type: application/xml; charset=utf-8");

require_once 'config/db.php';
$seo = require 'config/seo.php';

$site_url = $seo['site_url'];

echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . PHP_EOL;

// 1. Static Pages
$static_pages = ['index.php', 'about.php', 'work.php', 'insights.php', 'contact.php', 'resume.php'];
foreach ($static_pages as $page) {
    $url = $site_url . '/' . ($page == 'index.php' ? '' : str_replace('.php', '', $page));
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . htmlspecialchars($url) . '</loc>' . PHP_EOL;
    echo '    <changefreq>weekly</changefreq>' . PHP_EOL;
    echo '    <priority>0.8</priority>' . PHP_EOL;
    echo '  </url>' . PHP_EOL;
}

// 2. Insights (Dynamic Content)
$insights = getInsights(100);
foreach ($insights as $insight) {
    $url = $site_url . '/insight-detail.php?slug=' . $insight['slug'];
    echo '  <url>' . PHP_EOL;
    echo '    <loc>' . htmlspecialchars($url) . '</loc>' . PHP_EOL;
    echo '    <lastmod>' . date('Y-m-d', strtotime($insight['published_at'])) . '</lastmod>' . PHP_EOL;
    echo '    <changefreq>monthly</changefreq>' . PHP_EOL;
    echo '    <priority>1.0</priority>' . PHP_EOL;
    // Image support
    if (!empty($insight['featured_image'])) {
        echo '    <image:image>' . PHP_EOL;
        echo '      <image:loc>' . htmlspecialchars($site_url . $insight['featured_image']) . '</image:loc>' . PHP_EOL;
        echo '      <image:title>' . htmlspecialchars($insight['title']) . '</image:title>' . PHP_EOL;
        echo '    </image:image>' . PHP_EOL;
    }
    echo '  </url>' . PHP_EOL;
}

echo '</urlset>';
?>
