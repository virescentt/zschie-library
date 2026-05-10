<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$error = '';

// Получаем текущие данные книги
$stmt = $pdo->prepare("SELECT * FROM books WHERE id = :id");
$stmt->execute(['id' => $id]);
$book = $stmt->fetch();

if (!$book) {
    die("Nie znaleziono książki.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $year = (int)$_POST['publish_year'];

    // По умолчанию оставляем старую картинку
    $imageName = $book['image'];

    if (empty($title) || empty($author)) {
        $error = "Tytuł i autor są wymagane!";
    } elseif ($year < 1500 || $year > 2025) {
        $error = "Rok wydania musi być w przedziale 1500 - 2025!";
    } else {
        // Если была загружена новая картинка
        if (!empty($_FILES['image']['name'])) {
            $targetDir = "uploads/";
            $fileName = time() . '_' . basename($_FILES["image"]["name"]);
            $targetFilePath = $targetDir . $fileName;
            $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

            $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
            if (in_array(strtolower($fileType), $allowTypes)) {
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                    // Удаляем старую картинку, если она была
                    if (!empty($book['image']) && file_exists("uploads/" . $book['image'])) {
                        unlink("uploads/" . $book['image']);
                    }
                    $imageName = $fileName;
                } else {
                    $error = "Błąd podczas przesyłania nowej okładki.";
                }
            } else {
                $error = "Dozwolone są tylko pliki JPG, JPEG, PNG, GIF, WEBP.";
            }
        }
    }

    if (!$error) {
        $sql = "UPDATE books SET title = ?, author = ?, genre = ?, description = ?, publish_year = ?, image = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $author, $genre, $description, $year, $imageName, $id]);

        header("Location: index.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Edytuj książkę</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="m-0">Edytuj książkę</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Tytuł *</label>
                            <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($book['title']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Autor *</label>
                            <input type="text" name="author" class="form-control" value="<?= htmlspecialchars($book['author']) ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gatunek</label>
                            <input type="text" name="genre" class="form-control" value="<?= htmlspecialchars($book['genre']) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rok wydania</label>
                            <input type="number" name="publish_year" class="form-control" min="1500" max="2025" value="<?= $book['publish_year'] ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Opis</label>
                            <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($book['description'] ?? '') ?></textarea>
                        </div>

                        <div class="mb-3 border p-3 rounded bg-light">
                            <label class="form-label d-block">Aktualna okładka:</label>
                            <?php if (!empty($book['image'])): ?>
                                <img src="uploads/<?= $book['image'] ?>" class="mb-2 rounded shadow-sm" style="max-height: 150px;">
                            <?php else: ?>
                                <p class="text-muted">Brak obrazka</p>
                            <?php endif; ?>

                            <label class="form-label mt-2">Zmień okładkę (zostaw puste, aby zachować obecną)</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-primary">Zapisz zmiany</button>
                        <a href="index.php" class="btn btn-secondary">Powrót</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>