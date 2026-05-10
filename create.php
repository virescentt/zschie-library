<?php
require 'db.php';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $genre = trim($_POST['genre']);
    $description = trim($_POST['description']);
    $year = (int)$_POST['publish_year'];

    $imageName = null;

    // Логика загрузки картинки
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "uploads/";
        $fileName = time() . '_' . basename($_FILES["image"]["name"]); // Уникальное имя
        $targetFilePath = $targetDir . $fileName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        $allowTypes = array('jpg', 'png', 'jpeg', 'gif', 'webp');
        if (in_array(strtolower($fileType), $allowTypes)) {
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFilePath)) {
                $imageName = $fileName;
            } else {
                $error = "Błąd podczas przesyłania pliku.";
            }
        } else {
            $error = "Tylko pliki JPG, JPEG, PNG, GIF, WEBP są dozwolone.";
        }
    }

    if (!$error) {
        $sql = "INSERT INTO books (title, author, genre, description, publish_year, image) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$title, $author, $genre, $description, $year, $imageName]);
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Dodaj książkę</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h4 class="m-0">Dodaj nową książkę</h4>
                </div>
                <div class="card-body">
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= $error ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label class="form-label">Tytuł *</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Autor *</label>
                            <input type="text" name="author" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gatunek</label>
                            <input type="text" name="genre" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rok wydania</label>
                            <input type="number" name="publish_year" class="form-control" min="1500" max="2026" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Opis</label>
                            <textarea name="description" class="form-control" rows="4" placeholder="Wpisz opis książki..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Okładka</label>
                            <input type="file" name="image" class="form-control" accept="image/*">
                        </div>

                        <button type="submit" class="btn btn-success">Zapisz</button>
                        <a href="index.php" class="btn btn-secondary">Powrót</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>