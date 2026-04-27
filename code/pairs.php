<?php
// starts or resumes the session so level, deck, and user data can be accessed
session_start();

// REGISTRATION CHECK
$isRegistered = isset($_SESSION['registered']) && $_SESSION['registered'] === true;

// LEVEL NAVIGATION
// resets the game to level 1 and reloads the page
if (isset($_GET['reset'])) {
    $_SESSION['level'] = 0;
    header("Location: pairs.php");
    exit;
}

// jump to a specific level
// validates the requested level (1-6), stores it (0-5 internally), and reloads
if (isset($_GET['level'])) {
    $requested = (int)$_GET['level'];
    if ($requested < 1 || $requested > 6) {
        $requested = 1;
    }
    $_SESSION['level'] = $requested - 1;
    header("Location: pairs.php");
    exit;
}

// next level
if (isset($_GET['next'])) {
    $_SESSION['level'] = ($_SESSION['level'] ?? 0) + 1;
    header("Location: pairs.php");
    exit;
}

// previous level
if (isset($_GET['prev'])) {
    $_SESSION['level'] = max(0, ($_SESSION['level'] ?? 0) - 1);
    header("Location: pairs.php");
    exit;
}

// LEVEL DEFINITIONS
// defines the number of cards and group size for each level
$levels = [
    [ "cards" => 8,  "match_size" => 2 ],
    [ "cards" => 10, "match_size" => 2 ],
    [ "cards" => 12, "match_size" => 2 ],
    [ "cards" => 12, "match_size" => 3 ],
    [ "cards" => 15, "match_size" => 3 ],
    [ "cards" => 16, "match_size" => 4 ]
];

// defaults to level 1 if no level is set
if (!isset($_SESSION['level'])) {
    $_SESSION['level'] = 0;
}

// loads the current level's settings
$currentLevel = $levels[$_SESSION['level']];
$cardCount = $currentLevel["cards"];
$matchSize = $currentLevel["match_size"];

// grid column layout
$gridColumns = [
    1 => 4,
    2 => 5,
    3 => 4,
    4 => 4,
    5 => 5,
    6 => 4
];

$currentLevelNumber = $_SESSION['level'] + 1;
$cols = $gridColumns[$currentLevelNumber];

// Load best score for this level (or 0 if none)
if ($isRegistered) {
    $leaderboard = $_SESSION['leaderboard'] ?? [];
    $username = $_SESSION['username'];

    // Create user entry if missing
    if (!isset($leaderboard[$username])) {
        $leaderboard[$username] = [
            'total' => 0,
            'levels' => [0,0,0,0,0,0]
        ];

        // Save back to session
        $_SESSION['leaderboard'] = $leaderboard;
    }

    // loads best score for this level
    // used later to show previous best score
    $bestScoreForThisLevel = $leaderboard[$username]['levels'][$currentLevelNumber-1];
}

// EMOJI FEATURE SETS
// possible emoji components
$colours = ["yellow", "blue", "green", "red"];
$eyes = ["round", "happy", "angry", "closed"];
$mouths = ["smile", "frown", "open", "open_smile"];

// random emoji generator
// returns a random combination of colour, eyes, and mouth
function generateEmoji($colours, $eyes, $mouths) {
    return [
        "colour" => $colours[array_rand($colours)],
        "eyes"   => $eyes[array_rand($eyes)],
        "mouth"  => $mouths[array_rand($mouths)]
    ];
}

// BUILD DECK
// number of unique emoji designs needed
$uniqueNeeded = $cardCount / $matchSize;

$uniqueEmojis = [];

// creates the unique emoji faces
for ($i = 0; $i < $uniqueNeeded; $i++) {
    $uniqueEmojis[] = generateEmoji($colours, $eyes, $mouths);
}

$deck = [];

// duplicates each emoji according to the match size
foreach ($uniqueEmojis as $emoji) {
    for ($i = 0; $i < $matchSize; $i++) {
        $deck[] = $emoji;
    }
}

// randomises card order
shuffle($deck);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pairs Game</title>
    <link rel="stylesheet" href="css/global.css">
</head>
<body>
    // including the navbar
    <?php include 'navbar.php'; ?>
