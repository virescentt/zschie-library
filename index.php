<?php
require 'db.php';

// Логика фильтрации
$where = [];
$params = [];

if (!empty($_GET['author'])) {
    $where[] = "author LIKE :author";
    $params['author'] = '%' . $_GET['author'] . '%';
}
if (!empty($_GET['genre'])) {
    $where[] = "genre LIKE :genre";
    $params['genre'] = '%' . $_GET['genre'] . '%';
}
if (!empty($_GET['year'])) {
    $where[] = "publish_year = :year";
    $params['year'] = $_GET['year'];
}

$sql = "SELECT * FROM books";
if (count($where) > 0) {
    $sql .= " WHERE " . implode(' AND ', $where);
}
$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$books = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Biblioteka</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="mb-4 text-center">System zarządzania książkami</h1>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="author" class="form-control" placeholder="Autor" value="<?= htmlspecialchars($_GET['author'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <input type="text" name="genre" class="form-control" placeholder="Gatunek" value="<?= htmlspecialchars($_GET['genre'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <input type="number" name="year" class="form-control" placeholder="Rok wydania" value="<?= htmlspecialchars($_GET['year'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-secondary w-100">Filtruj</button>
                </div>
            </form>
        </div>
    </div>

    <div class="mb-3">
        <a href="create.php" class="btn btn-success">+ Dodaj nową książkę</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-0">
            <table class="table table-striped table-hover m-0">
                <thead class="table-dark">
                <tr>
                    <th>Okładka</th>
                    <th>ID</th>
                    <th>Tytuł</th>
                    <th>Autor</th>
                    <th>Gatunek</th>
                    <th>Rok wydania</th>
                    <th>Akcje</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td class="align-middle">
                            <?php if (!empty($book['image'])): ?>
                                <img src="uploads/<?= $book['image'] ?>" style="width: 50px; height: 70px; object-fit: cover;" class="rounded">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded" style="width: 50px; height: 70px; font-size: 10px;">Brak</div>
                            <?php endif; ?>
                        </td>
                        <td class="align-middle"><?= $book['id'] ?></td>
                        <td class="align-middle"><?= htmlspecialchars($book['title']) ?></td>
                        <td class="align-middle"><?= htmlspecialchars($book['author']) ?></td>
                        <td class="align-middle"><?= htmlspecialchars($book['genre']) ?></td>
                        <td class="align-middle"><?= $book['publish_year'] ?></td>
                        <td class="align-middle">
                            <a href="view.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-info text-white">Podgląd</a>
                            <a href="edit.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-primary">Edytuj</a>
                            <a href="delete.php?id=<?= $book['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Czy na pewno chcesz usunąć tę książkę?');">Usuń</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (count($books) === 0): ?>
                    <tr><td colspan="7" class="text-center py-4">Brak książek do wyświetlenia.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>