<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
function requireAdmin(): void {
    if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
        http_response_code(401);
        exit('Please log in first.');
    }
    if (($_SESSION['user_role'] ?? '') !== 'Admin') {
        http_response_code(403);
        exit('Administrator access required.');
    }
}
function escapeUser(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
requireAdmin();
header('Cache-Control: no-store');
