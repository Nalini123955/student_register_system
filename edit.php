<?php
include 'db.php';
if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_GET['id']);
$query = "SELECT * FROM students WHERE id=$id";
$result = mysqli_query($conn, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    header('Location: index.php');
    exit;
}
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="styel.css">
</head>
<body>
    <div class="container">
        <h1>Edit student</h1>
        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <label>Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" required>
            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" required>
            <label>Course</label>
            <input type="text" name="course" value="<?php echo htmlspecialchars($row['course']); ?>" required>

            <button type="submit" name="update">Update</button>
</form>
</div>

</body>
</html>