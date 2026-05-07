<?php
include '../includes/dbh.inc.php';

$allowedTypes = ['image/jpeg', 'image/png'];
$targetDir = '../img/';
$targetFilePath = null;

$title = $_POST['title'];
$author = $_POST['author'];
$genre = $_POST['genre'];
$publish_year = $_POST['publish_year'];
$description = $_POST['description'] ?? null;

$columns = ['title', 'author', 'genre', 'publish_year'];
$values  = [$title,$author,$genre,$publish_year];


if (!empty($description)) {
    $columns[] = 'description';
    $values[] = $description;
}

if (!empty($_FILES['cover']['name']) && in_array($_FILES['cover']['type'], $allowedTypes)) {
    $extension = pathinfo($_FILES["cover"]["name"], PATHINFO_EXTENSION);
    $uniqueName = bin2hex(random_bytes(16)) . '.' . $extension;
    $targetFilePath = $targetDir . $uniqueName;
    move_uploaded_file($_FILES['cover']['tmp_name'], $targetFilePath);
    $columns[] = 'image_url';
    $values[] = $targetFilePath;
}

// Генерация плейсхолдеров $1, $2, ...
$placeholders = [];
foreach ($values as $i => $_) {
    $placeholders[] = '$' . ($i+1);
}

$query = "
    INSERT INTO book(" . implode(',', $columns) . ")
    VALUES (" . implode(',', $placeholders) . ")
";

$res = pg_query_params($conn, $query, $values);

if ($res) {
    echo "
    <div style='align-items: center;'>
        <h1>Book is added!</h1>
        <a href='/index.php'>
            <h2>⬅ Back home</h2>
        </a>
        <a href=''>
            <h2>View your library</h2>
        </a>
    </div>

    ";
} else {
    echo "Error: " . pg_last_error($conn);
}