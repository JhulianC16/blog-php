<?php
require_once __DIR__ . '/../../admin/auth.php';
require_once __DIR__ . '/../../config/database.php';

$stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Crear Categoría</title>
</head>
<body>

<h1>Nueva Categoría</h1>

<form action="store.php" method="POST">
     
    <br>
     <label>Categoría:</label><br>
     <select name="category_id">
         <option value="">Sin categoría</option>
         <?php foreach ($categories as $category): ?>
             <option value="<?= $category['id'] ?>">
                 <?= htmlspecialchars($category['name']) ?>
             </option>
         <?php endforeach; ?>
     </select>
     <br><br>


    <label>Nombre:</label><br>
    <input type="text" name="name" required>
    <br><br>
    <button type="submit">Guardar</button>
</form>

<br>
<a href="index.php">Volver</a>

</body>
</html>
