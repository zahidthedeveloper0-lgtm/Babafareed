<?php
// ============================================================
// Baba Fareed Restaurant — Auth Guard
// Usage: require_role('user') | require_role('admin') | require_role('developer')
// ============================================================
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

function is_logged_in(): bool {
    return !empty($_SESSION['user_id']);
}

function current_role(): string {
    return $_SESSION['role'] ?? 'guest';
}

function current_user_id(): int {
    return (int)($_SESSION['user_id'] ?? 0);
}

function current_user_name(): string {
    return htmlspecialchars($_SESSION['user_name'] ?? 'Guest');
}

/**
 * Enforce minimum role. Redirects to login if not met.
 * Role hierarchy: guest < user < developer < admin
 */
function require_role(string $min_role): void {
    $hierarchy = ['guest' => 0, 'user' => 1, 'developer' => 2, 'admin' => 3];
    $current   = current_role();

    if (!is_logged_in()) {
        header('Location: ' . SITE_URL . '/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        exit;
    }
    if (($hierarchy[$current] ?? 0) < ($hierarchy[$min_role] ?? 99)) {
        http_response_code(403);
        die('<div style="font-family:sans-serif;text-align:center;padding:4rem;">
            <h1>403 — Access Denied</h1>
            <p>You do not have permission to view this page.</p>
            <a href="' . SITE_URL . '">← Go Home</a>
        </div>');
    }
}

function can_access_admin(): bool {
    return in_array(current_role(), ['admin', 'developer']);
}

function is_admin(): bool {
    return current_role() === 'admin';
}
