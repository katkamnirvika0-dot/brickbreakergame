<?php
session_start();

// Database config
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "brick_breaker_db";

// Create connection
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    // Validation
    if (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address!';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters!';
    } elseif ($password != $confirm_password) {
        $error = 'Passwords do not match!';
    } else {
        // Check if user exists
        $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
        $check_result = mysqli_query($conn, $check_sql);
        
        if (mysqli_num_rows($check_result) > 0) {
            $error = 'Username or email already exists!';
        } else {
            // Create user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$hashed_password')";
            
            if (mysqli_query($conn, $sql)) {
                $user_id = mysqli_insert_id($conn);
                
                // Initialize game data
                mysqli_query($conn, "INSERT INTO scores (user_id) VALUES ($user_id)");
                
                // Add default powerups
                $powerups = [
                    ['extend_paddle', 3],
                    ['slow_ball', 2],
                    ['extra_life', 1]
                ];
                
                foreach ($powerups as $powerup) {
                    mysqli_query($conn, "INSERT INTO powerups (user_id, powerup_type, quantity) VALUES ($user_id, '{$powerup[0]}', {$powerup[1]})");
                }
                
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Brick Breaker Game</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="register-box">
            <div class="game-header">
                <h1><i class="fas fa-user-plus"></i> CREATE ACCOUNT</h1>
                <p class="subtitle">Join the Brick Breaker community!</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="alert success">
                <i class="fas fa-check-circle"></i> <?php echo $success; ?>
                <p><a href="index.php">Click here to login</a></p>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="register-form">
                <h2><i class="fas fa-user-edit"></i> Sign Up</h2>
                
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username</label>
                    <input type="text" name="username" required placeholder="Choose a username (min 3 chars)">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email Address</label>
                    <input type="email" name="email" required placeholder="Enter your email">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Create password (min 6 chars)">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Confirm Password</label>
                    <input type="password" name="confirm_password" required placeholder="Confirm your password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-user-plus"></i> Create Account
                </button>
            </form>
            
            <div class="form-footer">
                <p>Already have an account? <a href="index.php" class="login-link">Login here</a></p>
            </div>
            
            <div class="welcome-bonus">
                <h3><i class="fas fa-gift"></i> Welcome Bonus!</h3>
                <p>Get these power-ups when you register:</p>
                <div class="bonus-items">
                    <div class="bonus-item">
                        <div class="bonus-icon">
                            <i class="fas fa-arrows-alt-h"></i>
                        </div>
                        <div class="bonus-info">
                            <h4>Extend Paddle</h4>
                            <p>Make your paddle wider for 10 seconds</p>
                            <span class="bonus-count">x3</span>
                        </div>
                    </div>
                    <div class="bonus-item">
                        <div class="bonus-icon">
                            <i class="fas fa-tachometer-alt"></i>
                        </div>
                        <div class="bonus-info">
                            <h4>Slow Ball</h4>
                            <p>Slow down the ball for 5 seconds</p>
                            <span class="bonus-count">x2</span>
                        </div>
                    </div>
                    <div class="bonus-item">
                        <div class="bonus-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <div class="bonus-info">
                            <h4>Extra Life</h4>
                            <p>Get one extra life when needed</p>
                            <span class="bonus-count">x1</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>