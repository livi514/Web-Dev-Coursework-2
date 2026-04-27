<?php
    //PHP: reads session data before outputting HTML
    // checks whether the user has completed registration
    // stores the result in $isRegistered for easy use later
    $isRegistered = isset($_SESSION['registered']) && $_SESSION['registered'] === true;
    // retrieves the avatar array from the session if it exists
    // if not, $avatar becomes null
    $avatar = $_SESSION['avatar'] ?? null;
?>

<nav id="navbar"> //wraps the entire navigation bar
    <div class="nav-container"> // nav-container groups the left and right sections

        // left side of the navbar
        // contains the avatar, home link, and logout link
        <div class="nav-left"> 
            //if the user is registered, their avatar is displayed on the left of the navbar
            <?php if ($avatar): ?> 
                // creates a small 40x40 avatar using inline flexbox styling to centre the emoji face
                <div class="card <?= $avatar['colour'] ?>" 
                     style="width:40px; height:40px; border-radius:6px; display:flex; justify-content:center; align-items:center;">
                    <div class="face" style="opacity:1;">
                        <div class="eyes <?= $avatar['eyes'] ?>"></div>
                        <div class="mouth <?= $avatar['mouth'] ?>"></div>
                    </div>
                </div>
            <?php endif; ?>
            
            // Left-side links
            <a href="index.php" name="home">Home</a> // takes the user back to the homepage
            <a href="index.php?logout=1" name="logout">Logout</a> // appends ?logout=1 to trigger the logout logic in index.php
        </div>
        
        // Right side of navbar
        // contains links to the game page and leaderboard/register links
        <div class="nav-right">
            // Always visible, takes the user to the game
            <a href="pairs.php" name="memory">Play Pairs</a>
            
            // Conditional link: leaderboard or register
            // if the user is registered, show the leaderboard link
            <?php if ($isRegistered): ?>
                <a href="leaderboard.php" name="leaderboard">Leaderboard</a>
            // if not, show a Register link instead
            <?php else: ?>
                <a href="registration.php" name="register">Register</a>
            <?php endif; ?>
        </div>

    </div>
</nav>