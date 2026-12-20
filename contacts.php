<?php

session_start();

if (empty($_SESSION['logged_in']) || empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit("Unauthorized access");
}

require_once __DIR__ . '/db.php';

$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT id, title, firstname, lastname, email, company, type
        FROM Contacts";

$params = [];

if ($filter === 'sales') {
    $sql .= " WHERE type = :type";
    $params['type'] = 'Sales Lead';

} elseif ($filter === 'support') {
    $sql .= " WHERE type = :type";
    $params['type'] = 'Support';

} elseif ($filter === 'assigned') {
    $sql .= " WHERE assigned_to = :user_id";
    $params['user_id'] = $_SESSION['user_id'];

} elseif ($filter !== 'all') {
    http_response_code(400);
    exit("Invalid filter");
}

$sql .= " ORDER BY firstname ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php if (empty($contacts)): ?>

    <tr>
        <td colspan="5">No contacts found.</td>
    </tr>

<?php else: ?>

    <?php foreach ($contacts as $contact): ?>

        <tr>
            <td>
                <?= htmlspecialchars(
                $contact['title'] . ' ' .
                $contact['firstname'] . ' ' .
                $contact['lastname'],
                ENT_QUOTES,
                'UTF-8'
                ) ?>
            </td>

            <td>
                <?= htmlspecialchars($contact['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
                <?= htmlspecialchars($contact['company'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </td>

            <td>
                <span class="<?= $contact['type'] === 'Sales Lead'
                    ? 'sales-lead' : 'support' ?>">
                    <?= htmlspecialchars($contact['type'], ENT_QUOTES, 'UTF-8') ?>
                </span>
            </td>

            <td>
                <a href="#" class="view-contact"
                   data-id="<?= (int) $contact['id'] ?>">
                    View
                </a>
            </td>
        </tr>

    <?php endforeach; ?>

<?php endif; ?>