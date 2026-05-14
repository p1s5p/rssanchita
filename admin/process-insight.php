<?php
require_once 'inc/auth.php';
check_auth();
require_once '../config/db.php';
require_once 'inc/utils.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        die('CSRF validation failed.');
    }
    $id = $_POST['id'] ?: null;
    $title = $_POST['title'];
    $subtitle = $_POST['subtitle'];
    $category = $_POST['category'];
    $summary = $_POST['summary'];
    $content = $_POST['content'];
    $topics = $_POST['topics'];
    $reading_time = (int)$_POST['reading_time'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = $_POST['status'];
    $seo_title = $_POST['seo_title'];
    $seo_description = $_POST['seo_description'];
    
    // Generate slug if empty
    $slug = $_POST['slug'] ?: generate_slug($title);

    // Handle Image
    $featured_image = handle_upload('featured_image', 'insights');

    if ($id) {
        // Update
        $sql = "UPDATE insights SET title=?, subtitle=?, slug=?, category=?, summary=?, content=?, topics=?, reading_time=?, is_featured=?, status=?, seo_title=?, seo_description=?";
        $params = [$title, $subtitle, $slug, $category, $summary, $content, $topics, $reading_time, $is_featured, $status, $seo_title, $seo_description];
        
        if ($featured_image) {
            $sql .= ", featured_image=?";
            $params[] = $featured_image;
        }
        
        $sql .= " WHERE id=?";
        $params[] = $id;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        // Insert
        $stmt = $pdo->prepare("INSERT INTO insights (title, subtitle, slug, category, summary, content, topics, reading_time, is_featured, status, seo_title, seo_description, featured_image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title, $subtitle, $slug, $category, $summary, $content, $topics, $reading_time, $is_featured, $status, $seo_title, $seo_description, $featured_image]);
    }

    header('Location: insights.php?status=saved');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM insights WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: insights.php?status=deleted');
    exit;
}
