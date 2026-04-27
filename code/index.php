<!-- PHP block -->
<!-- runs before any HTML is sent  -->

<?php

    // Stars a PHP session or resumes an existing one.
    // Needed to check whether the user is registered.
    session_start();

    // Checks whether the URL contains ?logout=
    // This is how the logout button triggers a logout action
    if (isset($_GET['logout'])) {

        // Removes the session variables that identify the user
        // Effectively logs the user out
        unset($_SESSION['registered'], $_SESSION['username']);

        // Redirects the user back to the homepage after logging out
        header("Location: index.php");

        // Stops PHP execution immediately to ensure the redirect happens cleanly
        exit;
    }
?>

// Declares the document type and sets the language to English
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"> // ensures that the page uses UTF-8 encoding (supports emoji and special characters)
    <title>Welcome to Pairs</title> //sets browser tab title
    <meta name="viewport" content="width=device-width, initial-scale=1"> //makes page responsive on mobile devices

    // adds global styling and page-specific styling
    <link href="css/global.css" rel="stylesheet">
    <link href="css/index.css" rel="stylesheet">
</head>

<body>
    
    // inserts navigation bar at the top of the page for consistent layout and navigation
    <?php include 'navbar.php'; ?>

    <div id="main"> // #main is the centred container with the arcade background
        <div class="inner-box-landing"> // .inner-box-landing is the styled white box from index.css
            <h1>Welcome to Pairs</h1> // Main page heading

            <?php if (isset($_SESSION['username'])): ?> // checks if the user is using a registered session
                // if using a registered session, shows the play button
                <a href="pairs.php" class="play-button">Click here to play</a>

            // else, shows a message prompting the user to register
            <?php else: ?>
                <p>
                    You're not using a registered session?
                    <a href="registration.php">Register now.</a>
                </p>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>
