<?php
session_start(); // start the session to keep user logged in
require 'includes/library.php'; // require the library database

if (!isset($_SESSION["username"])) { // check if username is set
    header("Location: start.php"); // redirect back to start.php if no username is set
    exit;
}

$error = ""; // variable to store error messages
if ($_SERVER["REQUEST_METHOD"] == "POST") { // checks if form was submitted
    if (!isset($_POST['difficulty'])) {
        $error = "Please choose a difficulty"; // give error if not 
    } else {  
        $difficulty = $_POST["difficulty"]; // set the difficulty variable as the submitted
        if ($difficulty != "Easy" && $difficulty != "Medium" && $difficulty != "Hard") { // check if the difficulty is a valid difficulty
            $error = "Please choose a difficulty"; // give error if not 
        } else {
            $pdo = connectdb(); // connect to the database
            $query = "select word from cois3430_assn1_words where difficulty='$difficulty' order by rand() limit 1"; // picks a random word from the difficulty level
            $row = $pdo->query($query)->fetch();
            $word = strtoupper($row["word"]); // stores the word as full caps in variable
            $_SESSION["difficulty"] = $difficulty; // store difficulty for the session
            $_SESSION["word"] = $word; // store word for the session
            $_SESSION["masked_word"] = str_repeat("_", strlen($word)); // store the blanks for the session
            $_SESSION["guessed_letters"] = []; // store the guessed letters for the session
            $_SESSION["remaining_guesses"] = 6; // store remaining guesses for the session

            header("Location: play.php"); // redirect to play.php
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html>
    <head>
        <title >Difficulty</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css">
    </head>
    <body>
        <div class="container">
            <h1>Hello <?php echo $_SESSION["username"]; ?>, Choose Your Difficulty</h1>
            <form method="post" novalidate> <!-- form to pick the difficulty -->
                <input type="radio" name="difficulty" value="Easy"> Easy<br>
                <input type="radio" name="difficulty" value="Medium"> Medium<br>
                <input type="radio" name="difficulty" value="Hard"> Hard<br>
                <input type="submit" value="Play">
            </form>
            <?php if ($error != "") { // check for error and give error message in red
                echo "<p class='error'>$error</p>";
            }
            ?>
        </div>
    </body>
</html>