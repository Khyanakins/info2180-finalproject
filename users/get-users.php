
<?php

session_start();

header('Content-Type: application/json');

// Check that the user is logged in
if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Please log in first.'
    ]);
    exit;
}

require_once __DIR__ . '/db.php';

try {

    // Retrieve all registered users
    $stmt = $pdo->prepare(
        "SELECT id, firstname, lastname FROM Users ORDER BY firstname ASC"
    );

    $stmt->execute();

    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'users' => $users
    ]);

} catch (PDOException $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to retrieve users.'
    ]);
}
