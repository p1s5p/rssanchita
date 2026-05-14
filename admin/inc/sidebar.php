<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside id="sidebar">
    <div class="sidebar-header">
        <h5 class="mb-0 fw-bold tracking-widest text-uppercase" style="font-size: 0.9rem; color: var(--accent-cyan);">Sanchita — OS</h5>
        <p class="small text-muted mb-0 opacity-50">v1.0.4 Research Engine</p>
    </div>

    <div class="nav-section">
        <div class="nav-label">Core Architecture</div>
        <a href="index.php" class="nav-link <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>
        <a href="insights.php" class="nav-link <?php echo $current_page == 'insights.php' ? 'active' : ''; ?>">
            <i class="bi bi-journal-text"></i>
            <span>Insights CMS</span>
        </a>
        <a href="work.php" class="nav-link <?php echo $current_page == 'work.php' ? 'active' : ''; ?>">
            <i class="bi bi-briefcase-fill"></i>
            <span>Case Studies</span>
        </a>
        <a href="submissions.php" class="nav-link <?php echo $current_page == 'submissions.php' ? 'active' : ''; ?>">
            <i class="bi bi-envelope-fill"></i>
            <span>Submissions</span>
        </a>

        <div class="nav-label mt-4">Infrastructure</div>
        <a href="settings.php" class="nav-link <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
            <i class="bi bi-gear-fill"></i>
            <span>System Settings</span>
        </a>
        
        <div class="mt-5 pt-5">
            <a href="logout.php" class="nav-link text-danger opacity-70">
                <i class="bi bi-box-arrow-right"></i>
                <span>Secure Logout</span>
            </a>
        </div>
    </div>
</aside>
