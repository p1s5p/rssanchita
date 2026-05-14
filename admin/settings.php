<?php include 'inc/header.php'; 
require_once '../config/db.php';

// Fetch all settings
$stmt = $pdo->query("SELECT * FROM settings");
$raw_settings = $stmt->fetchAll(PDO::FETCH_ASSOC);
$settings = [];
foreach($raw_settings as $s) {
    $settings[$s['setting_key']] = $s['setting_value'];
}
?>

<div class="fade-in">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="display-6 fw-bold mb-1">System Settings</h1>
            <p class="text-muted small mb-0">Global configuration for brand identity and infrastructure.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin-card mb-4">
                <h5 class="fw-bold mb-4">Brand Identity</h5>
                <form action="process-settings.php" method="POST" enctype="multipart/form-data">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Platform Logo</label>
                            <div class="d-flex align-items-center gap-4 p-4 border border-white border-opacity-5 rounded-4 bg-dark">
                                <div class="logo-preview bg-white p-2 rounded" style="width: 100px; height: 60px; display: flex; align-items: center; justify-content: center;">
                                    <?php if(isset($settings['site_logo'])): ?>
                                        <img src="../<?php echo $settings['site_logo']; ?>" alt="Logo" class="img-fluid" style="max-height: 100%;">
                                    <?php else: ?>
                                        <span class="text-dark fw-bold">LOGO</span>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <input type="file" name="logo" class="form-control form-control-sm bg-transparent border-white border-opacity-10 text-main mb-2">
                                    <p class="x-small text-muted mb-0">SVG or transparent PNG recommended. Max 2MB.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Site Name</label>
                            <input type="text" name="site_name" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($settings['site_name'] ?? 'R. S. Sanchita'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Tagline</label>
                            <input type="text" name="site_tagline" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($settings['site_tagline'] ?? 'Platforms, Deepfakes, Trust'); ?>">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-premium px-5">Save Brand Settings</button>
                    </div>
                </form>
            </div>

            <div class="admin-card">
                <h5 class="fw-bold mb-4">Contact Configuration</h5>
                <form action="process-settings.php" method="POST">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="small text-muted text-uppercase fw-bold mb-2">Admin Notification Email</label>
                            <input type="email" name="admin_email" class="form-control bg-dark border-white border-opacity-10 text-main" value="<?php echo htmlspecialchars($settings['admin_email'] ?? 'hello@rasanchita.com'); ?>">
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-premium px-5">Update Config</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin-card mb-4 bg-primary bg-opacity-5 border-primary border-opacity-10">
                <h6 class="fw-bold text-primary mb-3">System Intelligence</h6>
                <p class="small opacity-70 mb-4">Current build is optimized for research distribution. Ensure SSL is active before updating security protocols.</p>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex justify-content-between small">
                        <span class="opacity-50">PHP Version</span>
                        <span>8.2.12</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="opacity-50">Database Engine</span>
                        <span>MySQL 8.0</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="opacity-50">Last Update</span>
                        <span>May 14, 2026</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'inc/footer.php'; ?>
