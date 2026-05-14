<?php include 'inc/header.php'; ?>

<div class="fade-in">
    <div class="row g-4 mb-5">
        <div class="col-lg-3 col-md-6">
            <div class="admin-card">
                <span class="text-muted small fw-bold text-uppercase tracking-widest">Total Insights</span>
                <div class="stat-value">42</div>
                <div class="stat-change change-up"><i class="bi bi-arrow-up-short"></i> +12% this month</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="admin-card">
                <span class="text-muted small fw-bold text-uppercase tracking-widest">Global Reach</span>
                <div class="stat-value">12.8k</div>
                <div class="stat-change change-up"><i class="bi bi-arrow-up-short"></i> +8% expansion</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="admin-card">
                <span class="text-muted small fw-bold text-uppercase tracking-widest">Avg. Trust Score</span>
                <div class="stat-value">94.2%</div>
                <div class="stat-change change-up"><i class="bi bi-shield-check"></i> Optimization Stable</div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="admin-card">
                <span class="text-muted small fw-bold text-uppercase tracking-widest">Inquiries</span>
                <div class="stat-value">08</div>
                <div class="stat-change text-muted"><i class="bi bi-clock-history"></i> 3 pending action</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-lg-8">
            <div class="admin-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Engagement Architecture</h5>
                    <div class="dropdown">
                        <button class="btn btn-dark btn-sm rounded-pill px-3 border-white border-opacity-10" type="button" data-bs-toggle="dropdown">
                            Last 30 Days
                        </button>
                    </div>
                </div>
                <canvas id="engagementChart" height="300"></canvas>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="admin-card h-100">
                <h5 class="fw-bold mb-4">Core Web Vitals</h5>
                <div class="d-flex flex-column gap-4">
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small opacity-70">LCP (Largest Contentful Paint)</span>
                            <span class="small text-success">1.2s</span>
                        </div>
                        <div class="progress bg-dark" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 95%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small opacity-70">FID (First Input Delay)</span>
                            <span class="small text-success">12ms</span>
                        </div>
                        <div class="progress bg-dark" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 98%;"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small opacity-70">CLS (Cumulative Layout Shift)</span>
                            <span class="small text-success">0.01</span>
                        </div>
                        <div class="progress bg-dark" style="height: 4px;">
                            <div class="progress-bar bg-success" style="width: 99%;"></div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-4 border-top border-white border-opacity-5">
                        <h6 class="small fw-bold opacity-50 mb-3 text-uppercase">Recent System Events</h6>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            <li class="d-flex gap-3 align-items-center">
                                <div class="p-2 rounded bg-primary bg-opacity-10 text-primary small"><i class="bi bi-cloud-check"></i></div>
                                <div class="small">Sitemap rebuilt successfully</div>
                            </li>
                            <li class="d-flex gap-3 align-items-center">
                                <div class="p-2 rounded bg-violet bg-opacity-10 text-violet small" style="color: var(--accent-violet) !important;"><i class="bi bi-lightning-charge"></i></div>
                                <div class="small">Lottie cache optimized</div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="admin-card">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Recent Publishing Activity</h5>
                    <a href="insights.php" class="btn btn-sm btn-outline-light rounded-pill px-3 border-opacity-10">Manage Insights</a>
                </div>
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Insight Title</th>
                                <th>Category</th>
                                <th>Published</th>
                                <th>Traffic</th>
                                <th>Trust Level</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">The Architecture of Persuasion in AI</td>
                                <td class="small opacity-70">Governance</td>
                                <td class="small">May 12, 2026</td>
                                <td>2,402 <i class="bi bi-graph-up text-success ms-1"></i></td>
                                <td><span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2 py-1">Verified</span></td>
                                <td>
                                    <button class="btn btn-sm btn-dark rounded-circle me-2"><i class="bi bi-pencil-square"></i></button>
                                    <button class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-eye"></i></button>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">Deepfake Forensics in Policy Making</td>
                                <td class="small opacity-70">Forensics</td>
                                <td class="small">May 10, 2026</td>
                                <td>1,890 <i class="bi bi-graph-up text-success ms-1"></i></td>
                                <td><span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20 px-2 py-1">Review</span></td>
                                <td>
                                    <button class="btn btn-sm btn-dark rounded-circle me-2"><i class="bi bi-pencil-square"></i></button>
                                    <button class="btn btn-sm btn-dark rounded-circle"><i class="bi bi-eye"></i></button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('engagementChart').getContext('2d');
const gradient = ctx.createLinearGradient(0, 0, 0, 400);
gradient.addColorStop(0, 'rgba(0, 245, 255, 0.2)');
gradient.addColorStop(1, 'rgba(0, 245, 255, 0)');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['May 01', 'May 03', 'May 05', 'May 07', 'May 09', 'May 11', 'May 13'],
        datasets: [{
            label: 'Institutional Engagement',
            data: [400, 600, 550, 900, 850, 1200, 1100],
            borderColor: '#00f5ff',
            backgroundColor: gradient,
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointBackgroundColor: '#00f5ff',
            pointRadius: 4,
            pointHoverRadius: 6
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false }
        },
        scales: {
            x: {
                grid: { display: false },
                ticks: { color: 'rgba(255,255,255,0.3)' }
            },
            y: {
                grid: { color: 'rgba(255,255,255,0.05)' },
                ticks: { color: 'rgba(255,255,255,0.3)' }
            }
        }
    }
});
</script>
