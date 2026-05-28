<?php
$servername = "localhost";
$username = "root";
$password = "";
$port = 3307;

// Connect without selecting database first
$conn = mysqli_connect($servername, $username, $password, "", $port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS student_db";
if (!mysqli_query($conn, $sql)) {
    die("Database creation failed: " . mysqli_error($conn));
}

// Select database
mysqli_select_db($conn, 'student_db');

// Create table
$sql = "CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (!mysqli_query($conn, $sql)) {
    die("Table creation failed: " . mysqli_error($conn));
}

echo "Database 'student_db' and table 'students' are ready.";

mysqli_close($conn);
?>