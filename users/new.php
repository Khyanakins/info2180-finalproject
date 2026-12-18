<?php
require_once __DIR__ . '/admin_guard.php';
if (empty($_SESSION['user_csrf'])) {
    $_SESSION['user_csrf'] = bin2hex(random_bytes(32));
}
?>
<section class="um-section">
    <div class="um-heading"><h1>New User</h1><button type="button" data-user-view="list">Back to Users</button></div>
    <div class="um-panel">
        <form id="um-new-user" class="um-form">
            <input type="hidden" name="csrf_token" value="<?= escapeUser($_SESSION['user_csrf']) ?>">
            <label>First Name<input name="firstname" type="text" maxlength="255" required></label>
            <label>Last Name<input name="lastname" type="text" maxlength="255" required></label>
            <label>Email<input name="email" type="email" maxlength="100" required></label>
            <label>Password<input name="password" type="password" minlength="8" maxlength="72" autocomplete="new-password" required aria-describedby="um-password-help"><small id="um-password-help">At least 8 characters, one uppercase letter and one number (maximum 72 bytes).</small></label>
            <label>Role<select name="role" required><option value="Member">Member</option><option value="Admin">Admin</option></select></label>
            <div class="um-actions"><button type="submit">Save</button></div>
        </form>
    </div>
</section>
