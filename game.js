// ============ BRICK BREAKER GAME WITH POWER-UPS ============
// Game Variables
let canvas, ctx;
let gameRunning = false;
let gamePaused = false;
let score = 0;
let lives = 3;
let level = window.gameData ? window.gameData.level : 1;
let bricks = [];
let ball, paddle;
let powerups = []; // Power-ups array
let activePowerups = {}; // Active power-ups
let brickRowCount = 5;
let brickColumnCount = 8;
let brickWidth = 75;
let brickHeight = 20;
let brickPadding = 10;
let brickOffsetTop = 60;
let brickOffsetLeft = 30;

// Power-up types
const POWERUP_TYPES = {
    EXTEND_PADDLE: 'extend_paddle',
    SLOW_BALL: 'slow_ball',
    EXTRA_LIFE: 'extra_life',
    LASER: 'laser_power'
};

// Game Elements
const gameElements = {
    startBtn: document.getElementById('startBtn'),
    pauseBtn: document.getElementById('pauseBtn'),
    restartBtn: document.getElementById('restartBtn'),
    startGameBtn: document.getElementById('startGameBtn'),
    restartGameBtn: document.getElementById('restartGameBtn'),
    nextLevelBtn: document.getElementById('nextLevelBtn'),
    startMessage: document.getElementById('startMessage'),
    gameOverMessage: document.getElementById('gameOverMessage'),
    levelCompleteMessage: document.getElementById('levelCompleteMessage'),
    livesElement: document.getElementById('lives'),
    scoreElement: document.getElementById('score'),
    bricksElement: document.getElementById('bricks'),
    levelElement: document.getElementById('levelDisplay')
};

// Initialize Game
function initGame() {
    console.log("Initializing game... Level:", level);
    
    canvas = document.getElementById('gameCanvas');
    if (!canvas) {
        console.error("Canvas not found!");
        return;
    }
    
    ctx = canvas.getContext('2d');
    
    // Initialize paddle
    paddle = {
        x: canvas.width / 2 - 50,
        y: canvas.height - 20,
        width: 100,
        height: 10,
        speed: 7,
        dx: 0
    };
    
    // Initialize ball
    ball = {
        x: canvas.width / 2,
        y: canvas.height - 30,
        radius: 10,
        speed: 4 + (level * 0.5),
        dx: 4 + (level * 0.5),
        dy: -4 - (level * 0.5),
        active: false
    };
    
    // Clear powerups
    powerups = [];
    activePowerups = {};
    
    // Create bricks based on level
    brickRowCount = 5 + Math.floor(level / 2);
    brickColumnCount = 8 + Math.floor(level / 2);
    
    createBricks();
    setupEventListeners();
    updateStats();
    
    // Start game loop
    gameLoop();
    
    // Show start message
    if (gameElements.startMessage) {
        gameElements.startMessage.style.display = 'flex';
    }
}

// Create Bricks with Power-up Chance
function createBricks() {
    bricks = [];
    for (let c = 0; c < brickColumnCount; c++) {
        bricks[c] = [];
        for (let r = 0; r < brickRowCount; r++) {
            const brickX = c * (brickWidth + brickPadding) + brickOffsetLeft;
            const brickY = r * (brickHeight + brickPadding) + brickOffsetTop;
            
            // Different colors for different rows
            const colors = ['#FF6B6B', '#4ECDC4', '#45B7D1', '#96CEB4', '#FFEAA7', '#DDA0DD'];
            const color = colors[r % colors.length];
            
            // 30% chance for power-up brick (mark with star)
            const hasPowerup = Math.random() < 0.3;
            
            bricks[c][r] = {
                x: brickX,
                y: brickY,
                width: brickWidth,
                height: brickHeight,
                color: color,
                hasPowerup: hasPowerup,
                visible: true
            };
        }
    }
    updateBrickCount();
}

// Game Loop
function gameLoop() {
    // Clear canvas
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    
    // Draw game elements
    drawBricks();
    drawPowerups();
    drawBall();
    drawPaddle();
    
    // Update game state if running
    if (gameRunning && !gamePaused) {
        updateGame();
        updatePowerups();
    }
    
    requestAnimationFrame(gameLoop);
}

