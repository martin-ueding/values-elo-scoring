<?php
// index.php - ELO Scoring Logic

// Start session to store match history
session_start();

// --- Configuration ---
define('K_FACTOR', 32);
define('DEFAULT_ELO', 1000);
$values_file = 'values.json';

// --- Functions ---

/**
 * Calculates the expected score of player A against player B.
 * @param float $ratingA Player A's rating.
 * @param float $ratingB Player B's rating.
 * @return float The expected score.
 */
function getExpectedScore(float $ratingA, float $ratingB): float {
    return 1 / (1 + 10 ** (($ratingB - $ratingA) / 400));
}

/**
 * Updates the ratings of a winner and a loser based on ELO formula.
 * @param float &$ratingWinner The winner's rating (passed by reference).
 * @param float &$ratingLoser The loser's rating (passed by reference).
 */
function updateEloRatings(float &$ratingWinner, float &$ratingLoser) {
    $expectedWinner = getExpectedScore($ratingWinner, $ratingLoser);
    $expectedLoser = getExpectedScore($ratingLoser, $ratingWinner);

    $ratingWinner += K_FACTOR * (1 - $expectedWinner);
    $ratingLoser += K_FACTOR * (0 - $expectedLoser);
}

/**
 * Calculates all ELO scores based on the match history.
 * @param array $allItems A list of all possible items.
 * @param array $matches The history of matches, where each match is [winner, loser].
 * @return array An associative array of items and their calculated scores, sorted descending.
 */
function calculateEloScores(array $allItems, array $matches): array {
    $scores = array_fill_keys($allItems, DEFAULT_ELO);
    
    foreach ($matches as $match) {
        $winner = $match[0];
        $loser = $match[1];
        if (isset($scores[$winner]) && isset($scores[$loser])) {
            updateEloRatings($scores[$winner], $scores[$loser]);
        }
    }
    
    arsort($scores); // Sort scores from highest to lowest
    return $scores;
}

/**
 * Selects the next pair of items to be compared.
 * It prioritizes pairs with the closest ELO scores to maximize information gain.
 * @param array $scores Associative array of scores.
 * @param array $allItems All possible items.
 * @return array An array containing two items to compare.
 */
function selectNextPair(array $scores, array $allItems): array {
    if (count($allItems) < 2) {
        return [];
    }
    
    // If no matches yet, just pick the first two items.
    if (count(array_unique(array_values($scores))) === 1) {
        return [$allItems[0], $allItems[1]];
    }

    $minDifference = PHP_FLOAT_MAX;
    $bestPair = [$allItems[0], $allItems[1]];

    // Find the two items with the closest scores
    for ($i = 0; $i < count($allItems); $i++) {
        for ($j = $i + 1; $j < count($allItems); $j++) {
            $itemA = $allItems[$i];
            $itemB = $allItems[$j];
            
            $difference = abs($scores[$itemA] - $scores[$itemB]);
            
            if ($difference < $minDifference) {
                $minDifference = $difference;
                $bestPair = [$itemA, $itemB];
            }
        }
    }
    
    return $bestPair;
}


// --- Controller Logic ---

// Load the list of values from the JSON file
if (!file_exists($values_file)) {
    die("Error: {$values_file} not found.");
}
$allValues = json_decode(file_get_contents($values_file), true);

// Handle reset action
if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    $_SESSION['matches'] = [];
    header('Location: /');
    exit;
}

// Handle a submitted match
if (isset($_GET['winner']) && isset($_GET['loser'])) {
    $winner = urldecode($_GET['winner']);
    $loser = urldecode($_GET['loser']);

    // Ensure the values are valid before storing
    if (in_array($winner, $allValues) && in_array($loser, $allValues)) {
        if (!isset($_SESSION['matches'])) {
            $_SESSION['matches'] = [];
        }
        $_SESSION['matches'][] = [$winner, $loser];
    }
    
    // Redirect to clean the URL
    header('Location: /');
    exit;
}

// --- Data Preparation for View ---

$matches = $_SESSION['matches'] ?? [];
$rankedValues = calculateEloScores($allValues, $matches);
$nextPair = selectNextPair($rankedValues, $allValues);

// UI Strings (German)
$title = "Wertearbeit";
$elo_explanation = "Die ELO-Zahl ist eine Bewertungsmethode, die ursprünglich für Schachspieler entwickelt wurde. Sie bewertet die relative Stärke der Spieler in einem Nullsummenspiel. Klicken Sie auf die Karte des Wertes, den Sie persönlich bevorzugen. Ihre Auswahl verfeinert die Rangliste unten.";
$table_header_rank = "Rang";
$table_header_value = "Wert";
$table_header_score = "ELO-Score";
$reset_button_text = "Bewertung zurücksetzen";
$ranking_title = "Rangliste";


// --- Render View ---
require 'template.php';

