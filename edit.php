
<?php

require './database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die('Book ID is missing.');
}

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = :id');
$stmt->execute(['id' => $id]);
$book = $stmt->fetch();

if (!$book) {
    die('Book not found.');
}

$authorsStmt = $pdo->prepare('
    SELECT ba.id, a.first_name, a.last_name
    FROM book_authors ba
    INNER JOIN authors a ON ba.author_id = a.id
    WHERE ba.book_id = :book_id
');

$authorsStmt->execute(['book_id' => $id]);

$allAuthorsStmt = $pdo->prepare('
    SELECT a.id, a.first_name, a.last_name
    FROM authors a
    WHERE NOT EXISTS (
        SELECT 1
        FROM book_authors ba
        WHERE ba.book_id = :book_id
        AND ba.author_id = a.id
    )
    ORDER BY a.last_name, a.first_name
');

$allAuthorsStmt->execute(['book_id' => $id]);
$availableAuthors = $allAuthorsStmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?></title>
</head>
<body>

    <h1>Edit book</h1>

    <form action="update_book.php" method="POST">

        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8'); ?>">

        <label>Book title:</label>
        <input
            type="text"
            name="title"
            value="<?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8'); ?>"
            required
        >

        <br><br>

        <button type="submit">Salvesta</button>

    </form>

    <h3>Current authors:</h3>

    <ul>

    <?php while ($author = $authorsStmt->fetch()) { ?>

        <li>
            <?= htmlspecialchars($author['first_name'], ENT_QUOTES, 'UTF-8'); ?>
            <?= htmlspecialchars($author['last_name'], ENT_QUOTES, 'UTF-8'); ?>

            <form action="remove_author.php" method="POST" style="display:inline;">
                <input type="hidden" name="book-id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8'); ?>">
                <input type="hidden" name="book-author-id" value="<?= htmlspecialchars((string) $author['id'], ENT_QUOTES, 'UTF-8'); ?>">
                <button type="submit">X</button>
            </form>
        </li>

    <?php } ?>

    </ul>

    <h3>Lisa autor:</h3>

    <form action="add_author.php" method="POST">

        <input type="hidden" name="book-id" value="<?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8'); ?>">

        <select name="author-id" required>
            <option value="" selected disabled>Vali autor</option>

            <?php foreach ($availableAuthors as $author) { ?>

                <option value="<?= htmlspecialchars((string) $author['id'], ENT_QUOTES, 'UTF-8'); ?>">
                    <?= htmlspecialchars($author['first_name'] . ' ' . $author['last_name'], ENT_QUOTES, 'UTF-8'); ?>
                </option>

            <?php } ?>

        </select>

        <button type="submit">Salvesta</button>

    </form>

    <br>

    <a href="book.php?id=<?= urlencode((string) $id); ?>">Tagasi raamatu juurde</a>
    <br>
    <a href="index.php">Nimekiri</a>

</body>
</html>
