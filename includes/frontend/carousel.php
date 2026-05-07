 
 
 <section class="my-carousel-wrapper">
    <h2 style="text-align: center; font-size: 30px;">All Books</h2>
    <button class="my-carousel-btn prev">&#10094;</button>
    <div class="books_container my-carousel">
        <?php
        $res = pg_query($conn, "SELECT id, title, author, genre, publish_year, image_url FROM book");
        
        if (!$res) {
            die("Query failed: " . pg_last_error($conn));
        }

        while ($row = pg_fetch_assoc($res)) :?>
            <div class="my-carousel-item">
                <a class="book" href="/pages/book.php?id=<?= $row['id'] ?>">
                    <img src="<?='../' . htmlspecialchars($row['image_url']) ?>">
                    <p style="text-align: center; margin-bottom: 0px">"<?= htmlspecialchars($row['title']) ?>" by <?= htmlspecialchars(string: $row['author']) ?></p>
                </a>
            </div>
        <?php endwhile; ?>
    </div>
    <button class="my-carousel-btn next">&#10095;</button>
</section>