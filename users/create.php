<?php
require_once __DIR__ . '/admin_guard.php';
header('Content-Type: application/json; charset=utf-8');
function respond(int $code, string $status, string $message): void {
    http_response_code($code);
    echo json_encode(['status' => $status, 'message' => $message]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, 'error', 'POST required.');
}
foreach (['firstname', 'lastname', 'email', 'password', 'role', 'csrf_token'] as $field) {
    if (!isset($_POST[$field]) || !is_string($_POST[$field])) {
        respond(422, 'error', 'All fields are required.');
    }
}
if (empty($_SESSION['user_csrf']) || !hash_equals($_SESSION['user_csrf'], $_POST['csrf_token'])) {
    respond(403, 'error', 'Invalid form token. Reopen the New User form.');
}
$firstname = trim($_POST['firstname']);
$lastname = trim($_POST['lastname']);
$email = trim($_POST['email']);
$password = $_POST['password']; // Never trim or HTML-escape a password.
$role = $_POST['role'];
// Allow letters, combining marks, spaces, apostrophes, hyphens and periods in names.
foreach ([$firstname, $lastname] as $name) {
    if (strlen($name) > 255 || !preg_match("/^(?=.*\\p{L})[\\p{L}\\p{M} .'’\\-]+$/uD", $name)) {
        respond(422, 'error', 'Enter valid first and last names.');
    }
}
if (strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, 'error', 'Enter a valid email address.');
}
if (strlen($password) > 72 || str_contains($password, "\0") || !preg_match('/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/suD', $password)) {
    respond(422, 'error', 'Password must have at least 8 characters, an uppercase letter and a number, and at most 72 bytes.');
}
if (!in_array($role, ['Admin', 'Member'], true)) {
    respond(422, 'error', 'Select a valid role.');
}
try {
    require __DIR__ . '/db.php';
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO Users (firstname, lastname, email, password, Role) VALUES (:firstname, :lastname, :email, :password, :role)');
    $stmt->execute(['firstname' => $firstname, 'lastname' => $lastname, 'email' => $email, 'password' => $hash, 'role' => $role]);
    respond(201, 'success', 'User added successfully.');
} catch (PDOException $e) {
    if ((int)($e->errorInfo[1] ?? 0) === 1062) {
        respond(409, 'error', 'A user with that email already exists.');
    }
    error_log($e->getMessage());
    respond(500, 'error', 'Unable to create user.');
}
