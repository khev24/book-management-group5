<?php

include __DIR__ . '/../includes/header.php';
?>
<h2>Add Category</h2>

<p class="error"></p>

<form method="post">
    <label for="name">Category name</label>
    <input type="text" id="name" name="name" maxlength="100" required>
    <button type="submit">Save</button>
    <a href="list.php">Cancel</a>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>