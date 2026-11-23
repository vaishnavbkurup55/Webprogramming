<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// CREATE
if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO students (roll_no, name, course, email) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $_POST['roll_no'], $_POST['name'], $_POST['course'], $_POST['email']);
    $stmt->execute();
}

// DELETE
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

// UPDATE
if (isset($_POST['update'])) {
    $stmt = $conn->prepare("UPDATE students SET roll_no=?, name=?, course=?, email=? WHERE id=?");
    $stmt->bind_param("ssssi", $_POST['roll_no'], $_POST['name'], $_POST['course'], $_POST['email'], $_POST['id']);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

// FETCH FOR EDIT
$edit_row = null;
if (isset($_GET['edit'])) {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $_GET['edit']);
    $stmt->execute();
    $edit_row = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Record Management</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?> | <a href="logout.php">Logout</a></h2>

    <h3><?= $edit_row ? "Update Student" : "Add Student Record" ?></h3>
    <form method="POST">
        <input type="hidden" name="id" value="<?= $edit_row['id'] ?? '' ?>">
        Roll No: <input type="text" name="roll_no" value="<?= $edit_row['roll_no'] ?? '' ?>" required>
        Name: <input type="text" name="name" value="<?= $edit_row['name'] ?? '' ?>" required>
        Course: <input type="text" name="course" value="<?= $edit_row['course'] ?? '' ?>" required>
        Email: <input type="email" name="email" value="<?= $edit_row['email'] ?? '' ?>" required>
        <button type="submit" name="<?= $edit_row ? 'update' : 'add' ?>">
            <?= $edit_row ? 'Update' : 'Add' ?>
        </button>
    </form>

    <h3>Student Records</h3>
    <table>
        <tr><th>Roll No</th><th>Name</th><th>Course</th><th>Email</th><th>Actions</th></tr>
        <?php
        $res = $conn->query("SELECT * FROM students");
        while ($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['roll_no']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['course']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td>
                <a href="?edit=<?= $row['id'] ?>">Edit</a> |
                <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete record?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
