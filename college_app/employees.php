<?php
include 'db.php';

// Add Employee
if (isset($_POST['add'])) {
    $stmt = $conn->prepare("INSERT INTO employees (emp_code, name, designation, salary) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("sssd", $_POST['emp_code'], $_POST['name'], $_POST['designation'], $_POST['salary']);
    $stmt->execute();
}

// Delete Employee
if (isset($_GET['delete'])) {
    $stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
    $stmt->bind_param("i", $_GET['delete']);
    $stmt->execute();
    header("Location: employees.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 70%; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>Employee Management System</h2>
    <form method="POST">
        Emp Code: <input type="text" name="emp_code" required>
        Name: <input type="text" name="name" required>
        Designation: <input type="text" name="designation" required>
        Salary: <input type="number" step="0.01" name="salary" required>
        <button type="submit" name="add">Add Employee</button>
    </form>

    <table>
        <tr><th>Code</th><th>Name</th><th>Designation</th><th>Salary</th><th>Action</th></tr>
        <?php
        $res = $conn->query("SELECT * FROM employees");
        while ($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td><?= htmlspecialchars($row['emp_code']) ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['designation']) ?></td>
            <td><?= $row['salary'] ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
