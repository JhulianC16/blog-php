<?php
require_once __DIR__ . '/../admin/auth.php';
require_once __DIR__ . '/../config/database.php';

// Obtener categorías
$stmt = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>➕ Nuevo artículo</h1>

<form action="store.php" method="POST" enctype="multipart/form-data">

    <label>
        Título:<br>
        <input type="text" name="title" required>
    </label>
    <br><br>

    <label>
        Categoría:<br>
        <select name="category_id" required>
            <option value="">Seleccionar categoría</option>
            <?php foreach ($categories as $category): ?>
                <option value="<?= $category['id'] ?>">
                    <?= htmlspecialchars($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <br><br>

    <label>
        Contenido:<br>
        <textarea name="content" rows="8" required></textarea>
    </label>
    <br><br>

    <label>Imagen:</label>
    <input type="file" name="image" accept="image/*">
    <br><br>

    <button type="submit">Guardar</button>
</form>

<p><a href="index.php">← Volver al blog</a></p>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
