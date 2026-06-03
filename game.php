<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$level = isset($_GET['level']) ? intval($_GET['level']) : 1;

// Check if level is unlocked
$check_sql = "SELECT unlocked_levels FROM scores WHERE user_id = $user_id";
$result = query($check_sql);

$unlocked_levels = 1; // Default
if ($result && num_rows($result) > 0) {
    $data = fetch_array($result);
    $unlocked_levels = $data['unlocked_levels'];
} else {
    // Create record if doesn't exist
    query("INSERT INTO scores (user_id) VALUES ($user_id)");
}

if ($level > $unlocked_levels) {
    header('Location: dashboard.php');
    exit();
}

// Get powerups
$powerup_sql = "SELECT * FROM powerups WHERE user_id = $user_id";
$powerup_result = query($powerup_sql);
$powerups = [];
while ($row = fetch_array($powerup_result)) {
    $powerups[$row['powerup_type']] = $row['quantity'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Level <?php echo $level; ?> - Brick Breaker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="game-container">
        <div class="game-header">
            <h1><i class="fas fa-gamepad"></i> Brick Breaker - Level <?php echo $level; ?></h1>
            <div class="player-info">
                <span><i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="dashboard.php" class="btn btn-small"><i class="fas fa-home"></i> Dashboard</a>
                <a href="logout.php" class="btn btn-small btn-danger"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </div>
        
        <div class="game-layout">
            <!-- Left Side: Controls -->
            <div class="game-controls">
                <h3><i class="fas fa-cogs"></i> Controls</h3>
                <div class="controls-list">
                    <div class="control">
                        <i class="fas fa-arrow-left"></i>
                        <span>Move Left</span>
                    </div>
                    <div class="control">
                        <i class="fas fa-arrow-right"></i>
                        <span>Move Right</span>
                    </div>
                    <div class="control">
                        <i class="fas fa-space-shuttle"></i>
                        <span>Launch Ball (Space)</span>
                    </div>
                    <div class="control">
                        <i class="fas fa-pause"></i>
                        <span>Pause (P)</span>
                    </div>
                </div>
                
                <div class="action-buttons">
                    <button id="startBtn" class="btn btn-success">
                        <i class="fas fa-play"></i> Start Game
                    </button>
                    <button id="pauseBtn" class="btn btn-warning">
                        <i class="fas fa-pause"></i> Pause
                    </button>
                    <button id="restartBtn" class="btn btn-danger">
                        <i class="fas fa-redo"></i> Restart
                    </button>
                </div>
                
                <div class="powerups-section">
                    <h4><i class="fas fa-gift"></i> Power-ups</h4>
                    <div class="powerup-buttons">
                        <?php if (!empty($powerups)): ?>
                            <?php foreach ($powerups as $type => $quantity): ?>
                            <button class="powerup-btn" data-type="<?php echo $type; ?>" data-quantity="<?php echo $quantity; ?>">
                                <?php
                                $icon = 'fa-star';
                                $name = 'Power-up';
                                if ($type == 'extend_paddle') {
                                    $icon = 'fa-arrows-alt-h';
                                    $name = 'Extend';
                                } elseif ($type == 'slow_ball') {
                                    $icon = 'fa-tachometer-alt';
                                    $name = 'Slow';
                                } elseif ($type == 'extra_life') {
                                    $icon = 'fa-heart';
                                    $name = 'Life';
                                }
                                ?>
                                <i class="fas <?php echo $icon; ?>"></i>
                                <span><?php echo $name; ?></span>
                                <small>x<?php echo $quantity; ?></small>
                            </button>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="color: #ccc; text-align: center;">No power-ups available</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Right Side: Game Area -->
            <div class="game-area">
                <!-- Game Stats -->
                <div class="game-stats">
                    <div class="stat">
                        <i class="fas fa-heart"></i>
                        <div class="stat-info">
                            <span>Lives</span>
                            <strong id="lives">3</strong>
                        </div>
                    </div>
                    <div class="stat">
                        <i class="fas fa-star"></i>
                        <div class="stat-info">
                            <span>Score</span>
                            <strong id="score">0</strong>
                        </div>
                    </div>
                    <div class="stat">
                        <i class="fas fa-flag"></i>
                        <div class="stat-info">
                            <span>Level</span>
                            <strong id="levelDisplay"><?php echo $level; ?></strong>
                        </div>
                    </div>
                    <div class="stat">
                        <i class="fas fa-bricks"></i>
                        <div class="stat-info">
                            <span>Bricks</span>
                            <strong id="bricks">0</strong>
                        </div>
                    </div>
                </div>
                
                <!-- GAME CANVAS (Yeh woh jagah hai jahan game dikhega) -->
                <div class="canvas-container">
                    <canvas id="gameCanvas" width="800" height="500"></canvas>
                    
                    <!-- Start Message -->
                    <div class="game-message" id="startMessage">
                        <h2>Level <?php echo $level; ?></h2>
                        <p>Ready to break some bricks?</p>
                        <button id="startGameBtn" class="btn btn-success btn-large">
                            <i class="fas fa-play"></i> Start Game
                        </button>
                    </div>
                    
                    <!-- Game Over Message -->
                    <div class="game-message" id="gameOverMessage" style="display: none;">
                        <h2>Game Over!</h2>
                        <p id="finalScore">Score: 0</p>
                        <div class="message-buttons">
                            <button id="restartGameBtn" class="btn btn-primary">
                                <i class="fas fa-redo"></i> Play Again
                            </button>
                            <a href="dashboard.php" class="btn btn-outline">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </div>
                    </div>
                    
                    <!-- Level Complete Message -->
                    <div class="game-message" id="levelCompleteMessage" style="display: none;">
                        <h2>Level Complete!</h2>
                        <p id="levelScore">Score: 0</p>
                        <div class="message-buttons">
                            <?php if ($level < 5): ?>
                            <button id="nextLevelBtn" class="btn btn-success">
                                <i class="fas fa-arrow-right"></i> Next Level
                            </button>
                            <?php endif; ?>
                            <a href="dashboard.php" class="btn btn-outline">
                                <i class="fas fa-home"></i> Dashboard
                            </a>
                        </div>
                    </div>
                </div>
                
                <!-- Instructions -->
                <div class="instructions">
                    <h4><i class="fas fa-info-circle"></i> How to Play</h4>
                    <ul>
                        <li>Use <strong>LEFT</strong> and <strong>RIGHT</strong> arrow keys to move paddle</li>
                        <li>Press <strong>SPACEBAR</strong> to launch ball</li>
                        <li>Break all bricks to complete level</li>
                        <li>Don't let ball fall below paddle</li>
                        <li>Collect power-ups for special abilities</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Game data from PHP
        const gameData = {
            userId: <?php echo $user_id; ?>,
            level: <?php echo $level; ?>,
            unlockedLevels: <?php echo $unlocked_levels; ?>
        };
    </script>
    
    <!-- GAME JAVASCRIPT FILE -->
    <script src="game.js"></script>
</body>
</html>