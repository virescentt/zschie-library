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

?>