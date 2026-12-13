<?php

require __DIR__ . '/vendor/autoload.php';

use App\Models\Buku;
use App\Models\Anggota;
use App\Services\Peminjaman;

$buku = new Buku('Pemrograman Berorientasi Objek PHP', 'Tim Pengajar');
$buku->touch();

$anggota = new Anggota('Adit', 'PTI-001');
$anggota->touch();

$peminjaman = new Peminjaman($anggota, $buku);

echo "<pre>";
echo "Data Buku    : {$buku->judul} (Dibuat: {$buku->getCreatedAt()})\n";
echo "Data Anggota : {$anggota->nama} (Terdaftar: {$anggota->getCreatedAt()})\n";
echo "Transaksi    : {$peminjaman->info()}\n";
echo "</pre>";
