<!-- delete_book.services.php -->
<?php
    include '../includes/dbh.inc.php';
    function deleteBook($conn, $id) {
        $id = (int)$id;
        $request = "DELETE FROM book WHERE id = $id";
        return makeRequest($conn, $request);
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)($_POST['id'] ?? 0);
        $message = $_POST['message'] ?? '';

        if ($id > 0) {
            deleteBook($conn, $id);
        }

        header("Location: /index.php?message=" . urlencode($message));
    exit;
}