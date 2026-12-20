
<?php
session_start();

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Unauthorized access");
}

require_once __DIR__ . '/db.php';

// Get contact ID
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id <= 0) {
    http_response_code(400);
    exit("Invalid contact ID");
}

// Retrieve contact details, creator and assigned user
$stmt = $pdo->prepare(
    "SELECT
        c.id,
        c.title,
        c.firstname,
        c.lastname,
        c.email,
        c.telephone,
        c.company,
        c.type,
        c.assigned_to,
        c.created_by,
        c.created_at,
        c.updated_at,
        creator.firstname AS creator_firstname,
        creator.lastname AS creator_lastname,
        assigned.firstname AS assigned_firstname,
        assigned.lastname AS assigned_lastname
     FROM contacts c
     LEFT JOIN users creator
        ON c.created_by = creator.id
     LEFT JOIN users assigned
        ON c.assigned_to = assigned.id
     WHERE c.id = :id"
);

$stmt->execute([':id' => $id]);

$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    http_response_code(404);
    exit("Contact not found");
}

// Retrieve notes belonging to this contact
$noteStmt = $pdo->prepare(
    "SELECT
        n.comment,
        n.created_at,
        u.firstname,
        u.lastname
     FROM notes n
     LEFT JOIN users u
        ON n.created_by = u.id
     WHERE n.contact_id = :contact_id
     ORDER BY n.created_at DESC"
);

$noteStmt->execute([':contact_id' => $id]);

$notes = $noteStmt->fetchAll(PDO::FETCH_ASSOC);

// Safely escape output
function escape($value) {
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

// Prepare display names
$fullName = trim(
    $contact['title'] . ' ' .
    $contact['firstname'] . ' ' .
    $contact['lastname']
);

$creatorName = trim(
    ($contact['creator_firstname'] ?? '') . ' ' .
    ($contact['creator_lastname'] ?? '')
);

$assignedName = trim(
    ($contact['assigned_firstname'] ?? '') . ' ' .
    ($contact['assigned_lastname'] ?? '')
);

$nextType = ($contact['type'] === 'Support')
    ? 'Sales Lead'
    : 'Support';

?>

<section class="um-section">

    <div class="um-heading">
        <h1>Contact Details</h1>
    </div>

    <!-- Contact Details Panel -->
    <div class="vc-panel">

        <!-- Contact Header -->
        <div class="vc-header">

            <div class="vc-title">

                <h2><?= escape($fullName) ?></h2>

                <p>
                    Created on
                    <?= escape($contact['created_at']) ?>
                    by
                    <?= escape($creatorName ?: 'Unknown User') ?>
                </p>

                <p>
                    Last updated:
                    <?= escape($contact['updated_at']) ?>
                </p>

            </div>

            <!-- Contact Actions -->
            <div class="vc-actions">

                <button
                    type="button"
                    id="assign-to-me"
                    data-contact-id="<?= (int) $contact['id'] ?>"
                >
                    Assign to me
                </button>

                <button
                    type="button"
                    id="switch-contact-type"
                    data-contact-id="<?= (int) $contact['id'] ?>"
                    data-current-type="<?= escape($contact['type']) ?>"
                >
                    Switch to <?= escape($nextType) ?>
                </button>

            </div>

        </div>

        <!-- Contact Information -->
        <div class="vc-information">

            <div class="vc-info-item">
                <span>Email</span>
                <strong>
                    <?= escape($contact['email']) ?>
                </strong>
            </div>

            <div class="vc-info-item">
                <span>Telephone</span>
                <strong>
                    <?= escape($contact['telephone']) ?>
                </strong>
            </div>

            <div class="vc-info-item">
                <span>Company</span>
                <strong>
                    <?= escape($contact['company']) ?>
                </strong>
            </div>

            <div class="vc-info-item">
                <span>Assigned To</span>
                <strong>
                    <?= escape($assignedName ?: 'Unassigned') ?>
                </strong>
            </div>

        </div>

    </div>

    <!-- Notes Panel -->
    <div class="vc-panel vc-notes">

        <h3>Notes</h3>

        <?php if (!empty($notes)): ?>

            <?php foreach ($notes as $note): ?>

                <div class="vc-note">

                    <strong>
                        <?= escape(
                            trim(
                                ($note['firstname'] ?? '') . ' ' .
                                ($note['lastname'] ?? '')
                            ) ?: 'Unknown User'
                        ) ?>
                    </strong>

                    <p>
                        <?= nl2br(escape($note['comment'])) ?>
                    </p>

                    <small>
                        <?= escape($note['created_at']) ?>
                    </small>

                </div>

            <?php endforeach; ?>

        <?php else: ?>

            <p class="vc-empty">
                No notes have been added to this contact yet.
            </p>

        <?php endif; ?>

        <!-- Add Note Form -->
        <div class="vc-add-note">

            <h3>
                Add a note about
                <?= escape($contact['firstname']) ?>
            </h3>

            <textarea
                id="new-note"
                name="comment"
                rows="4"
                maxlength="5000"
                placeholder="Enter details here..."
                required
            ></textarea>

            <button
                type="button"
                id="save-note"
                data-contact-id="<?= (int) $contact['id'] ?>"
            >
                Save Note
            </button>

            <div id="note-feedback"></div>

        </div>

    </div>

    <button type="button" id="back-to-contacts">
        Back to Contacts
    </button>

</section>