<div id="main">
    <div class="inner-box">

        <h1>Pairs Game 
            <?php if (!empty($_SESSION['level'])): ?>
                – Level <?= $_SESSION['level'] + 1 ?>
            <?php endif; ?>
        </h1>

        <div id="gameDiv">
            <div class="gap"></div>
            
            // if the user is not registered, show a message with a link to redirect to the registration page
            <?php if (!isset($_SESSION['username'])): ?>
                <p>
                    You're not using a registered session?
                    <a href="registration.php">Register now.</a>
                </p>
            <?php exit; endif; ?>

            <div id="levelsDiv">
                // level selection buttons
                // creates clickable buttons for all levels
                <?php for ($i = 1; $i <= 6; $i++): ?>
                    <a href="pairs.php?level=<?= $i ?>"
                       class="level-btn <?= ($_SESSION['level'] == $i - 1 ? 'active' : '') ?>">
                        Level <?= $i ?>
                    </a>
                <?php endfor; ?>
            </div>

            <div id="startDiv" class="centered">
                <div class="gap"></div>
                <h3>Welcome to Level <?= $_SESSION['level'] + 1 ?></h3>
                <p>
                <?php
                    $level = $_SESSION['level'] + 1;

                    // displays instructions based on the level
                    if ($level == 1) {
                        echo "Find 4 pairs!";
                    } elseif ($level == 2) {
                        echo "Find 5 pairs!";
                    } elseif ($level == 3) {
                        echo "Find 6 pairs!";
                    } elseif ($level == 4) {
                        echo "Find 4 groups of 3!";
                    } elseif ($level == 5) {
                        echo "Find 5 groups of 3!";
                    } elseif ($level == 6) {
                        echo "Find 4 groups of 4!";
                    }
                    ?>
                </p>
                <button id="start-btn">Start the game</button>
            </div>
        </div>
        
        // status panel (attempts, time, score)
        // hidden until the game starts
        <div id="status" class="hidden">
            <p>Attempts: <span id="attempts">0</span></p>
            <p>Time: <span id="time">0.0</span></p>
            <p>Score: <span id="score">0</span></p>
        </div>

        <div class="cards-wrapper">
            // card grid
            // creates the grid with the correct number of columns
            <div id="cards" class="cards-grid hidden"
                style="grid-template-columns: repeat(<?= $cols ?>, 1fr);">
                <?php foreach ($deck as $card): ?>
                    // each card is rendered with a colour, eyes, and mouth
                    // these data attributes are used by game.js for match detection
                    <div class="card"
                         data-colour="<?= $card['colour'] ?>"
                         data-eyes="<?= $card['eyes'] ?>"
                         data-mouth="<?= $card['mouth'] ?>">
                        <div class="face">
                            <div class="eyes <?= $card['eyes'] ?>"></div>
                            <div class="mouth <?= $card['mouth'] ?>"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        // LEVEL COMPLETE SCREEN
        // shows attempts, time, and score
        // shows score submission form (if registered)
        // shows previous best score
        // shows next/previous level buttons
        <div id="game-complete" class="hidden centered">
            <h2>Level Complete!</h2>
            <p>Attempts: <span id="final-attempts"></span></p>
            <p>Time: <span id="final-time"></span></p>
            <p>Score: <span id="final-score"></span></p>

            <?php if ($isRegistered): ?>
                <form method="post" action="leaderboard.php">
                    <input type="hidden" id="final_score_input" name="score">
                    <input type="hidden" id="attempts_input" name="attempts">
                    <input type="hidden" id="time_input" name="time">
                    <?php 
                        echo '<p>Previous best score: ', $bestScoreForThisLevel, '</p>';
                        echo '<button type="submit">Save Score</button>';
                    ?>
                </form>
            <?php else: ?>
                <p>You’re not using a registered session. <a href="registration.php">Register now</a> to save your score.</p>
            <?php endif; ?>

            <div class="level-nav">
                <?php if ($_SESSION['level'] > 0): ?>
                    <a href="pairs.php?prev=1" class="level-btn active">Previous Level</a>
                <?php else: ?>
                    <span class="level-btn disabled">Previous Level</span>
                <?php endif; ?>

                <?php if ($_SESSION['level'] < count($levels) - 1): ?>
                    <a href="pairs.php?next=1" class="level-btn active">Next Level</a>
                <?php else: ?>
                    <span class="level-btn disabled">Next Level</span>
                <?php endif; ?>
            </div>

            <p><a href="pairs.php?reset=1" class="level-btn active">Play again</a></p>
        </div>
        
        // GAME OVER SCREEN
        // Shown when score reaches 0 (handled by game.js)
        <div id="game-over" class="hidden centered">
            <h2>Game Over!</h2>
            <div class='gap'></div>
            <p><a href="pairs.php?reset=1" class="level-btn active">Play again</a></p>
        </div>
    </div>
</div>

// Pass PHP data to JavaScript
// allows game.js to compare the new score with the old one
<script>
    const previousBestScore = <?= $bestScoreForThisLevel ?>;
</script>

// load game.js
// activates all gameplay logic
<script src="js/game.js"></script>

</body>
</html>