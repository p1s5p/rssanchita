<?php include 'inc/header.php'; ?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">SEO & Search Architecture</h1>
            <p class="text-muted small mb-0">Manage institutional indexing and keyword intelligence.</p>
        </div>
        <button class="btn btn-premium d-flex align-items-center gap-2">
            <i class="bi bi-google"></i>
            <span>Search Console Sync</span>
        </button>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card mb-4">
                <h5 class="fw-bold mb-4">Global Search Impressions</h5>
                <canvas id="seoChart" height="250"></canvas>
            </div>
            
            <div class="admin-card">
                <h5 class="fw-bold mb-4">Meta Structure Management</h5>
                <form>
                    <div class="mb-4">
                        <label class="form-label small text-muted text-uppercase fw-bold">Default Page Title Pattern</label>
                        <input type="text" class="form-control bg-dark border-white border-opacity-10 text-white rounded-3 p-3" value="{{page_title}} — R. S. Sanchita | Research & Trust">
                    </div>
                    <div class="mb-4">
                        <label class="form-label small text-muted text-uppercase fw-bold">Global Meta Description</label>
                        <textarea class="form-control bg-dark border-white border-opacity-10 text-white rounded-3 p-3" rows="3">A cinematic editorial research platform investigating AI governance, deepfakes, and the architecture of institutional trust.</textarea>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small text-muted text-uppercase fw-bold">Indexing (Robots.txt)</label>
                            <select class="form-select bg-dark border-white border-opacity-10 text-white p-3">
                                <option selected>Allow All (Production)</option>
                                <option>Disallow All (Development)</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small text-muted text-uppercase fw-bold">Sitemap Status</label>
                            <div class="d-flex align-items-center gap-3 p-3 bg-success bg-opacity-10 rounded-3 border border-success border-opacity-20">
                                <i class="bi bi-check-circle-fill text-success"></i>
                                <span class="small text-success fw-bold">Active: /sitemap.xml</span>
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button class="btn btn-premium px-5">Propagate Meta Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card h-100">
                <h5 class="fw-bold mb-4">Top Performing Queries</h5>
                <div class="d-flex flex-column gap-3">
                    <div class="p-3 bg-dark rounded-4 border border-white border-opacity-5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small">"AI Governance Frameworks"</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary small">#1 Position</span>
                        </div>
                        <div class="small text-muted">2.4k Clicks • 8.2% CTR</div>
                    </div>
                    <div class="p-3 bg-dark rounded-4 border border-white border-opacity-5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small">"Deepfake Research 2026"</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary small">#3 Position</span>
                        </div>
                        <div class="small text-muted">1.1k Clicks • 4.5% CTR</div>
                    </div>
                    <div class="p-3 bg-dark rounded-4 border border-white border-opacity-5">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small">"R. S. Sanchita Trust"</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary small">#1 Position</span>
                        </div>
                        <div class="small text-muted">980 Clicks • 12.1% CTR</div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-top border-white border-opacity-5">
                    <h6 class="small fw-bold text-muted text-uppercase mb-3">Google Console Insights</h6>
                    <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="small opacity-70">Crawl Success Rate</span>
                            <span class="small fw-bold text-success">99.8%</span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="small opacity-70">Mobile Usability</span>
                            <span class="small fw-bold text-success">Optimized</span>
                        </li>
                        <li class="d-flex justify-content-between align-items-center">
                            <span class="small opacity-70">Indexed Pages</span>
                            <span class="small fw-bold text-main">154</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const seoCtx = document.getElementById('seoChart').getContext('2d');
new Chart(seoCtx, {
    type: 'bar',
    data: {
        labels: ['W1', 'W2', 'W3', 'W4', 'W5', 'W6'],
        datasets: [{
            label: 'Search Impressions',
            data: [12000, 15000, 18000, 16000, 22000, 25000],
            backgroundColor: '#00f5ff',
            borderRadius: 8,
            barThickness: 20
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { display: false }, ticks: { color: 'rgba(255,255,255,0.3)' } },
            y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: 'rgba(255,255,255,0.3)' } }
        }
    }
});
</script>
