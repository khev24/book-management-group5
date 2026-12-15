<?php
$pageTitle = 'Book Management System';
require __DIR__ . '/includes/header.php';
?>

<section class="hero">
    <h1>Book Management System for Librarians</h1>
    <p>Keep a record of the library's books: add, view, search, update and delete them.</p>
    <div class="actions">
        <a class="btn btn-primary" href="/books/list.php">View Books</a>
        <a class="btn btn-secondary" href="/books/add.php">Add a Book</a>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
