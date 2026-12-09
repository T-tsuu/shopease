<?php
declare(strict_types=1);

/**
 * ShopEase — core configuration.
 * Everything the app needs before anything else: session, paths, CSRF token.
 */

require_once __DIR__ . '/security.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Africa/Casablanca');

// Works whether the app is served from the domain root or a sub-folder (e.g. /shopease/).
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
if ($scriptDir === '/' || $scriptDir === '.' || $scriptDir === '') {
    $scriptDir = '';
}
define('BASE_URL', rtrim($scriptDir, '/'));

define('SITE_NAME', 'ShopEase');
define('SITE_TAGLINE', 'Le shopping, en apesanteur.');
define('FREE_SHIPPING_THRESHOLD', 6737.0); // ~499 MAD × 13.5, in DZD
define('STANDARD_SHIPPING_FEE', 392.0);    // ~29 MAD × 13.5, in DZD
define('PRODUCTS_PER_PAGE', 9);

if (empty($_SESSION['_csrf_token'])) {
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
}
define('CSRF_TOKEN', $_SESSION['_csrf_token']);

/** Absolute (root-relative) URL builder. */
function url(string $path = ''): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return BASE_URL . '/' . ltrim($path, '/');
}

/** Asset URL builder. */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}
