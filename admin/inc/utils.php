<?php
/**
 * Media Processing Utility
 * Handles secure file uploads and basic image optimization.
 */

function handle_upload($file_field, $subdir = 'uploads') {
    if (!isset($_FILES[$file_field]) || $_FILES[$file_field]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // 1. Size Limit (5MB)
    if ($_FILES[$file_field]['size'] > 5 * 1024 * 1024) {
        return null;
    }

    $upload_dir = '../assets/images/' . $subdir . '/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    // 2. Extension & MIME Validation
    $file_info = pathinfo($_FILES[$file_field]['name']);
    $extension = strtolower($file_info['extension']);
    $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp', 'svg', 'gif', 'json', 'mp4'];
    
    if (!in_array($extension, $allowed_extensions)) {
        return null;
    }

    // Deep MIME Check
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($_FILES[$file_field]['tmp_name']);
    $allowed_mimes = [
        'image/jpeg', 'image/png', 'image/webp', 'image/svg+xml', 'image/gif', 
        'application/json', 'text/plain', 'video/mp4'
    ];
    
    if (!in_array($mime, $allowed_mimes)) {
        return null;
    }

    $filename  = bin2hex(random_bytes(8)) . '.' . $extension;
    $target_path = $upload_dir . $filename;

    if (move_uploaded_file($_FILES[$file_field]['tmp_name'], $target_path)) {
        return 'assets/images/' . $subdir . '/' . $filename;
    }

    return null;
}

function generate_slug($string) {
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}
?>
