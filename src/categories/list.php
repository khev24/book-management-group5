<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$stmt = $pdo->prepare('SELECT id, name FROM categories ORDER BY name');
$stmt->execute();
$categories = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h2>Categories</h2>
<p><a href="add.php">Add category</a></p>

<?php if (!$categories): ?>
    <p>No categories found.</p>
<?php else: ?>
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
<?php endif; ?>
<?php include __DIR__ . '/../includes/footer.php'; ?>