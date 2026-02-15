<?php include './includes/header.inc.php'?>
<main>
    <section class="index-buttons">
        <h2 style="text-align: center; font-size: 50px;">What's on your mind?</h2>
        <div style="display: flex; align-items: center; justify-content: center; margin: 30px 0 ">
            <button onclick="window.location.href='./add_book.php';" style="margin: 0 10px;" type="button" class="btn btn-lg btn-warning xxl">Add New Book</button>
            <button onclick="window.location.href='./my_books.php';" style="margin: 0 10px;" type="button" class="btn btn-lg btn-dark xxl">My Books</button>
        </div>
    </section>
    <section class="my-carousel-wrapper">
        <h2 style="text-align: center; font-size: 30px;">All Books</h2>
        <button class="my-carousel-btn prev">&#10094;</button>
        <div class="books_container my-carousel">
            <?php
            $res = pg_query($conn, "SELECT id, title, author, image_url FROM book");
            
            if (!$res) {
                die("Query failed: " . pg_last_error($conn));
            }

            while ($row = pg_fetch_assoc($res)) :?>
                <div class="my-carousel-item">
                    <a class="book" href="./book.php?id=<?= $row['id'] ?>">
                        <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="">
                        <p style="text-align: center; margin-bottom: 0px">"<?= htmlspecialchars($row['title']) ?>" by <?= htmlspecialchars(string: $row['author']) ?></p>
                    </a>
                </div>
            <?php endwhile; ?>
        </div>
        <button class="my-carousel-btn next">&#10095;</button>
    </section>
    <section class="">
        <h2 style="text-align: center; font-size: 30px;">Filtered Book List</h2>
        <div class="books_container">
            
        </div>
    </section>
</main>

<?php include './includes/footer.inc.php'?>