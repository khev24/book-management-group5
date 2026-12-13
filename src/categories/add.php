<?php
require __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

$errors = [];
$name = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');

    if ($name === '') {
        $errors[] = 'Category name is required.';
    } elseif (mb_strlen($name) > 100) {
        $errors[] = 'Category name must be 100 characters or less.';
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?)');
            $stmt->execute([$name]);
            header('Location: list.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $errors[] = 'That category already exists.';
            } else {
                throw $e;
            }
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2>Add Category</h2>

<?php foreach ($errors as $error): ?>
    <p class="error"><?= e($error) ?></p>
<?php endforeach; ?>

<form method="post">
    <label for="name">Category name</label>
    <input type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>
    <button type="submit">Save</button>
    <a href="list.php">Cancel</a>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>