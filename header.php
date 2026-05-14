<?php
require_once 'config/db.php';
require_once 'config/security.php';
require_once 'config/cache_engine.php';
require_once 'config/seo_engine.php';

$cache = new CacheEngine();
$cache->start();

// SEO Meta Data Initialization
$seo_data = isset($page_seo) ? $page_seo : [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php echo get_seo_meta($seo_data); ?>
    <?php echo get_schema_jsonld($seo_data); ?>

    <!-- Critical Preloads -->
    <link rel="preload" href="assets/css/main.css" as="style">
    <link rel="preload" href="assets/images/hero-bg.png" as="image">
    <link rel="preload"
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;400;700;800&family=Inter:wght@300;400;600&family=Instrument+Sans:ital,wght@0,400;0,600;1,400&family=Covered+By+Your+Grace&display=swap"
        as="style">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;400;700;800&family=Inter:wght@300;400;600&family=Instrument+Sans:ital,wght@0,400;0,600;1,400&family=Covered+By+Your+Grace&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/main.css">

    <!-- Lottie (Deferred) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lottie-web/5.9.6/lottie.min.js" defer nonce="<?php echo $nonce; ?>"></script>
</head>

<body class="text-soft-white">

    <!-- Website Preloader -->
    <div id="preloader">
        <div class="loader-container">
            <div class="loader">
                <svg viewBox="0 0 80 80">
                    <circle r="32" cy="40" cx="40" id="test"></circle>
                </svg>
            </div>
            <div class="loader triangle">
                <svg viewBox="0 0 86 80">
                    <polygon points="43 8 79 72 7 72"></polygon>
                </svg>
            </div>
            <div class="loader">
                <svg viewBox="0 0 80 80">
                    <rect height="64" width="64" y="8" x="8"></rect>
                </svg>
            </div>
        </div>
    </div>

    <script nonce="<?php echo $nonce; ?>">
        window.addEventListener('load', function() {
            const preloader = document.getElementById('preloader');
            setTimeout(() => {
                preloader.classList.add('fade-out');
            }, 500); // Slight delay for smooth visual transition
        });
    </script>


    <header id="global-header" class="fixed-top px-lg-4 pt-lg-4 transition-all">
        <nav class="navbar navbar-expand-lg nav-capsule px-4">
            <div class="container-fluid">
                <!-- Wordmark & Subtitle -->
                <a class="navbar-brand d-flex flex-column" href="index.php">
                    <span class="wordmark fw-bold ls-tight">R. S. Sanchita</span>
                    <span class="subtitle x-small text-uppercase tracking-widest">Platforms, Deepfakes, Trust</span>
                </a>

                <!-- Mobile Toggler -->
                <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#mainNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Nav Links -->
                <div class="collapse navbar-collapse justify-content-center" id="mainNavbar">
                    <ul class="navbar-nav gap-lg-3" style="color:#fff">
                        <li class="nav-item"><a class="nav-link" href="about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="work.php">Work</a></li>
                        <li class="nav-item"><a class="nav-link" href="insights.php">Insights</a></li>
                        <li class="nav-item d-lg-none"><a class="nav-link" href="contact.php">Contact</a></li>
                    </ul>
                </div>

                <!-- Header Actions -->
                <div class="d-flex align-items-center gap-3">
                    <!-- CTA Button -->
                    <div class="d-none d-lg-block">
                        <a href="contact.php" class="btn-dark"><span>Contact</span></a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    <main>