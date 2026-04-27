<?php
// starts or resumes the session so leaderboard and score data can be accessed
session_start();

// SCORE SUBMISSION
// checks if the page was reached via a POST request containing a score
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['score'])) {
    // stores the submitted score, attempts, and time into temporary session variables
    $_SESSION['last_score'] = (int)$_POST['score'];
    $_SESSION['last_attempts'] = (int)($_POST['attempts'] ?? 0);
    $_SESSION['last_time'] = (float)($_POST['time'] ?? 0);
}

// Load existing leaderboard from session, or creates an empty array if none exists
$leaderboard = $_SESSION['leaderboard'] ?? [];

// Ensures all required data exists before updating the leaderboard
if (isset($_SESSION['last_score'], $_SESSION['level'], $_SESSION['username'])) {
    // extracts the username, level index, and score
    $username = $_SESSION['username'];
    $level = $_SESSION['level'];   // 0–5
    $score = $_SESSION['last_score'];

    // Create user entry if missing
    // if this is the user's first time scoring, create a new leaderboard entry with six levels
    if (!isset($leaderboard[$username])) {
        $leaderboard[$username] = [
            'total' => 0,
            'levels' => [0,0,0,0,0,0]
        ];
    }

    // Update best score for this level
    // only replaces the score if the new score is higher than the previous best
    if ($score > $leaderboard[$username]['levels'][$level]) {
        $leaderboard[$username]['levels'][$level] = $score;
    }

    // Recalculate total score
    // updates the user's total score by summing all level scores
    $leaderboard[$username]['total'] = array_sum($leaderboard[$username]['levels']);

    // Save leaderboard back to session
    $_SESSION['leaderboard'] = $leaderboard;

    // Clear last score so refresh doesn't re-add it
    unset($_SESSION['last_score'], $_SESSION['last_attempts'], $_SESSION['last_time']);
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    // sets the page title and loads shared styling
    <title>Leaderboard</title>
    <link rel="stylesheet" href="css/global.css">
</head>

<body>
// inserts the navigation bar
<?php include 'navbar.php'; ?>

// main container and heading
<div id="main">
    <div class="inner-box">
        <h1>Leaderboard</h1>

        // table headers
        // defines the table columns
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Total Score</th>
                    <th>Level 1</th>
                    <th>Level 2</th>
                    <th>Level 3</th>
                    <th>Level 4</th>
                    <th>Level 5</th>
                    <th>Level 6</th>
                </tr>
            </thead>

            // table body
            <tbody>
                // loops through each user in the leaderboard
                <?php foreach ($leaderboard as $user => $scores): ?>
                    <tr>
                        // displays the username, total score, and each level's score
                        <td><?= htmlspecialchars($user) ?></td>
                        <td><?= $scores['total'] ?></td>
                        <td><?= $scores['levels'][0] ?></td>
                        <td><?= $scores['levels'][1] ?></td>
                        <td><?= $scores['levels'][2] ?></td>
                        <td><?= $scores['levels'][3] ?></td>
                        <td><?= $scores['levels'][4] ?></td>
                        <td><?= $scores['levels'][5] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="gap"></div>
        // play again button
        // sends the user back to the game with a reset flag
        <p><a href="pairs.php?reset=1" class="level-btn active">Play again</a></p>
    </div>
</div>

</body>
</html>