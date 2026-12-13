<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$stmt = $pdo->prepare('
    SELECT b.id, b.title, b.author, b.isbn,
           c.name AS category_name,
           b.year_published, b.quantity
    FROM books b
    LEFT JOIN categories c ON b.category_id = c.id
    ORDER BY b.title
');
$stmt->execute();
$books = $stmt->fetchAll();

$pageTitle = 'Books';
include __DIR__ . '/../includes/header.php';
?>
<h2>Books</h2>
<p><a href="add.php">Add book</a></p>

<?php include __DIR__ . '/../includes/footer.php'; ?> 