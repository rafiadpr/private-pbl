<?php
declare(strict_types=1);

// ====== SESSION HARDENING BEFORE SESSION START ======
ini_set('session.cookie_httponly', '1');

if (!empty($_SERVER['HTTPS'])) {
    ini_set('session.cookie_secure', '1');
}

// ====================================================

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function session_protect(): void
{
    // Session regeneration ONLY (boleh setelah session_start)
    if (!isset($_SESSION['created'])) {
        $_SESSION['created'] = time();
    } elseif (time() - $_SESSION['created'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['created'] = time();
    }
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function require_login(): void
{
    session_protect();
    if (!current_user()) {
        http_response_code(401);
        exit('Unauthorized');
    }
}

function user_is_admin(): bool
{
    $u = current_user();
    return is_array($u) && ($u['role'] ?? '') === 'admin';
}

function user_is_editor(): bool
{
    $u = current_user();
    return is_array($u) && ($u['role'] ?? '') === 'editor';
}

function require_admin(): void
{
    require_login();
    if (!user_is_admin()) {
        http_response_code(403);
        exit('Forbidden: admin only');
    }
}

// Enforce editor permissions per module and action
function enforce_role_permissions(string $module, string $action): void
{
    require_login();
    if (user_is_admin()) return; // Admin bypass

    if (!user_is_editor()) {
        http_response_code(403);
        exit('Forbidden: unknown role');
    }

    $allowed_modules = ['news','events','gallery','publications','research'];
    $allowed_actions = ['create','update','read'];

    if (!in_array($module, $allowed_modules, true)) {
        http_response_code(403);
        exit('Forbidden: editor not allowed for module');
    }
    if (!in_array($action, $allowed_actions, true)) {
        http_response_code(403);
        exit('Forbidden: editor cannot perform this action');
    }
}

?>