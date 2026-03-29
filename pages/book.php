<?php include '../includes/header.inc.php'; ?>

    <?php
    $id = (int)($_GET["id"] ?? 0);
    if ($id <= 0) {
        die("Invalid ID");
    }

    $bookData = makeRequest($conn, "SELECT title, author, genre, publish_year, description, image_url FROM book WHERE id = $id"); 
    $book = $bookData[0];?>

        <div style="display: flex;">
            <!-- COVER -->
            <div class="left-container book">
                <img src="../<?= htmlspecialchars($book['image_url']) ?>" alt="">
            </div>

            <!-- BOOK DATA -->
            <div class="right-container">
                <div>
                    <h1 style="display: flex; align-items: baseline; width: 100%">
                        <span class="pretitle" style="margin-right: 7px;">Title:</span> <?= htmlspecialchars($book['title']) ?>
                        <span
                            style="margin-left: auto; cursor: pointer; text-decoration: underline;"
                            class="pretitle">
                            <a 
                                style="color: #0000FF80" 
                                href='edit_book.php?id=<?=$id?>'>
                                Edit
                            </a>
                        </span>
                    </h1>
                    <h3><p class="pretitle">Author: </p> <?= htmlspecialchars($book['author']) ?></h3>
                    <h3><p class="pretitle">Written year: </p> <?= htmlspecialchars($book['publish_year']) ?></h3>
                </div>

                <h3><p class="pretitle">Genre: </p> <?= htmlspecialchars($book['genre']) ?></h3>
                <div>
                    <h4 class="pretitle">Description</h4>
                    <p><?= htmlspecialchars(substr($book['description'], 0, 255)) ?>
                    <span id="showMore" class="collapse"><?= htmlspecialchars(substr($book['description'], 255)) ?></span>
                    </p>
                    <button style="text-decoration: none;" class="btn btn-link d-block mx-auto <?= (strlen($book['description']) < 255 ? 'd-none' : '') ?>"  data-bs-target="#showMore" data-bs-toggle="collapse" id="toggleShowMoreBtn">Show more</button>
                    <script>
                        const spanBtn = document.getElementById('toggleShowMoreBtn');
                        const restText = document.getElementById('showMore');

                        restText.addEventListener('shown.bs.collapse' , () => {
                            spanBtn.textContent = 'Show less';
                        })
                        restText.addEventListener('hidden.bs.collapse' , () => {
                            spanBtn.textContent = 'Show more';
                        })

                    </script>
                </div>
            </div> <!-- .right-container -->

        </div>
        <button style="padding: 20px" onclick="window.location.href='../../pages/my_books.php';" type="button" class="btn btn-lg btn-primary xxl bookOptionBtn">Read book</button>
        <button data-bs-toggle="modal" data-bs-target="#exampleModal" type="button" class="btn btn-lg btn-danger xxl bookOptionBtn">Delete book</button>

        <?php include '../includes/frontend/modal.php'; ?>

        

    <div style="margin-top: 100px;">
        <?php include '../includes/frontend/homeButtons.php' ?>
    </div>
    
    <!-- <h1>Your book id is <?= $id ?></h1> -->
    

</body>
</html>

<?php include '../includes/footer.inc.php'; ?>
<!-- style="border: 1px grey solid; border-radius: 20px; width: 100%; height: auto;" -->