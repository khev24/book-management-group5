<?php
// Shared helper functions. Load with:
// require_once _DIR_ . '/../includes/functions.php';

// Makes text safe to display in HTML (stops XSS).
function e($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Checks the book form input. Returns a list of error messages.
// An empty list means the input is valid.
function validate_book(array $data): array
{
    $errors = [];

    $title  = trim($data['title'] ?? '');
    $author = trim($data['author'] ?? '');
    $isbn   = trim($data['isbn'] ?? '');

    if ($title === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($title) > 200) {
        $errors[] = 'Title must be 200 characters or less.';
    }

    if ($author === '') {
        $errors[] = 'Author is required.';
    } elseif (mb_strlen($author) > 150) {
        $errors[] = 'Author must be 150 characters or less.';
    }

    if ($isbn === '') {
        $errors[] = 'ISBN is required.';
    } elseif (mb_strlen($isbn) > 20) {
        $errors[] = 'ISBN must be 20 characters or less.';
    }

    $category = filter_var($data['category_id'] ?? '', FILTER_VALIDATE_INT);
    if ($category === false || $category < 1) {
        $errors[] = 'Please choose a category.';
    }

    $year = filter_var($data['year_published'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => (int) date('Y')],
    ]);
    if ($year === false) {
        $errors[] = 'Year must be a whole number from 1 to ' . date('Y') . '.';
    }

    $quantity = filter_var($data['quantity'] ?? '', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0],
    ]);
    if ($quantity === false) {
        $errors[] = 'Quantity must be a whole number, 0 or more.';
    }

    return $errors;
}