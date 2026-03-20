<?php
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'user-list-app';

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("MySQL connection failed: " . mysqli_connect_error());
}
?>
