<?php
session_start(); // start session to store username and the game data
require 'includes/library.php'; // require the library database

$error = ""; // variable to store error messages
if ($_SERVER["REQUEST_METHOD"] == "POST") { // checks if form was submitted
    $username = trim($_POST["username"]); //stores the username
    if ($username == "") { // give error message if form was left empty
        $error = "Please enter a username";
    } else {
        $_SESSION["username"] = $username; // saves the username too the session
        header("Location: difficulty.php"); // redirect to difficulty.php
        exit;
    }
} 
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Start Game</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css"> 
    <body>
        <div class="container">
            <h1>Hangman Game</h1>
            <form method="post" novalidate> <!-- form for user to enter username -->
                Username: <input type="text" name="username">
                <input type="submit" value="Start">
            </form>
            <?php if ($error != "") { // check for error and give error message in red
                echo "<p class='error'>$error</p>";
            }
            ?>
        </div>
    </body>
</html>