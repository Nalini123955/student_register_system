<?php
include 'db.php';
if (!isset($_GET['id'])) {
	header('Location: index.php');
	exit;
}

$id = intval($_GET['id']);
$query = "DELETE FROM students WHERE id=$id";
if (!mysqli_query($conn, $query)) {
	die('Delete failed: ' . mysqli_error($conn));
}
mysqli_close($conn);
header('Location: index.php');
exit;
?>
 