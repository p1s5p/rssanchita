<?php include 'inc/header.php'; ?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">Motion Manager</h1>
            <p class="text-muted small mb-0">Control viewport-triggered Lottie architecture.</p>
        </div>
        <div class="d-flex gap-3">
            <button class="btn btn-dark rounded-pill px-4 border-white border-opacity-10">Clear Motion Cache</button>
            <button class="btn btn-premium d-flex align-items-center gap-2">
                <i class="bi bi-plus-lg"></i>
                <span>Register Animation</span>
            </button>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-12">
            <div class="admin-card">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Animation ID</th>
                                <th>Asset Path</th>
                                <th>Assigned Page</th>
                                <th>Viewport Logic</th>
                                <th>Performance</th>
                                <th>State</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold text-accent-cyan">A-01: Hero Sunflare</td>
                                <td class="small opacity-50">/rss-web-json/rss-home-hero-sunflare.json</td>
                                <td class="small">Home (Hero)</td>
                                <td><span class="badge bg-dark border border-white border-opacity-10 px-2 py-1">Intersection [0.1]</span></td>
                                <td><span class="text-success small fw-bold">Optimized</span></td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-dark rounded-circle me-2"><i class="bi bi-sliders"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-accent-cyan">A-03: Office Studio</td>
                                <td class="small opacity-50">/rss-web-json/rss-about-office-studio.json</td>
                                <td class="small">About (Sidecar)</td>
                                <td><span class="badge bg-dark border border-white border-opacity-10 px-2 py-1">Lazy [Load on View]</span></td>
                                <td><span class="text-warning small fw-bold">Large File</span></td>
                                <td>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" checked>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-dark rounded-circle me-2"><i class="bi bi-sliders"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Optimization Dashboard -->
    <div class="row mt-5">
        <div class="col-md-4">
            <div class="admin-card border-violet" style="border-color: rgba(157, 0, 255, 0.2) !important;">
                <h6 class="text-uppercase small fw-bold mb-3" style="color: var(--accent-violet);">Total Motion Payload</h6>
                <div class="h3 fw-bold mb-1">72.4 MB</div>
                <p class="small text-muted mb-0">Across 7 active instances</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="admin-card border-success" style="border-color: rgba(16, 185, 129, 0.2) !important;">
                <h6 class="text-uppercase small fw-bold mb-3 text-success">Render Efficiency</h6>
                <div class="h3 fw-bold mb-1">96%</div>
                <p class="small text-muted mb-0">GPU acceleration active</p>
            </div>
        </div>
    </div>
</div>

<style>
.text-accent-cyan { color: var(--accent-cyan); }
</style>

<?php include 'inc/footer.php'; ?>
