<?php
session_start();

if (empty($_SESSION['logged_in'])) {
    header('Location: ./index.php');
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dolphin CRM - Dashboard</title>
</head>
<body>
    <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
    <p>Your role: <?= htmlspecialchars($_SESSION['user_role']) ?></p>
    <a href="./authentication/logout.php">Logout</a>
</body>
</html>