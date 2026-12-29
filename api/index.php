<?php
// Vercel entry point: static assets pass through, everything else renders public/index.php.
declare(strict_types=1);

$publicDir = dirname(__DIR__) . '/public';
$uriPath   = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');

// Fallback for local `php -S localhost:8000 api/index.php` runs (Vercel serves /assets/* directly).
if (str_starts_with($uriPath, '/assets/')) {
    $assetsDir = realpath($publicDir . '/assets');
    $file      = realpath($publicDir . $uriPath);
    if ($assetsDir && $file && str_starts_with($file, $assetsDir . DIRECTORY_SEPARATOR) && is_file($file)) {
        $types = [
            'css'   => 'text/css; charset=utf-8',
            'js'    => 'application/javascript; charset=utf-8',
            'png'   => 'image/png',
            'jpg'   => 'image/jpeg',
            'jpeg'  => 'image/jpeg',
            'webp'  => 'image/webp',
            'svg'   => 'image/svg+xml',
            'woff2' => 'font/woff2',
            'woff'  => 'font/woff',
        ];
        $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
        header('Content-Type: ' . ($types[$ext] ?? (mime_content_type($file) ?: 'application/octet-stream')));
        header('Content-Length: ' . (string) filesize($file));
        readfile($file);
        exit;
    }
    http_response_code(404);
    exit('Not found');
}

// Single-page site: only "/" is a page, so other file-like paths are 404.
if ($uriPath !== '/' && preg_match('/\.[A-Za-z0-9]+$/', $uriPath)) {
    http_response_code(404);
    exit('Not found');
}

chdir($publicDir);
require $publicDir . '/index.php';
