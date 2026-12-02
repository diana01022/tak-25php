
<?php

require 'database.php';

$id = $_POST['id'] ?? null;
$title = trim($_POST['title'] ?? '');

if (!$id || $title === '') {
    die('Book ID and title are required.');
}

$checkStmt = $pdo->prepare('SELECT id FROM books WHERE id = :id');
$checkStmt->execute(['id' => $id]);

$book = $checkStmt->fetch();

if (!$book) {
    die('Book not found.');
}

$stmt = $pdo->prepare('UPDATE books SET title = :title WHERE id = :id');

$stmt->execute([
    'id' => $id,
    'title' => $title
]);

header('Location: book.php?id=' . urlencode((string) $id) . '&update=success');
exit;
