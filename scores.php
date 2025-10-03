<?php
session_start(); // start the session to keep user logged in
require 'includes/library.php'; // require the library database
$pdo=connectdb(); // connect to the database

if (!isset($_SESSION["username"])) { // check if username is set
    header("Location: start.php"); // redirect back to start.php if no username is set
    exit;
}

$username = $_SESSION['username'];

function Scores($pdo, $level, $username) { // function to fetch the scores for the difficulty
    $query = "select username, result, word, score, play_date from cois3430_assn1_scores where difficulty = ? and username = ? order by play_date";
    $stmt = $pdo-> prepare($query);
    $stmt->execute([$level, $username]);
    return $stmt->fetchAll();
}
$easy = Scores($pdo, "Easy", $username); // gets the scores for each difficulty
$medium = Scores($pdo, "Medium", $username);
$hard = Scores($pdo, "Hard", $username);
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Scores</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css">
    </head>
    <body>
        <h1>Your Scores</h>
        <!-- show the scores for each difficulty in tables -->
        <h2>Easy Difficulty</h2>
        <table border="1">
            <tr><th>User</th><th>Result</th><th>Word</th><th>Score</th><th>Date</th></tr>
            <?php foreach ($easy as $row) {
                echo "<tr><td>{$row['username']}</td><td>{$row['result']}</td><td>{$row['word']}</td><td>{$row['score']}</td><td>{$row['play_date']}</td></tr>";
            }
            ?>
        </table>
        <h2>Medium Difficulty</h2>
        <table border="1">
            <tr><th>User</th><th>Result</th><th>Word</th><th>Score</th><th>Date</th></tr>
            <?php foreach ($medium as $row) {
                echo "<tr><td>{$row['username']}</td><td>{$row['result']}</td><td>{$row['word']}</td><td>{$row['score']}</td><td>{$row['play_date']}</td></tr>";
            }
            ?>
        </table>
        <h2>Hard Difficulty</h2>
        <table border="1">
            <tr><th>User</th><th>Result</th><th>Word</th><th>Score</th><th>Date</th></tr>
            <?php foreach ($hard as $row) {
                echo "<tr><td>{$row['username']}</td><td>{$row['result']}</td><td>{$row['word']}</td><td>{$row['score']}</td><td>{$row['play_date']}</td></tr>";
            }
            ?>
        </table>

        <a href="difficulty.php">Play Again?</a> <!-- play again link/button -->
    </body>
</html>