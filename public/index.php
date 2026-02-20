<?php 
session_start();
require_once __DIR__ . '/../config/database.php';

// ==========================
// OBTENER CATEGORÍAS
// ==========================
$stmtCat = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC");
$categories = $stmtCat->fetchAll(PDO::FETCH_ASSOC);

// ==========================
// FILTRO POR CATEGORÍA
// ==========================
$categoryFilter = isset($_GET['category']) && is_numeric($_GET['category'])
    ? (int) $_GET['category']
    : null;


// ==========================
// CONFIGURACIÓN PAGINACIÓN
// ==========================
$postsPerPage = 5;
$page = isset($_GET['page']) && is_numeric($_GET['page']) 
        ? (int) $_GET['page'] 
        : 1;

if ($page < 1) {
    $page = 1;
}

$offset = ($page - 1) * $postsPerPage;

// ==========================
// CONTAR TOTAL POSTS (con filtro)
// ==========================
if ($categoryFilter) {
    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM posts WHERE category_id = :category_id");
    $countStmt->execute([':category_id' => $categoryFilter]);
} else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM posts");
}

$totalPosts = $countStmt->fetchColumn();
$totalPages = ceil($totalPosts / $postsPerPage);

// ==========================
// OBTENER POSTS (con JOIN y filtro)
// ==========================
if ($categoryFilter) {

    $sql = "SELECT posts.*, categories.name AS category_name
            FROM posts
            LEFT JOIN categories ON posts.category_id = categories.id
            WHERE posts.category_id = :category_id
            ORDER BY posts.created_at DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':category_id', $categoryFilter, PDO::PARAM_INT);

} else {

    $sql = "SELECT posts.*, categories.name AS category_name
            FROM posts
            LEFT JOIN categories ON posts.category_id = categories.id
            ORDER BY posts.created_at DESC
            LIMIT :limit OFFSET :offset";

    $stmt = $pdo->prepare($sql);
}

$stmt->bindValue(':limit', $postsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();

$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<?php require_once __DIR__ . '/../includes/header.php'; ?>

<?php if (isset($_SESSION['user_id'])): ?>
    <p><a href="create.php">➕ Crear nuevo artículo</a></p>
<?php endif; ?>

<!-- ==========================
     FILTRO DE CATEGORÍAS
========================== -->
<form method="GET" action="index.php">
    <label>Filtrar por categoría:</label>
    <select name="category" onchange="this.form.submit()">
        <option value="" <?= $categoryFilter ? '' : 'selected' ?>>Todas</option>
        <?php foreach ($categories as $category): ?>
            <option value="<?= $category['id'] ?>"
                <?= ($categoryFilter == $category['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($category['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<br>

<?php if (empty($posts)): ?>
    <p>No hay artículos aún.</p>
<?php else: ?>
    <?php foreach ($posts as $post): ?>

        <?php if (isset($_SESSION['user_id'])): ?>
            <p>
                <a href="edit.php?id=<?= $post['id'] ?>">✏️ Editar</a>
            </p>

            <form action="delete.php" method="POST" style="display:inline;">
                <input type="hidden" name="id" value="<?= $post['id'] ?>">
                <button type="submit" 
                    onclick="return confirm('¿Seguro que deseas eliminar este artículo?')">
                    🗑 Eliminar
                </button>
            </form>
        <?php endif; ?>

        <article>
            <?php if (!empty($post['image'])): ?>
                <img src="../uploads/<?= htmlspecialchars($post['image']) ?>" width="200">
            <?php endif; ?>
          
            <h2><?= htmlspecialchars($post['title']) ?></h2>

            <p>
                <strong>Categoría:</strong> 
                <?= htmlspecialchars($post['category_name'] ?? 'Sin categoría') ?>
            </p>

            <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
            <small><?= $post['created_at'] ?></small>
            <hr>
        </article>

    <?php endforeach; ?>

    <!-- ==========================
         PAGINACIÓN
    ========================== -->
    <?php if ($totalPages > 1): ?>
        <div style="margin-top:20px;">

            <?php if ($page > 1): ?>
                <a href="?page=<?= $page - 1 ?><?= $categoryFilter ? '&category=' . $categoryFilter : '' ?>">« Anterior</a>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i == $page): ?>
                    <strong><?= $i ?></strong>
                <?php else: ?>
                    <a href="?page=<?= $i ?><?= $categoryFilter ? '&category=' . $categoryFilter : '' ?>">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="?page=<?= $page + 1 ?><?= $categoryFilter ? '&category=' . $categoryFilter : '' ?>">
                    Siguiente »
                </a>
            <?php endif; ?>

        </div>
    <?php endif; ?>

<?php endif; ?>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
