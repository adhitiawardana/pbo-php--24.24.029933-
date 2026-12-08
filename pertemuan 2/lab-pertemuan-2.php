<?php

declare(strict_types=1);

class Mahasiswa
{
    public function __construct(
        public string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk
    ) {}

    public function info(): string
    {
        return sprintf(
            'NIM: %s | Nama: %s | Prodi: %s | IPK: %.2f',
            $this->nim,
            $this->nama,
            $this->prodi,
            $this->ipk
        );
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        }

        if ($this->ipk >= 3.01) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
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

// 3 object Mahasiswa untuk menguji batas predikat
$daftarMahasiswa = [
    new Mahasiswa('2424029933', 'Muhammad Aditya Wardana', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('2424029940', 'Roki', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('2424029955', 'Lala', 'Pendidikan Teknologi Informasi', 2.90),
];

foreach ($daftarMahasiswa as $mhs) {
    echo $mhs->info() . ' | Predikat: ' . $mhs->predikat() . PHP_EOL;
}

// Contoh object Produk
$produk = new Produk('Buku Teks PBO', 5000, 3);
echo 'Produk: ' . $produk->nama . ' | Total Nilai: ' . $produk->totalNilai() . PHP_EOL;