// Draw Bricks with Power-up Indicator
function drawBricks() {
    for (let c = 0; c < brickColumnCount; c++) {
        for (let r = 0; r < brickRowCount; r++) {
            const brick = bricks[c][r];
            if (brick.visible) {
                // Draw brick body
                ctx.fillStyle = brick.color;
                ctx.fillRect(brick.x, brick.y, brick.width, brick.height);
                
                // Draw brick border
                ctx.strokeStyle = '#333';
                ctx.strokeRect(brick.x, brick.y, brick.width, brick.height);
                
                // Draw power-up indicator (star) if brick has power-up
                if (brick.hasPowerup) {
                    ctx.fillStyle = 'gold';
                    ctx.font = 'bold 16px Arial';
                    ctx.textAlign = 'center';
                    ctx.fillText('★', brick.x + brick.width / 2, brick.y + brick.height / 2 + 5);
                }
            }
        }
    }
}

// Draw Power-ups
function drawPowerups() {
    powerups.forEach(powerup => {
        // Draw power-up box
        ctx.fillStyle = getPowerupColor(powerup.type);
        ctx.fillRect(powerup.x, powerup.y, 20, 20);
        
        // Draw power-up icon
        ctx.fillStyle = 'white';
        ctx.font = 'bold 14px Arial';
        ctx.textAlign = 'center';
        ctx.fillText(getPowerupIcon(powerup.type), powerup.x + 10, powerup.y + 14);
        
        // Draw glow effect
        ctx.strokeStyle = 'rgba(255, 255, 255, 0.5)';
        ctx.lineWidth = 2;
        ctx.strokeRect(powerup.x, powerup.y, 20, 20);
    });
}

// Draw Ball
function drawBall() {
    ctx.beginPath();
    ctx.arc(ball.x, ball.y, ball.radius, 0, Math.PI * 2);
    ctx.fillStyle = '#FF6B6B';
    ctx.fill();
    ctx.closePath();
    
    // Ball highlight
    ctx.beginPath();
    ctx.arc(ball.x - 3, ball.y - 3, 3, 0, Math.PI * 2);
    ctx.fillStyle = '#FFFFFF';
    ctx.fill();
    ctx.closePath();
}

// Draw Paddle
function drawPaddle() {
    // Paddle body
    ctx.fillStyle = '#667eea';
    ctx.fillRect(paddle.x, paddle.y, paddle.width, paddle.height);
    
    // Paddle highlight
    ctx.fillStyle = '#7c93ff';
    ctx.fillRect(paddle.x, paddle.y, paddle.width, 3);
    
    // Draw active power-up effects on paddle
    if (activePowerups[POWERUP_TYPES.EXTEND_PADDLE]) {
        ctx.fillStyle = 'rgba(76, 175, 80, 0.3)';
        ctx.fillRect(paddle.x, paddle.y - 5, paddle.width, 5);
    }
}

// Update Game State
function updateGame() {
    // Move paddle
    paddle.x += paddle.dx;
    
    // Keep paddle in bounds
    if (paddle.x < 0) paddle.x = 0;
    if (paddle.x + paddle.width > canvas.width) paddle.x = canvas.width - paddle.width;
    
    // Move ball if active
    if (ball.active) {
        ball.x += ball.dx;
        ball.y += ball.dy;
        
        // Wall collision (left/right)
        if (ball.x + ball.radius > canvas.width || ball.x - ball.radius < 0) {
            ball.dx = -ball.dx;
        }
        
        // Wall collision (top)
        if (ball.y - ball.radius < 0) {
            ball.dy = -ball.dy;
        }
        
        // Paddle collision
        if (
            ball.y + ball.radius > paddle.y &&
            ball.y - ball.radius < paddle.y + paddle.height &&
            ball.x > paddle.x &&
            ball.x < paddle.x + paddle.width
        ) {
            // Calculate bounce angle
            const hitPoint = (ball.x - (paddle.x + paddle.width / 2)) / (paddle.width / 2);
            ball.dx = hitPoint * 5;
            ball.dy = -Math.abs(ball.dy);
        }
        
        // Bottom wall collision (lose life)
        if (ball.y + ball.radius > canvas.height) {
            lives--;
            updateStats();
            
            if (lives <= 0) {
                gameOver();
                return;
            } else {
                resetBall();
            }
        }
        
        // Brick collision
        for (let c = 0; c < brickColumnCount; c++) {
            for (let r = 0; r < brickRowCount; r++) {
                const brick = bricks[c][r];
                if (brick.visible) {
                    if (
                        ball.x + ball.radius > brick.x &&
                        ball.x - ball.radius < brick.x + brick.width &&
                        ball.y + ball.radius > brick.y &&
                        ball.y - ball.radius < brick.y + brick.height
                    ) {
                        ball.dy = -ball.dy;
                        brick.visible = false;
                        score += 10 * level;
                        updateStats();
                        
                        // Spawn power-up if brick had power-up (30% chance)
                        if (brick.hasPowerup) {
                            spawnPowerup(brick.x + brick.width / 2, brick.y + brick.height / 2);
                        }
                        
                        // Check if level is complete
                        if (isLevelComplete()) {
                            levelComplete();
                            return;
                        }
                        break;
                    }
                }
            }
        }
    }
}

