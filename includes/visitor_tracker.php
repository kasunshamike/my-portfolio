<?php
declare(strict_types=1);

// Polyfill for str_contains() — requires PHP 8.0+, this adds support for PHP 7.x
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}

function track_visitor(): void
{
    if (php_sapi_name() === 'cli') {
        return;
    }
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (str_contains($script, '/admin/')) {
        return;
    }

    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    if (str_contains($ip, ',')) {
        $ip = trim(explode(',', $ip)[0]);
    }

    $ua = $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown';
    $browser = 'Unknown';
    if (preg_match('/Firefox/i', $ua)) {
        $browser = 'Firefox';
    } elseif (preg_match('/Chrome/i', $ua)) {
        $browser = 'Chrome';
    } elseif (preg_match('/Safari/i', $ua)) {
        $browser = 'Safari';
    } elseif (preg_match('/Edge/i', $ua)) {
        $browser = 'Edge';
    }

    $device = 'Desktop';
    if (preg_match('/mobile|android|iphone|ipad/i', $ua)) {
        $device = preg_match('/ipad|tablet/i', $ua) ? 'Tablet' : 'Mobile';
    }

    $page = $_SERVER['REQUEST_URI'] ?? '/';

    try {
        $stmt = getDB()->prepare('INSERT INTO visitors (ip_address, browser, device, page_url) VALUES (?, ?, ?, ?)');
        $stmt->execute([$ip, $browser, $device, substr($page, 0, 255)]);
    } catch (Throwable $e) {
        // Silently fail if DB not ready
    }
}

track_visitor();