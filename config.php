<?php
// config.php - Database configuration

// Database settings
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "brick_breaker_db";

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create tables if they don't exist
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE IF NOT EXISTS scores (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    level INT(11) DEFAULT 1,
    score INT(11) DEFAULT 0,
    high_score INT(11) DEFAULT 0,
    lives INT(11) DEFAULT 3,
    unlocked_levels INT(11) DEFAULT 1,
    play_count INT(11) DEFAULT 0,
    last_played TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn, $sql);

$sql = "CREATE TABLE IF NOT EXISTS powerups (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    powerup_type VARCHAR(50),
    quantity INT(11) DEFAULT 0
)";
mysqli_query($conn, $sql);

// Start session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to execute query
function query($sql) {
    global $conn;
    return mysqli_query($conn, $sql);
}

// Function to escape string
function escape($string) {
    global $conn;
    return mysqli_real_escape_string($conn, $string);
}

// Function to fetch array
function fetch_array($result) {
    return mysqli_fetch_assoc($result);
}

// Function to count rows
function num_rows($result) {
    return mysqli_num_rows($result);
}
?>