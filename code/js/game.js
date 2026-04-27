// GAME STATE VARIABLES
let cards = []; // all card objects
let flippedCards = []; // currently flipped cards
let matchedCount = 0; // number of matched groups
let attempts = 0; // number of attempts made
let matchSize = 2; // how many cards form a match (2, 3, 4)
let startTime = null; // timestamp when the game begins
let timerInterval = null; // reference to timer loop

// DOM ELEMENTS
// retrieves key UI containers so the script can show/hide them
const gameDiv = document.getElementById("gameDiv");
const startBtn = document.getElementById("start-btn");
const cardsGrid = document.getElementById("cards");
const statusPanel = document.getElementById("status");
const gameCompleteDiv = document.getElementById("game-complete");
const gameOverDiv = document.getElementById("game-over");
const contentBox = document.querySelector(".inner-box");

// Elements that display live stats
const attemptsSpan = document.getElementById("attempts");
const timeSpan = document.getElementById("time");
const scoreSpan = document.getElementById("score");

// Elements shown on the "Level Complete" screen
const finalAttemptsSpan = document.getElementById("final-attempts");
const finalTimeSpan = document.getElementById("final-time");
const finalScoreSpan = document.getElementById("final-score");

// Hidden form inputs used to submit scores to leaderboard.php
const finalScoreInput = document.getElementById("final_score_input");
const attemptsInput = document.getElementById("attempts_input");
const timeInput = document.getElementById("time_input");

// START BUTTON HANDLER
startBtn.addEventListener("click", () => {
    // hides the intro screen
    gameDiv.classList.add("hidden");
    // shows the status panel and grid card
    statusPanel.classList.remove("hidden");
    cardsGrid.classList.remove("hidden");
    // calls initGame() to begin gameplay
    initGame();
});

// INITIALISE GAME
function initGame() {

    // determine match size
    // reads card attributes from HTML
    const gameCards = cardsGrid.querySelectorAll(".card");
    const uniqueKeys = new Set(
        [...gameCards].map(c =>
            c.dataset.colour + c.dataset.eyes + c.dataset.mouth
        )
    );
    // calculates match size automatically (pairs, triplets, quads)
    matchSize = gameCards.length / uniqueKeys.size;

    // builds card objects
    // converts each card <div> into a JS object with metadata
    cards = [...gameCards].map((div, index) => ({
        id: index,
        colour: div.dataset.colour,
        eyes: div.dataset.eyes,
        mouth: div.dataset.mouth,
        matched: false,
        element: div
    }));

    // reset counters
    attempts = 0;
    matchedCount = 0;
    flippedCards = [];

    // reset UI
    attemptsSpan.textContent = "0";
    scoreSpan.textContent = "0";
    timeSpan.textContent = "0.0";
    gameCompleteDiv.classList.add("hidden");
    contentBox.classList.remove("gold-background");

    // attach click handlers
    cards.forEach(card => {
        card.element.className = "card";
        card.element.addEventListener("click", () => onCardClick(card));
    });

    // start timer
    startTime = Date.now();
    if (timerInterval) clearInterval(timerInterval);
    timerInterval = setInterval(updateTime, 100);
}

// TIMER LOOP
function updateTime() {
    // updates the time display every 0.1 seconds
    const elapsed = (Date.now() - startTime) / 1000;
    timeSpan.textContent = elapsed.toFixed(1);

    // recalculates score continuously
    const score = calculateScore();
    scoreSpan.textContent = score;

    // lose condition (score reaching 0)
    if (score == 0) {
        cardsGrid.classList.add("hidden");
        gameOverDiv.classList.remove("hidden");
    }
}

// CARD CLICK HANDLER
function onCardClick(card) {
    // prevents invalid clicks
    if (card.matched) return; // already matched
    if (flippedCards.includes(card)) return; //already flipped
    if (flippedCards.length >= matchSize) return; // too many flipped

    // flips cards
    flipCard(card);
    flippedCards.push(card);

    // if enough cards are flipped
    if (flippedCards.length === matchSize) {
        attempts++;
        attemptsSpan.textContent = attempts;
        checkMatch();
    }
}

// FLIP + UNFLIP
// visually reveals the card
function flipCard(card) {
    card.element.classList.add("flipped");
    card.element.classList.add(card.colour, card.eyes, card.mouth);
}
// resets cards to face-down
function unflipCards(cardsToUnflip) {
    cardsToUnflip.forEach(card => {
        card.element.className = "card";
    });
}

// MATCH CHECK
function checkMatch() {
    const first = flippedCards[0];
    // checks if all attributes match
    const allMatch = flippedCards.every(c =>
        c.colour === first.colour &&
        c.eyes === first.eyes &&
        c.mouth === first.mouth
    );
    // marks cards as matched
    if (allMatch) {
        flippedCards.forEach(c => {
            c.matched = true;
            c.element.classList.add("matched");
        });

        matchedCount++;
        flippedCards = [];
        
        // check win condition
        const totalUnique = cards.length / matchSize;
        if (matchedCount === totalUnique) {
            endGame();
        }
    
        // if not matched, flips cards back after 0.8 seconds
    } else {
        setTimeout(() => {
            unflipCards(flippedCards);
            flippedCards = [];
        }, 800);
    }
}

// SCORING
// score decreases with time and attempts
// minimum score is 0
function calculateScore() {
    const elapsed = (Date.now() - startTime) / 1000;
    const base = 2000;
    const penalty = attempts * 40 + elapsed * 8;
    return Math.max(0, Math.round(base - penalty));
}

// END GAME
function endGame() {
    clearInterval(timerInterval);

    // calculate final stats
    const elapsed = (Date.now() - startTime) / 1000;
    const score = calculateScore();

    // update UI
    finalAttemptsSpan.textContent = attempts;
    finalTimeSpan.textContent = elapsed.toFixed(1);
    finalScoreSpan.textContent = score;

    // fill hidden form inputs
    if (finalScoreInput) {
        finalScoreInput.value = score;
        attemptsInput.value = attempts;
        timeInput.value = elapsed.toFixed(1);
    }

    // hide gameplay UI
    cardsGrid.classList.add("hidden");
    statusPanel.classList.add("hidden");

    // Gold background if beating previous high score
    if (score > previousBestScore) {
        contentBox.classList.add("gold-background");
    } else {
        contentBox.classList.remove("gold-background");
    }

    // show completion screen
    gameCompleteDiv.classList.remove("hidden");
}