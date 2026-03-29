<?php
$host = 'aws-1-eu-west-1.pooler.supabase.com';
$port = '5432';
$dbname = 'postgres';
$user = 'postgres.cyikqrctdaqxzdrhiluj';
$password = '150k230744598945';

$conn = pg_connect("host=$host port=$port dbname=$dbname user=$user password=$password sslmode=require");

if (!$conn) {
    die("Connection failed");
}

$FULL_PATH = 'http://localhost:5000/';

function makeRequest($conn, $customPgQuery = "SELECT * FROM book", $params = []) {
    $res = pg_query_params($conn, $customPgQuery, $params);
            
    if (!$res) {
        die("Query failed: " . pg_last_error($conn));
    }

    return pg_fetch_all($res);
}

?>