// Update Power-ups
function updatePowerups() {
    for (let i = powerups.length - 1; i >= 0; i--) {
        const powerup = powerups[i];
        
        // Move power-up down
        powerup.y += 2;
        
        // Power-up collected by paddle
        if (
            powerup.y + 20 > paddle.y &&
            powerup.x > paddle.x &&
            powerup.x < paddle.x + paddle.width
        ) {
            activatePowerup(powerup.type);
            powerups.splice(i, 1);
            updatePowerupUI(powerup.type);
            continue;
        }
        
        // Power-up fell off screen
        if (powerup.y > canvas.height) {
            powerups.splice(i, 1);
        }
    }
    
    // Update active power-up timers
    updateActivePowerups();
}

// Spawn Power-up
function spawnPowerup(x, y) {
    const powerupTypes = [
        POWERUP_TYPES.EXTEND_PADDLE,
        POWERUP_TYPES.SLOW_BALL,
        POWERUP_TYPES.EXTRA_LIFE
    ];
    
    const randomType = powerupTypes[Math.floor(Math.random() * powerupTypes.length)];
    
    powerups.push({
        x: x - 10,
        y: y - 10,
        type: randomType,
        width: 20,
        height: 20
    });
}

// Activate Power-up
function activatePowerup(type) {
    console.log("Power-up activated:", type);
    
    switch(type) {
        case POWERUP_TYPES.EXTEND_PADDLE:
            // Extend paddle for 10 seconds
            paddle.width = 150;
            activePowerups[POWERUP_TYPES.EXTEND_PADDLE] = Date.now() + 10000; // 10 seconds
            break;
            
        case POWERUP_TYPES.SLOW_BALL:
            // Slow ball for 5 seconds
            ball.dx *= 0.5;
            ball.dy *= 0.5;
            activePowerups[POWERUP_TYPES.SLOW_BALL] = Date.now() + 5000; // 5 seconds
            break;
            
        case POWERUP_TYPES.EXTRA_LIFE:
            // Add extra life
            lives++;
            updateStats();
            break;
    }
    
    // Play sound effect (if available)
    playSound('powerup');
}

// Update Active Power-ups
function updateActivePowerups() {
    const now = Date.now();
    
    // Check extend paddle timer
    if (activePowerups[POWERUP_TYPES.EXTEND_PADDLE] && now > activePowerups[POWERUP_TYPES.EXTEND_PADDLE]) {
        paddle.width = 100;
        delete activePowerups[POWERUP_TYPES.EXTEND_PADDLE];
    }
    
    // Check slow ball timer
    if (activePowerups[POWERUP_TYPES.SLOW_BALL] && now > activePowerups[POWERUP_TYPES.SLOW_BALL]) {
        ball.dx *= 2;
        ball.dy *= 2;
        delete activePowerups[POWERUP_TYPES.SLOW_BALL];
    }
}

