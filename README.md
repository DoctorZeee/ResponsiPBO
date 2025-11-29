# 🔥 PokéCare - Charizard Training System

## 📋 Data Diri
- **Nama Lengkap**: Dimas Rafif Zaida
- **NIM**: H1H024043
- **Shift Awal**: C
- **Shift Akhir**: B
- **Program Studi**: Teknik Komputer

---

## 📖 Deskripsi Aplikasi

**PokéCare** adalah sistem simulasi pelatihan Pokémon berbasis web yang dikembangkan untuk memenuhi tugas Responsi Praktikum PBO. Aplikasi ini mensimulasikan pelatihan Charizard (tipe Fire/Flying) dengan menerapkan konsep Object-Oriented Programming (OOP) secara lengkap.

### Fitur Utama:
1. **Halaman Beranda** - Menampilkan informasi dasar Charizard (nama, tipe, level, HP, jurus spesial)
2. **Halaman Latihan** - Form pelatihan dengan berbagai jenis (Attack, Defense, Speed) dan intensitas
3. **Halaman Riwayat** - Menampilkan history lengkap sesi latihan dengan statistik
4. **Persistent Storage** - Data tersimpan dalam file JSON

---

## 🎯 Konsep OOP yang Diterapkan

### 1. **Encapsulation** (Enkapsulasi)
- Properties di class `Pokemon` menggunakan `protected` modifier
- Akses properties hanya melalui getter/setter methods
- Data history disimpan dalam class `TrainingSession` dengan property `private`

**Contoh Implementasi:**
```php
// Di Pokemon.php
protected $name;
protected $level;

public function getLevel() {
    return $this->level;
}

public function setLevel($level) {
    $this->level = $level;
}
```

### 2. **Abstraction** (Abstraksi)
- `Pokemon` adalah abstract class yang tidak bisa diinstansiasi langsung
- Method `specialMove()` bersifat abstract, memaksa child class implementasi sendiri
- Menyembunyikan kompleksitas logic training di dalam method

**Contoh Implementasi:**
```php
// Di Pokemon.php
abstract class Pokemon {
    abstract public function specialMove();
    
    public function train($trainingType, $intensity) {
        // Logic kompleks tersembunyi
    }
}
```

### 3. **Inheritance** (Pewarisan)
- `FirePokemon` extends `Pokemon`
- Mewarisi semua properties (name, type, level, hp) dan methods
- Dapat menggunakan `parent::` untuk memanggil method parent

**Contoh Implementasi:**
```php
// Di FirePokemon.php
class FirePokemon extends Pokemon {
    public function __construct($name, $level, $hp) {
        parent::__construct($name, "Fire / Flying", $level, $hp);
    }
}
```

### 4. **Polymorphism** (Polimorfisme)
- Override method `train()` di `FirePokemon` untuk Fire-specific behavior
- Override method `specialMove()` dengan implementasi berbeda
- Override method `getInfo()` untuk menambah Fire-specific data

**Contoh Implementasi:**
```php
// Di FirePokemon.php
public function train($trainingType, $intensity) {
    $result = parent::train($trainingType, $intensity);
    
    // Fire type bonus logic
    if ($trainingType == 'attack' && $intensity >= 7) {
        $bonusLevel = ($intensity - 6) * 0.3;
        $this->level += $bonusLevel;
    }
    
    return $result;
}

public function specialMove() {
    return [
        'name' => 'Flamethrower',
        'description' => '...',
        'attackBoost' => $this->level * 0.1
    ];
}
```

---

## ⚙️ Logika & Rumus Pelatihan

### Training System Logic

#### 1. **Attack Training**
```
Level Gain = 1 + (intensity × 0.2)
HP Change = intensity > 7 ? -(5 + (intensity - 7) × 2) : -2

Fire Type Bonus (jika intensity ≥ 7):
Bonus Level = (intensity - 6) × 0.3
```

**Contoh:**
- Intensity 8 → Level +2.2, HP -7, Fire Bonus +0.6 = Total Level +2.8

#### 2. **Defense Training**
```
HP Change = 10 + (intensity × 1.5)
Level Gain = 0.3 + (intensity × 0.05)

Penalty Fire Type (jika intensity > 8):
Penalty = (intensity - 8) × 0.1
```

**Contoh:**
- Intensity 5 → HP +17.5, Level +0.55

#### 3. **Speed Training**
```
Level Gain = 0.5 + (intensity × 0.15)
HP Change = 5 + (intensity × 0.5)

Critical Chance (jika intensity ≥ 8):
Level Gain × 2
```

**Contoh:**
- Intensity 9 (Critical) → Level +4.7 (2.35 × 2), HP +9.5

### Special Move Logic
```
Attack Boost = level × 0.1

Mega Boost (jika level ≥ 20):
Attack Boost × 1.5
```

---

## 📸 Demo Aplikasi (GIF)

### Alur Penggunaan:

1. **Beranda** → Tampilan info Charizard
   ![Beranda](demo/Screencast%20From%202025-11-29%2023-21-09.gif)

2. **Form Latihan** → Pilih jenis & intensitas
   ![Training Form](demo/Screencast%20From%202025-11-29%2023-31-15.gif)

3. **Hasil Latihan** → Perubahan level & HP
   ![Training Result](demo/Screencast%20From%202025-11-29%2023-31-15.gif)

4. **Riwayat Latihan** → Tabel history lengkap
   ![History](demo/Screencast%20From%202025-11-29%2023-23-14.gif)
 
---

Proyek ini dikembangkan untuk memenuhi tugas Responsi Praktikum PBO Teknik Komputer.

**Referensi:**
- PHP OOP Documentation
- Pokémon Data: [Bulbapedia](https://bulbapedia.bulbagarden.net/)

---

## 📄 Lisensi

Educational Project - Teknik Komputer 2025

**Developed with 🔥 by Dimas - Responsi PBO 2025**