<?php
/**
 * history.php - Halaman Riwayat Latihan
 * Menampilkan semua sesi latihan yang pernah dilakukan
 */

session_start();

// Load classes
require_once 'classes/TrainingSession.php';

$trainingSession = new TrainingSession();
$history = $trainingSession->getHistory();
$stats = $trainingSession->getStatistics();

// Reverse agar yang terbaru di atas
$history = array_reverse($history);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Training History - PokéCare</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>📜 Training History</h1>
            <p>Riwayat pelatihan Charizard</p>
        </header>

        <!-- Statistics Summary -->
        <div class="stats-summary">
            <h2>📊 Statistics Summary</h2>
            <div class="stat-grid-large">
                <div class="stat-card">
                    <div class="stat-icon">🎯</div>
                    <div class="stat-info">
                        <span class="stat-number"><?php echo $stats['totalSessions']; ?></span>
                        <span class="stat-label">Total Training Sessions</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">⚔️</div>
                    <div class="stat-info">
                        <span class="stat-number"><?php echo $stats['mostTrainedType']; ?></span>
                        <span class="stat-label">Most Trained Type</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">📈</div>
                    <div class="stat-info">
                        <span class="stat-number">+<?php echo round($stats['totalLevelGained'], 2); ?></span>
                        <span class="stat-label">Total Level Gained</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon">❤️</div>
                    <div class="stat-info">
                        <span class="stat-number <?php echo $stats['totalHpChanged'] >= 0 ? 'positive' : 'negative'; ?>">
                            <?php echo $stats['totalHpChanged'] >= 0 ? '+' : ''; ?>
                            <?php echo round($stats['totalHpChanged'], 2); ?>
                        </span>
                        <span class="stat-label">Total HP Changed</span>
                    </div>
                </div>
            </div>
        </div>

        <?php if (empty($history)): ?>
        <!-- Empty State -->
        <div class="empty-state">
            <div class="empty-icon">📝</div>
            <h3>Belum Ada Riwayat Latihan</h3>
            <p>Mulai latihan Charizard untuk melihat riwayat di sini!</p>
            <a href="train.php" class="btn btn-primary">⚔️ Mulai Latihan</a>
        </div>
        <?php else: ?>
        <!-- History Table -->
        <div class="history-section">
            <h2>📋 Detail Riwayat Latihan</h2>
            <div class="table-container">
                <table class="history-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Waktu</th>
                            <th>Jenis Latihan</th>
                            <th>Intensitas</th>
                            <th>Level</th>
                            <th>HP</th>
                            <th>Special Move</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $session): ?>
                        <tr class="<?php echo $session['isCritical'] ? 'critical-row' : ''; ?>">
                            <td><?php echo $session['id']; ?></td>
                            <td>
                                <small><?php echo date('d/m/Y H:i', strtotime($session['timestamp'])); ?></small>
                            </td>
                            <td>
                                <span class="training-badge <?php echo strtolower($session['trainingType']); ?>">
                                    <?php 
                                    $icons = ['attack' => '⚔️', 'defense' => '🛡️', 'speed' => '⚡'];
                                    echo $icons[strtolower($session['trainingType'])]; 
                                    ?>
                                    <?php echo $session['trainingType']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="intensity-badge intensity-<?php echo $session['intensity']; ?>">
                                    <?php echo $session['intensity']; ?>/10
                                </span>
                            </td>
                            <td>
                                <div class="before-after">
                                    <span class="before"><?php echo $session['levelBefore']; ?></span>
                                    <span class="arrow">→</span>
                                    <span class="after"><?php echo $session['levelAfter']; ?></span>
                                    <span class="change positive">
                                        (+<?php echo round($session['levelAfter'] - $session['levelBefore'], 2); ?>)
                                    </span>
                                </div>
                            </td>
                            <td>
                                <div class="before-after">
                                    <span class="before"><?php echo $session['hpBefore']; ?></span>
                                    <span class="arrow">→</span>
                                    <span class="after"><?php echo $session['hpAfter']; ?></span>
                                    <span class="change <?php echo ($session['hpAfter'] - $session['hpBefore']) >= 0 ? 'positive' : 'negative'; ?>">
                                        (<?php echo ($session['hpAfter'] - $session['hpBefore']) >= 0 ? '+' : ''; ?>
                                        <?php echo round($session['hpAfter'] - $session['hpBefore'], 2); ?>)
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="special-move-badge">
                                    💫 <?php echo $session['specialMove']; ?>
                                </span>
                            </td>
                            <td>
                                <small><?php echo $session['description']; ?></small>
                                <?php if ($session['isCritical']): ?>
                                <span class="critical-label">💥 CRITICAL</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <!-- Navigation Buttons -->
        <div class="button-group">
            <a href="index.php" class="btn btn-outline">🏠 Kembali ke Beranda</a>
            <a href="train.php" class="btn btn-primary">⚔️ Latihan Lagi</a>
        </div>

    </div>
</body>
</html>