<?php
// 1. Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// 2. Retrieve data from table
$sql = "SELECT * FROM students";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
<style>
    table { border-collapse: collapse; width: 50%; text-align: center; }
    th, td { border: 1px solid black; padding: 8px; }
    th { background-color: #4CAF50; color: white; }
</style>
</head>
<body>

<h3>Student Details</h3>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Course</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                    <td>" . $row['id'] . "</td>
                    <td>" . $row['name'] . "</td>
                    <td>" . $row['course'] . "</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No records found</td></tr>";
    }
    mysqli_close($conn);
    ?>
</table>

</body>
</html>
