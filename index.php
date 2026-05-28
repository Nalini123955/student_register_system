<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students CRUD App</title>
    <link rel="stylesheet" href="styel.css">
</head>
<body>
    <div class="page-header">
        <h1>Students CRUD App</h1>
        <p>Register new students, then edit or delete details below.</p>
    </div>
    <div class="container">
        <div class="form-card">
            <h2>Student Registration</h2>
            <form action="insert.php" method="POST">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Enter Name" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter Email" required>

                <label for="course">Course</label>
                <input type="text" id="course" name="course" placeholder="Enter Course" required>

                <button type="submit">Register Student</button>
            </form>
        </div>

        <div class="table-card">
            <h2>Students Details</h2>
            <table class="students-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query = "SELECT * FROM students ORDER BY id ASC";
                    $result = mysqli_query($conn, $query);
                    if ($result && mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['id']); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['course']); ?></td>
                        <td class="actions-cell">
                            <a class="btn" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                            <a class="btn btn-danger" href="delete.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this student?');">Delete</a>
                        </td>
                    </tr>
                    <?php
                        }
                    } else {
                    ?>
                    <tr>
                        <td colspan="5" class="empty-row">No students registered yet.</td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>