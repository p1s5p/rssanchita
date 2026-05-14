<?php
// Database Configuration
$host = 'localhost';
$db   = 'rs_sanchita_db';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     die("Connection failed: " . $e->getMessage());
}

/**
 * High-Performance Object Caching (Transients)
 * Reduces database load by storing results in temporary files.
 */
function get_transient($key) {
    $file = "cache/transient_" . md5($key) . ".json";
    if (file_exists($file)) {
        $data = json_decode(file_get_contents($file), true);
        if ($data['expires'] > time()) {
            return $data['content'];
        }
        unlink($file);
    }
    return false;
}

function set_transient($key, $content, $expiration = 3600) {
    $file = "cache/transient_" . md5($key) . ".json";
    $data = [
        'expires' => time() + $expiration,
        'content' => $content
    ];
    file_put_contents($file, json_encode($data));
}

// Global functions for data fetching with Caching
function getInsights($limit = 10) {
    $cache_key = "insights_limit_$limit";
    $cached = get_transient($cache_key);
    if ($cached) return $cached;

    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM insights WHERE status = 'published' ORDER BY published_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    $results = $stmt->fetchAll();
    
    set_transient($cache_key, $results, 1800); // Cache for 30 mins
    return $results;
}

function getWork($limit = 10) {
    $cache_key = "work_limit_$limit";
    $cached = get_transient($cache_key);
    if ($cached) return $cached;

    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM work ORDER BY display_order ASC LIMIT ?");
    $stmt->execute([$limit]);
    $results = $stmt->fetchAll();

    set_transient($cache_key, $results, 3600); // Cache for 1 hour
    return $results;
}
?>
