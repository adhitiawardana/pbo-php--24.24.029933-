<?php

declare(strict_types=1);

require_once __DIR__ . '/Rekening.php';
require_once __DIR__ . '/Siswa.php';

/*
 * 2 Contoh akses ilegal yang ditolak PHP:
 * 1) Mengakses properti private $saldo langsung dari luar class Rekening:
 *    $rek = new Rekening('2424029933-01', 'Muhammad Aditya Wardana');
 *    echo $rek->saldo; // Error: Cannot access private property Rekening::$saldo
 *
 * 2) Mengakses properti private $nilai langsung dari luar class Siswa:
 *    $siswa = new Siswa();
 *    $siswa->nilai = 90; // Error: Cannot access private property Siswa::$nilai
 */

echo "=== Pengujian Rekening ===" . PHP_EOL;
$rekUtama = new Rekening('2424029933-01', 'Muhammad Aditya Wardana');
$rekTujuan = new Rekening('2424029933-02', 'Roki');

var_dump($rekUtama->setor(-5));          // bool(false) - ditolak karena <= 0
var_dump($rekUtama->setor(150000));      // bool(true)
var_dump($rekUtama->tarik(500000));      // bool(false) - ditolak karena melebihi saldo
var_dump($rekUtama->tarik(25000));       // bool(true)
var_dump($rekUtama->transfer($rekTujuan, 50000)); // bool(true)

echo "Saldo Rekening Utama: " . $rekUtama->getSaldo() . PHP_EOL;
echo "Saldo Rekening Tujuan: " . $rekTujuan->getSaldo() . PHP_EOL;
print_r($rekUtama->getRiwayat());

echo PHP_EOL . "=== Pengujian Siswa ===" . PHP_EOL;
$siswa = new Siswa();
var_dump($siswa->setNama(''));           // bool(false) - nama kosong ditolak
var_dump($siswa->setNama('Muhammad Aditya Wardana')); // bool(true)
var_dump($siswa->setNilai(120));        // bool(false) - nilai > 100 ditolak
var_dump($siswa->setNilai(-10));        // bool(false) - nilai < 0 ditolak
var_dump($siswa->setNilai(92));         // bool(true)

echo "Nama Siswa: " . $siswa->getNama() . PHP_EOL;
echo "Nilai Siswa: " . $siswa->getNilai() . PHP_EOL;
