<?php
/**
 * Base URL Configuration
 * This file sets the base URL for the application
 * Modify BASE_URL to match your server configuration
 */

// Get the protocol (http or https)
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';

// Get the host (without port)
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Remove port if present (e.g., localhost:8080 -> localhost)
$host = preg_replace('/:\d+$/', '', $host);

// Determine the project base path
// This file is in config/, so we can determine the project root
$config_dir = __DIR__; // Directory of this config file (e.g., /path/to/volunteer_management_system/config)
$project_root = dirname($config_dir); // Project root directory

// Get document root
$document_root = $_SERVER['DOCUMENT_ROOT'] ?? '';

// Calculate base path relative to document root
$base_path = '';
if (!empty($document_root)) {
    // Get relative path from document root to project root
    $document_root = rtrim(str_replace('\\', '/', $document_root), '/');
    $project_root = rtrim(str_replace('\\', '/', $project_root), '/');
    
    if (strpos($project_root, $document_root) === 0) {
        // Project is inside document root
        $relative_path = substr($project_root, strlen($document_root));
        $base_path = $relative_path ? $relative_path : '';
    } else {
        // Fallback: use SCRIPT_NAME to determine base path
        $script_name = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $script_dir = dirname($script_name);
        $parts = array_filter(explode('/', trim($script_dir, '/')));
        if (!empty($parts)) {
            $base_path = '/' . $parts[0];
        }
    }
} else {
    // Fallback: use SCRIPT_NAME
    $script_name = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
    $script_dir = dirname($script_name);
    $base_path = ($script_dir === '/' || $script_dir === '\\') ? '' : $script_dir;
}

// Construct base URL without port
define('BASE_URL', $protocol . '://' . $host . $base_path);

/**
 * Get the base URL
 */
function get_base_url() {
    return BASE_URL;
}

/**
 * Generate a full URL from a relative path
 * @param string $path Relative path (e.g., 'index.php', 'admin/dashboard.php')
 * @return string Full URL
 */
function url($path = '') {
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    
    if (empty($path)) {
        return $base;
    }
    
    return $base . '/' . $path;
}

/**
 * Redirect to a URL (ensures no port 8080)
 * @param string $path Relative path to redirect to
 */
function redirect($path) {
    header('Location: ' . url($path));
    exit();
}
?>

