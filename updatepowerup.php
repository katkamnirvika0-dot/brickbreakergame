<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$user_id = $_SESSION['user_id'];
$powerup_type = mysqli_real_escape_string($conn, $_POST['powerup_type']);
$quantity_change = intval($_POST['quantity_change']);

// Check if powerup exists
$check_sql = "SELECT quantity FROM powerups WHERE user_id = $user_id AND powerup_type = '$powerup_type'";
$result = mysqli_query($conn, $check_sql);

if (mysqli_num_rows($result) > 0) {
    $current = mysqli_fetch_assoc($result);
    $new_quantity = max(0, $current['quantity'] + $quantity_change);
    
    $update_sql = "UPDATE powerups SET quantity = $new_quantity WHERE user_id = $user_id AND powerup_type = '$powerup_type'";
} else {
    $new_quantity = max(0, $quantity_change);
    $insert_sql = "INSERT INTO powerups (user_id, powerup_type, quantity) VALUES ($user_id, '$powerup_type', $new_quantity)";
    mysqli_query($conn, $insert_sql);
}

if (isset($update_sql) && mysqli_query($conn, $update_sql)) {
    echo json_encode(['success' => true, 'new_quantity' => $new_quantity]);
} else {
    echo json_encode(['success' => false, 'error' => mysqli_error($conn)]);
}
?> 
