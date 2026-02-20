<?php
require_once __DIR__ . '/../../admin/auth.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT * FROM categories ORDER BY id DESC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<h1>Listado de Categorías</h1>

<a href="create.php">➕ Nueva Categoría</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= $category['id'] ?></td>
            <td><?= htmlspecialchars($category['name']) ?></td>
            <td>
                <a href="edit.php?id=<?= $category['id'] ?>">Editar</a> |
                <a href="delete.php?id=<?= $category['id'] ?>" 
                   onclick="return confirm('¿Eliminar categoría?')">
                   Eliminar
                </a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<br>
<a href="../index.php">Volver al blog</a>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
