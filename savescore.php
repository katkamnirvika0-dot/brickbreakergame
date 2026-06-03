<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$score = intval($_POST['score'] ?? 0);
$level = intval($_POST['level'] ?? 1);
$lives = intval($_POST['lives'] ?? 3);

// Get current stats
$sql = "SELECT * FROM scores WHERE user_id = $user_id";
$result = query($sql);

if ($result && num_rows($result) > 0) {
    $current = fetch_array($result);
    
    // HIGH SCORE FIX: Only update if current score is higher
    $high_score = $current['high_score'];
    if ($score > $high_score) {
        $high_score = $score;
    }
    
    $total_score = $current['score'] + $score;
    $play_count = $current['play_count'] + 1;
    
    // UNLOCK NEXT LEVEL if current level completed
    $unlocked_levels = $current['unlocked_levels'];
    if ($level > $unlocked_levels && $level <= 5) {
        $unlocked_levels = $level;
    }
    
    $update_sql = "UPDATE scores SET 
                    score = $total_score,
                    high_score = $high_score,
                    level = $level,
                    lives = $lives,
                    unlocked_levels = $unlocked_levels,
                    play_count = $play_count,
                    last_played = NOW()
                  WHERE user_id = $user_id";
} else {
    // Create new record
    $update_sql = "INSERT INTO scores (user_id, score, high_score, level, lives, unlocked_levels, play_count) 
                   VALUES ($user_id, $score, $score, $level, $lives, $level, 1)";
}

if (query($update_sql)) {
    echo json_encode([
        'success' => true, 
        'message' => 'Score saved',
        'high_score' => $high_score ?? $score,
        'unlocked_levels' => $unlocked_levels ?? $level
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>