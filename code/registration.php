// PHP session and validation logic (runs before any HTML)
<?php
session_start(); // starts or resumes the session so user data can be stored
$errors = []; // creates an array for error messages
$invalidPattern = '/["!@#%&^*()+={}\[\]—;:"\'<>?\/]/'; // defines a regex pattern of characters that cannot be used in the username

if ($_SERVER['REQUEST_METHOD'] === 'POST') { // checks if the form was submitted using POST

    $username = trim($_POST['username'] ?? ''); // retrieves the username from the form, trimming whitespace

    // Retrieves vatar feature selections
    // falls back to defaults (yellow, round, smile) if missing
    $colour = $_POST['colour'] ?? 'yellow';
    $eyes   = $_POST['eyes'] ?? 'round';
    $mouth  = $_POST['mouth'] ?? 'smile';

    // Username validation
    if ($username === '') { // if the username is empty
        $errors[] = "Username cannot be empty."; // adds an error to the error array
    } elseif (preg_match($invalidPattern, $username)) { // else if the username contains forbidden characters
        $errors[] = "Username contains invalid characters."; // adds an error to the error array
    }

    // if there are no errors, save profile
    if (empty($errors)) {

        // Stores the username and avatar in the session
        $_SESSION['username'] = $username;
        $_SESSION['avatar'] = [
            'colour' => $colour,
            'eyes'   => $eyes,
            'mouth'  => $mouth
        ];
        $_SESSION['registered'] = true;

        // Saves username and avatar in cookies for 30 days
        setcookie('username', $username, time() + 86400 * 30);
        setcookie('avatar_colour', $colour, time() + 86400 * 30);
        setcookie('avatar_eyes', $eyes, time() + 86400 * 30);
        setcookie('avatar_mouth', $mouth, time() + 86400 * 30);

        // edirects back to the homepage after successful registration
        header("Location: index.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
// Setting encoding, page title, and loading global styling
<head>
    <meta charset="UTF-8">
    <title>Register for Pairs</title>
    <link rel="stylesheet" href="css/global.css">
</head>

<body>
// Inserts the navigation bar at the top of the page
<?php include 'navbar.php'; ?>
// main centred container with styled white box
<div id="main">
    <div class="inner-box">
        <h1>Create an Account</h1> //page heading

        // Form
        <form method="post" action="registration.php" class="form-box"> //submits back to the same page using POST

            // Text input field for username
            <label>Username:</label>
            <input type="text" name="username" required>
            
            // Error Display
            // Shows validation errors safely (HTML_escaped)
            <?php if (!empty($errors)): ?>
                <div class="error-box">
                    <?php foreach ($errors as $error): ?>
                        <p><?= htmlspecialchars($error) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <h3>Avatar Preview</h3>
            
            // Inline CSS fixes
            // Override global styles so the preview looks correct
            <style>
                #registration-preview .face {
                    opacity: 1 !important;
                    transform: none !important;
                    line-height: normal !important;
                }

                #registration-preview .eyes::before {
                    font-size: 22px !important;
                    margin-bottom: 6px !important;
                    line-height: normal !important;
                }

                #registration-preview .mouth::before {
                    font-size: 24px !important;
                    margin-top: 6px !important;
                    line-height: normal !important;
                }

                #registration-preview .mouth.open_smile::before {
                    font-size: 32px !important;
                }
            </style>

            // Preview HTML
            // Shows a live preview of the avatar using the selected classes
            <div id="registration-preview">
                <div class="card <?= $colour ?>">
                    <div class="face">
                        <div class="eyes <?= $eyes ?>"></div>
                        <div class="mouth <?= $mouth ?>"></div>
                    </div>
                </div>
            </div>
            
            // Avatar selectors
            // Dropdown for choosing avatar colour
            <label>Colour:</label>
            <select name="colour" id="colour-select">
                <option value="yellow">Yellow</option>
                <option value="blue">Blue</option>
                <option value="green">Green</option>
                <option value="red">Red</option>
            </select>
            // Dropdown for choosing avatar eyes
            <label>Eyes:</label>
            <select name="eyes" id="eyes-select">
                <option value="round">Round</option>
                <option value="happy">Happy</option>
                <option value="angry">Angry</option>
                <option value="closed">Closed</option>
            </select>
            // Dropdown for choosing avatar mouth
            <label>Mouth:</label>
            <select name="mouth" id="mouth-select">
                <option value="smile">Smile</option>
                <option value="frown">Frown</option>
                <option value="open">Open</option>
                <option value="open_smile">Open Smile</option>
            </select>
            // Submits the form
            <button type="submit">Register</button>
        </form>

    </div>
</div>

<!-- Live Avatar Preview Script -->
<script>
// Gets references to the preview elements
const previewCard  = document.querySelector("#registration-preview .card");
const previewEyes  = document.querySelector("#registration-preview .eyes");
const previewMouth = document.querySelector("#registration-preview .mouth");

const colourSel = document.getElementById("colour-select");
const eyesSel   = document.getElementById("eyes-select");
const mouthSel  = document.getElementById("mouth-select");

// Resets classes before applying new ones
function updatePreview() {
    // Reset classes
    previewCard.className = "card";
    previewEyes.className = "eyes";
    previewMouth.className = "mouth";

    // Applies new classes
    previewCard.classList.add(colourSel.value);
    previewEyes.classList.add(eyesSel.value);
    previewMouth.classList.add(mouthSel.value);
}
// Applies the selected avatar options
colourSel.addEventListener("change", updatePreview);
eyesSel.addEventListener("change", updatePreview);
mouthSel.addEventListener("change", updatePreview);
// Updates preview whenever the user changes a dropdown
updatePreview();
</script>

</body>
</html>