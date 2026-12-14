<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$success = false;
$notFound = false;
$old = [];

// Read the id from the link and check that it is a number
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    $notFound = true;
}

// Get that book. If it does not exist, show "Book not found"
if (!$notFound) {
    $stmt = $pdo->prepare(
        'SELECT title, author, isbn, category_id, year_published, quantity
         FROM books WHERE id = ?'
    );
    $stmt->execute([$id]);
    $book = $stmt->fetch();

    if (!$book) {
        $notFound = true;
    } else {
        foreach ($book as $field => $value) {
            $old[$field] = (string) $value;
        }
    }
}

$pageTitle = 'Edit Book';
include __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h1 class="page-title">Edit Book</h1>

    <?php if ($notFound): ?>
        <div class="alert alert-error">
            Book not found. <a href="list.php">Back to all books</a>
        </div>
    <?php else: ?>

        <p>Editing: <?= e($old['title']) ?></p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>