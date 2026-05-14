<?php
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Handle Logo Upload
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../assets/images/';
        $fileName = 'logo_' . time() . '_' . basename($_FILES['logo']['name']);
        $targetPath = $uploadDir . $fileName;
        $dbPath = 'assets/images/' . $fileName;

        if (move_uploaded_file($_FILES['logo']['tmp_name'], $targetPath)) {
            // Update DB
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES ('site_logo', ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$dbPath, $dbPath]);
        }
    }

    // Handle other settings
    $text_settings = ['site_name', 'site_tagline', 'admin_email'];
    foreach ($text_settings as $key) {
        if (isset($_POST[$key])) {
            $val = filter_var($_POST[$key], FILTER_SANITIZE_SPECIAL_CHARS);
            $stmt = $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = ?");
            $stmt->execute([$key, $val, $val]);
        }
    }

    header('Location: settings.php?status=success');
    exit;
}
