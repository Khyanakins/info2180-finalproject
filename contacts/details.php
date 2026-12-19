<?php
require_once __DIR__ . '/contact_guard.php';
require_once __DIR__ . '/../users/db.php';

$contactId = $_GET['id'] ?? '';

if (!validContactId($contactId)) {
    http_response_code(400);
    exit('Invalid contact ID.');
}

// Retrieve contact details and the names of the creator and assigned user.
$sql = "
    SELECT
        c.*,
        creator.firstname AS creator_firstname,
        creator.lastname AS creator_lastname,
        assignee.firstname AS assignee_firstname,
        assignee.lastname AS assignee_lastname
    FROM Contacts c
    JOIN Users creator ON c.created_by = creator.id
    JOIN Users assignee ON c.assigned_to = assignee.id
    WHERE c.id = :contact_id
";

$stmt = $pdo->prepare($sql);
$stmt->execute(['contact_id' => (int) $contactId]);
$contact = $stmt->fetch();

if (!$contact) {
    http_response_code(404);
    exit('Contact not found.');
}

// Retrieve all notes belonging to this contact.
$noteStmt = $pdo->prepare("
    SELECT
        n.comment,
        n.created_at,
        u.firstname,
        u.lastname
    FROM Notes n
    JOIN Users u ON n.created_by = u.id
    WHERE n.contact_id = :contact_id
    ORDER BY n.created_at DESC, n.id DESC
");

$noteStmt->execute(['contact_id' => (int) $contactId]);
$notes = $noteStmt->fetchAll();

$csrfToken = $_SESSION['contact_csrf'];

function contactDate($date): string
{
    return date('F j, Y, g:i a', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dolphin CRM - Contact Details</title>

    <link rel="stylesheet" href="contacts.css">
    <script src="contacts.js" defer></script>
</head>
<body>

<header class="contact-header">
    <h1>Dolphin CRM</h1>
</header>

<nav class="contact-nav" aria-label="Main navigation">
    <a href="../dashboard.php">Home</a>
    <a href="../authentication/logout.php">Logout</a>
</nav>

<main class="contact-container" id="contact-content"
      data-contact-id="<?= contactEscape($contact['id']) ?>">

    <div id="contact-feedback" role="status" aria-live="polite"></div>

    <section class="contact-heading">
        <div>
            <h2>Contact Details</h2>
            <p>View and manage this contact's information.</p>
        </div>

        <a href="../dashboard.php" class="back-link">Back</a>
    </section>

    <section class="contact-panel">
        <h3>
            <?= contactEscape(
                $contact['title'] . ' ' .
                $contact['firstname'] . ' ' .
                $contact['lastname']
            ) ?>
        </h3>

        <dl class="contact-details">
            <div>
                <dt>Email</dt>
                <dd><?= contactEscape($contact['email']) ?></dd>
            </div>

            <div>
                <dt>Company</dt>
                <dd><?= contactEscape($contact['company']) ?></dd>
            </div>

            <div>
                <dt>Telephone</dt>
                <dd><?= contactEscape($contact['telephone']) ?></dd>
            </div>

            <div>
                <dt>Contact Type</dt>
                <dd id="contact-type-display">
                    <?= contactEscape($contact['type']) ?>
                </dd>
            </div>

            <div>
                <dt>Date Created</dt>
                <dd><?= contactEscape(contactDate($contact['created_at'])) ?></dd>
            </div>

            <div>
                <dt>Created By</dt>
                <dd>
                    <?= contactEscape(
                        $contact['creator_firstname'] . ' ' .
                        $contact['creator_lastname']
                    ) ?>
                </dd>
            </div>

            <div>
                <dt>Last Updated</dt>
                <dd id="contact-updated">
                    <?= contactEscape(contactDate($contact['updated_at'])) ?>
                </dd>
            </div>

            <div>
                <dt>Assigned To</dt>
                <dd id="contact-assigned">
                    <?= contactEscape(
                        $contact['assignee_firstname'] . ' ' .
                        $contact['assignee_lastname']
                    ) ?>
                </dd>
            </div>
        </dl>

        <form id="assign-form" class="contact-action-form">
            <input type="hidden" name="contact_id"
                   value="<?= (int) $contact['id'] ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= contactEscape($csrfToken) ?>">

            <input type="hidden" name="action" value="assign">

            <button type="submit">Assign to me</button>
        </form>

        <form id="type-form" class="contact-action-form">
            <input type="hidden" name="contact_id"
                   value="<?= (int) $contact['id'] ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= contactEscape($csrfToken) ?>">

            <input type="hidden" name="action" value="type">

            <label for="contact-type">Change Contact Type</label>

            <select name="type" id="contact-type" required>
                <option value="Sales Lead"
                    <?= $contact['type'] === 'Sales Lead' ? 'selected' : '' ?>>
                    Sales Lead
                </option>

                <option value="Support"
                    <?= $contact['type'] === 'Support' ? 'selected' : '' ?>>
                    Support
                </option>
            </select>

            <button type="submit">Update Type</button>
        </form>
    </section>

    <section class="contact-panel">
        <h3>Notes</h3>

        <div id="notes-list">
            <?php if (empty($notes)): ?>
                <p id="no-notes">No notes have been added yet.</p>
            <?php else: ?>
                <?php foreach ($notes as $note): ?>
                    <article class="note">
                        <p class="note-comment"><?= contactEscape($note['comment']) ?></p>

                        <p class="note-meta">
                            Added by
                            <?= contactEscape(
                                $note['firstname'] . ' ' . $note['lastname']
                            ) ?>
                            on
                            <?= contactEscape(contactDate($note['created_at'])) ?>
                        </p>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>

    <section class="contact-panel">
        <h3>Add a Note</h3>

        <form id="note-form">
            <input type="hidden" name="contact_id"
                   value="<?= (int) $contact['id'] ?>">

            <input type="hidden" name="csrf_token"
                   value="<?= contactEscape($csrfToken) ?>">

            <label for="note-comment">Comment</label>

            <textarea
                id="note-comment"
                name="comment"
                rows="5"
                maxlength="5000"
                required
                placeholder="Enter your note here..."
            ></textarea>

            <button type="submit">Add Note</button>
        </form>
    </section>

</main>

</body>
</html>