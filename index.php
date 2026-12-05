<?php

require_once __DIR__ . '/includes/scripts/database.php';

$connection = getConnection();
$queryResult = mysqli_query($connection, 'SELECT * FROM books;');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="main.css">
    <title>Book Listing</title>
</head>
<body>
    <header>
        <h1>Books</h1>
    </header>
    <main>
        <h2>Book List</h2>
            <ul>
                <?php while ($book = mysqli_fetch_array($queryResult)): ?>
                <li>
                    <article>
                        <h3>
                            <a href="details.php?id=<?php echo $book['id']; ?>">
                                <?php echo $book['title']; ?>
                            </a>
                        </h3>
                        <p><?php echo $book['author']; ?></p>
                        <img src="<?php echo $book['image']; ?>" alt="<?php echo $book['title']; ?>">
                        <p><?php echo $book['short_description']; ?></p>
                    </article>
                </li>
                <?php endwhile; ?>   
            </ul> 
    </main>
    <footer>

    </footer>
    <script src="main.js"></script>        
</body>
</html>