<?php
/**
 * Global Security Configuration
 * Implements enterprise-grade security headers and browser protection.
 */

// 1. Secure Session Cookie Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
    ini_set('session.cookie_secure', 1);
}
ini_set('session.cookie_samesite', 'Lax');

// 2. Generate Nonce for CSP
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['csp_nonce'])) {
    $_SESSION['csp_nonce'] = bin2hex(random_bytes(16));
}
$nonce = $_SESSION['csp_nonce'];

// 2. Define Security Headers
$csp_rules = [
    "default-src 'self'",
    "script-src 'self' 'nonce-$nonce' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net",
    "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net", // unsafe-inline for dynamic theme colors
    "img-src 'self' data: https: blob:",
    "font-src 'self' https://fonts.gstatic.com data:",
    "connect-src 'self' https://cdnjs.cloudflare.com", // for Lottie JSON loads
    "frame-ancestors 'self'",
    "object-src 'none'",
    "base-uri 'self'",
    "form-action 'self'",
    "upgrade-insecure-requests"
];

// 3. Set Headers
header("Content-Security-Policy: " . implode("; ", $csp_rules));
header("X-Frame-Options: SAMEORIGIN");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()");
header("Strict-Transport-Security: max-age=31536000; includeSubDomains; preload");


/**
 * CSRF Protection Utility
 */
function get_csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    if (!isset($_SESSION['csrf_token']) || empty($token)) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

function csrf_input() {
    echo '<input type="hidden" name="csrf_token" value="' . get_csrf_token() . '">';
}
?>
