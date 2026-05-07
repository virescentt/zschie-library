 <!-- --- carousel_filtered.php --- -->

 <section class="my-carousel-wrapper">
    <h2 style="text-align: center; font-size: 30px;">Filtred books</h2>
    <button class="my-carousel-btn prev">&#10094;</button>
    <div class="books_container my-carousel">
        <?php if ($books): ?>
    <?php foreach ($books as $book): ?>
        <div class="my-carousel-item">
            <a class="book" href="/pages/book.php?id=<?= $book["id"] ?>">
                <img src="../<?= htmlspecialchars($book["image_url"]) ?>" alt="">
                <p style="text-align: center; margin-bottom: 0px">"<?= htmlspecialchars($book["title"]) ?>" by <?= htmlspecialchars(string: $book["author"]) ?></p>
            </a>
        </div>;
        <?php endforeach; ?>
    <?php else: ?>
        No books with this filter.
    <?php endif; ?>
    </div>
    <button class="my-carousel-btn next">&#10095;</button>
</section>