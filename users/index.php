<?php
require_once __DIR__ . '/admin_guard.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dolphin CRM - Users</title>
    <link rel="stylesheet" href="users.css">
</head>
<body>
    <header class="um-test-header">Dolphin CRM</header>
    <nav class="um-test-nav">
        <a href="../dashboard.php">Home</a>
        <a href="index.php" data-user-view="list">Users</a>
        <a href="../authentication/logout.php">Logout</a>
    </nav>
    <div id="um-feedback" role="status" aria-live="polite"></div>
    <main id="crm-content" data-um-standalone>Loading users…</main>
    <script src="users.js" defer></script>
</body>
</html>
