# Web Development Coursework 2 Report

## Introduction:

This project is a browser-based multi-level memory game demonstrating practical web development
skills using PHP, HTML, CSS and JavaScript. The aim was to build an interactive game that runs on a
Debian virtual machine configured with a LAMP stack. The design emphasises modularity and
maintainability. Throughout development, I focused on producing clean, readable code, a consistent
user interface, and an engaging level progression system.

## Overall System Architecture:
The game logic is handled server-side using PHP sessions, while the interface and interactions and
managed through a clean, responsive front-end layout. This design prioritises clarity and consistency,
with shared components such as a global stylesheet and a reusable navigation bar.
Level System Design:
The level system is implemented using PHP sessions. Each time the player completes a level, the
session value $_SESSION[‘level’] increments, allowing the game to progress through increasingly
complex challenges. Levels 1-3 involve matching pairs of cards, levels 4-5 involve matching groups of
3, and level 6 involves matching groups of 4. Instructions are displayed dynamically based on the
current level. The number of cards and grid layout adjust automatically.
Using sessions avoids the need for a database and ensures the game state persists across page loads.
The level system is scalable, meaning new levels or group sizes could be added with minimal changes.
The original implementation used a PHP match() expression, which worked on Windows but caused a
500 error on Debian due to stricter parsing. This was resolved by rewriting the logic using a more
portable if/elseif structure.

## Emoji Generator Design:

The emoji generator creates the deck of cards for each level. Emoji faces are built from the separate
components: background colour, eyes, and mouth. The face is rendered using nested HTML elements.
Breaking the face into separate HTML elements gives full control over alignment, spacing, and styling.
This avoids the inconsistencies of relying on a single emoji glyph, which renders differently across
browsers and operating systems, and can be affected by other layout changes such as changes in the
card grid layout. Early versions used a single emoji, which caused misalignment of eyes and smiles.
This was fixed by introducing a structured <div class=”face”> with separate .eyes and .mouth
elements, allowing precise CSS control.

## JavaScript Interaction Logic:

Client‑side JavaScript handles the interactive behaviour of the game, including the card‑flipping and
matching mechanics. The script tracks the currently flipped cards, compares their attributes, and
determines whether they form a valid match. If the cards match, they remain revealed; if not, they flip
back after a short delay. JavaScript also detects when all cards in the level have been matched and
redirects the player to the win page. Separating PHP (state generation) and JavaScript (interaction)
keeps the codebase organised and ensures smooth gameplay.

## Navigation and Page Flow:

The game follows a simple, intuitive page flow designed to guide the player through the experience.
The index page introduces the game and starts the session. The main game page (pairs.php) generates
the card grid dynamically based on the current level. When the player completes a level, they are
redirected to a win page that increments the session level and provides a button to continue. A restart
option resets the session and returns the player to level 1. A consistent navigation bar appears on
every page, providing links to the home page, the game page, and the restart function. This multi-page
structure keeps the logic clear and avoids overloading a single file with too many responsibilities.

## UI/UX Design:

The UI uses a shared global.css file and a consistent layout across all pages. The global.css file was
used to globally style typography, spacing, colours, and layout rules. The card grid was built using CSS
Grid. It is responsive and adapts to different numbers of cards depending on the level. Flexbox was
used extensively for centring elements, particularly in the navbar and within each card. The overall
design aimed to be simple and readable with a clear separation between structural HTML and visual
styling.

A major part of the UI work involved ensuring that the emoji-based graphics rendered consistently.
Because the emojis are not images but font glyphs, they behave differently across browsers and
operating systems. Furthermore, changes in the layout of the cards led to an unexpected layout issue
with the emoji faces, where the mouths were side-by-side with the eyes rather than below them. To
address this, I introduced wrapper elements around the avatar and card faces, allowing me to control
alignment using flexbox, as well as standardising font-size, line-height, and container dimensions.

To style the grid of cards, I used CSS grid with dynamic column counts, and ensured that the emoji
containers scaled proportionally, maintaining consistent spacing across all levels.
The index page uses its own CSS file, index.css, for a larger heading and button, making key elements
more prominent and reducing the amount of whitespace on the page.

After several iterations, the UI became stable, predictable, and visually consistent, thanks to the
combination of flexbox, explicit sizing, and structured HTML.

## Session State Design:

The project does not use JSON or database storage. All game state is handled through PHP sessions,
server‑side variables, and in‑memory arrays. This keeps the project lightweight and avoids
unnecessary complexity. Session variables were initialised carefully to avoid undefined index
warnings, and session resets were handled explicitly when restarting the game. This approach ensures
predictable behaviour even when the user refreshes the page or navigates between different parts of
the site.

## Testing and Debugging:

Testing played a crucial role throughout development. Functional testing ensured that card flipping,
matching logic, level transitions, and session resets all behaved correctly. Cross‑platform testing was
essential because the game was developed on Windows but deployed on Debian. This revealed
differences in emoji rendering, file‑path handling, and PHP parsing.

## Accessibility and Usability Considerations:

The interface was designed with simplicity and clarity in mind. Large emoji graphics, high‑contrast
colours, and consistent spacing make the game easy to read and interact with. Instructions are
displayed prominently at the top of each level, ensuring that players understand the current objective.
The navigation bar provides a predictable structure across all pages, and the responsive grid layout
ensures usability on different screen sizes. Although the project does not include advanced
accessibility features, the clean layout and minimal visual clutter contribute to an accessible user
experience.

## Leaderboard Design:

All the game state is handled through PHP sessions, server-side variables, and in-memory arrays. This
keeps the project lightweight and avoids unnecessary complexity. The assignment did not require
persistent storage, so sessions were the simplest and most appropriate solution. Session variables
needed to be initialised carefully to avoid undefined index warnings, and session resets had to be
handled explicitly when restarting the game.

## Deployment Considerations:

The project was developed on Windows and deployed to a Debian virtual machine. This Debian virtual
machine was configured with a LAMP stack, and the server was run using Apache.

Deploying the project from a Windows development environment to a Debian Linux server introduced
several important technical considerations. Unlike Windows, Linux enforces strict case-sensitivity,
different file-path rules, and more rigid PHP parsing, which meant that code that worked locally did not
always behave the same way on the server. The deployment process required configuring Apache
correctly, ensuring PHP was enabled, and verifying that all files were placed in the correct directories
under /var/www/html. I also had to adjust file permissions so that Apache could read the project files
and execute PHP scripts without errors.

One of the issues encountered was that some pages returned a “500 Internal Server Error”. This is
because the original implementation used a PHP match expression that Windows accepted but
Debian rejected due to stricter parsing. This was resolved by rewriting the logic using a more portable
if/elseif structure. This issue demonstrates the importance of testing on all relevant operating systems,
and using portable code syntax.

I tested the entire site on the live server to confirm that the level system, emoji rendering, card grid,
and navigation all behaved consistently. This highlighted the importance of cross-platform
compatibility and careful attention to detail. By resolving these deployment-specific issues, the
project became stable, portable, and fully functional in a real hosting environment.

## Conclusion:

Overall, the project successfully meets the requirements of the coursework by demonstrating a
complete, multi‑level memory game built with PHP, HTML, CSS, and JavaScript. The design choices
prioritised modularity, clarity, and cross‑platform compatibility. Challenges such as emoji alignment,
session handling, and Linux deployment were resolved through iterative testing and refinement. With
more time, future improvements could include persistent score tracking, animations, or additional
levels. Nonetheless, the final product is functional, polished, and fully operational on both local and
server environments.