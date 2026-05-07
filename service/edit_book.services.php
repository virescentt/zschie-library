<?php
include '../includes/dbh.inc.php';


// Получаем и валидируем ID
$book_id = filter_input(INPUT_POST, 'book_id', FILTER_VALIDATE_INT);
if (!$book_id || $book_id <= 0) {
    die("Invalid book ID");
}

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

// Добавляем ID в массив значений (последним)
$values[] = $book_id;

$setParts = [];
foreach ($columns as $index => $column) {
    $setParts[] = "$column = $" . ($index + 1);
}

// Формируем запрос - ID будет последним параметром
$query = "UPDATE book SET " . implode(', ', $setParts) . " WHERE id = $" . count($values);

$res = pg_query_params($conn, $query, $values);

if ($res) {
    echo "
    <div style='align-items: center;'>
        <h1>Book has been edited!</h1>
        <a href='/index.php'>
            <h2>⬅ Back home</h2>
        </a>
        <a href='/pages/book.php?id=$book_id'>
            <h2>⬅ Back to the book</h2>
        </a>
        <a href=''>
            <h2>View your library</h2>
        </a>
    </div>

    ";
} else {
    echo "Error: " . pg_last_error($conn);
}