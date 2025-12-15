<?php
session_start();
session_unset(); // Unset all session variables
session_destroy(); // Destroy the session
header("Location: guessinggame.php"); // Redirect back to the guessing game
exit;
?>
