<?php

declare(strict_types=1);

enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

enum Predikat: string
{
    case Cumlaude = 'cumlaude';
    case SangatMemuaskan = 'sangat_memuaskan';
    case Memuaskan = 'memuaskan';

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }

    public static function dariIpk(float $ipk): self
    {
        if ($ipk >= 3.51) {
            return self::Cumlaude;
        }

        if ($ipk >= 3.01) {
            return self::SangatMemuaskan;
        }

        return self::Memuaskan;
    }
}

class Mahasiswa
{
    public const BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = 'Pendidikan Teknologi Informasi',
        public float $ipk = 0.0,
        public Semester $semester = Semester::Ganjil
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function predikat(): Predikat
    {
        return Predikat::dariIpk($this->ipk);
    }

    public function info(): string
    {
        return sprintf(
            'NIM: %s | Nama: %s | Prodi: %s | Semester: %s | IPK: %.2f | Predikat: %s',
            $this->nim,
            $this->nama,
            $this->prodi,
            $this->semester->value,
            $this->ipk,
            $this->predikat()->label()
        );
    }
}

class Produk
{
    public function __construct(
        public string $nama,
        public int $harga,
        public int $stok
    ) {}

    public function totalNilai(): int
    {
        return $this->harga * $this->stok;
    }
}

/*
 * Pembuktian error saat properti readonly $nim diubah setelah objek dibuat:
 *
 * $mhs = new Mahasiswa('2424029933', 'Muhammad Aditya Wardana');
 * $mhs->nim = '9999999999';
 *
 * Error yang dihasilkan PHP 8.3:
 * Fatal error: Uncaught Error: Cannot modify readonly property Mahasiswa::$nim
 */

$semesterAktif = Semester::from('ganjil');

$mhs1 = new Mahasiswa('2424029933', 'Muhammad Aditya Wardana', 'Pendidikan Teknologi Informasi', 3.85, $semesterAktif);
$mhs2 = new Mahasiswa('2424029940', 'Roki ', 'Pendidikan Teknologi Informasi', 3.25, Semester::from('genap'));
$mhs3 = new Mahasiswa('2424029955', 'Lala ', 'Pendidikan Teknologi Informasi', 2.95, $semesterAktif);

echo "Batas SKS: " . Mahasiswa::BATAS_SKS . PHP_EOL;
echo "Jumlah objek Mahasiswa: " . Mahasiswa::getJumlah() . PHP_EOL . PHP_EOL;

foreach ([$mhs1, $mhs2, $mhs3] as $mhs) {
    echo $mhs->info() . PHP_EOL;
}

$produk = new Produk('Buku Teks PBO', 5000, 3);
echo PHP_EOL . "Produk: {$produk->nama} | Total Nilai: {$produk->totalNilai()}" . PHP_EOL;