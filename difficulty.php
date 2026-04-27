<?php
session_start(); // start the session to keep user logged in
require 'includes/library.php'; // require the local storage helpers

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
            $word = getRandomWordForDifficulty($difficulty); // picks a random word from the difficulty level
            if ($word === null) {
                $error = "No words are available for that difficulty";
            } else {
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
}
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Difficulty</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css">
    </head>
    <body>
        <main class="page-shell">
            <header class="topbar">
                <div class="brand-lockup">
                    <div class="brand-mark">HM</div>
                    <div class="brand-copy">
                        <span>Player</span>
                        <strong><?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES); ?></strong>
                    </div>
                </div>
                <div class="user-pill">Difficulty Selection</div>
            </header>

            <section class="hero-grid">
                <div class="panel hero-panel">
                    <p class="eyebrow">Challenge</p>
                    <h1>Choose Your Difficulty</h1>
                    <p class="lead">Select a difficulty level that matches how you would like to play. Each round you may select a new difficulty, so your first selection doesn't lock you to a single difficulty for the session.</p>
                    <ul class="quick-stats">
                        <li>
                            <span class="stat-label">Easy</span>
                            <strong>5 Letter Words</strong>
                            Ideal for a short, low-pressure round.
                        </li>
                        <li>
                            <span class="stat-label">Medium</span>
                            <strong>6-9 Letter Words</strong>
                            A more even mix of low pressure and moderate challenge.
                        </li>
                        <li>
                            <span class="stat-label">Hard</span>
                            <strong>10+ Letter Words</strong>
                            Tougher and longer words for a more challenging experience.
                        </li>
                    </ul>
                </div>

                <aside class="panel">
                    <p class="section-tag">Game Setup</p>
                    <h2>Hello <?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES); ?></h2>
                    <p class="lead">Select your difficulty below to begin the round.</p>
                    <form method="post" novalidate class="stack-form"> <!-- form to pick the difficulty -->
                        <div class="difficulty-list">
                            <div class="difficulty-option">
                                <input type="radio" id="difficulty-easy" name="difficulty" value="Easy">
                                <label for="difficulty-easy">
                                    <strong>Easy</strong>
                                    <span>5 letter words</span>
                                </label>
                            </div>
                            <div class="difficulty-option">
                                <input type="radio" id="difficulty-medium" name="difficulty" value="Medium">
                                <label for="difficulty-medium">
                                    <strong>Medium</strong>
                                    <span>6-9 letter words</span>
                                </label>
                            </div>
                            <div class="difficulty-option">
                                <input type="radio" id="difficulty-hard" name="difficulty" value="Hard">
                                <label for="difficulty-hard">
                                    <strong>Hard</strong>
                                    <span>10+ letter words</span>
                                </label>
                            </div>
                        </div>
                        <div class="button-row">
                            <input type="submit" value="Start Round">
                            <a class="button-link secondary" href="start.php">Change Username</a>
                        </div>
                    </form>
                    <?php if ($error != "") { // check for error and give error message in red
                        echo "<p class='error'>$error</p>";
                    }
                    ?>
                </aside>
            </section>
        </main>
    </body>
</html>
