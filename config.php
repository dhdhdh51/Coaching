<?php
/**
 * config.php
 * Core configuration, database connection (PDO) and session bootstrap.
 *
 * Premium Rebrandable Coaching Centre Website
 * -------------------------------------------
 * Edit the DB_* constants below to match your hosting environment.
 */

// Prevent direct framework misuse / multiple includes
if (defined('APP_BOOTSTRAPPED')) {
    return;
}
define('APP_BOOTSTRAPPED', true);

/* ------------------------------------------------------------------ *
 *  DATABASE CONFIGURATION  (edit these for your server)
 * ------------------------------------------------------------------ */
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'coaching_centre');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/* ------------------------------------------------------------------ *
 *  SITE PATHS
 *  BASE_URL is auto-detected, but you can hard-code it if needed.
 * ------------------------------------------------------------------ */
$__scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$__host   = $_SERVER['HTTP_HOST'] ?? 'localhost';

// Determine the base folder the app lives in (works in subdirectories too)
$__script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
// If running from /admin, step one level up for the public base
if (preg_match('#/admin($|/)#', $__script)) {
    $__script = preg_replace('#/admin.*$#', '', $__script);
}
$__script = rtrim($__script, '/');

if (!defined('BASE_URL')) {
    define('BASE_URL', $__scheme . '://' . $__host . $__script);
}

// Absolute filesystem path to project root
define('BASE_PATH', __DIR__);
define('UPLOAD_PATH', BASE_PATH . '/uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

/* ------------------------------------------------------------------ *
 *  UPLOAD RULES
 * ------------------------------------------------------------------ */
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_EXT', 'jpg,jpeg,png,webp');
define('ALLOWED_DOC_EXT', 'pdf');

/* ------------------------------------------------------------------ *
 *  ERROR REPORTING
 *  Set DEBUG to false on production.
 * ------------------------------------------------------------------ */
define('DEBUG', false);
if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

/* ------------------------------------------------------------------ *
 *  SECURE SESSION
 * ------------------------------------------------------------------ */
if (session_status() === PHP_SESSION_NONE) {
    $cookieSecure = ($__scheme === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'secure'   => $cookieSecure,
        'samesite' => 'Lax',
    ]);
    session_name('COACHSESSID');
    session_start();
}

/* ------------------------------------------------------------------ *
 *  PDO DATABASE CONNECTION
 * ------------------------------------------------------------------ */
function db(): PDO
{
    static $pdo = null;
    // Test hook: allow injecting a PDO instance (used by automated tests only).
    if (isset($GLOBALS['__PDO_OVERRIDE']) && $GLOBALS['__PDO_OVERRIDE'] instanceof PDO) {
        return $GLOBALS['__PDO_OVERRIDE'];
    }
    if ($pdo instanceof PDO) {
        return $pdo;
    }
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        if (DEBUG) {
            die('Database connection failed: ' . $e->getMessage());
        }
        die('We are performing maintenance. Please try again shortly.');
    }
    return $pdo;
}

// Load helper functions
require_once BASE_PATH . '/functions.php';
