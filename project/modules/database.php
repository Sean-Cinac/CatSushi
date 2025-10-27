<?php
$servername = 'db_server';
$port = 3306;
$username = 'catsushi';
$password = 'root';
$dbname = 'CatSushi';

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>