// Update Power-up UI
function updatePowerupUI(type) {
    const powerupBtn = document.querySelector(`.powerup-btn[data-type="${type}"]`);
    if (powerupBtn) {
        const quantity = parseInt(powerupBtn.dataset.quantity) + 1;
        powerupBtn.dataset.quantity = quantity;
        powerupBtn.querySelector('small').textContent = `x${quantity}`;
    }
}

// Helper Functions
function getPowerupColor(type) {
    switch(type) {
        case POWERUP_TYPES.EXTEND_PADDLE: return '#4CAF50'; // Green
        case POWERUP_TYPES.SLOW_BALL: return '#2196F3'; // Blue
        case POWERUP_TYPES.EXTRA_LIFE: return '#FF5252'; // Red
        case POWERUP_TYPES.LASER: return '#FFC107'; // Yellow
        default: return '#9C27B0'; // Purple
    }
}

function getPowerupIcon(type) {
    switch(type) {
        case POWERUP_TYPES.EXTEND_PADDLE: return '↔';
        case POWERUP_TYPES.SLOW_BALL: return '⏱';
        case POWERUP_TYPES.EXTRA_LIFE: return '❤';
        case POWERUP_TYPES.LASER: return '⚡';
        default: return '★';
    }
}

function playSound(soundName) {
    // You can add sound effects here
    console.log("Playing sound:", soundName);
}

// Check if level is complete
function isLevelComplete() {
    for (let c = 0; c < brickColumnCount; c++) {
        for (let r = 0; r < brickRowCount; r++) {
            if (bricks[c][r].visible) {
                return false;
            }
        }
    }
    return true;
}

// Reset Ball
function resetBall() {
    ball.x = canvas.width / 2;
    ball.y = canvas.height - 30;
    ball.dx = 4 + (level * 0.5);
    ball.dy = -4 - (level * 0.5);
    ball.active = false;
    
    paddle.x = canvas.width / 2 - paddle.width / 2;
    paddle.dx = 0;
}

// Update Stats Display
function updateStats() {
    if (gameElements.livesElement) gameElements.livesElement.textContent = lives;
    if (gameElements.scoreElement) gameElements.scoreElement.textContent = score;
    if (gameElements.levelElement) gameElements.levelElement.textContent = level;
    updateBrickCount();
}

// Update Brick Count
function updateBrickCount() {
    let brickCount = 0;
    for (let c = 0; c < brickColumnCount; c++) {
        for (let r = 0; r < brickRowCount; r++) {
            if (bricks[c][r].visible) brickCount++;
        }
    }
    if (gameElements.bricksElement) gameElements.bricksElement.textContent = brickCount;
}

// Game Over
function gameOver() {
    gameRunning = false;
    if (gameElements.gameOverMessage) {
        gameElements.gameOverMessage.querySelector('#finalScore').textContent = `Score: ${score}`;
        gameElements.gameOverMessage.style.display = 'flex';
    }
    
    // Save score to database (WITH HIGH SCORE)
    saveScore(true);
}

// Level Complete
function levelComplete() {
    gameRunning = false;
    if (gameElements.levelCompleteMessage) {
        gameElements.levelCompleteMessage.querySelector('#levelScore').textContent = `Score: ${score}`;
        gameElements.levelCompleteMessage.style.display = 'flex';
    }
    
    // Unlock next level if needed
    if (level >= window.gameData.unlockedLevels) {
        unlockNextLevel();
    }
    
    // Save score to database (WITH HIGH SCORE)
    saveScore(false);
}

// Save Score to Database
function saveScore(isGameOver = false) {
    if (!window.gameData || !window.gameData.userId) return;
    
    const formData = new FormData();
    formData.append('user_id', window.gameData.userId);
    formData.append('score', score);
    formData.append('level', level);
    formData.append('lives', lives);
    formData.append('is_game_over', isGameOver ? '1' : '0');
    
    fetch('save_score.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Score saved:', data);
        if (data.success && data.high_score) {
            // Update high score display if needed
            console.log('New high score:', data.high_score);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Unlock Next Level
function unlockNextLevel() {
    if (!window.gameData || !window.gameData.userId) return;
    
    const formData = new FormData();
    formData.append('user_id', window.gameData.userId);
    
    fetch('unlock_level.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Level unlocked:', data);
        if (data.success) {
            // Show notification
            showNotification(`Level ${data.unlocked_level} unlocked!`);
        }
    })
    .catch(error => console.error('Error:', error));
}

