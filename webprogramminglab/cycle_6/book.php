<html>
<head>
    <title>Book Details</title>
</head>
<body>

<h2>Enter Book Details</h2>

<form method="POST" action="">
    Book Number:
    <input type="number" name="book_no" required><br><br>

    Title:
    <input type="text" name="title" required><br><br>

    Edition:
    <input type="text" name="edition" required><br><br>

    Publisher:
    <input type="text" name="publisher" required><br><br>

    <input type="submit" name="submit" value="Save Book">
</form>

<?php

// Connect to MySQL database
$conn = mysqli_connect("localhost", "root", "", "library");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Insert book details
if (isset($_POST['submit'])) {

    $book_no = $_POST['book_no'];
    $title = $_POST['title'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    $sql = "INSERT INTO book_details
            (book_no, title, edition, publisher)
            VALUES (?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(
        $stmt, "isss",
        $book_no, $title, $edition, $publisher
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<p>Book details inserted successfully!</p>";
    } else {
        echo "<p>Error inserting record.</p>";
    }

    mysqli_stmt_close($stmt);
}

// Display all book details
echo "<h2>All Book Details</h2>";

$result = mysqli_query(
    $conn,
    "SELECT * FROM book_details"
);

echo "<table border='1' cellpadding='10'>";

echo "<tr>
        <th>Book Number</th>
        <th>Title</th>
        <th>Edition</th>
        <th>Publisher</th>
      </tr>";

while ($row = mysqli_fetch_assoc($result)) {

    echo "<tr>";

    echo "<td>" . htmlspecialchars($row['book_no']) . "</td>";
    echo "<td>" . htmlspecialchars($row['title']) . "</td>";
    echo "<td>" . htmlspecialchars($row['edition']) . "</td>";
    echo "<td>" . htmlspecialchars($row['publisher']) . "</td>";

    echo "</tr>";
}

echo "</table>";

mysqli_close($conn);

?>

</body>
</html>
