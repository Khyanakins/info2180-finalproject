
<?php
session_start();

header('Content-Type: application/json');

// Check whether the user is logged in
if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);

    echo json_encode([
        'status' => 'error',
        'message' => 'Please log in first.'
    ]);
    exit;
}

// Validate the logged-in user's ID
$created_by = filter_var(
    $_SESSION['user_id'],
    FILTER_VALIDATE_INT
);

if ($created_by === false || $created_by <= 0) {
    http_response_code(401);

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid user session.'
    ]);
    exit;
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method.'
    ]);
    exit;
}

require_once __DIR__ . '/db.php';

try {
    // Retrieve and trim form values
    $title = trim($_POST['title'] ?? '');
    $firstname = trim($_POST['firstname'] ?? '');
    $lastname = trim($_POST['lastname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $type = trim($_POST['type'] ?? '');

    $assigned_to = filter_var(
        $_POST['assigned_to'] ?? '',
        FILTER_VALIDATE_INT
    );
    


    // Validate required fields
    if (
        !in_array($title, ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'], true) ||
        $firstname === '' ||
        strlen($firstname) > 100 ||
        $lastname === '' ||
        strlen($lastname) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 100 ||
        $telephone === '' ||
        strlen($telephone) > 20 ||
        !preg_match('/^[0-9+\-\s()]+$/', $telephone) ||
        !preg_match('/[0-9]/', $telephone) ||
        $company === '' ||
        strlen($company) > 100 ||
        !in_array($type, ['Sales Lead', 'Support'], true) ||
        $assigned_to === false ||
        $assigned_to <= 0
    ) {
        http_response_code(400);

        echo json_encode([
            'status' => 'error',
            'message' => 'Please provide valid information in all fields.'
        ]);
        exit;
    }

    // Verify that the assigned user exists
    $userCheck = $pdo->prepare(
        "SELECT id FROM users WHERE id = :id"
    );

    $userCheck->execute([
        ':id' => $assigned_to
    ]);

    if (!$userCheck->fetch()) {
        http_response_code(400);

        echo json_encode([
            'status' => 'error',
            'message' => 'Please select a valid assigned user.'
        ]);

        exit;
    }



    // Insert the contact
    $sql = "INSERT INTO contacts
            (title, firstname, lastname, email, telephone,
             company, type, assigned_to, created_by)
            VALUES
            (:title, :firstname, :lastname, :email, :telephone,
             :company, :type, :assigned_to, :created_by)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':title' => $title,
        ':firstname' => $firstname,
        ':lastname' => $lastname,
        ':email' => $email,
        ':telephone' => $telephone,
        ':company' => $company,
        ':type' => $type,
        ':assigned_to' => $assigned_to,
        ':created_by' => $created_by
    ]);

    echo json_encode([
        'status' => 'success',
        'message' => 'Contact successfully created!'
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to save contact. Please try again.'
    ]);
}