// Show Notification
function showNotification(message) {
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        background: #4CAF50;
        color: white;
        padding: 15px 25px;
        border-radius: 5px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 1000;
        font-weight: bold;
        animation: slideIn 0.3s ease;
    `;
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Event Listeners
function setupEventListeners() {
    // Keyboard controls
    document.addEventListener('keydown', (e) => {
        if (!gameRunning || gamePaused) return;
        
        switch(e.key) {
            case 'ArrowLeft':
                paddle.dx = -paddle.speed;
                break;
            case 'ArrowRight':
                paddle.dx = paddle.speed;
                break;
            case ' ':
                if (!ball.active) {
                    ball.active = true;
                }
                break;
            case 'p':
            case 'P':
                togglePause();
                break;
        }
    });
    
    document.addEventListener('keyup', (e) => {
        if (!gameRunning || gamePaused) return;
        
        if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
            paddle.dx = 0;
        }
    });
    
    // Button listeners
    if (gameElements.startBtn) {
        gameElements.startBtn.addEventListener('click', startGame);
    }
    
    if (gameElements.startGameBtn) {
        gameElements.startGameBtn.addEventListener('click', startGame);
    }
    
    if (gameElements.pauseBtn) {
        gameElements.pauseBtn.addEventListener('click', togglePause);
    }
    
    if (gameElements.restartBtn) {
        gameElements.restartBtn.addEventListener('click', restartGame);
    }
    
    if (gameElements.restartGameBtn) {
        gameElements.restartGameBtn.addEventListener('click', restartGame);
    }
    
    if (gameElements.nextLevelBtn) {
        gameElements.nextLevelBtn.addEventListener('click', () => {
            if (level < 5) {
                level++;
                window.location.href = `game.php?level=${level}`;
            }
        });
    }
    
    // Manual power-up buttons
    document.querySelectorAll('.powerup-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const type = btn.dataset.type;
            const quantity = parseInt(btn.dataset.quantity);
            
            if (quantity > 0) {
                // Decrease quantity
                btn.dataset.quantity = quantity - 1;
                btn.querySelector('small').textContent = `x${quantity - 1}`;
                
                // Activate power-up
                activatePowerup(type);
                
                // Update database
                updatePowerupQuantity(type, -1);
                
                if (quantity - 1 <= 0) {
                    btn.style.opacity = '0.5';
                    btn.style.pointerEvents = 'none';
                }
            }
        });
    });
}

// Update Power-up Quantity in Database
function updatePowerupQuantity(type, change) {
    if (!window.gameData || !window.gameData.userId) return;
    
    const formData = new FormData();
    formData.append('user_id', window.gameData.userId);
    formData.append('powerup_type', type);
    formData.append('quantity_change', change);
    
    fetch('update_powerup.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Powerup updated:', data);
    })
    .catch(error => console.error('Error:', error));
}

// Game Control Functions
function startGame() {
    gameRunning = true;
    gamePaused = false;
    
    if (gameElements.startMessage) {
        gameElements.startMessage.style.display = 'none';
    }
    
    if (gameElements.gameOverMessage) {
        gameElements.gameOverMessage.style.display = 'none';
    }
    
    if (gameElements.levelCompleteMessage) {
        gameElements.levelCompleteMessage.style.display = 'none';
    }
    
    if (!ball.active) {
        ball.active = true;
    }
}

function togglePause() {
    if (!gameRunning) return;
    
    gamePaused = !gamePaused;
    if (gameElements.pauseBtn) {
        gameElements.pauseBtn.innerHTML = gamePaused ? 
            '<i class="fas fa-play"></i> Resume' : 
            '<i class="fas fa-pause"></i> Pause';
    }
}

function restartGame() {
    score = 0;
    lives = 3;
    powerups = [];
    activePowerups = {};
    createBricks();
    resetBall();
    updateStats();
    startGame();
}

// Initialize game when page loads
document.addEventListener('DOMContentLoaded', function() {
    console.log("DOM loaded, initializing game...");
    initGame();
});

// Add CSS for notifications
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(style);w