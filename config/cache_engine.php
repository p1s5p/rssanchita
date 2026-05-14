<?php
/**
 * Ultra-fast File-based Page Cache Engine
 * Optimizes server response time and reduces PHP execution.
 */

class CacheEngine {
    private $cache_dir = 'cache/';
    private $cache_time = 3600; // 1 hour
    private $exclude_pages = ['contact.php', 'process-contact.php'];
    private $is_enabled = true;

    public function start() {
        if (!$this->is_enabled || $this->should_exclude()) return;

        $cache_file = $this->get_cache_filename();

        if (file_exists($cache_file) && (time() - filemtime($cache_file) < $this->cache_time)) {
            echo "<!-- Served from Cache: " . date('Y-m-d H:i:s', filemtime($cache_file)) . " -->\n";
            readfile($cache_file);
            exit;
        }

        ob_start([$this, 'save_cache']);
    }

    public function save_cache($buffer) {
        if (empty($buffer)) return $buffer;

        $cache_file = $this->get_cache_filename();
        
        // Minify HTML before saving
        $search = [
            '/\>[^\S ]+/s',     // strip whitespaces after tags, except space
            '/[^\S ]+\</s',     // strip whitespaces before tags, except space
            '/(\s)+/s',         // shorten multiple whitespace sequences
            '/<!--(.|\s)*?-->/' // Remove HTML comments
        ];
        $replace = ['>', '<', '\\1', ''];
        $minified_buffer = preg_replace($search, $replace, $buffer);

        file_put_contents($cache_file, $minified_buffer);
        return $buffer;
    }

    private function get_cache_filename() {
        $uri = $_SERVER['REQUEST_URI'];
        $key = md5($uri);
        return $this->cache_dir . $key . '.html';
    }

    private function should_exclude() {
        $current_page = basename($_SERVER['PHP_SELF']);
        
        // Exclude specific pages
        if (in_array($current_page, $this->exclude_pages)) return true;
        
        // Exclude query strings (optional, but safer for dynamic searches)
        if (!empty($_GET)) return true;

        return false;
    }

    public static function clear() {
        $files = glob('cache/*.html');
        foreach($files as $file) {
            if(is_file($file)) unlink($file);
        }
    }
}
