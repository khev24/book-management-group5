<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$q = trim($_GET['q'] ?? '');
$category_id = $_GET['category_id'] ?? '';

$catStmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
$categories = $catStmt->fetchAll();

$where = [];
$params = [];

if ($q !== '') {
    $where[] = '(b.title LIKE ? OR b.author LIKE ?)';
    $params[] = "%$q%";
    $params[] = "%$q%";
}

if ($category_id !== '') {
    $where[] = 'b.category_id = ?';
    $params[] = $category_id;
}

$sql = '
    SELECT b.id, b.title, b.author, b.isbn,
           c.name AS category_name,
           b.year_published, b.quantity
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
';

if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}

$sql .= ' ORDER BY b.title';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();

$pageTitle = 'Books';
include __DIR__ . '/../includes/header.php';
?>
<h2>Books</h2>
<p><a href="add.php">Add book</a></p>

<form method="GET">
    <input type="text" name="q" placeholder="Search title or author" value="<?= e($q) ?>">
    <select name="category_id">
        <option value=""<?= $category_id === '' ? ' selected' : '' ?>>All categories</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= e($cat['id']) ?>"<?= (string)$category_id === (string)$cat['id'] ? ' selected' : '' ?>><?= e($cat['name']) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit">Search</button>
    <a href="list.php">Clear</a>
</form>

<?php if (!$books): ?>
    <p>No books found.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>ISBN</th>
                <th>Category</th>
                <th>Year</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($books as $book): ?>
            <tr>
                <td><?= e($book['title']) ?></td>
                <td><?= e($book['author']) ?></td>
                <td><?= e($book['isbn']) ?></td>
                <td><?= e($book['category_name']) ?></td>
                <td><?= e($book['year_published']) ?></td>
                <td><?= e($book['quantity']) ?></td>
                <td>
                    <a href="edit.php?id=<?= e($book['id']) ?>">Edit</a>
                    <form method="POST" action="delete.php" class="delete-form" style="display:inline">
                    <input type="hidden" name="id" value="<?= e($book['id']) ?>">
                    <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>