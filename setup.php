<?php
// setup.php - Run this once to setup database

echo "<h2>Brick Breaker Game Database Setup</h2>";
echo "<p>Setting up database and tables...</p>";

// Database configuration
$host = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = mysqli_connect($host, $username, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS brick_breaker_db";
if (mysqli_query($conn, $sql)) {
    echo "✅ Database created successfully<br>";
} else {
    echo "❌ Error creating database: " . mysqli_error($conn) . "<br>";
}

// Select database
mysqli_select_db($conn, "brick_breaker_db");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Users table created successfully<br>";
} else {
    echo "❌ Error creating users table: " . mysqli_error($conn) . "<br>";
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
    play_count INT(11) DEFAULT 0,
    last_played TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Scores table created successfully<br>";
} else {
    echo "❌ Error creating scores table: " . mysqli_error($conn) . "<br>";
}

// Create powerups table
$sql = "CREATE TABLE IF NOT EXISTS powerups (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    user_id INT(11) NOT NULL,
    powerup_type VARCHAR(50),
    quantity INT(11) DEFAULT 0
)";

if (mysqli_query($conn, $sql)) {
    echo "✅ Powerups table created successfully<br>";
} else {
    echo "❌ Error creating powerups table: " . mysqli_error($conn) . "<br>";
}

// Add foreign keys
$sql = "ALTER TABLE scores ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE";
mysqli_query($conn, $sql);

$sql = "ALTER TABLE powerups ADD FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE";
mysqli_query($conn, $sql);

echo "<hr>";
echo "<h3>✅ Database setup completed!</h3>";
echo "<p>You can now:</p>";
echo "<ol>";
echo "<li><a href='index.php'>Go to Login Page</a></li>";
echo "<li><a href='register.php'>Register New Account</a></li>";
echo "</ol>";

// Close connection
mysqli_close($conn);
?> 
