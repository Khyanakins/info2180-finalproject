<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

// Only logged-in users can access contact functionality.
if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Please log in first.');
}

// Escape output before displaying database or user-provided content.
function contactEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// Create a CSRF token for this session.
if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

// Validate that a contact ID is a positive integer.
function validContactId($id): bool
{
    return filter_var($id, FILTER_VALIDATE_INT) !== false
        && (int) $id > 0;
}

// Check the CSRF token on POST requests.
function validateContactCsrf(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && hash_equals($_SESSION['contact_csrf'], $token);
}

// Send a JSON response for AJAX requests.
function contactJsonResponse(
    string $status,
    string $message,
    array $data = [],
    int $httpCode = 200
): void {
    http_response_code($httpCode);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode(
        array_merge([
            'status' => $status,
            'message' => $message
        ], $data)
    );

    exit;
}