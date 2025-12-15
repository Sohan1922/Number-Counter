<?php
session_start(); // Start the session
$num = $_SESSION["number"]; // Copy the session variable to a local variable
$num++; // Increment the value
$_SESSION["number"] = $num; // Update the session variable with the incremented value
header("location:number.php"); // Redirect to number.php
?>
