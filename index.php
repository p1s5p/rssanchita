<?php
include 'header.php';
require_once 'config/db.php';

// Fetch Featured Work
$stmt = $pdo->prepare("SELECT * FROM work WHERE status = 'published' AND is_featured = 1 ORDER BY display_order ASC LIMIT 3");
$stmt->execute();
$featuredWork = $stmt->fetchAll();

// Fetch Latest Insights for preview
$stmt = $pdo->prepare("SELECT * FROM insights WHERE status = 'published' ORDER BY published_at DESC LIMIT 3");
$stmt->execute();
$latestInsights = $stmt->fetchAll();
?>

<!-- Hero Section V2 -->
<section class="hero-v2">
    <!-- Lottie Sunflare Overlay -->
    <div class="lottie-sunflare-container position-absolute top-0 start-0 w-100 h-100 overflow-hidden"
        style="pointer-events: none; z-index: 5;">
        <div class="sunflare-animation" data-lottie-path="assets/rss-web-json/rss-home-hero-sunflare.json.json"
            style="width: 100%; height: 100%; object-fit: cover;"></div>
    </div>

    <div class="hero-content container-fluid px-lg-5">
        <div class="row px-4">
            <div class="col-lg-7 mb-5 pb-lg-5">
                <div class="hero-sub-text reveal">
                    <span class="d-block text-uppercase small tracking-widest mb-4 text-neon-cyan fw-bold">Platforms •
                        Deepfakes • Trust</span>
                    <h2 class="display-5 fw-bold mb-4 ls-tight">Content amplifies reality, or distorts it.</h2>
                    <p class="lead mb-4 opacity-90">I build systems that measure belief change and design for truth over
                        optimization.</p>

                    <!-- Mobile Avatar -->
                    <div class="d-lg-none mb-5 reveal" style="max-width: 200px;">
                        <div data-lottie-path="assets/rss-web-json/rss-home-space-cowgirl.json.json"
                            style="width: 100%; height: 100%;"></div>
                    </div>

                    <div class="hero-description mb-5 editorial-text"
                        style="color: var(--text-editorial); font-size: 1.15rem; font-weight: 400; line-height: 1.7;">
                        Every platform has an architecture; most reward engagement over accuracy. I help institutions
                        verify what’s real, communicate uncertainty clearly, and measure trust beyond clicks.
                    </div>
                    <div class="d-flex gap-4 align-items-center">
                        <a href="contact.php" class="btn-dark"><span>Get in touch</span></a>
                        <a href="work.php" class="btn btn-link text-neon-pink text-decoration-none fw-bold p-0">View
                            Selected Work →</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="massive-title-wrapper position-relative">
            <!-- Desktop Avatar -->
            <div class="d-none d-lg-block position-absolute start-50 translate-middle-x"
                style="top: -120px; width: 240px; z-index: 25;">
                <div data-lottie-path="assets/rss-web-json/rss-home-space-cowgirl.json.json"
                    style="width: 100%; height: 100%;"></div>
            </div>
            <h1 class="massive-title reveal">R. S. SANCHITA</h1>
        </div>

        <!-- Scroll Indicator -->
        <div class="scroll-indicator-wrap reveal" style="transition-delay: 1s;">
            <div class="scroll-pill"></div>
        </div>
    </div>
</section>



