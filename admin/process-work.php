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
    $client_name = $_POST['client_name'];
    $problem = $_POST['problem'];
    $strategy = $_POST['strategy'];
    $outcome = $_POST['outcome'];
    $full_content = $_POST['full_content'];
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $status = $_POST['status'];
    $seo_title = $_POST['seo_title'];
    $seo_description = $_POST['seo_description'];
    
    $slug = $_POST['slug'] ?: generate_slug($title);
    $featured_image = handle_upload('featured_image', 'work');

    if ($id) {
        $sql = "UPDATE work SET title=?, subtitle=?, slug=?, category=?, client_name=?, problem=?, strategy=?, outcome=?, full_content=?, is_featured=?, status=?, seo_title=?, seo_description=?";
        $params = [$title, $subtitle, $slug, $category, $client_name, $problem, $strategy, $outcome, $full_content, $is_featured, $status, $seo_title, $seo_description];
        
        if ($featured_image) {
            $sql .= ", featured_image=?";
            $params[] = $featured_image;
        }
        
        $sql .= " WHERE id=?";
        $params[] = $id;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        $stmt = $pdo->prepare("INSERT INTO work (title, subtitle, slug, category, client_name, problem, strategy, outcome, full_content, is_featured, status, seo_title, seo_description, featured_image) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$title, $subtitle, $slug, $category, $client_name, $problem, $strategy, $outcome, $full_content, $is_featured, $status, $seo_title, $seo_description, $featured_image]);
    }

    header('Location: work.php?status=saved');
    exit;
}

if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = $_GET['id'];
    $stmt = $pdo->prepare("DELETE FROM work WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: work.php?status=deleted');
    exit;
}
