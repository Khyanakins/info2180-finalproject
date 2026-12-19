<?php
require_once __DIR__ . '/contact_guard.php';
require_once __DIR__ . '/../users/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    contactJsonResponse('error', 'Invalid request method.', [], 405);
}

if (!validateContactCsrf()) {
    contactJsonResponse('error', 'Security validation failed. Refresh the page.', [], 403);
}

$contactId = $_POST['contact_id'] ?? '';
$comment = trim($_POST['comment'] ?? '');
$userId = (int) $_SESSION['user_id'];

if (!validContactId($contactId)) {
    contactJsonResponse('error', 'Invalid contact ID.', [], 400);
}

if ($comment === '') {
    contactJsonResponse('error', 'Please enter a note.', [], 400);
}

if (strlen($comment) > 5000) {
    contactJsonResponse('error', 'Your note is too long.', [], 400);
}

try {
    $pdo->beginTransaction();

    // Confirm that the contact exists.
    $check = $pdo->prepare(
        'SELECT id FROM Contacts WHERE id = :id'
    );

    $check->execute(['id' => (int) $contactId]);

    if (!$check->fetch()) {
        $pdo->rollBack();
        contactJsonResponse('error', 'Contact not found.', [], 404);
    }

    // Save the note.
    $stmt = $pdo->prepare("
        INSERT INTO Notes (contact_id, comment, created_by)
        VALUES (:contact_id, :comment, :created_by)
    ");

    $stmt->execute([
        'contact_id' => (int) $contactId,
        'comment' => $comment,
        'created_by' => $userId
    ]);

    $noteId = (int) $pdo->lastInsertId();

    // Update the contact's last updated timestamp.
    $stmt = $pdo->prepare("
        UPDATE Contacts
        SET updated_at = CURRENT_TIMESTAMP
        WHERE id = :contact_id
    ");

    $stmt->execute(['contact_id' => (int) $contactId]);

    // Retrieve the saved note and its creator's name.
    $stmt = $pdo->prepare("
        SELECT
            n.comment,
            n.created_at,
            u.firstname,
            u.lastname
        FROM Notes n
        JOIN Users u ON n.created_by = u.id
        WHERE n.id = :note_id
    ");

    $stmt->execute(['note_id' => $noteId]);
    $note = $stmt->fetch();

    // Retrieve the updated contact timestamp.
    $stmt = $pdo->prepare(
        'SELECT updated_at FROM Contacts WHERE id = :contact_id'
    );

    $stmt->execute(['contact_id' => (int) $contactId]);
    $updatedAt = $stmt->fetchColumn();

    $pdo->commit();

    contactJsonResponse('success', 'Note added successfully.', [
        'note' => [
            'comment' => $note['comment'],
            'creator' => $note['firstname'] . ' ' . $note['lastname'],
            'created_at' => date(
                'F j, Y, g:i a',
                strtotime($note['created_at'])
            )
        ],
        'updated_at' => date(
            'F j, Y, g:i a',
            strtotime($updatedAt)
        )
    ]);

} catch (PDOException $error) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($error->getMessage());
    contactJsonResponse('error', 'Unable to add note.', [], 500);
}