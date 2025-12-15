<?php
session_start();
if (isset($_SESSION["randomNumber"])) {
    echo "<h1>Guessing Game</h1>";
    echo "<p>The hidden number was: " . $_SESSION["randomNumber"] . "</p>";
    echo "<p><a href='startover.php'>Start Over</a></p>";
} else {
    header("Location: guessinggame.php");
    exit;
}
?>
