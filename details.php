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
        <link rel="stylesheet" type="text/css" href="css/grid.css">
        <link rel="stylesheet" type="text/css" href="css/main.css">
        <title>Books - <?php echo $book['title']; ?></title>
    </head>
    <body>
        <header class="grid-con">
            <h1 class="col-span-4 m-col-span-12 l-col-span-12"><?php echo $book['title']; ?></h1>
        </header>
        <main class="grid-con">
            <div class="col-span-4 m-col-span-5 l-col-span-4">
                <img src="images/<?php echo $book['image']; ?>" alt="<?php echo $book['title']; ?>">
            </div>
            <div class="col-span-4 m-col-span-7 l-col-span-8">
                <p class="author"><?php echo $book['author']; ?></p>
                <p><?php echo $book['synopsis']; ?></p>
                <h2>Genres</h2>
                <ul aria-label="Book Genres">
                    <?php while ($genre = mysqli_fetch_assoc($genresResult)) { ?>
                    <li><?php echo $genre['name']; ?></li>
                    <?php } ?>
                </ul>
                <a href="index.php">Home</a>
            </div>
        </main>
        <script src="main.js"></script>
    </body>
</html>