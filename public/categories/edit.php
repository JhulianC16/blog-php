<?php
require_once __DIR__ . '/../../admin/auth.php';
require_once __DIR__ . '/../../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->execute([$id]);
$category = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$category) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Editar Categoría</title>
</head>
<body>

<h1>Editar Categoría</h1>

<form action="update.php" method="POST">
    <input type="hidden" name="id" value="<?= $category['id'] ?>">

    <label>Nombre:</label><br>
    <input type="text" name="name" 
           value="<?= htmlspecialchars($category['name']) ?>" required>
    <br><br>

    <button type="submit">Actualizar</button>
</form>

<br>
<a href="index.php">Volver</a>

</body>
</html>
