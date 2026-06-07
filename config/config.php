<?php
declare(strict_types=1);

// PHP 8.0 string function polyfills for PHP 7.x compatibility
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool {
        return $needle === '' || substr($haystack, -strlen($needle)) === $needle;
    }
}

define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', rtrim((isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\'));
define('SITE_ROOT', preg_replace('#/admin.*$#', '', str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''))) ?: '');
define('UPLOAD_DIR', BASE_PATH . '/uploads/');
define('RESUME_DIR', BASE_PATH . '/assets/resume/');
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/webp']);
define('ALLOWED_IMAGE_EXT', ['jpg', 'jpeg', 'png', 'webp']);
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);

session_start();

require_once BASE_PATH . '/config/db.php';
require_once BASE_PATH . '/includes/functions.php';
require_once BASE_PATH . '/includes/visitor_tracker.php';