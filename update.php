<?php
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    $query = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    if (!mysqli_query($conn, $query)) {
        die('Update failed: ' . mysqli_error($conn));
    }
    mysqli_close($conn);
    header('Location: index.php');
    exit;
}
?>