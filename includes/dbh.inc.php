<?php
$host = 'localhost';
$dbname = 'library_zschie';
$user = 'root';
$password = '';


$conn = new mysqli($host, $user, $password, $dbname);

if ($conn -> connect_error) {
    die("Connection failed");
}

function makeRequest($query = "SELECT * FROM book") {
    global $conn;

    $res = $conn->query($query);

    if (!$res) {
        die("Query failed: " . $conn->error);
    }

    return $res->fetch_all(MYSQLI_ASSOC);
}
?>