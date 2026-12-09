<?php
declare(strict_types=1);

/**
 * Router for PHP's built-in server (used locally and on Wasmer Edge).
 * Real files are served normally; everything else redirects to the 404 page.
 */

function not_found_redirect(): void
{
    // Derive the app's base path from the filesystem, not from the requested URL.
    $app = realpath(__DIR__);
    $doc = realpath($_SERVER['DOCUMENT_ROOT'] ?? $app);
    $base = '';
    if ($app && $doc && strpos($app, $doc) === 0) {
        $base = str_replace('\\', '/', substr($app, strlen($doc)));
    }
    header('Location: ' . rtrim($base, '/') . '/404.php', true, 302);
    exit;
}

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
    not_found_redirect();
}

$file = realpath(__DIR__ . $path);
if ($file && is_file($file) && strpos($file, $root) === 0) {
    return false;
}

not_found_redirect();
