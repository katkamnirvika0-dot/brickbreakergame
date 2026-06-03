<?php
// database.php - Database setup file

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "brick_breaker_db";

// Create connection
$conn = mysqli_connect($host, $username, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if (mysqli_query($conn, $sql)) {
    echo "Database created successfully or already exists<br>";
} else {
    die("Error creating database: " . mysqli_error($conn));
}

// Select database
mysqli_select_db($conn, $database);

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "Users table created successfully<br>";
} else {
    die("Error creating users table: " . mysqli_error($conn));
}

// Create scores table
$sql = "CREATE TABLE IF NOT EXISTS scores (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    level INT(11) DEFAULT 1,
    score INT(11) DEFAULT 0,
    high_score INT(11) DEFAULT 0,
    lives INT(11) DEFAULT 3,
    unlocked_levels INT(11) DEFAULT 1,
    last_played TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "Scores table created successfully<br>";
} else {
    die("Error creating scores table: " . mysqli_error($conn));
}

// Create powerups table
$sql = "CREATE TABLE IF NOT EXISTS powerups (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    powerup_type VARCHAR(50),
    quantity INT(11) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $sql)) {
    echo "Powerups table created successfully<br>";
} else {
    die("Error creating powerups table: " . mysqli_error($conn));
}

echo "Database setup completed successfully!";

// Close connection
mysqli_close($conn);

// Redirect to index page after setup
header("refresh:3;url=index.php");
?> 
