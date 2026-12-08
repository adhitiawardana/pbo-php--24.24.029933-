<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('2424029933', 'Muhammad Aditya Wardana', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('2424029940', 'Roki', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('2424029955', 'Lala', 'Pendidikan Teknologi Informasi', 2.90),
];

echo "=== Data Mahasiswa ===" . PHP_EOL;
foreach ($mahasiswaList as $mahasiswa) {
    echo $mahasiswa->info() . ' | Predikat: ' . $mahasiswa->predikat() . PHP_EOL;
}

echo PHP_EOL . "=== Data Produk ===" . PHP_EOL;
$produk = new Produk('Buku Teks PBO', 5000, 3);
echo sprintf(
    'Produk: %s | Harga: %d | Stok: %d | Total Nilai: %d',
    $produk->nama,
    $produk->harga,
    $produk->stok,
    $produk->totalNilai()
) . PHP_EOL;
