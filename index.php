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
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];
    
    $sql = "SELECT * FROM users WHERE username = '$username' OR email = '$username'";
    $result = mysqli_query($conn, $sql);
    
    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);
        if (password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            
            // Check if user has score record
            $check_sql = "SELECT id FROM scores WHERE user_id = {$user['id']}";
            $check_result = mysqli_query($conn, $check_sql);
            if (mysqli_num_rows($check_result) == 0) {
                mysqli_query($conn, "INSERT INTO scores (user_id) VALUES ({$user['id']})");
            }
            
            header('Location: dashboard.php');
            exit();
        } else {
            $error = 'Invalid password!';
        }
    } else {
        $error = 'User not found!';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Brick Breaker Game</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <div class="login-box">
            <div class="game-header">
                <h1><i class="fas fa-gamepad"></i> BRICK BREAKER</h1>
                <p class="subtitle">Break bricks, score points, become champion!</p>
            </div>
            
            <?php if ($error): ?>
            <div class="alert error">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" action="" class="login-form">
                <h2><i class="fas fa-sign-in-alt"></i> Login to Play</h2>
                
                <div class="form-group">
                    <label><i class="fas fa-user"></i> Username or Email</label>
                    <input type="text" name="username" required placeholder="Enter username or email">
                </div>
                
                <div class="form-group">
                    <label><i class="fas fa-lock"></i> Password</label>
                    <input type="password" name="password" required placeholder="Enter your password">
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fas fa-sign-in-alt"></i> Login Now
                </button>
            </form>
            
            <div class="form-footer">
                <p>Don't have an account? <a href="register.php" class="register-link">Register here</a></p>
            </div>
            
            <div class="game-features">
                <h3><i class="fas fa-star"></i> Game Features</h3>
                <div class="features-grid">
                    <div class="feature">
                        <i class="fas fa-layer-group"></i>
                        <span>5 Levels</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-trophy"></i>
                        <span>Leaderboard</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-gift"></i>
                        <span>Power-ups</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-chart-line"></i>
                        <span>Track Scores</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>