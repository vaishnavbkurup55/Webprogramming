<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Odd or Even Checker</title>
</head>
<body>

    <h2>Check Odd or Even Number</h2>

    <!-- Form using GET method and a textbox -->
    <form method="GET" action="">
        <label for="num">Enter a Number:</label>
        <input type="text" id="num" name="num" required>
        <input type="submit" name="submit" value="Check">
    </form>

    <br>

    <?php
    // Check if the form is submitted and 'num' exists in the URL query string
    if (isset($_GET['num']) && $_GET['num'] !== '') {
        $input = trim($_GET['num']);

        // Validate that the entered value is a valid integer
        if (filter_var($input, FILTER_VALIDATE_INT) !== false) {
            $number = (int)$input;

            if ($number % 2 === 0) {
                echo "<strong>$number is an Even number.</strong>";
            } else {
                echo "<strong>$number is an Odd number.</strong>";
            }
        } else {
            echo "<span style='color:red;'>Please enter a valid integer.</span>";
        }
    }
    ?>

</body>
</html>
