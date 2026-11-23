
<?php
$name = $email = $phone = "";
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // 1. Safely fetch inputs
    $name     = trim($_POST["name"] ?? "");
    $email    = trim($_POST["email"] ?? "");
    $phone    = trim($_POST["phone"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm  = $_POST["confirm"] ?? "";

    // 2. Name validation
    if (empty($name)) {
        $errors[] = "Name is required.";
    } elseif (!preg_match("/^[a-zA-Z ]+$/", $name)) {
        $errors[] = "Name should contain only letters and spaces.";
    }

    // 3. Email validation
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // 4. Phone validation
    if (empty($phone)) {
        $errors[] = "Phone number is required.";
    } elseif (!preg_match("/^[0-9]{10}$/", $phone)) {
        $errors[] = "Phone number must contain exactly 10 digits.";
    }

    // 5. Password validation
    if (strlen($password) < 8) {
        $errors[] = "Password must contain at least 8 characters.";
    } elseif (!preg_match("/[A-Z]/", $password) || !preg_match("/[0-9]/", $password)) {
        $errors[] = "Password must include at least one uppercase letter and one number.";
    }

    // 6. Confirm password validation
    if ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    }

    // 7. Success handling
    if (empty($errors)) {
        // Note: In a real app, hash the password before saving to a database:
        // $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $success = "Registration Successful!";
        $name = $email = $phone = ""; // Clear sticky values on success
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Registration Form</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 40px auto; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input[type="text"], input[type="password"] { width: 100%; padding: 8px; margin-top: 4px; box-sizing: border-box; }
        .btn-group { margin-top: 16px; }
        .error { color: #d9534f; margin: 4px 0; }
        .success { color: #28a745; }
    </style>
</head>
<body>

<h2>Student Registration Form</h2>

<?php if (!empty($errors)): ?>
    <div>
        <h4 class="error">Please fix the following errors:</h4>
        <?php foreach ($errors as $error): ?>
            <p class="error">• <?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <h3 class="success"><?php echo htmlspecialchars($success); ?></h3>
<?php endif; ?>

<form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>">

    <label for="email">Email:</label>
    <input type="text" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

    <label for="phone">Phone Number:</label>
    <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($phone); ?>">

    <label for="password">Password:</label>
    <input type="password" id="password" name="password">

    <label for="confirm">Confirm Password:</label>
    <input type="password" id="confirm" name="confirm">

    <div class="btn-group">
        <input type="submit" value="Register">
        <a href="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>"><button type="button">Clear</button></a>
    </div>
</form>

</body>
</html>
