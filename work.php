<?php 
include 'header.php'; 
$allWork = getWork(20);
?>

<section class="section-padding pt-5 mt-5">
    <div class="container mt-5">
        <div class="row mb-5 g-5 align-items-center">
            <div class="col-lg-7 reveal">
                <span class="section-title">Case Studies</span>
                <h1 class="display-3 mb-4 fw-bold">Strategic Engagements</h1>
                <p class="lead opacity-80 editorial-text">A curated selection of research initiatives, policy frameworks, and technological interventions designed to strengthen institutional resilience.</p>
            </div>
            <!-- Intro Sidecar Animation -->
            <div class="col-lg-5 reveal" style="transition-delay: 0.2s;">
                <div class="ratio ratio-1x1 rounded-5 overflow-hidden shadow-2xl bg-dark">
                    <div data-lottie-path="assets/rss-web-json/rss-work-creative-idea.json.json" style="width: 100%; height: 100%; object-fit: cover;"></div>
                </div>
            </div>
        </div>

        <div class="row g-5">
            <?php 
            require_once 'config/db.php';
            $stmt = $pdo->prepare("SELECT * FROM work WHERE status = 'published' ORDER BY display_order ASC");
            $stmt->execute();
            $allWork = $stmt->fetchAll();
            
            foreach ($allWork as $index => $project): ?>
            <div class="col-12 reveal">
                <div class="editorial-card p-0 overflow-hidden border-0 bg-transparent">
                    <div class="row g-0 <?php echo ($index % 2 != 0) ? 'flex-lg-row-reverse' : ''; ?> align-items-center">
                        <div class="col-lg-7">
                            <div class="ratio ratio-16x9 bg-surface rounded-4 border border-white border-opacity-5 overflow-hidden">
                                <?php if($project['featured_image']): ?>
                                    <img src="<?php echo $project['featured_image']; ?>" alt="<?php echo htmlspecialchars($project['title']); ?>" class="img-fluid object-fit-cover">
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-5 p-lg-5 py-4">
                            <span class="work-category mb-3 d-block text-neon-cyan"><?php echo htmlspecialchars($project['category']); ?></span>
                            <h2 class="display-6 mb-3"><?php echo htmlspecialchars($project['title']); ?></h2>
                            <p class="text-secondary opacity-90 mb-4"><?php echo htmlspecialchars($project['description']); ?></p>
                            <a href="work-detail.php?slug=<?php echo $project['slug']; ?>" class="btn btn-outline-soft rounded-pill px-4">View Case Study</a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
            
            <?php if(empty($allWork)): ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted opacity-50">Portfolio profiles pending archival clearance.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Research Focus Bridge Section (4.3.3) -->
        <div class="row mt-5 pt-5 g-5 align-items-center border-top border-white border-opacity-10">
            <div class="col-lg-6 reveal">
                <span class="section-title">Research Focus</span>
                <h2 class="display-5 fw-bold mb-4">Bridging Theory & Practice</h2>
                <p class="editorial-text opacity-80">
                    My work lives at the intersection of platform architecture and institutional trust. 
                    I build frameworks that don't just measure engagement, but verify the structural integrity of information.
                </p>
                
                <!-- Signature Metaphor: Positioning Claw -->
                <div class="mt-5 reveal">
                    <div class="position-relative rounded-5 overflow-hidden shadow-2xl bg-dark">
                        <img src="assets/images/rss-work-proof-positioning-claw.png" alt="Signature Metaphor" class="img-fluid">
                        <!-- Placeholder for Lottie if JSON is provided later -->
                        <div data-lottie-path="assets/rss-web-json/rss-work-proof-positioning-claw.json.json" class="position-absolute top-0 start-0 w-100 h-100" style="pointer-events: none;"></div>
                    </div>
                    <p class="small opacity-50 mt-3 text-center">Precise isolation of signal from noise.</p>
                </div>

                <p class="editorial-text opacity-80 mt-5">
                    When evidence becomes easy to fabricate, legitimacy becomes fragile. 
                    These case studies demonstrate how we can design for truth over optimization.
                </p>
            </div>
            <div class="col-lg-6 reveal" style="transition-delay: 0.2s;">
                <div class="p-5 bg-surface rounded-5 shadow-sm h-100">
                    <h3 class="h4 fw-bold mb-4">Methodology</h3>
                    <ul class="list-unstyled d-flex flex-column gap-3 opacity-80">
                        <li>— Quantitative Belief Change Metrics</li>
                        <li>— Platform Incentive Auditing</li>
                        <li>— Synthetic Media Forensics</li>
                        <li>— Governance Strategy Simulation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CMS Distribution Animation -->
<section class="section-padding py-0 overflow-hidden bg-dark border-top border-white border-opacity-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 reveal">
                <div class="ratio ratio-21x9">
                    <div data-lottie-path="assets/rss-web-json/rss-work-cms-distribution.json.json" style="width: 100%; height: 100%;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>
