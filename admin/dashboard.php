<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

// Contar artículos
$stmt = $pdo->query("SELECT COUNT(*) FROM posts");
$totalPosts = $stmt->fetchColumn();
?>

<h1>Panel de Administración</h1>

<p>👋 Bienvenido, <strong><?php echo $_SESSION['username']; ?></strong></p>

<hr>

<h2>📊 Resumen</h2>
<ul>
    <li>Total de artículos: <strong><?php echo $totalPosts; ?></strong></li>
</ul>

<hr>

<h2>✍️ Gestión de contenido</h2>
<ul>
    <li><a href="../public/create.php">➕ Crear nuevo artículo</a></li>
    <li><a href="../public/index.php">📖 Ver blog público</a></li>
</ul>

<hr>

<h2>⚙️ Sesión</h2>
<ul>
    <li><a href="logout.php">🚪 Cerrar sesión</a></li>
</ul>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
