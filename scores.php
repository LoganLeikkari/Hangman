<?php
session_start(); // start the session to keep user logged in
require 'includes/library.php'; // require the local storage helpers

if (!isset($_SESSION["username"])) { // check if username is set
    header("Location: start.php"); // redirect back to start.php if no username is set
    exit;
}

$username = $_SESSION['username'];
function Scores($level, $username) { // function to fetch the scores for the difficulty
    return getScoresForDifficulty($level, $username);
}
$easy = Scores("Easy", $username); // gets the scores for each difficulty
$medium = Scores("Medium", $username);
$hard = Scores("Hard", $username);
?>

<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Scores</title>
        <link rel="stylesheet" type="text/css" href="styles/main.css">
    </head>
    <body>
        <main class="page-shell">
            <header class="topbar">
                <div class="brand-lockup">
                    <div class="brand-mark">HM</div>
                    <div class="brand-copy">
                        <span>Score History</span>
                        <strong><?php echo htmlspecialchars($username, ENT_QUOTES); ?></strong>
                    </div>
                </div>
                <div class="user-pill">Performance Dashboard</div>
            </header>

            <section class="panel scores-layout">
                <div class="scores-header">
                    <p class="eyebrow">Saved Results</p>
                    <h1>Your Scores</h1>
                    <p class="lead">Review your performance across every difficulty levels.</p>
                </div>

                <div class="score-summary">
                    <div class="stat-card">
                        <span class="stat-label">Easy Games</span>
                        <strong class="stat-value"><?php echo count($easy); ?></strong>
                    </div>
                    <div class="stat-card">
                        <span class="stat-label">Medium Games</span>
                        <strong class="stat-value"><?php echo count($medium); ?></strong>
                    </div>
                    <div class="stat-card">
                        <span class="stat-label">Hard Games</span>
                        <strong class="stat-value"><?php echo count($hard); ?></strong>
                    </div>
                </div>

                <!-- show the scores for each difficulty in tables -->
                <section class="scores-section">
                    <h2>Easy Difficulty</h2>
                    <div class="table-shell">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>User</th><th>Result</th><th>Word</th><th>Score</th><th>Date</th></tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($easy)): ?>
                                        <tr><td colspan="5"><div class="score-empty">No Easy games recorded yet.</div></td></tr>
                                    <?php else: ?>
                                        <?php foreach ($easy as $row): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['username'], ENT_QUOTES); ?></td>
                                                <td><span class="result-badge <?php echo strtolower(htmlspecialchars($row['result'], ENT_QUOTES)); ?>"><?php echo htmlspecialchars($row['result'], ENT_QUOTES); ?></span></td>
                                                <td><?php echo htmlspecialchars($row['word'], ENT_QUOTES); ?></td>
                                                <td><?php echo htmlspecialchars($row['score'], ENT_QUOTES); ?></td>
                                                <td><?php echo htmlspecialchars($row['play_date'], ENT_QUOTES); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section class="scores-section">
                    <h2>Medium Difficulty</h2>
                    <div class="table-shell">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>User</th><th>Result</th><th>Word</th><th>Score</th><th>Date</th></tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($medium)): ?>
                                        <tr><td colspan="5"><div class="score-empty">No Medium games recorded yet.</div></td></tr>
                                    <?php else: ?>
                                        <?php foreach ($medium as $row): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['username'], ENT_QUOTES); ?></td>
                                                <td><span class="result-badge <?php echo strtolower(htmlspecialchars($row['result'], ENT_QUOTES)); ?>"><?php echo htmlspecialchars($row['result'], ENT_QUOTES); ?></span></td>
                                                <td><?php echo htmlspecialchars($row['word'], ENT_QUOTES); ?></td>
                                                <td><?php echo htmlspecialchars($row['score'], ENT_QUOTES); ?></td>
                                                <td><?php echo htmlspecialchars($row['play_date'], ENT_QUOTES); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <section class="scores-section">
                    <h2>Hard Difficulty</h2>
                    <div class="table-shell">
                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th>User</th><th>Result</th><th>Word</th><th>Score</th><th>Date</th></tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($hard)): ?>
                                        <tr><td colspan="5"><div class="score-empty">No Hard games recorded yet.</div></td></tr>
                                    <?php else: ?>
                                        <?php foreach ($hard as $row): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['username'], ENT_QUOTES); ?></td>
                                                <td><span class="result-badge <?php echo strtolower(htmlspecialchars($row['result'], ENT_QUOTES)); ?>"><?php echo htmlspecialchars($row['result'], ENT_QUOTES); ?></span></td>
                                                <td><?php echo htmlspecialchars($row['word'], ENT_QUOTES); ?></td>
                                                <td><?php echo htmlspecialchars($row['score'], ENT_QUOTES); ?></td>
                                                <td><?php echo htmlspecialchars($row['play_date'], ENT_QUOTES); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </section>

                <div class="action-row">
                    <a class="button-link" href="difficulty.php">Play Again</a>
                    <a class="button-link secondary" href="start.php">Back to Start</a>
                </div>
            </section>
        </main>
    </body>
</html>
