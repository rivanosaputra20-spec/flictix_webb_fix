<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = getenv('DB_HOST') ?: 'mysql';        // from docker-compose
$DB_USER = getenv('DB_USER') ?: 'root';         // from docker-compose
$DB_PASS = getenv('DB_PASSWORD') ?: 'password'; // from docker-compose
$DB_NAME = getenv('DB_NAME') ?: 'flictix_webb'; // from docker-compose
$DB_PORT = 3306;                                // default MySQL in container

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME, $DB_PORT);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
