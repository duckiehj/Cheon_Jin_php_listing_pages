<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();

$id = $_GET['id'] ?? null;

if ($id === null) {
    http_response_code(404);
    echo '<a href="index.php">Go home</a>';
    exit('Error! Book not found');
}

$queryResult = mysqli_query($connection, 'SELECT * FROM books WHERE id = ' . $id . ';');
$book = mysqli_fetch_assoc($queryResult);

if (!$book) {
    http_response_code(404);
    echo '<a href="index.php">Go home</a><br>';
    exit('Error! Book not found');
}

$bookId = $book['id'];
$genresResult = mysqli_query($connection, 'SELECT genres.* FROM genres JOIN books_genres ON genres.id = books_genres.genre_id WHERE books_genres.book_id = ' . $bookId . ';');

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="main.css">
        <title>Books - <?php echo $book['title']; ?></title>
    </head>
    <body>
        <header>
            <h1><?php echo $book['title']; ?></h1>
        </header>
        <main>
            <p><?php echo $book['author']; ?></p>
            <img src="<?php echo $book['image']; ?>" alt="<?php echo $book['title']; ?>">
            <p><?php echo $book['synopsis']; ?></p>
            <h2>Genres</h2>
            <ul>
                <?php while ($genre = mysqli_fetch_assoc($genresResult)) { ?>
                <li><?php echo $genre['name']; ?></li>
                <?php } ?>
            </ul>
        </main>
        <footer>
            <a href="index.php">Home</a>
        </footer>
        <script src="main.js"></script>
    </body>
</html>