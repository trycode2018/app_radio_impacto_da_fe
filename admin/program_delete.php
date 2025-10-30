<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();

$id = intval($_GET['id'] ?? 0);

if ($id > 0) {
    $stmt = $pdo->prepare("DELETE FROM programs WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
}

header('Location: /radio/admin/programs.php');
exit;
