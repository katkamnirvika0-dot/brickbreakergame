<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Get user stats
$score_sql = "SELECT * FROM scores WHERE user_id = $user_id";
$score_result = query($score_sql);

// Check if stats exist
$stats = [];
if ($score_result && num_rows($score_result) > 0) {
    $stats = fetch_array($score_result);
} else {
    // Create default stats
    query("INSERT INTO scores (user_id) VALUES ($user_id)");
    $stats = [
        'score' => 0,
        'high_score' => 0,
        'unlocked_levels' => 1,
        'play_count' => 0,
        'last_played' => date('Y-m-d H:i:s')
    ];
}

// Get powerups
$powerup_sql = "SELECT * FROM powerups WHERE user_id = $user_id";
$powerup_result = query($powerup_sql);
$powerups = [];
while ($row = fetch_array($powerup_result)) {
    $powerups[$row['powerup_type']] = $row['quantity'];
}

// Get top 5 players
$leaderboard_sql = "SELECT u.username, s.high_score, s.unlocked_levels 
                   FROM scores s 
                   JOIN users u ON s.user_id = u.id 
                   ORDER BY s.high_score DESC 
                   LIMIT 5";
$leaderboard_result = query($leaderboard_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Brick Breaker</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="user-info">
                <h2><i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($username); ?></h2>
                <div class="user-stats">
                    <div class="stat">
                        <i class="fas fa-trophy"></i>
                        <div>
                            <span>High Score</span>
                            <strong><?php echo number_format($stats['high_score']); ?></strong>
                        </div>
                    </div>
                    <div class="stat">
                        <i class="fas fa-flag"></i>
                        <div>
                            <span>Level</span>
                            <strong><?php echo $stats['unlocked_levels']; ?>/5</strong>
                        </div>
                    </div>
                </div>
            </div>
            
            <nav class="menu">
                <a href="dashboard.php" class="active">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="game.php">
                    <i class="fas fa-play"></i> Play Game
                </a>
                <a href="logout.php">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </nav>
            
            <div class="powerups">
                <h3><i class="fas fa-gift"></i> Power-ups</h3>
                <?php if (!empty($powerups)): ?>
                    <?php foreach ($powerups as $type => $quantity): ?>
                    <div class="powerup">
                        <?php
                        $icon = 'fa-star';
                        $name = 'Power-up';
                        if ($type == 'extend_paddle') {
                            $icon = 'fa-arrows-alt-h';
                            $name = 'Extend Paddle';
                        } elseif ($type == 'slow_ball') {
                            $icon = 'fa-tachometer-alt';
                            $name = 'Slow Ball';
                        } elseif ($type == 'extra_life') {
                            $icon = 'fa-heart';
                            $name = 'Extra Life';
                        }
                        ?>
                        <i class="fas <?php echo $icon; ?>"></i>
                        <div>
                            <span><?php echo $name; ?></span>
                            <small>x<?php echo $quantity; ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p style="color: #ccc; text-align: center;">No power-ups yet</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="main-content">
            <div class="header">
                <h1>Brick Breaker Dashboard</h1>
                <div class="stats-cards">
                    <div class="card">
                        <i class="fas fa-chart-line"></i>
                        <div>
                            <h3>Total Score</h3>
                            <p><?php echo number_format($stats['score']); ?></p>
                        </div>
                    </div>
                    <div class="card">
                        <i class="fas fa-gamepad"></i>
                        <div>
                            <h3>Games Played</h3>
                            <p><?php echo $stats['play_count']; ?></p>
                        </div>
                    </div>
                    <div class="card">
                        <i class="fas fa-clock"></i>
                        <div>
                            <h3>Last Played</h3>
                            <p><?php 
                            if (!empty($stats['last_played']) && $stats['last_played'] != '0000-00-00 00:00:00') {
                                echo date('d M Y', strtotime($stats['last_played']));
                            } else {
                                echo 'Not played yet';
                            }
                            ?></p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="levels-section">
                <h2><i class="fas fa-layer-group"></i> Select Level</h2>
                <div class="levels">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                    <div class="level-card <?php echo $i <= $stats['unlocked_levels'] ? 'unlocked' : 'locked'; ?>">
                        <div class="level-header">
                            <h3>Level <?php echo $i; ?></h3>
                            <?php if ($i <= $stats['unlocked_levels']): ?>
                            <span class="badge unlocked">Unlocked</span>
                            <?php else: ?>
                            <span class="badge locked">Locked</span>
                            <?php endif; ?>
                        </div>
                        <div class="level-difficulty">
                            <?php for ($j = 1; $j <= 3; $j++): ?>
                            <i class="fas fa-star <?php echo $j <= $i ? 'active' : ''; ?>"></i>
                            <?php endfor; ?>
                        </div>
                        <div class="level-action">
                            <?php if ($i <= $stats['unlocked_levels']): ?>
                            <a href="game.php?level=<?php echo $i; ?>" class="btn btn-play">
                                <i class="fas fa-play"></i> Play Level
                            </a>
                            <?php else: ?>
                            <button class="btn btn-locked" disabled>
                                <i class="fas fa-lock"></i> Complete Level <?php echo $i-1; ?> to unlock
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endfor; ?>
                </div>
            </div>
            
            <div class="leaderboard">
                <h2><i class="fas fa-crown"></i> Top Players</h2>
                <table>
                    <thead>
                        <tr>
                            <th>Rank</th>
                            <th>Player</th>
                            <th>Score</th>
                            <th>Level</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $rank = 1; 
                        if ($leaderboard_result && num_rows($leaderboard_result) > 0):
                            while ($row = fetch_array($leaderboard_result)): 
                        ?>
                        <tr class="<?php echo $row['username'] == $username ? 'current-user' : ''; ?>">
                            <td>#<?php echo $rank++; ?></td>
                            <td><?php echo htmlspecialchars($row['username']); ?></td>
                            <td><?php echo number_format($row['high_score']); ?></td>
                            <td>Level <?php echo $row['unlocked_levels']; ?></td>
                        </tr>
                        <?php 
                            endwhile;
                        else: 
                        ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No players yet</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>