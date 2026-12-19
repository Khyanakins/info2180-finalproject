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
$action = $_POST['action'] ?? '';
$userId = (int) $_SESSION['user_id'];

if (!validContactId($contactId)) {
    contactJsonResponse('error', 'Invalid contact ID.', [], 400);
}

// Check that the contact exists.
$check = $pdo->prepare(
    'SELECT id FROM Contacts WHERE id = :id'
);
$check->execute(['id' => (int) $contactId]);

if (!$check->fetch()) {
    contactJsonResponse('error', 'Contact not found.', [], 404);
}

try {
    if ($action === 'assign') {
        $stmt = $pdo->prepare("
            UPDATE Contacts
            SET assigned_to = :user_id,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :contact_id
        ");

        $stmt->execute([
            'user_id' => $userId,
            'contact_id' => (int) $contactId
        ]);
    } elseif ($action === 'type') {
        $type = $_POST['type'] ?? '';

        if (!in_array($type, ['Sales Lead', 'Support'], true)) {
            contactJsonResponse('error', 'Invalid contact type.', [], 400);
        }

        $stmt = $pdo->prepare("
            UPDATE Contacts
            SET type = :type,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :contact_id
        ");

        $stmt->execute([
            'type' => $type,
            'contact_id' => (int) $contactId
        ]);
    } else {
        contactJsonResponse('error', 'Unknown action.', [], 400);
    }

    // Retrieve the updated contact information.
    $stmt = $pdo->prepare("
        SELECT
            c.type,
            c.updated_at,
            u.firstname,
            u.lastname
        FROM Contacts c
        JOIN Users u ON c.assigned_to = u.id
        WHERE c.id = :contact_id
    ");

    $stmt->execute(['contact_id' => (int) $contactId]);
    $updated = $stmt->fetch();

    contactJsonResponse('success', 'Contact updated successfully.', [
        'type' => $updated['type'],
        'assigned_to' => $updated['firstname'] . ' ' . $updated['lastname'],
        'updated_at' => date('F j, Y, g:i a', strtotime($updated['updated_at']))
    ]);

} catch (PDOException $error) {
    error_log($error->getMessage());
    contactJsonResponse('error', 'Unable to update contact.', [], 500);
}