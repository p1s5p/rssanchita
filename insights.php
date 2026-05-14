<?php 
include 'header.php'; 
require_once 'config/db.php';

$category = isset($_GET['cat']) ? $_GET['cat'] : 'All';

$sql = "SELECT * FROM insights WHERE status = 'published'";
$params = [];

if ($category !== 'All') {
    $sql .= " AND category = ?";
    $params[] = $category;
}

$sql .= " ORDER BY published_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$allInsights = $stmt->fetchAll();
?>

<section class="section-padding pt-5 mt-5">
    <div class="container mt-5">
        <div class="row mb-5 align-items-end reveal">
            <div class="col-lg-6">
                <span class="section-title">Research Hub</span>
                <h1 class="display-3 mb-0">Insights</h1>
            </div>
            <div class="col-lg-6 text-lg-end mt-4 mt-lg-0">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="insights.php?cat=All" class="btn btn-outline-soft rounded-pill <?php echo $category == 'All' ? 'active' : ''; ?>">All</a>
                    <a href="insights.php?cat=Analysis" class="btn btn-outline-soft rounded-pill <?php echo $category == 'Analysis' ? 'active' : ''; ?>">Analysis</a>
                    <a href="insights.php?cat=Research Note" class="btn btn-outline-soft rounded-pill <?php echo $category == 'Research Note' ? 'active' : ''; ?>">Research Notes</a>
                    <a href="insights.php?cat=Essay" class="btn btn-outline-soft rounded-pill <?php echo $category == 'Essay' ? 'active' : ''; ?>">Essays</a>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <?php foreach ($allInsights as $insight): ?>
            <div class="col-md-6 col-lg-4 reveal">
                <div class="publication-card border-bottom border-white border-opacity-10 pb-5 mb-2 h-100">
                    <span class="text-uppercase small tracking-widest text-muted opacity-80 mb-3 d-block">
                        <?php echo htmlspecialchars($insight['category']); ?> • <?php echo date('M Y', strtotime($insight['published_at'])); ?>
                    </span>
                    <h3 class="h4 mb-3">
                        <a href="insight-detail.php?slug=<?php echo $insight['slug']; ?>" class="text-decoration-none text-main hover-neon-cyan transition-base">
                            <?php echo htmlspecialchars($insight['title']); ?>
                        </a>
                    </h3>
                    <p class="text-editorial opacity-90 small mb-4"><?php echo htmlspecialchars($insight['summary']); ?></p>
                    <div class="d-flex gap-2">
                        <?php 
                        $topics = explode(',', $insight['topics']);
                        foreach($topics as $topic): 
                        ?>
                        <span class="badge border border-white border-opacity-10 text-soft-white opacity-50 fw-light"><?php echo trim($topic); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
