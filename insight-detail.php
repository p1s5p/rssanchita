<?php 
require_once 'config/db.php';

// Fetch the specific insight (Simulated)
$slug = isset($_GET['slug']) ? $_GET['slug'] : '';
$insight = null;

// Real implementation would fetch from DB:
// $insight = getInsightBySlug($slug);

// Mock data for SEO demonstration
$insight = [
    'title' => 'Synthetic Media and the Fragility of Institutional Trust',
    'slug' => 'synthetic-media-fragility-trust',
    'published_at' => '2026-05-10',
    'summary' => 'An analysis of how deepfakes and AI-generated content are reshaping the foundations of institutional credibility in digital environments.',
    'featured_image' => '/assets/images/research-1.png',
    'category' => 'Research Note',
    'content' => '<p>Research content goes here...</p>'
];

// Set dynamic SEO data BEFORE including header
$page_seo = [
    'title' => $insight['title'] . ' | R. S. Sanchita',
    'desc' => $insight['summary'],
    'image' => $insight['featured_image'],
    'type' => 'article',
    'date' => $insight['published_at']
];

include 'header.php'; 
?>

<article class="section-padding pt-5 mt-5">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 reveal">
                <span class="section-title"><?php echo $insight['category']; ?></span>
                <h1 class="display-3 fw-bold mb-4"><?php echo $insight['title']; ?></h1>
                <div class="d-flex align-items-center gap-3 mb-5 opacity-60">
                    <span>By R. S. Sanchita</span>
                    <span>•</span>
                    <span><?php echo date('M d, Y', strtotime($insight['published_at'])); ?></span>
                </div>
                
                <div class="editorial-content lead opacity-80" style="line-height: 1.8;">
                    <?php echo $insight['content']; ?>
                </div>
            </div>
        </div>
    </div>
</article>

<?php include 'footer.php'; ?>