<!-- Research Focus -->
<section class="section-padding bg-surface border-top border-white border-opacity-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6 reveal">
                <span class="section-title">01 / Research Focus</span>
                <h2 class="display-4 fw-bold ls-tight mb-4"
                    style="background: var(--grad-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    Synthetic media reshapes trust.</h2>
                <p class="h4 fw-light opacity-80 mb-4" style="line-height: 1.5;">When evidence becomes easy to
                    fabricate, legitimacy becomes fragile.</p>
                <p class="editorial-text mb-5 opacity-70">
                    I examine how platforms, incentives, and governance systems determine what survives as credible. My
                    work develops frameworks for institutional resilience in AI-shaped information environments.
                </p>
                <a href="insights.php" class="btn btn-link text-neon-cyan text-decoration-none fw-bold p-0">Explore
                    Research Frameworks →</a>
            </div>
            <div class="col-lg-6 reveal" style="transition-delay: 0.2s;">
                <div class="p-4 p-md-5 border border-white border-opacity-10 rounded-5 bg-dark position-relative overflow-hidden"
                    style="box-shadow: 0 30px 100px rgba(0,0,0,0.5);">
                    <div class="ratio ratio-16x9 bg-neon-purple opacity-5 rounded-4"></div>
                    <div class="position-absolute top-50 start-50 translate-middle text-center w-100">
                        <div class="h1 mb-0 text-neon-purple opacity-20 fw-bold">FRAMEWORK v2.4</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Space Cowgirl Animation Section
<section class="vw-100 vh-100 overflow-hidden bg-dark position-relative">
    <div class="w-100 h-100 reveal">
        <div data-lottie-path="assets/rss-web-json/rss-home-space-cowgirl.json.json"
            style="width: 100%; height: 100%; object-fit: cover;"></div>
    </div>
</section>
-->
<!-- Track Record -->
<section class="section-padding bg-surface">
    <div class="container">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7 reveal">
                <span class="section-title">Track Record</span>
                <h2 class="display-4 fw-bold ls-tight mb-4">Systems built in practice. <br>Tested at scale.</h2>
                <p class="lead opacity-70 mb-5">
                    I’ve reached 6B+ people, led communications for major government rollouts, and built partnerships
                    with foundations working on AI governance.
                </p>
                <a href="insights.php" class="btn btn-outline-soft rounded-pill px-5 py-2">Latest</a>
            </div>
        </div>
    </div>
</section>

<!-- Selected Institutions (Logo Grid) -->
<section class="section-padding bg-dark border-top border-white border-opacity-5">
    <div class="container">
        <div class="mb-5 reveal">
            <span class="section-title">02 / Selected institutions</span>
        </div>
        <div class="row g-3 logo-grid reveal">
            <?php
            $institutions = [
                ['name' => 'The University of Hong Kong', 'logo' => 'assets/images/HKU.jpg'],
                ['name' => 'Dr. B.S.K.K.V., Dapoli', 'logo' => 'assets/images/BSKKV-logo.jpg'],
                ['name' => 'MPKV, Rahuri', 'logo' => 'assets/images/MPKV-logo.jpg'],
                ['name' => 'PMFME (Govt of India)', 'logo' => 'assets/images/PMFME.png'],
                ['name' => 'NABARD', 'logo' => 'assets/images/logo-nabard.png'],
                ['name' => 'RCF', 'logo' => 'assets/images/rcf.png'],
                ['name' => 'ShareChat', 'logo' => 'assets/images/Sharechat.png'],
                ['name' => 'SuperCharger FinTech', 'logo' => 'assets/images/fintech.png'],
            ];
            foreach ($institutions as $inst):
                ?>
                <div class="col-6 col-md-4 col-lg-3">
                    <div
                        class="p-4 border border-white border-opacity-5 rounded-4 bg-surface h-100 d-flex align-items-center justify-content-center text-center transition-all hover-lift">
                        <?php if ($inst['logo']): ?>
                            <img src="<?php echo $inst['logo']; ?>" alt="<?php echo $inst['name']; ?>"
                                class="img-fluid institution-logo opacity-40 hover-opacity-100 transition-all"
                                style="max-height: 80px; filter: grayscale(1);">
                        <?php else: ?>
                            <span class="h6 text-uppercase fw-bold opacity-30 mb-0 ls-wide"
                                style="font-size: 0.7rem;"><?php echo $inst['name']; ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Work (Staggered Gallery) -->
