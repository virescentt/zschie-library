<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM books WHERE id = ?");
$stmt->execute([$_GET['id']]);
$book = $stmt->fetch();

if (!$book) {
    die("Książka nie istnieje.");
}

// Логика для текста (свернуть/развернуть)
$rawDescription = $book['description'] ?? 'Brak opisu.';
$fullDesc = nl2br(htmlspecialchars($rawDescription));
$isLong = mb_strlen($rawDescription, 'UTF-8') > 200;

if ($isLong) {
    $shortDesc = nl2br(htmlspecialchars(mb_substr($rawDescription, 0, 200, 'UTF-8'))) . '...';
} else {
    $shortDesc = $fullDesc;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($book['title']) ?> - Podgląd</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .book-cover { width: 100%; max-width: 300px; height: auto; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .no-image { width: 100%; max-width: 300px; height: 400px; background: #e9ecef; display: flex; align-items: center; justify-content: center; color: #6c757d; border-radius: 8px; }
        .toggle-btn { cursor: pointer; color: #0d6efd; text-decoration: underline; font-size: 0.9em; background: none; border: none; padding: 0; margin-top: 5px; }
        .toggle-btn:hover { color: #0a58ca; }
    </style>
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="card shadow">
        <div class="row g-0">
            <div class="col-md-4 p-4 text-center">
                <?php if (!empty($book['image']) && file_exists('uploads/' . $book['image'])): ?>
                    <img src="uploads/<?= $book['image'] ?>" class="book-cover" alt="Okładka">
                <?php else: ?>
                    <div class="no-image border mx-auto"><span>Brak okładki</span></div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <div class="card-body mt-3">
                    <h1 class="card-title"><?= htmlspecialchars($book['title']) ?></h1>
                    <h5 class="text-muted">Autor: <?= htmlspecialchars($book['author']) ?></h5>
                    <hr>
                    <p class="mb-1"><strong>Gatunek:</strong> <span class="badge bg-secondary"><?= htmlspecialchars($book['genre']) ?></span></p>
                    <p class="mb-3"><strong>Rok wydania:</strong> <?= $book['publish_year'] ?></p>

                    <p class="mb-1"><strong>Opis:</strong></p>

                    <div class="description-box bg-white p-3 rounded border">
                        <div id="descShort" style="display: block;">
                            <p class="text-secondary mb-0"><?= $shortDesc ?></p>
                            <?php if ($isLong): ?>
                                <button type="button" style="text-decoration-line: none" class="toggle-btn" onclick="toggleDesc()">Czytaj więcej️</button>
                            <?php endif; ?>
                        </div>

                        <div id="descFull" style="display: none;">
                            <p class="text-secondary mb-0"><?= $fullDesc ?></p>
                            <button type="button" style="text-decoration-line: none" class="toggle-btn" onclick="toggleDesc()">Zwiń opis</button>
                        </div>
                    </div>

                    <div class="mt-4">
                        <a href="index.php" class="btn btn-outline-secondary">← Powrót do listy</a>
                        <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-primary">Edytuj książkę</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Простой скрипт для переключения видимости блоков
    function toggleDesc() {
        var shortDesc = document.getElementById('descShort');
        var fullDesc = document.getElementById('descFull');

        if (shortDesc.style.display === 'none') {
            shortDesc.style.display = 'block';
            fullDesc.style.display = 'none';
        } else {
            shortDesc.style.display = 'none';
            fullDesc.style.display = 'block';
        }
    }
</script>

</body>
</html>