<?php
require_once __DIR__ . '/config/config.php';

$file = setting('resume_file');
if (!$file || !str_ends_with(strtolower($file), '.pdf')) {
    http_response_code(404);
    exit('Resume not available.');
}

$path = BASE_PATH . '/' . ltrim($file, '/');
if (!file_exists($path) || !is_readable($path)) {
    http_response_code(404);
    exit('Resume not found.');
}

header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="resume.pdf"');
header('Content-Length: ' . filesize($path));
header('Cache-Control: private, max-age=3600');
readfile($path);
exit;
