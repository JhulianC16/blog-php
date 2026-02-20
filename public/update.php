<?php
require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = $_POST['id'] ?? null;
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category_id = $_POST['category_id'] ?? null;

    if ($id && $title !== '' && $content !== '' && $category_id) {

        // Obtener imagen actual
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
            die("No tienes permiso para actualizar este post.");
        }

        $imageName = $post['image']; // mantener imagen actual

        // =============================
        // SI SE SUBE NUEVA IMAGEN
        // =============================
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

            $allowedTypes = ['image/jpeg', 'image/png'];
            $maxSize = 2 * 1024 * 1024;

            if (!in_array($_FILES['image']['type'], $allowedTypes)) {
                die("Solo se permiten imágenes JPG o PNG.");
            }

            if ($_FILES['image']['size'] > $maxSize) {
                die("La imagen supera el límite de 2MB.");
            }

            // Eliminar imagen anterior
            if (!empty($post['image'])) {
                $oldPath = __DIR__ . "/../uploads/" . $post['image'];
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Guardar nueva imagen
            $imageName = time() . "_" . basename($_FILES['image']['name']);
            $targetPath = __DIR__ . "/../uploads/" . $imageName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                die("Error al subir la nueva imagen.");
            }
        }

        // =============================
        // ACTUALIZAR BASE DE DATOS
        // =============================
        $sql = "UPDATE posts 
                SET title = ?, content = ?, image = ?, category_id = ?
                WHERE id = ?";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $content, $imageName, $category_id ?: null, $id]);
    }
}

header("Location: index.php");
exit;
