<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$success = false;
$notFound = false;
$old = [];

// 1. Read the id from the link and check that it is a number
$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
    $notFound = true;
}

// 2. Get that book. If it does not exist, show "Book not found"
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

// Categories for the dropdown
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

if (!$notFound && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim($_POST[$field] ?? '');
    }

    // 4. Check the input with validate_book()
    $errors = validate_book($old);

    // The chosen category must really exist
    if (!$errors && !in_array((int) $old['category_id'], array_map('intval', array_column($categories, 'id')), true)) {
        $errors[] = 'Please choose a category from the list.';
    }

    // Then UPDATE ... WHERE id = ?
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE books
                 SET title = ?, author = ?, isbn = ?, category_id = ?, year_published = ?, quantity = ?
                 WHERE id = ?'
            );
            $stmt->execute([
                $old['title'],
                $old['author'],
                $old['isbn'],
                (int) $old['category_id'],
                (int) $old['year_published'],
                (int) $old['quantity'],
                $id,
            ]);
            $success = true;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // UNIQUE isbn
                $errors[] = 'A book with this ISBN already exists.';
            } else {
                throw $e;
            }
        }
    }
}

if ($notFound) {
    http_response_code(404);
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

        <?php if ($success): ?>
            <div class="alert alert-success">
                Book updated. <a href="list.php">View all books</a>
            </div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form id="add-book-form" method="post" action="edit.php?id=<?= e($id) ?>" novalidate>
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" maxlength="200" value="<?= e($old['title']) ?>">
                <div class="error-text"></div>
            </div>

            <div class="form-group">
                <label for="author">Author</label>
                <input type="text" id="author" name="author" maxlength="150" value="<?= e($old['author']) ?>">
                <div class="error-text"></div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="isbn">ISBN <span class="hint">(max 20 characters)</span></label>
                    <input type="text" id="isbn" name="isbn" maxlength="20" value="<?= e($old['isbn']) ?>">
                    <div class="error-text"></div>
                </div>

                <div class="form-group">
                    <label for="category_id">Category</label>
                    <select id="category_id" name="category_id">
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= e($cat['id']) ?>"
                                <?= (string) $cat['id'] === $old['category_id'] ? 'selected' : '' ?>>
                                <?= e($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="error-text"></div>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="year_published">Year published</label>
                    <input type="number" id="year_published" name="year_published" value="<?= e($old['year_published']) ?>">
                    <div class="error-text"></div>
                </div>

                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="0" value="<?= e($old['quantity']) ?>">
                    <div class="error-text"></div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update book</button>
                <a href="list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

        <script src="/assets/js/validation.js"></script>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
