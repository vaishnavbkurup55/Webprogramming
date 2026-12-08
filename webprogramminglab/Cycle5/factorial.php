<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Factorial Calculator</title>
</head>
<body>

    <h2>Factorial of a Number</h2>

    <!-- Form using POST method and a textbox -->
    <form method="POST" action="">
        <label for="num">Enter a Number:</label>
        <input type="text" id="num" name="num" required>
        <input type="submit" name="submit" value="Find Factorial">
    </form>

    <br>

    <?php
    // Check if the form is submitted via POST
    if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['num'])) {
        $input = trim($_POST['num']);

        // Validate that input is a non-negative integer
        if (filter_var($input, FILTER_VALIDATE_INT) !== false && (int)$input >= 0) {
            $number = (int)$input;
            $factorial = 1;

            // Calculate factorial using a for loop
            for ($i = 1; $i <= $number; $i++) {
                $factorial *= $i;
            }

            echo "<strong>Factorial of $number is: $factorial</strong>";
        } else {
            echo "<span style='color:red;'>Please enter a valid non-negative integer (0 or greater).</span>";
        }
    }
    ?>

</body>
</html>
