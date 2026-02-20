<?php
require_once __DIR__ . '/../../admin/auth.php';
require_once __DIR__ . '/../../config/database.php';

$category_id = $_POST['category_id'] ?? null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');

    if ($name !== '') {

        $sql = "INSERT INTO posts (title, content, image, category_id, status)
        VALUES (:title, :content, :image, :category_id, 'published')";
        $stmt = $pdo->prepare($sql);

        $success = $stmt->execute([
         ':title' => $title,
         ':content' => $content,
         ':image' => $imageName,
         ':category_id' => $category_id ?: null
        ]);
    }
}

header("Location: index.php");
exit;
