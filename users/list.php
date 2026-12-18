<?php
require_once __DIR__ . '/admin_guard.php';
try {
    require __DIR__ . '/db.php';
    $users = $pdo->query('SELECT firstname, lastname, email, Role, created_at FROM Users ORDER BY created_at DESC, id DESC')->fetchAll();
} catch (PDOException $e) {
    error_log($e->getMessage());
    http_response_code(500);
    exit('Unable to load users.');
}
?>
<section class="um-section">
    <div class="um-heading"><h1>Users</h1><button type="button" data-user-view="new">+ Add User</button></div>
    <div class="um-panel um-table-wrap">
        <table class="um-table">
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr></thead>
            <tbody>
            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= escapeUser($user['firstname'] . ' ' . $user['lastname']) ?></td>
                    <td><?= escapeUser($user['email']) ?></td>
                    <td><?= escapeUser($user['Role']) ?></td>
                    <td><?= escapeUser($user['created_at'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$users): ?><tr><td colspan="4">No users found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
