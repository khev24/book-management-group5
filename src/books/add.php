<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$success = false;

// Keeps what the user typed so the form is not emptied after an error.
$old = [
    'title' => '', 'author' => '', 'isbn' => '',
    'category_id' => '', 'year_published' => '', 'quantity' => '',
];

// Categories for the dropdown
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $field => $_) {
        $old[$field] = trim($_POST[$field] ?? '');
    }

    // Server-side validation (shared function in includes/functions.php)
    $errors = validate_book($old);

    // The chosen category must really exist
    if (!$errors && !in_array((int) $old['category_id'], array_map('intval', array_column($categories, 'id')), true)) {
        $errors[] = 'Please choose a category from the list.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO books (title, author, isbn, category_id, year_published, quantity)
                 VALUES (?, ?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                $old['title'],
                $old['author'],
                $old['isbn'],
                (int) $old['category_id'],
                (int) $old['year_published'],
                (int) $old['quantity'],
            ]);
            $success = true;
            $old = array_fill_keys(array_keys($old), '');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') { // UNIQUE isbn
                $errors[] = 'A book with this ISBN already exists.';
            } else {
                throw $e;
            }
        }
    }
}

$pageTitle = 'Add Book';
include __DIR__ . '/../includes/header.php';
?>

<div class="card">
    <h1 class="page-title">Add Book</h1>

    <?php if ($success): ?>
        <div class="alert alert-success">
            Book added. <a href="list.php">View all books</a>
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

    <form id="add-book-form" method="post" action="add.php" novalidate>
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
            <button type="submit" class="btn btn-primary">Save book</button>
            <a href="list.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<script src="/assets/js/validation.js"></script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
