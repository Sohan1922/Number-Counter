<?php
session_start(); // Start the session
if (!isset($_SESSION["number"])) { // Check if the session variable exists
    $_SESSION["number"] = 0; // Create the session variable if it doesn't exist
}
$num = $_SESSION["number"]; // Copy the session variable value to a local variable
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="description" content="Web application development" />
    <meta name="keywords" content="PHP" />
    <meta name="author" content="Your Name" />
    <title>Number Counter</title>
</head>
<body>
    <h1>Web Programming - Lab09</h1>
    <?php
    echo "<p>The number is $num</p>"; // Display the number
    ?>
    <p><a href="numberup.php">Up</a></p> <!-- Link to increment the number -->
    <p><a href="numberdown.php">Down</a></p> <!-- Link to decrement the number -->
    <p><a href="numberreset.php">Reset</a></p> <!-- Link to reset the number -->
</body>
</html>
