<?php
session_start(); // start the session to keep user logged in
require 'includes/library.php'; // require the library database

if (!isset($_SESSION["username"])) { // check if username is set
    header("Location: start.php"); // redirect back to start.php if no username is set
    exit;
}

if (!isset($_SESSION["word"])) { // check if word is set
    header("Location: difficulty.php"); // redirect back to difficulty.php if no word is set
    exit;
}

$word = strtoupper($_SESSION["word"]); // get all the values from the session
$masked_word = isset($_SESSION["masked_word"]) ? $_SESSION["masked_word"] : str_repeat('_', strlen($word));
$guessed_letters = isset($_SESSION["guessed_letters"]) ? (array)$_SESSION['guessed_letters'] : [];
$remaining_guesses = isset($_SESSION["remaining_guesses"]) ? (int)$_SESSION['remaining_guesses'] : 6;
$win = false; // intialize win and lose to false
$lose = false;
$error = ""; // variable to store error messages

if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    $input = trim($_POST["guess"] ?? '');
    $guess = strtoupper($input); // handle the input by user and store in all caps in variable
    if ($guess == '') { // give error if no input
        $error = "Enter a letter";
    } else if (!ctype_alpha($guess)) { // give error if non letters are entered
        $error = "Only letters are allowed";
    } else if (strlen($guess) === 1 && in_array($guess, $guessed_letters)) { // give error if duplicate guess
        $error = "Letter $guess has already been guessed";
    } else {
        if (strlen($guess) === 1) { // if single letter guess
            $guessed_letters[] = $guess;
            if (strpos($word, $guess) !== false) { // checks if the letter is in the word
                for ($i = 0; $i < strlen($word); $i++) { // iterate over every letter of the word
                    if ($word[$i] === $guess) {
                        $masked_word[$i] = $guess; // reveal the letter if its in the word
                    }
                }
            } else { // letter not in the word
                $remaining_guesses = max(0, $remaining_guesses - 1); // decrease the remaining guesses by 1
            }
        } else { // full word guess
        if ($guess === $word) { // check if guess is the word
            $masked_word = $word; // reveal all letters
            $win = true;
        } else { // full word guess is wrong
            $remaining_guesses = max(0, $remaining_guesses - 2); // decrease remaining guesses by 2
        }
        }
        if ($masked_word === $word) { // check if all letters are revealed
            $win = true; // win set to true
        }
        if ($remaining_guesses <= 0) { // check if user is out of guesses
            $lose = true; // lose set to true
        }
        $_SESSION["masked_word"] = $masked_word; // update the session values
        $_SESSION["guessed_letters"] = $guessed_letters;
        $_SESSION["remaining_guesses"] = $remaining_guesses;
    }
}

if ($win || $lose) { // check if the game is over
    $letters_revealed = strlen(str_replace("_", "", $masked_word)); // check how many letters were revealed
    $score = ($letters_revealed * 5) + ($remaining_guesses); // calculate the score
    if ($win) $score += 15; // calculate the score
    saveScore($_SESSION["username"], $_SESSION["difficulty"], $win ? "Win" : "Lose", $word, $score);
    unset($_SESSION['word'], $_SESSION['masked_word'], $_SESSION['guessed_letters'], $_SESSION['remaining_guesses']); // clears the game data for next game
}

$stages = [ // images for the stages of hangman
    6 => "images/hangmanempty.png",
    5 => "images/hangmanhead.png",
    4 => "images/hangmanbody.png",
    3 => "images/hangmanlleg.png",
    2 => "images/hangmanrleg.png",
    1 => "images/hangmanrarm.png",
    0 => "images/hangmanlarm.png"
];
$image = $stages[$remaining_guesses] ?? "images/hangmanlarm.png"; // match the image to how many guesses remain
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Play Hangman Game</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css">
    </head>
    <body>
        <main class="page-shell">
            <header class="topbar">
                <div class="brand-lockup">
                    <div class="brand-mark">HM</div>
                    <div class="brand-copy">
                        <span>Active Round</span>
                        <strong><?php echo htmlspecialchars($_SESSION["username"], ENT_QUOTES); ?></strong>
                    </div>
                </div>
                <div class="user-pill"><?php echo htmlspecialchars($_SESSION["difficulty"], ENT_QUOTES); ?> Difficulty</div>
            </header>

            <section class="play-grid">
                <aside class="panel image-card">
                    <div>
                        <p class="section-tag">Hangman Stage</p>
                        <h2 class="section-title">Round Progress</h2>
                    </div>
                    <div class="image-frame"> <!-- show the image -->
                        <img src="<?php echo htmlspecialchars($image, ENT_QUOTES); ?>" alt="Hangman stage">
                    </div>
                    <div class="game-meta">
                        <div class="stat-card">
                            <span class="stat-label">Guesses Left</span>
                            <strong class="stat-value"><?php echo $remaining_guesses; ?></strong>
                        </div>
                        <div class="stat-card">
                            <span class="stat-label">Letters Tried</span>
                            <strong class="stat-value"><?php echo count($guessed_letters); ?></strong>
                        </div>
                        <div class="stat-card">
                            <span class="stat-label">Word Length</span>
                            <strong class="stat-value"><?php echo strlen($word); ?></strong>
                        </div>
                    </div>
                </aside>

                <section class="panel game-panel">
                    <p class="eyebrow">Guess The Word</p>
                    <h1>Hangman</h1>
                    <p class="lead">Guess single letters to narrow down the word or enter the full word if you believe you know it.</p>

                    <div class="masked-word" aria-label="Current word">
                        <?php foreach (str_split($masked_word) as $character): ?>
                            <span class="letter-slot"><?php echo htmlspecialchars($character, ENT_QUOTES); ?></span>
                        <?php endforeach; ?>
                    </div>

                    <div class="hero-copy">
                        <p class="meta-label">Guessed Letters</p>
                        <div class="guessed-list">
                            <?php if (!empty($guessed_letters)): ?>
                                <?php foreach ($guessed_letters as $letter): ?>
                                    <span class="guess-chip"><?php echo htmlspecialchars($letter, ENT_QUOTES); ?></span>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="muted-note">No guesses submitted yet.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($error != "") { echo "<p class='error'>$error</p>"; } ?>

                    <?php if (!$win && !$lose): ?> <!-- keep showing guess form until game is over-->
                        <form method="post" novalidate class="guess-form">
                            <div class="field-group">
                                <label for="guess">Enter a letter or word</label>
                                <input type="text" id="guess" name="guess" placeholder="Try a letter or solve the word">
                            </div>
                            <div class="button-row">
                                <input type="submit" value="Submit Guess">
                                <a class="button-link secondary" href="difficulty.php">New Difficulty</a>
                            </div>
                        </form>
                    <?php else: ?> <!-- end of game messages -->
                        <p class="status-banner <?php echo $win ? "win" : "loss"; ?>">
                            <?php echo $win ? "Correct. You won this round of Hangman." : "Out of guesses. The word was " . htmlspecialchars($word, ENT_QUOTES) . "."; ?>
                        </p>
                        <div class="action-row">
                            <a class="button-link" href="difficulty.php">Play Again</a>
                            <a class="button-link secondary" href="scores.php">View Scores</a>
                        </div>
                        <?php // clear the session
                        unset($_SESSION["word"]);
                        unset($_SESSION["masked_word"]);
                        unset($_SESSION["guessed_letters"]);
                        unset($_SESSION["remaining_guesses"]);
                        ?>
                    <?php endif; ?>
                </section>
            </section>
        </main>
    </body>
</html>
