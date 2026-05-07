<?php global $conn;
include 'includes/header.inc.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
</head>
<body>
    <?php
    $id = (int)($_GET["id"] ?? 0);
    if ($id <= 0) {
        die("Invalid ID");
    }

    $bookData = makeRequest("SELECT title, author, genre, publish_year, description, image_url FROM book WHERE id = $id"); ?>

    <?php foreach ($bookData as $row): ?>
        <div style="display: flex;">
            <div class="left-container book">
                <img src="<?= htmlspecialchars($row['image_url']) ?>" alt="">
            </div>

            <div class="right-container">
                <div>
                    <h1><?= htmlspecialchars($row['title']) ?></h1>
                    <p><?= htmlspecialchars($row['publish_year']) ?></p>
                </div>

                <h3><?= htmlspecialchars($row['author']) ?></h3>
                <h3><?= htmlspecialchars($row['genre']) ?></h3>
                <p><?= htmlspecialchars($row['description']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>

    <h1>Your book id is <?= $id ?></h1>
    
</body>
</html>

<?php include 'includes/footer.inc.php'; ?>