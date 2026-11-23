<?php
include 'db.php';
$msg = "";

// Handle Form Submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $conn->prepare("INSERT INTO admissions (full_name, dob, gender, phone, department, marks_percentage) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssd", $_POST['full_name'], $_POST['dob'], $_POST['gender'], $_POST['phone'], $_POST['department'], $_POST['marks']);
    
    if ($stmt->execute()) {
        $msg = "Admission Application Submitted!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>College Admission Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h2>College Admission Form</h2>
    <p style="color:green;"><?= $msg ?></p>

    <form method="POST">
        Full Name: <input type="text" name="full_name" required><br><br>
        Date of Birth: <input type="date" name="dob" required><br><br>
        Gender: 
        <input type="radio" name="gender" value="Male" required> Male
        <input type="radio" name="gender" value="Female"> Female<br><br>
        Phone: <input type="text" name="phone" pattern="[0-9]{10}" required><br><br>
        Department: 
        <select name="department">
            <option value="Computer Science">Computer Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
            <option value="Commerce">Commerce</option>
        </select><br><br>
        12th Marks (%): <input type="number" step="0.01" name="marks" required><br><br>
        <button type="submit">Apply Now</button>
    </form>

    <h3>Submitted Applications</h3>
    <table>
        <tr><th>ID</th><th>Name</th><th>DOB</th><th>Gender</th><th>Phone</th><th>Department</th><th>Marks %</th></tr>
        <?php
        $res = $conn->query("SELECT * FROM admissions");
        while ($row = $res->fetch_assoc()):
        ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['full_name']) ?></td>
            <td><?= $row['dob'] ?></td>
            <td><?= $row['gender'] ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td><?= htmlspecialchars($row['department']) ?></td>
            <td><?= $row['marks_percentage'] ?>%</td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
