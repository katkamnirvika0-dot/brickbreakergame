<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];

// Get current unlocked levels
$sql = "SELECT unlocked_levels FROM scores WHERE user_id = $user_id";
$result = query($sql);

$unlocked_levels = 1;
if ($result && num_rows($result) > 0) {
    $data = fetch_array($result);
    $unlocked_levels = $data['unlocked_levels'];
}

// Unlock next level (max 5)
$new_level = min($unlocked_levels + 1, 5);

$update_sql = "UPDATE scores SET unlocked_levels = $new_level WHERE user_id = $user_id";

if (query($update_sql)) {
    echo json_encode([
        'success' => true, 
        'unlocked_level' => $new_level,
        'message' => 'Level ' . $new_level . ' unlocked!'
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'Failed to unlock level']);
}
?>