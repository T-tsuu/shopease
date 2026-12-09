<?php
declare(strict_types=1);

/**
 * Router for PHP's built-in server (used locally and on Wasmer Edge).
 * Existing files are served normally; everything else gets the custom 404 page.
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rawurldecode(str_replace('\\', '/', $path));
$root = realpath(__DIR__);

// Let the built-in server resolve the root directory to index.php.
if ($path === '/' || $path === '') {
    return false;
}

// Block traversal, hidden files/directories (.env, .git, …) and raw config/data files.
$segments = array_filter(explode('/', $path), 'strlen');
$blocked = strpos($path, '..') !== false;
foreach ($segments as $segment) {
    if ($segment[0] === '.') {
        $blocked = true;
    }
}
if (preg_match('/\.(env|sql|toml|ya?ml|json|log|ini|conf|sh|bat|ps1)$/i', $path)) {
    $blocked = true;
}
if ($blocked) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    return true;
}

$file = realpath(__DIR__ . $path);
if ($file && is_file($file) && strpos($file, $root) === 0) {
    return false;
}

http_response_code(404);
require __DIR__ . '/404.php';
return true;
