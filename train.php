<?php
/**
 * train.php - Halaman Pelatihan
 * Form untuk melakukan latihan dan melihat hasilnya
 */

session_start();

// Load classes
require_once 'classes/Pokemon.php';
require_once 'classes/FirePokemon.php';
require_once 'classes/TrainingSession.php';

// Cek apakah Charizard sudah diinisialisasi
if (!isset($_SESSION['charizard'])) {
    header('Location: index.php');
    exit;
}

// Deserialize Charizard
$charizard = unserialize($_SESSION['charizard']);
$trainingSession = new TrainingSession();

// Variabel untuk hasil latihan
$trainingResult = null;
$specialMoveResult = null;

// Proses form latihan
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['train'])) {
    $trainingType = $_POST['trainingType'];
    $intensity = (int)$_POST['intensity'];
    
    // Simpan state sebelum latihan
    $levelBefore = $charizard->getLevel();
    $hpBefore = $charizard->getHp();
    
    // Lakukan latihan (panggil method OOP)
    $trainingResult = $charizard->train($trainingType, $intensity);
    
    // Trigger special move
    $specialMoveResult = $charizard->specialMove();
    
    // Simpan state setelah latihan
    $levelAfter = $charizard->getLevel();
    $hpAfter = $charizard->getHp();
    
    // Simpan ke riwayat
    $sessionData = [
        'trainingType' => $trainingType,
        'intensity' => $intensity,
        'levelBefore' => round($levelBefore, 2),
        'levelAfter' => round($levelAfter, 2),
        'hpBefore' => round($hpBefore, 2),
        'hpAfter' => round($hpAfter, 2),
        'description' => $trainingResult['description'],
        'isCritical' => $trainingResult['isCritical'],
        'specialMove' => $specialMoveResult['name']
    ];
    
    $trainingSession->saveSession($sessionData);
    
    // Update session dengan Pokemon yang sudah berubah
    $_SESSION['charizard'] = serialize($charizard);
}

$info = $charizard->getInfo();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training Session - PokéCare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>⚔️ Training Session</h1>
            <p>Latih <?php echo $info['name']; ?> untuk meningkatkan kemampuannya!</p>
        </header>

        <!-- Current Pokemon Status -->
        <div class="current-status">
            <h3>Status Saat Ini</h3>
            <div class="status-row">
                <span>Level: <strong><?php echo $info['level']; ?></strong></span>
                <span>HP: <strong><?php echo round($info['hp']); ?> / <?php echo $info['maxHp']; ?></strong></span>
            </div>
        </div>

        <?php if ($trainingResult): ?>
        <!-- Training Result -->
        <div class="training-result <?php echo $trainingResult['isCritical'] ? 'critical' : ''; ?>">
            <h2>✅ Latihan Selesai!</h2>
            
            <?php if ($trainingResult['isCritical']): ?>
            <div class="critical-badge">💥 CRITICAL TRAINING!</div>
            <?php endif; ?>
            
            <div class="result-description">
                <?php echo $trainingResult['description']; ?>
            </div>
            
            <div class="changes-grid">
                <div class="change-item">
                    <span class="change-label">Level Change:</span>
                    <span class="change-value <?php echo $trainingResult['levelGain'] > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $trainingResult['levelGain'] > 0 ? '+' : ''; ?>
                        <?php echo $trainingResult['levelGain']; ?>
                    </span>
                </div>
                <div class="change-item">
                    <span class="change-label">HP Change:</span>
                    <span class="change-value <?php echo $trainingResult['hpChange'] > 0 ? 'positive' : 'negative'; ?>">
                        <?php echo $trainingResult['hpChange'] > 0 ? '+' : ''; ?>
                        <?php echo $trainingResult['hpChange']; ?>
                    </span>
                </div>
            </div>

            <!-- Special Move Result -->
            <?php if ($specialMoveResult): ?>
            <div class="special-move-result">
                <h3>💫 <?php echo $specialMoveResult['name']; ?> Activated!</h3>
                <p><?php echo $specialMoveResult['description']; ?></p>
                <div class="move-stats">
                    <span class="element-badge"><?php echo $specialMoveResult['element']; ?></span>
                    <span class="boost-info">Attack Boost: +<?php echo $specialMoveResult['attackBoost']; ?></span>
                </div>
            </div>
            <?php endif; ?>

            <div class="button-group">
                <a href="train.php" class="btn btn-primary">🔄 Latihan Lagi</a>
                <a href="history.php" class="btn btn-secondary">📜 Lihat Riwayat</a>
                <a href="index.php" class="btn btn-outline">🏠 Kembali ke Beranda</a>
            </div>
        </div>
        <?php else: ?>
        <!-- Training Form -->
        <div class="training-form">
            <form method="POST" action="train.php">
                <div class="form-group">
                    <label for="trainingType">Jenis Latihan:</label>
                    <select name="trainingType" id="trainingType" required>
                        <option value="">-- Pilih Jenis Latihan --</option>
                        <option value="Attack">⚔️ Attack Training (Fokus XP, menguras HP)</option>
                        <option value="Defense">🛡️ Defense Training (Recovery HP, sedikit XP)</option>
                        <option value="Speed">⚡ Speed Training (Balance, chance critical)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="intensity">Intensitas (1-10):</label>
                    <input 
                        type="range" 
                        name="intensity" 
                        id="intensity" 
                        min="1" 
                        max="10" 
                        value="5" 
                        required
                        oninput="document.getElementById('intensityValue').textContent = this.value"
                    >
                    <div class="intensity-display">
                        <span>Intensity: <strong id="intensityValue">5</strong></span>
                    </div>
                    <div class="intensity-guide">
                        <small>1-4: Ringan | 5-7: Sedang | 8-10: Intensif</small>
                    </div>
                </div>

                <div class="training-tips">
                    <h4>💡 Training Tips:</h4>
                    <ul>
                        <li><strong>Attack (Intensitas ≥ 7):</strong> Fire type bonus! Extra XP</li>
                        <li><strong>Defense (Intensitas > 8):</strong> Kurang efektif untuk Fire type</li>
                        <li><strong>Speed (Intensitas ≥ 8):</strong> Chance untuk Critical Training (2x XP)</li>
                    </ul>
                </div>

                <button type="submit" name="train" class="btn btn-primary btn-large">
                    🔥 Mulai Latihan!
                </button>
            </form>
        </div>

        <div class="button-group" style="margin-top: 20px;">
            <a href="index.php" class="btn btn-outline">🏠 Kembali ke Beranda</a>
            <a href="history.php" class="btn btn-outline">📜 Lihat Riwayat</a>
        </div>
        <?php endif; ?>

        <footer class="footer">
            <p>PokéCare Training System - PRTC</p>
        </footer>
    </div>
</body>
</html>