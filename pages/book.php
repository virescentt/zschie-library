<?php include '../includes/header.inc.php'; ?>

    <?php
    $id = (int)($_GET["id"] ?? 0);
    if ($id <= 0) {
        die("Invalid ID");
    }

    $bookData = makeRequest($conn, "SELECT title, author, genre, publish_year, description, image_url FROM book WHERE id = $id"); ?>

    <?php foreach ($bookData as $row): ?>
        <div style="display: flex;">
            <div class="left-container book">
                <img src="../<?= htmlspecialchars($row['image_url']) ?>" alt="">
            </div>

            <div class="right-container">
                <div>
                    <h1 style="display: flex; align-items: baseline; width: 100%">
                        <span class="pretitle" style="margin-right: 7px;">Title:</span> <?= htmlspecialchars($row['title']) ?>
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
                    <h3><p class="pretitle">Author: </p> <?= htmlspecialchars($row['author']) ?></h3>
                    <h3><p class="pretitle">Written year: </p> <?= htmlspecialchars($row['publish_year']) ?></h3>
                </div>

                <h3><p class="pretitle">Genre: </p> <?= htmlspecialchars($row['genre']) ?></h3>
                <div>
                    <h4 class="pretitle">Description</h4>
                    <p ><?= htmlspecialchars($row['description']) ?></p>
                </div>
            
            </div>
        </div>
    <?php endforeach; ?>
    <div style="margin-top: 100px;">
        <?php include '../includes/frontend/homeButtons.php' ?>
    </div>
    
    <!-- <h1>Your book id is <?= $id ?></h1> -->
    
</body>
</html>

<?php include '../includes/footer.inc.php'; ?>
<!-- style="border: 1px grey solid; border-radius: 20px; width: 100%; height: auto;" -->