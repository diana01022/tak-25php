
<?php

require './database.php';

$bookAuthorId = $_POST['book-author-id'] ?? null;
$bookId = $_POST['book-id'] ?? null;

if (!$bookAuthorId) {
    die('Author connection ID is missing.');
}

$stmt = $pdo->prepare('SELECT book_id FROM book_authors WHERE id = :id');
$stmt->execute(['id' => $bookAuthorId]);

$connection = $stmt->fetch();

if (!$connection) {
    die('This author is not connected to the book.');
}

if ($bookId && $bookId != $connection['book_id']) {
    die('Invalid book ID.');
}

$bookId = $connection['book_id'];

$deleteStmt = $pdo->prepare('DELETE FROM book_authors WHERE id = :id');
$deleteStmt->execute(['id' => $bookAuthorId]);

header("Location: edit.php?id=" . urlencode((string) $bookId));
exit;
