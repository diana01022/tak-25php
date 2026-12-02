
<?php

require './database.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $bookId = $_POST['book-id'] ?? null;
    $authorId = $_POST['author-id'] ?? null;

    if ($bookId && $authorId) {

        $bookStmt = $pdo->prepare('SELECT id FROM books WHERE id = :id');
        $bookStmt->execute(['id' => $bookId]);

        $authorStmt = $pdo->prepare('SELECT id FROM authors WHERE id = :id');
        $authorStmt->execute(['id' => $authorId]);

        if (!$bookStmt->fetch() || !$authorStmt->fetch()) {
            $message = 'Book or author not found.';
        } else {

            $checkStmt = $pdo->prepare('
                SELECT id FROM book_authors
                WHERE book_id = :book_id AND author_id = :author_id
            ');

            $checkStmt->execute([
                'book_id' => $bookId,
                'author_id' => $authorId
            ]);

            if ($checkStmt->fetch()) {
                $message = 'This author is already connected to this book.';
            } else {

                $insertStmt = $pdo->prepare('
                    INSERT INTO book_authors (book_id, author_id)
                    VALUES (:book_id, :author_id)
                ');

                $insertStmt->execute([
                    'book_id' => $bookId,
                    'author_id' => $authorId
                ]);

                header('Location: edit.php?id=' . urlencode((string) $bookId));
                exit;
            }
        }

    } else {

        $first_name = trim($_POST['first_name'] ?? '');
        $last_name = trim($_POST['last_name'] ?? '');

        if ($first_name === '' || $last_name === '') {
            $message = 'Please fill in both fields.';
        } else {

            try {
                $sql = 'INSERT INTO authors (first_name, last_name)
                        VALUES (:first_name, :last_name)';

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    'first_name' => $first_name,
                    'last_name' => $last_name
                ]);

                $message = 'Author added successfully.';

            } catch (PDOException $e) {
                $message = 'Could not add the author. Please try again.';
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add author</title>
</head>
<body>

    <h1>A new author</h1>

    <p><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>

    <form method="POST" action="add_author.php">

        <label>First name:</label>
        <input type="text" name="first_name" required>

        <br><br>

        <label>Last name:</label>
        <input type="text" name="last_name" required>

        <br><br>

        <button type="submit">Add author</button>

    </form>

    <a href="index.php">Back to books</a>

</body>
</html>
