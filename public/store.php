<?php
require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $user_id = $_SESSION['user_id'];
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?? null;

    $imageName = null;

    // =========================
    // VALIDACIÓN DE IMAGEN
    // =========================
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $allowedTypes = ['image/jpeg', 'image/png'];
        $maxSize = 2 * 1024 * 1024; // 2MB

        if (!in_array($_FILES['image']['type'], $allowedTypes)) {
            die("Solo se permiten imágenes JPG o PNG.");
        }

        if ($_FILES['image']['size'] > $maxSize) {
            die("La imagen supera el límite de 2MB.");
        }

        $imageName = time() . "_" . basename($_FILES['image']['name']);
        $targetPath = __DIR__ . "/../uploads/" . $imageName;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            die("Error al subir la imagen.");
        }
    }

    // =========================
    // VALIDACIÓN DE CAMPOS
    // =========================
    if ($title !== '' && $content !== '' && $category_id) {

        $sql = "INSERT INTO posts (user_id, title, content, image, category_id, status)
        VALUES (:user_id, :title, :content, :image, :category_id, 'published')";

        $stmt = $pdo->prepare($sql);

        $success = $stmt->execute([
           ':user_id' => $user_id,
           ':title' => $title,
           ':content' => $content,
           ':image' => $imageName,
           ':category_id' => $category_id
        ]);

        if (!$success) {
            echo "<pre>";
            print_r($stmt->errorInfo());
            echo "</pre>";
            exit;
        }

    } else {
        die("Todos los campos son obligatorios.");
    }
}

// redirigir al blog
header("Location: index.php");
exit;
