<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Indian Cricket Players</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        table {
            border-collapse: collapse;
            width: 50%;
            max-width: 450px;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px 14px;
            text-align: left;
        }
        th {
            background-color: #1c3d86;
            color: #ffffff;
        }
        tr:nth-child(even) {
            background-color: #f2f5fa;
        }
    </style>
</head>
<body>

<h2>Indian Cricket Players</h2>

<?php
// Store Indian cricket players in an indexed array
$players = array(
    "Rohit Sharma",
    "Virat Kohli",
    "Jasprit Bumrah",
    "Hardik Pandya",
    "KL Rahul",
    "Rishabh Pant",
    "Ravindra Jadeja",
    "Suryakumar Yadav",
    "Shubman Gill",
    "Sanju Samson",
    "Mohammed Siraj"
);
?>

<table>
    <thead>
        <tr>
            <th>Sl. No.</th>
            <th>Player Name</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $sl_no = 1;
        foreach ($players as $player) {
            echo "<tr>";
            echo "<td>" . $sl_no++ . "</td>";
            echo "<td>" . htmlspecialchars($player) . "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>

</body>
</html>
