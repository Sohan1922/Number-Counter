<?php
session_start(); // Start the session
$num = $_SESSION["number"]; // Copy the session variable to a local variable
$num--; // Decrement the value
$_SESSION["number"] = $num; // Update the session variable with the decremented value
header("location:number.php"); // Redirect to number.php
?>