<section class="section-padding bg-surface">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-5 pb-lg-5">
            <div>
                <span class="section-title opacity-50">Selected Work</span>
                <h2 class="display-5 fw-bold text-soft-white">Impact through design.</h2>
            </div>
            <a href="work.php" class="btn btn-link text-soft-white text-decoration-none fw-bold mb-2">View all work
                →</a>
        </div>

        <div class="work-gallery">
            <?php foreach ($featuredWork as $index => $work): ?>
            <div class="work-item reveal" style="transition-delay: <?php echo $index * 0.1; ?>s;">
                <div class="work-img-wrapper">
                    <?php if($work['featured_image']): ?>
                        <img src="<?php echo $work['featured_image']; ?>" alt="<?php echo htmlspecialchars($work['title']); ?>" class="img-fluid">
                    <?php else: ?>
                        <div class="ratio ratio-16x9 bg-surface border border-white border-opacity-5"></div>
                    <?php endif; ?>
                </div>
                <div class="work-meta">
                    <a href="work-detail.php?slug=<?php echo $work['slug']; ?>" class="work-title"><?php echo htmlspecialchars($work['title']); ?> <i class="bi bi-arrow-right"></i></a>
                    <div class="work-category"><?php echo htmlspecialchars($work['category']); ?></div>
                </div>
            </div>
            <?php endforeach; ?>

            <?php if(empty($featuredWork)): ?>
                <p class="text-muted small opacity-50">Intelligence profiles pending activation.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Insights Preview -->
<section class="section-padding">
    <div class="container">
        <div class="row mb-5 align-items-end">
            <div class="col-lg-7">
                <span class="section-title">Latest Thinking</span>
                <h2 class="display-5 fw-bold">Insights</h2>
                <p class="lead opacity-60 mt-3">Essays, analysis, and research notes on platforms, deepfakes, trust, and
                    governance.</p>
            </div>
            <div class="col-lg-5 text-lg-end">
                <a href="insights.php" class="btn-dark px-5"><span>Read Insights</span></a>
            </div>
        </div>

        <div class="row g-4 mt-4">
            <?php foreach ($latestInsights as $insight): ?>
            <div class="col-lg-4 reveal">
                <div class="editorial-card h-100">
                    <span class="small text-uppercase tracking-widest text-neon-cyan mb-3 d-block"><?php echo htmlspecialchars($insight['category']); ?></span>
                    <h3 class="h4 mb-3">
                        <a href="insight-detail.php?slug=<?php echo $insight['slug']; ?>" class="text-decoration-none text-main hover-neon-cyan transition-base">
                            <?php echo htmlspecialchars($insight['title']); ?>
                        </a>
                    </h3>
                    <p class="small opacity-70 mb-4"><?php echo htmlspecialchars($insight['summary']); ?></p>
                    <a href="insight-detail.php?slug=<?php echo $insight['slug']; ?>" class="btn btn-link text-main text-decoration-none fw-bold p-0">Read More →</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Closing Reinforcement -->
<section
    class="section-padding bg-surface border-top border-white border-opacity-10 position-relative overflow-hidden text-center">
    <div class="container py-5 reveal">
        <h2 class="display-4 fw-bold ls-tight mb-4"
            style="background: var(--grad-vibrant); -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;">
            Systems shape belief. <br>Belief shapes institutions.</h2>
        <p class="lead max-width-700 mx-auto mb-5" style="color: var(--text-editorial); opacity: 0.9;">
            Technology does not merely change how information moves. It reshapes who is trusted, how authority is
            constructed, and how legitimacy endures. That is the level at which I work.
        </p>

        <div class="cta-wrapper mt-5 pt-4">
            <p class="handwritten-note mb-4 text-neon-pink">Click this 'big' button to <br>start a conversation =)</p>
            <a href="contact.php" class="btn-skeuo">
                <div class="wrap">
                    <p>
                        <span style="color: var(--neon-pink);">Connect</span>
                        <span style="color: var(--neon-cyan);">Let's Talk</span>
                    </p>
                </div>
            </a>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>