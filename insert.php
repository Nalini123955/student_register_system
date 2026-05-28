<?php
include 'db.php';

$name = mysqli_real_escape_string($conn, $_POST['name']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$course = mysqli_real_escape_string($conn, $_POST['course']);

$sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
if (mysqli_query($conn, $sql)) {
    mysqli_close($conn);
    header('Location: index.php');
    exit;
} else {
    $err = mysqli_error($conn);
    mysqli_close($conn);
    die('Insert failed: ' . $err);
}
?>