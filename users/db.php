<?php
// Shared PDO connection. Adjust credentials for your local MySQL installation.
$pdo = new PDO('mysql:host=localhost;dbname=dolphin_crm;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
]);
