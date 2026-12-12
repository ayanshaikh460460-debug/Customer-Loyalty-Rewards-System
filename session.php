<?php
declare(strict_types=1);

// Configure session cookies before starting the session.
if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function customer_is_logged_in(): bool
{
    return isset($_SESSION['customer_id']) && ($_SESSION['user_type'] ?? '') === 'customer';
}

function require_customer_login(): void
{
    if (!customer_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token(?string $token): bool
{
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function admin_is_logged_in(): bool
{
    return isset($_SESSION['admin_id']) && ($_SESSION['user_type'] ?? '') === 'admin';
}

function require_admin_login(): void
{
    if (!admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}
