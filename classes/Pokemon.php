<?php

/**
 * Membuat class abstract untuk pokemon
 */

abstract class Pokemon
{
    //Mendekklrasikan Variable Protected Agar hanya dapat diakses oleh kelas utaman dan turunannya
    protected $name;
    protected $type;
    protected $level;
    protected $hp;
    protected $maxHp;

    //Membuat constructor
    public function __construct($name, $type, $level, $hp)
    {
        $this->name = $name;
        $this->type = $type;
        $this->level = $level;
        $this->hp = $hp;
        $this->maxHp = $hp;
    }

    /**
     * Membuat method Getter
     */

    public function getName(): string
    {
        return $this->name;
    }

    public function getType(): array
    {
        return $this->type;
    }

    public function getLevel(): float
    {
        return $this->level;
    }

    public function getHp(): float
    {
        return $this->hp;
    }

    public function getMaxHp(): float
    {
        return $this->maxHp;
    }

    /**
     * Membuat method Setter
     */
    public function setLevel($level): void
    {
        $this->level = $level;
    }

    public function setHp($hp): void
    {
        $this->hp = $hp;
    }

    /**
     * Membuat Method Untuk Train
     * 
     * Dengan Rumus Ini:
     * - Attack: Level +1-3, HP -5 jika intensitas > 7
     * - Defense: HP +10-20, Level +0.5
     * - Speed: Level +0.5-2, HP +5, Critical (2x XP) jika intensitas >= 8
     */

    public function train(string $trainingType, int $intensity): array
    {
        $levelGain = 0;
        $hpChange = 0;
        $description = "";
        $isCritical = false;

        $intensity = max(1, min(10, $intensity)); //Membatasi nilai intensitas agar selalu berada antara 1 dan 10
        $trainingType = strtolower($trainingType); //Menjamin input selalu lowercase untuk memudahkan pengecekan karena strtolower

        /**
         * Membuat Rules Untuk Training
         */
        if ($trainingType === 'attack') 
            {

            $levelGain = 1 + ($intensity * 0.2);

            if ($intensity > 7) {
                $hpChange = -5 - ($intensity - 7) * 2;
                $description = "Latihan menyerang intensif! Menguras stamina.";
            } else {
                $hpChange = -2;
                $description = "Latihan menyerang standar.";
            }
        } elseif ($trainingType === 'defense') {

            $hpChange = 10 + ($intensity * 1.5);
            $levelGain = 0.3 + ($intensity * 0.05);
            $description = "Latihan pertahanan meningkatkan ketahanan!";

            if ($this->level % 5 == 0) {
                $this->maxHp += 5;
            }
        } elseif ($trainingType === 'speed') {

            $levelGain = 0.5 + ($intensity * 0.15);
            $hpChange = 5 + ($intensity * 0.5);

            if ($intensity >= 8) {
                $levelGain *= 2;
                $isCritical = true;
                $description = "CRITICAL TRAINING! Kecepatan meningkat drastis!";
            } else {
                $description = "Latihan kecepatan meningkatkan reflex.";
            }
        } else {

            $description = "Jenis latihan tidak dikenali.";
        }

        return [
            'levelGain' => round($levelGain, 2),
            'hpChange' => round($hpChange, 2),
            'description' => $description,
            'isCritical' => $isCritical
        ]; //Pembulatan angka dengan round
    }

    //Abstarct Public Function yang wajib di overide di kelas turunannya
    abstract public function specialMove();

    /**
     * Membuat method GetInfo untuk mengambil data info pokemon
     */
    public function getInfo() : array {
        return [
        'name' => $this->name,
        'type' => $this->type,
        'level' => round($this->level, 2),
        'hp' => round($this->hp, 2),
        'maxHp' => $this->maxHp
    ];
    }
    
}
