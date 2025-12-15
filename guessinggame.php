<?php
session_start();

// Generate the random number and initialize the session variables if they don't exist
if (!isset($_SESSION["randomNumber"])) {
    $_SESSION["randomNumber"] = rand(0, 100); // Generate a random number between 0 and 100
    $_SESSION["numGuesses"] = 0; // Initialize the number of guesses
}

// Check if a guess has been submitted
if (isset($_POST["guess"])) {
    $guess = $_POST["guess"];
    
    // Ensure the guess is numeric and within the range
    if (is_numeric($guess) && $guess >= 0 && $guess <= 100) {
        $_SESSION["numGuesses"]++;
        
        if ($guess < $_SESSION["randomNumber"]) {
            $message = "Your guess is too low!";
        } elseif ($guess > $_SESSION["randomNumber"]) {
            $message = "Your guess is too high!";
        } else {
            $message = "Congratulations! You guessed the hidden number.";
        }
    } else {
        $message = "Please enter a number between 0 and 100.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guessing Game</title>
</head>
<body>
    <h1>Guessing Game</h1>
    <p>Enter a number between 0 and 100, then press the Guess button.</p>
    <form method="post" action="guessinggame.php">
        <input type="text" name="guess" />
        <input type="submit" value="Guess" />
    </form>
    
    <?php
    if (isset($message)) {
        echo "<p>$message</p>";
    }
    ?>
    
    <p>Number of guesses: <?php echo $_SESSION["numGuesses"]; ?></p>
    
    <p><a href="giveup.php">Give Up</a></p>
    <p><a href="startover.php">Start Over</a></p>
</body>
</html>
