<?php
// index.php - ELO Scoring Logic

// Start session to store match history and selected values
session_start();

// --- Configuration ---
define('K_FACTOR', 32);
define('DEFAULT_ELO', 1000);
$values_file = 'values.json';

// --- Functions (remain unchanged) ---

function getExpectedScore(float $ratingA, float $ratingB): float {
    return 1 / (1 + 10 ** (($ratingB - $ratingA) / 400));
}

function updateEloRatings(float &$ratingWinner, float &$ratingLoser) {
    $expectedWinner = getExpectedScore($ratingWinner, $ratingLoser);
    $expectedLoser = getExpectedScore($ratingLoser, $ratingWinner);

    $ratingWinner += K_FACTOR * (1 - $expectedWinner);
    $ratingLoser += K_FACTOR * (0 - $expectedLoser);
}

function calculateEloScores(array $allItems, array $matches): array {
    $scores = array_fill_keys($allItems, DEFAULT_ELO);
    
    foreach ($matches as $match) {
        $winner = $match[0];
        $loser = $match[1];
        if (isset($scores[$winner]) && isset($scores[$loser])) {
            updateEloRatings($scores[$winner], $scores[$loser]);
        }
    }
    
    arsort($scores);
    return $scores;
}

function selectNextPair(array $scores, array $allItems): array {
    if (count($allItems) < 2) {
        return [];
    }
    
    if (count(array_unique(array_values($scores))) === 1) {
        return [$allItems[0], $allItems[1]];
    }

    $minDifference = PHP_FLOAT_MAX;
    $bestPair = [$allItems[0], $allItems[1]];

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

if (!file_exists($values_file)) {
    die("Error: {$values_file} not found.");
}
$allValuesFromJson = json_decode(file_get_contents($values_file), true);

// Handle global actions
if (isset($_GET['action']) && $_GET['action'] === 'reset') {
    unset($_SESSION['selected_values']);
    unset($_SESSION['matches']);
    header('Location: .');
    exit;
}

// Handle initial value selection submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['values'])) {
    $selected = array_intersect($allValuesFromJson, $_POST['values']);
    $_SESSION['selected_values'] = array_values($selected); // Re-index the array
    $_SESSION['matches'] = []; // Reset matches for the new selection
    header('Location: .'); // Redirect to avoid form re-submission
    exit;
}

// Determine the application state
$app_state = (isset($_SESSION['selected_values']) && !empty($_SESSION['selected_values'])) ? 'comparison' : 'selection';

if ($app_state === 'selection') {
    // --- Data for Selection View ---
    $title = "Werte-Auswahl";
    $selection_explanation = "Wählen Sie aus der folgenden Liste die Werte aus, die für Sie persönlich am relevantesten sind. Sie werden diese anschließend paarweise vergleichen, um Ihre persönliche Rangliste zu erstellen.";
    shuffle($allValuesFromJson);
    $selectableValues = $allValuesFromJson;
    $selection_submit_button = "Auswahl bestätigen";

} else { // $app_state === 'comparison'
    $allValues = $_SESSION['selected_values'];

    // Handle a submitted match
    if (isset($_GET['winner']) && isset($_GET['loser'])) {
        $winner = urldecode($_GET['winner']);
        $loser = urldecode($_GET['loser']);

        if (in_array($winner, $allValues) && in_array($loser, $allValues)) {
            $_SESSION['matches'][] = [$winner, $loser];
        }
        
        header('Location: .');
        exit;
    }

    // --- Data Preparation for Comparison View ---
    $matches = $_SESSION['matches'] ?? [];
    $rankedValues = calculateEloScores($allValues, $matches);
    $nextPair = count($allValues) >= 2 ? selectNextPair($rankedValues, $allValues) : [];

    // UI Strings (German)
    $title = "Wertearbeit";
    $elo_explanation = "Die ELO-Zahl ist eine Bewertungsmethode, die ursprünglich für Schachspieler entwickelt wurde. Klicken Sie auf die Karte des Wertes, den Sie persönlich bevorzugen. Ihre Auswahl verfeinert die Rangliste unten.";
    $table_header_rank = "Rang";
    $table_header_value = "Wert";
    $table_header_score = "ELO-Score";
    $reset_button_text = "Neue Auswahl treffen";
    $ranking_title = "Ihre persönliche Rangliste";
}

// --- Render View ---
require 'template.php';
