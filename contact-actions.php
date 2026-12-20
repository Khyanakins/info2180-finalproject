
<?php
session_start();

header('Content-Type: application/json');

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode([
        'status' => 'error',
        'message' => 'Unauthorized access.'
    ]);
    exit;
}

require_once __DIR__ . '/db.php';

$userId = (int) $_SESSION['user_id'];

$action = $_POST['action'] ?? '';
$contactId = filter_var(
    $_POST['contact_id'] ?? '',
    FILTER_VALIDATE_INT
);

if (!$contactId || $contactId <= 0) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid contact ID.'
    ]);
    exit;
}

try {

    // Check that the contact exists
    $check = $pdo->prepare(
        "SELECT id, type FROM contacts WHERE id = :id"
    );

    $check->execute([':id' => $contactId]);

    $contact = $check->fetch(PDO::FETCH_ASSOC);

    if (!$contact) {
        http_response_code(404);
        echo json_encode([
            'status' => 'error',
            'message' => 'Contact not found.'
        ]);
        exit;
    }

    // Save a new note
    if ($action === 'save_note') {

        $comment = trim($_POST['comment'] ?? '');

        if ($comment === '') {
            throw new Exception('Please enter a note.');
        }

        if (mb_strlen($comment) > 5000) {
            throw new Exception(
                'Your note cannot exceed 5000 characters.'
            );
        }

        $pdo->beginTransaction();

        $stmt = $pdo->prepare(
            "INSERT INTO notes
                (contact_id, comment, created_by)
             VALUES
                (:contact_id, :comment, :created_by)"
        );

        $stmt->execute([
            ':contact_id' => $contactId,
            ':comment' => $comment,
            ':created_by' => $userId
        ]);

        // Update the contact's updated_at timestamp
        $update = $pdo->prepare(
            "UPDATE contacts
             SET updated_at = CURRENT_TIMESTAMP
             WHERE id = :id"
        );

        $update->execute([':id' => $contactId]);

        $pdo->commit();

        $message = 'Note saved successfully.';

    }

    // Assign contact to the logged-in user
    elseif ($action === 'assign_to_me') {

        $stmt = $pdo->prepare(
            "UPDATE contacts
             SET assigned_to = :user_id,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :contact_id"
        );

        $stmt->execute([
            ':user_id' => $userId,
            ':contact_id' => $contactId
        ]);

        $message = 'Contact assigned to you successfully.';

    }

    // Switch between Support and Sales Lead
    elseif ($action === 'switch_type') {

        $stmt = $pdo->prepare(
            "UPDATE contacts
             SET type = CASE
                    WHEN type = 'Support' THEN 'Sales Lead'
                    ELSE 'Support'
                 END,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :contact_id"
        );

        $stmt->execute([
            ':contact_id' => $contactId
        ]);

        $message = 'Contact type updated successfully.';

    }

    else {
        throw new Exception('Invalid action.');
    }

    echo json_encode([
        'status' => 'success',
        'message' => $message
    ]);

} catch (Exception $error) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    http_response_code(400);

    echo json_encode([
        'status' => 'error',
        'message' => $error->getMessage()
    ]);

} catch (Throwable $error) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($error->getMessage());

    http_response_code(500);

    echo json_encode([
        'status' => 'error',
        'message' => 'Something went wrong while processing your request.'
    ]);
}
