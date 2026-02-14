<?php include 'includes/dbh.inc.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library</title>
    <link rel="stylesheet" href="./styles/styles.css">
    <link rel="stylesheet" href="./styles/carousel.css">
    <style>
    </style>
</head>
<body>
    <div style="background-color: white; box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19)">
        <header style="background-color: chocolate; padding: 0 40px; display: flex; align-items: center; gap: 50px">
            <h1 style="font-size: 40px;color: white">Book Library</h1>
            <nav>
                <input style="padding-left: 10px; width: 300px; height: 30px; border: 1px solid white; border-radius: 20px" type="text" placeholder="Search for a book...">
            </nav>
        </header>
        <main>
            <h2>Book List</h2>
            <div class="carousel-wrapper">
            <button class="carousel-btn prev">&#10094;</button>
            <div class="books_container carousel">
                <?php
                $res = pg_query($conn, "SELECT id, title, author, image_url FROM book");
                
                if (!$res) {
                    die("Query failed: " . pg_last_error($conn));
                }

                while ($row = pg_fetch_assoc($res)) :?>
                    <div class="carousel-item">
                        <a class="book" href="./book.php?id=<?= $row['id'] ?>">
                            <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="">
                            <p>"<?= htmlspecialchars($row['title']) ?>" by <?= htmlspecialchars(string: $row['author']) ?></p>
                        </a>
                    </div>
                <?php endwhile; ?>
            </div>
            <button class="carousel-btn next">&#10095;</button>
            </div>
        </main>
        <footer style="background-color: chocolate; padding: 0 40px; display: flex; align-items: center; gap: 50px">
            <h4 style="color: white">Author: <u>Polina Mironenko</u></h4>
        </footer>
    </div>
    <script type="module" src="carousel.js"></script>
</body>
</html>
