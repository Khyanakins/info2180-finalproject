<?php
session_start();

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Unauthorized access");
}

require_once __DIR__ . '/db.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    http_response_code(400);
    exit("Invalid contact ID");
}

$stmt = $pdo->prepare(
    "SELECT id, title, firstname, lastname, email,
            telephone, company, type, created_at
     FROM contacts
     WHERE id = :id"
);

$stmt->execute([':id' => $id]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    http_response_code(404);
    exit("Contact not found");
}

function escape($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<section class="um-section">
    <div class="um-heading">
        <h1>Contact Details</h1>
    </div>

    <div class="um-panel">
        <p><strong>Name:</strong>
            <?= escape($contact['title'] . ' ' .
                $contact['firstname'] . ' ' .
                $contact['lastname']) ?>
        </p>

        <p><strong>Email:</strong>
            <?= escape($contact['email']) ?>
        </p>

        <p><strong>Telephone:</strong>
            <?= escape($contact['telephone']) ?>
        </p>

        <p><strong>Company:</strong>
            <?= escape($contact['company']) ?>
        </p>

        <p><strong>Type:</strong>
            <?= escape($contact['type']) ?>
        </p>

        <p><strong>Date Created:</strong>
            <?= escape($contact['created_at']) ?>
        </p>

        <button type="button" id="back-to-contacts">
            Back to Contacts
        </button>
    </div>
</section>