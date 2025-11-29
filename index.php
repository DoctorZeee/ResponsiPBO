<?php
/**
 * index.php - Halaman Beranda PokéCare
 * Menampilkan informasi dasar Charizard
 */

session_start();

// Load class
require_once 'classes/Pokemon.php';
require_once 'classes/FirePokemon.php';
require_once 'classes/TrainingSession.php';

// Inisialisasi Charizard
if (!isset($_SESSION['charizard'])) {
    $charizard = new FirePokemon("Charizard", 5, 120);
    $_SESSION['charizard'] = serialize($charizard);
} else {
    $charizard = unserialize($_SESSION['charizard']);
}

$info = $charizard->getInfo();
$specialMove = $charizard->specialMove();

$trainingSession = new TrainingSession();
$stats = $trainingSession->getStatistics();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PokéCare - Charizard Training Center</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">

        <!-- Header -->
        <header class="header">
            <h1>🔥 PokéCare Training Center</h1>
            <p>Pokémon Research & Training Center (PRTC)</p>
        </header>

        <!-- Pokemon Info Card -->
        <section class="pokemon-card">
            <div class="pokemon-header">
                <h2><?= $info['name']; ?></h2>
                <span class="type-badge"><?= $info['type']; ?></span>
            </div>
            
            <div class="pokemon-image">
                <div class="charizard-sprite">🔥🐉</div>
            </div>

            <div class="pokemon-stats">
                <div class="stat-row">
                    <span class="stat-label">Level:</span>
                    <span class="stat-value"><?= $info['level']; ?></span>
                </div>

                <div class="stat-row">
                    <span class="stat-label">HP:</span>
                    <span class="stat-value">
                        <?= round($info['hp']); ?> / <?= $info['maxHp']; ?>
                    </span>

                    <div class="hp-bar">
                        <div class="hp-fill" style="width: <?= ($info['hp'] / $info['maxHp']) * 100; ?>%"></div>
                    </div>
                </div>
            </div>

            <!-- Special Move -->
            <div class="special-move">
                <h3>💫 Jurus Spesial</h3>
                <div class="move-info">
                    <strong><?= $specialMove['name']; ?></strong>
                    <p><?= $specialMove['description']; ?></p>
                    
                    <div class="special-move-tags">
                        <span class="element-badge"><?= $specialMove['element']; ?></span>
                        <span class="boost-info">Attack Boost: +<?= $specialMove['attackBoost']; ?></span>
                    </div>
                </div>
            </div>

            <?php if ($info['canMegaEvolve']): ?>
                <div class="mega-evolve-ready">
                    ⭐ READY FOR MEGA EVOLUTION! ⭐
                </div>
            <?php endif; ?>
        </section>

        <!-- Statistics -->
        <section class="stats-panel">
            <h3>📊 Training Statistics</h3>

            <div class="stat-grid">
                <div class="stat-item">
                    <span class="stat-number"><?= $stats['totalSessions']; ?></span>
                    <span class="stat-text">Total Sessions</span>
                </div>

                <div class="stat-item">
                    <span class="stat-number"><?= $stats['mostTrainedType']; ?></span>
                    <span class="stat-text">Most Trained</span>
                </div>

                <div class="stat-item">
                    <span class="stat-number">+<?= round($stats['totalLevelGained'], 1); ?></span>
                    <span class="stat-text">Total Level Gained</span>
                </div>
            </div>
        </section>

        <!-- Navigation Buttons -->
        <div class="button-group">
            <a href="train.php" class="btn btn-primary">⚔️ Mulai Latihan</a>
            <a href="history.php" class="btn btn-secondary">📜 Riwayat Latihan</a>
        </div>

        <!-- Reset Button -->
        <form method="POST" action="index.php" class="reset-form">
            <button type="submit" name="reset" class="btn btn-danger"
                onclick="return confirm('Reset Charizard ke level awal?')">
                🔄 Reset Pokemon
            </button>
        </form>

        <?php
        if (isset($_POST['reset'])) {
            unset($_SESSION['charizard']);
            $trainingSession->clearHistory();
            header('Location: index.php');
            exit;
        }
        ?>

    </div>
</body>
</html>
