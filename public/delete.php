<?php
require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? null;

    if ($id) {

        // Obtener la imagen antes de borrar
        $stmt = $pdo->prepare("SELECT image, user_id FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$post) {
            header("Location: index.php");
            exit;
        }

        // =============================
        // VALIDAR PROPIETARIO
        // =============================
        if ($post['user_id'] != $_SESSION['user_id']) {
            die("No tienes permiso para eliminar este post.");
        }

        if ($post && !empty($post['image'])) {

            $imagePath = __DIR__ . "/../uploads/" . $post['image'];

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        // 2️⃣ Eliminar el registro
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }
}

header("Location: index.php");
exit;

