<?php 
require_once __DIR__ . '/auth.php';
check_auth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sanchita — OS | Intelligence Dashboard</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom Admin Styles -->
    <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>

<div id="admin-wrapper">
    <?php include 'sidebar.php'; ?>
    
    <main id="main-content">
        <header id="top-header">
            <div class="container-fluid">
                <div class="row align-items-center">
                    <div class="col">
                        <input type="text" class="search-box" placeholder="Search architecture, insights, or logs...">
                    </div>
                    <div class="col-auto d-flex align-items-center gap-4">
                        <div class="d-flex align-items-center gap-2 px-3 py-1 rounded-pill" style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2);">
                            <span class="d-block rounded-circle" style="width: 8px; height: 8px; background: #10b981; box-shadow: 0 0 10px #10b981;"></span>
                            <span class="small fw-bold text-success">Live Engine</span>
                        </div>
                        
                        <div class="dropdown">
                            <a href="#" class="text-decoration-none text-main d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                                <div class="rounded-circle bg-dark border border-white border-opacity-10 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                                    <i class="bi bi-person-fill opacity-50"></i>
                                </div>
                                <span class="fw-bold small d-none d-md-block">Admin</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark border-white border-opacity-10 shadow-lg" style="background: var(--sidebar-bg); backdrop-filter: var(--glass-blur);">
                                <li><a class="dropdown-item" href="#">Profile Settings</a></li>
                                <li><a class="dropdown-item" href="#">Activity Log</a></li>
                                <li><hr class="dropdown-divider opacity-10"></li>
                                <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </header>
