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
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Start Game</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css">
    </head>
    <body>
        <main class="page-shell">
            <header class="topbar">
                <div class="brand-lockup">
                    <div class="brand-mark">HM</div>
                    <div class="brand-copy">
                        <span>Hangman</span>
                    </div>
                </div>
            </header>

            <section class="hero-grid">
                <div class="panel hero-panel">
                    <p class="eyebrow">The Classic Game</p>
                    <h1>Hangman</h1>
                    <p class="lead">A browser-based word game with session flow, score tracking, and a modern presentation</p>
                    <div class="hero-copy">
                        <p>Start with a player name, choose your difficulty, and start guessing your letters!</p>
                    </div>
                    <ul class="feature-list">
                        <li>
                            <strong>Login System</strong>
                            Implemented a login system to track user scores.
                        </li>
                        <li>
                            <strong>Structured gameplay</strong>
                            Session-based progression from welcome screen to scores.
                        </li>
                        <li>
                            <strong>Three difficulty levels</strong>
                            Easy, Medium, and Hard word pools with tracked results.
                        </li>
                        
                    </ul>
                </div>

                <aside class="panel">
                    <p class="section-tag">Enter Game</p>
                    <h2>Set up your player profile</h2>
                    <p class="lead">Enter any name to begin a new round.</p>
                    <form method="post" novalidate class="stack-form"> <!-- form for user to enter username -->
                        <div class="field-group">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($_POST["username"] ?? "", ENT_QUOTES); ?>">
                        </div>
                        <div class="button-row">
                            <input type="submit" value="Enter">
                        </div>
                    </form>
                    <?php if ($error != "") { // check for error and give error message in red
                        echo "<p class='error'>$error</p>";
                    }
                    ?>
                    <p class="muted-note">Next you will choose a difficulty and load a random word for the round.</p>
                </aside>
            </section>
        </main>
    </body>
</html>
