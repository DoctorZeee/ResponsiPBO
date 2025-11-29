<?php

/**
 * Membuat class training session untuk customize latihan pokemon
 */
class TrainingSession 
{
    private string $historyFile;

    public function __construct(string $historyFile = 'storage/history.json')
    {
        $this->historyFile = $historyFile;

        // Buat folder jika belum ada
        $folder = dirname($historyFile);
        if (!is_dir($folder)) {
            mkdir($folder, 0777, true);
        }

        // Buat file jika belum ada
        if (!file_exists($this->historyFile)) {
            file_put_contents($this->historyFile, json_encode([]));
        }
    }

    /**
     * Simpan satu riwayat latihan
     */
    public function saveSession(array $data): bool
    {
        $history = $this->getHistory();

        // Tambahkan ID dan timestamp
        $data['id'] = count($history) + 1;
        $data['timestamp'] = date('Y-m-d H:i:s');

        $history[] = $data;

        return file_put_contents(
            $this->historyFile,
            json_encode($history, JSON_PRETTY_PRINT)
        ) !== false;
    }

    /**
     * Ambil semua riwayat
     */
    public function getHistory(): array
    {
        $content = file_get_contents($this->historyFile);
        $data = json_decode($content, true);

        return is_array($data) ? $data : [];
    }

    /**
     * Hapus semua riwayat
     */
    public function clearHistory(): bool
    {
        return file_put_contents($this->historyFile, json_encode([])) !== false;
    }

    /**
     * Menampilkan Statistik sederhana untuk ditampilkan di web
     * - Total sesi latihan
     * - Jenis latihan terbanyak
     * - Total kenaikan level
     * - Total perubahan HP
     */
    public function getStatistics(): array
    {
        $history = $this->getHistory();

        if (empty($history)) {
            return [
                'totalSessions' => 0,
                'mostTrainedType' => '-',
                'totalLevelGained' => 0,
                'totalHpChanged' => 0
            ];
        }

        $totalSessions = count($history);
        $totalLevel = 0;
        $totalHp = 0;

        // Hitung jumlah masing-masing tipe latihan
        $typeCount = [
            'Attack' => 0,
            'Defense' => 0,
            'Speed' => 0
        ];

        foreach ($history as $session) {
            $type = $session['trainingType'];

            if (isset($typeCount[$type])) {
                $typeCount[$type]++;
            }

            $totalLevel += ($session['levelAfter'] - $session['levelBefore']);
            $totalHp += ($session['hpAfter'] - $session['hpBefore']);
        }

        // Cari tipe latihan terbanyak (versi sederhana)
        $mostTrained = '-';
        $maxCount = 0;

        foreach ($typeCount as $t => $count) {
            if ($count > $maxCount) {
                $maxCount = $count;
                $mostTrained = $t;
            }
        }

        return [
            'totalSessions' => $totalSessions,
            'mostTrainedType' => $mostTrained,
            'totalLevelGained' => round($totalLevel, 2),
            'totalHpChanged' => round($totalHp, 2)
        ];
    }
}
