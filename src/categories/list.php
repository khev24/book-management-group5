<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$stmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$stmt->execute();
$categories = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<div class="page-head">
    <h2>Categories</h2>
    <a class="btn btn-primary" href="add.php">Add category</a>
</div>

<?php if (!$categories): ?>
    <p class="empty">No categories found.</p>
<?php else: ?>
    <div class="table-wrap">
    <table>
        <thead>
            <tr><th>ID</th><th>Name</th></tr>
        </thead>
        <tbody>
        <?php foreach ($categories as $c): ?>
            <tr>
                <td><?= e($c['id']) ?></td>
                <td><?= e($c['name']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </div>
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>