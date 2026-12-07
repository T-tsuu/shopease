<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

/**
 * Read an environment variable with a fallback.
 * Real credentials are injected through the process environment
 * (the same ones used by the TiDB MCP server), so no secrets live in the code.
 */
function env(string $key, ?string $default = null): ?string
{
    $value = getenv($key);
    return ($value === false || $value === '') ? $default : $value;
}

/**
 * PDO connection singleton.
 *
 * Defaults to a local MySQL/XAMPP setup (localhost / root / no password /
 * database `shopease`). When TiDB environment variables are present it uses
 * them instead, with a TLS attempt first and a plain fallback.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = env('TIDB_HOST', 'localhost');
    $port = env('TIDB_PORT', '3306');
    $user = env('TIDB_USERNAME', 'root');
    $pass = env('TIDB_PASSWORD', '');
    $name = env('SHOPEASE_DB', env('TIDB_DATABASE', 'shopease'));

    // Never let an ambient env var point the app at a system database.
    if (in_array(strtolower((string) $name), ['sys', 'mysql', 'information_schema', 'performance_schema'], true)) {
        $name = 'shopease';
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        preg_replace('/[^A-Za-z0-9_]/', '', (string) $name)
    );

    $baseOptions = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $remote = !in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    $tlsOptions = $baseOptions;

    if ($remote) {
        $ca = env('DB_SSL_CA');
        $tlsOptions[PDO::MYSQL_ATTR_SSL_CA] = ($ca !== null && $ca !== '' && is_file($ca)) ? $ca : true;
        if (defined('PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT')) {
            $tlsOptions[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = false;
        }
    }

    try {
        $pdo = new PDO($dsn, $user, $pass, $tlsOptions);
    } catch (PDOException $e) {
        if (!$remote) {
            throw $e;
        }
        try {
            $pdo = new PDO($dsn, $user, $pass, $baseOptions);
        } catch (PDOException $retryError) {
            throw new RuntimeException(
                'Impossible de se connecter à la base de données : ' . $retryError->getMessage(),
                0,
                $retryError
            );
        }
    }

    return $pdo;
}
