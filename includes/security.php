<?php
declare(strict_types=1);

/**
 * ShopEase — baseline security hardening.
 * Included by config.php before the session starts and before any output.
 */

// Strict session handling: reject session IDs that were not issued by us.
if (PHP_SAPI !== 'cli') {
    ini_set('session.use_strict_mode', '1');
}

$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https');

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $https,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

if (PHP_SAPI !== 'cli' && !headers_sent()) {
    // Only the resources the app actually uses are allowed.
    header("Content-Security-Policy: default-src 'self'; "
         . "script-src 'self' https://cdnjs.cloudflare.com; "
         . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; "
         . "font-src https://fonts.gstatic.com data:; "
         . "img-src 'self' https://images.unsplash.com data:; "
         . "connect-src 'self'; object-src 'none'; base-uri 'self'; frame-ancestors 'none'");
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
}

/**
 * Very small per-session rate limiter for sensitive POST endpoints.
 * Returns false (and does not count the attempt) once the limit is reached.
 */
function throttle_check(string $bucket, int $limit, int $windowSeconds): bool
{
    $_SESSION['_throttle'] = $_SESSION['_throttle'] ?? [];
    $now = time();
    $hits = array_values(array_filter(
        $_SESSION['_throttle'][$bucket] ?? [],
        fn($timestamp) => ($now - (int) $timestamp) < $windowSeconds
    ));

    if (count($hits) >= $limit) {
        $_SESSION['_throttle'][$bucket] = $hits;
        return false;
    }

    $hits[] = $now;
    $_SESSION['_throttle'][$bucket] = $hits;
    return true;
}

/** Forget previous attempts after a successful operation. */
function throttle_reset(string $bucket): void
{
    unset($_SESSION['_throttle'][$bucket]);
}
