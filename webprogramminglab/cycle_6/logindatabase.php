<?php
$conn = mysqli_connect("localhost", "root", "", "college");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_POST) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // Check if username exists in database
    $res = mysqli_query($conn, "SELECT * FROM users WHERE username='$user'");

    if (mysqli_num_rows($res) == 0) {
        echo "Invalid Username! User does not exist.";
    } else {
        $row = mysqli_fetch_assoc($res);
        if ($row['password'] == $pass) {
            echo "Login Successful! Welcome, $user.";
        } else {
            echo "Incorrect Password!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h3>Login Page</h3>
    <form method="post">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
</body>
</html>
