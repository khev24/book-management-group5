<?php
require_once __DIR__ . '/functions.php';

// Shared page header. Set $pageTitle before including this file.
$pageTitle = $pageTitle ?? 'Book Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="/index.php">Book Management</a>
        <nav class="nav">
            <a href="/index.php">Home</a>
            <a href="/books/list.php">Books</a>
            <a href="/books/add.php">Add Book</a>
            <a href="/categories/list.php">Categories</a>
        </nav>
    </div>
</header>
<main class="container">