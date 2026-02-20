<?php
require_once __DIR__ . '/../../admin/auth.php';
require_once __DIR__ . '/../../config/database.php';

$id = $_GET['id'] ?? null;

if ($id) {

    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: index.php");
exit;
