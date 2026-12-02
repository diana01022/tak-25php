
<?php

require 'database.php';

$search = $_GET['search'] ?? '';

$sql = 'SELECT id, title FROM books WHERE title LIKE :search';

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'search' => '%' . $search . '%'
]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <a href="add_author.php">Lisa autor</a>

    <form method="GET" action="index.php">
        <input type="text" name="search" placeholder="Otsi raamatut..." value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Otsi</button>
    </form>

    <ul>

<?php while ( $book = $stmt->fetch() ) { ?>

        <li>
            <a href="book.php?id=<?= $book['id']; ?>">
                <?= htmlspecialchars($book['title']); ?>
            </a>
        </li>

<?php } ?>

    </ul>

</body>
</html>
