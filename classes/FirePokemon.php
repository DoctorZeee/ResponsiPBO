<?php
require_once 'classes/Pokemon.php';

/**
 * Membuat class inheritance dari Pokemon bernama FirePokemon untuk pokemon tipe fire
 */

class FirePokemon extends Pokemon
{
    private $fireBonus; // Bonus atribut khusus tipe Fire
    private $specialMoveName;
    private $specialMoveDescription;

    //Memanggil constructor
    public function __construct($name = "Charizard", $level = 5, $hp = 120)
    {
        parent::__construct($name, "Fire / Flying", $level, $hp);
        $this->fireBonus = 1.5; // Fire type dapat 50% bonus pada latihan Attack intensif
        $this->specialMoveName = "Flamethrower";
        $this->specialMoveDescription = "Serangan api jarak jauh yang powerful! Damage meningkat seiring intensitas latihan.";
    }

    /**
     * Membuat Override method train() untuk Fire type advantage
     * Fire Pokemon mendapat bonus pada latihan Attack dengan intensitas tinggi
     */
    public function train(string $trainingType, int $intensity): array
    {
        // Panggil method parent dulu
        $result = parent::train($trainingType, $intensity);

        // Fire type bonus attack training dengan intensitas >= 7 dapat bonus XP
        if (strtolower($trainingType) == 'attack' && $intensity >= 7) {
            $bonusLevel = ($intensity - 6) * 0.3; // 0.3 - 1.2 bonus level
            $this->level += $bonusLevel;

            $result['levelGain'] += $bonusLevel;
            $result['description'] .= " 🔥 FIRE TYPE BONUS: +{$bonusLevel} extra XP!";
        }

        // Penalti kecil jika latihan Defense berlebihan (Fire type kurang cocok defense)
        if (strtolower($trainingType) == 'defense' && $intensity > 8) {
            $penalty = ($intensity - 8) * 0.1;
            $this->level -= $penalty;
            $result['levelGain'] -= $penalty;
            $result['description'] .= " ⚠️ Fire type kurang efektif di defensive training.";
        }

        return $result;
    }

    /**
     * Membuat method untuk Implementasi specialMove() khusus Charizard
     * Method ini dipanggil saat latihan untuk trigger jurus spesial
     */
    public function specialMove() : array
    {
        // Special move memberikan temporary attack boost
        $attackBoost = $this->level * 0.1; // Boost berdasarkan level

        // Chance untuk mega boost jika level tinggi
        $megaBoost = "";
        if ($this->level >= 20) {
            $attackBoost *= 1.5;
            $megaBoost = " 💥 MEGA FLAMETHROWER!";
        }

        return [
            'name' => $this->specialMoveName,
            'description' => $this->specialMoveDescription . $megaBoost,
            'attackBoost' => round($attackBoost, 2),
            'element' => 'Fire'
        ];
    }

    /**
     * Getter untuk fire bonus
     */
    public function getFireBonus(): float
    {
        return $this->fireBonus;
    }

    /**
     * Method khusus Fire: Cek apakah Charizard siap evolve
     */
    public function canMegaEvolve(): bool
    {
        return $this->level >= 36;
    }

    /**
     * Override getInfo untuk tambahkan info Fire-specific
     */
    public function getInfo(): array
    {
        $info = parent::getInfo();
        $info['specialMove'] = $this->specialMoveName;
        $info['fireBonus'] = $this->fireBonus;
        $info['canMegaEvolve'] = $this->canMegaEvolve();
        return $info;
    }
}
