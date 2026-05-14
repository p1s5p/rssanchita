<?php include 'inc/header.php'; ?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">Media Library</h1>
            <p class="text-muted small mb-0">High-performance asset management and optimization.</p>
        </div>
        <button class="btn btn-premium d-flex align-items-center gap-2">
            <i class="bi bi-cloud-arrow-up-fill"></i>
            <span>Upload Assets</span>
        </button>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="admin-card">
                <div class="row g-4">
                    <!-- Media Card -->
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="position-relative group rounded-4 overflow-hidden border border-white border-opacity-5 transition-base" style="background: rgba(0,0,0,0.2);">
                            <div class="ratio ratio-1x1">
                                <img src="../assets/images/rss-profile-photo.png" class="object-fit-cover opacity-80" alt="Media Asset">
                            </div>
                            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-t from-black to-transparent">
                                <p class="small text-white mb-0 text-truncate">rss-profile-photo.png</p>
                                <span class="small opacity-50" style="font-size: 0.7rem;">673 KB • 2048x2048</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="position-relative group rounded-4 overflow-hidden border border-white border-opacity-5 transition-base" style="background: rgba(0,0,0,0.2);">
                            <div class="ratio ratio-1x1 d-flex align-items-center justify-content-center bg-dark">
                                <i class="bi bi-file-earmark-play fs-1 opacity-20"></i>
                            </div>
                            <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-to-t from-black to-transparent">
                                <p class="small text-white mb-0 text-truncate">rss-home-hero-sunflare.json</p>
                                <span class="small opacity-50" style="font-size: 0.7rem;">26.6 MB • Lottie</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.group:hover {
    transform: scale(1.02);
    border-color: var(--accent-cyan) !important;
}
</style>

<?php include 'inc/footer.php'; ?>
