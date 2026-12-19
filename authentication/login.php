<?php
session_start();
header('Content-Type: application/json');

try {
    require __DIR__ . '/../db.php';

    // Only process POST requests
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // sanitize the email input to protect against injection attacks
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            echo json_encode(['status' => 'error', 'message' => 'Email or password missing. Enter email and/or password.']);
            exit;
        }

        //statement to prevent SQL injection
        $stmt = $pdo->prepare("SELECT id, firstname, lastname, password, email, Role FROM Users WHERE email = :email");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // verify user and password
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['logged_in'] = true;
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['firstname'] . ' ' . $user['lastname'];
            $_SESSION['user_role'] = $user['Role'];

            echo json_encode(['status' => 'success', 'message' => 'Login successful!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid email or password.']);
        }
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to log in. Please try again.'
    ]);
    exit;
}