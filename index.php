<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();
$queryResult = mysqli_query($connection, 'SELECT * FROM books;');

?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" type="text/css" href="css/grid.css">
        <link rel="stylesheet" type="text/css" href="css/main.css">
        <title>Books</title>
    </head>
    <body>
        <header class="grid-con">
            <h1 class="col-span-4 m-col-span-12">Books</h1>
        </header>
        <main class="grid-con">
            <h2 class="col-span-4 m-col-span-12">Book List</h2>
            <ul class="col-span-4 m-col-span-12 grid-con" aria-label="Book List">
                <?php while ($book = mysqli_fetch_array($queryResult)): ?>
                <li class="col-span-4 m-col-span-6">
                    <article>
                        <h3>
                            <a href="details.php?id=<?php echo $book['id']; ?>">
                                <?php echo $book['title']; ?>
                            </a>
                        </h3>
                        <p class="author"><?php echo $book['author']; ?></p>
                        <img src="images/<?php echo $book['image']; ?>" alt="<?php echo $book['title']; ?>">
                        <p><?php echo $book['short_description']; ?></p>
                    </article>
                </li>
                <?php endwhile; ?>
            </ul>
        </main>
        <script src="main.js"></script>
    </body>
</html>