<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "student_db";
$port = 3307;

$conn = mysqli_connect($servername, $username, $password, $database, $port);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>