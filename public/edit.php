<?php
require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/../config/database.php';

// =============================
// PROCESAR ACTUALIZACIÓN (solo imagen aquí)
// =============================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: index.php");
    exit;
}

// =============================
// MOSTRAR FORMULARIO (GET)
// =============================
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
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
    die("No tienes permiso para editar este post.");
}

// =============================
// OBTENER CATEGORÍAS
// =============================
$stmtCat = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>


<h1>✏️ Editar artículo</h1>

<form action="update.php" method="POST" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $post['id'] ?>">

    <label>
        Título:<br>
        <input type="text" name="title" value="<?= htmlspecialchars($post['title']) ?>" required>
    </label>
    <br><br>

    <!-- NUEVO: SELECT DE CATEGORÍA -->
    <label>
        Categoría:<br>
        <select name="category_id" required>
            <option value="">Seleccionar categoría</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>"
                    <?= ($post['category_id'] == $category['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    <label>
        Contenido:<br>
        <textarea name="content" rows="8" required><?= htmlspecialchars($post['content']) ?></textarea>
    </label>
    <br><br>

    <?php if (!empty($post['image'])): ?>
        <p>Imagen actual:</p>
        <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" width="150">
        <br><br>
    <?php endif; ?>

    <label>
        Reemplazar imagen:
        <input type="file" name="image" accept="image/*">
    </label>
    <br><br>

    <button type="submit">Actualizar</button>
</form>

<p><a href="index.php">← Volver</a></p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

