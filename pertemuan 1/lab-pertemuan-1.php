<?php
// LAB 1 — Gaya prosedural vs OOP
// Spesifikasi: class Buku dengan constructor(string $judul, string $penulis, int $tahun)
//              dan method info(): string yang memuat judul & tahun.

// 1) Versi prosedural
$buku = [
    [ 'judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005 ],
    [ 'judul' => 'Negeri 5 Menara', 'penulis' => 'Ahmad Fuadi', 'tahun' => 2009 ],
    [ 'judul' => 'Bumi Manusia', 'penulis' => 'Pramoedya Ananta Toer', 'tahun' => 1980 ],
];

echo "=== Versi Prosedural ===\n";
foreach ($buku as $b) {
    echo "{$b['judul']} - {$b['penulis']} ({$b['tahun']})\n";
}

// 2) Versi OOP
class Buku
{
    public function __construct(
        public string $judul,
        public string $penulis,
        public int $tahun
    ) {}

    public function info(): string
    {
        return "{$this->judul} ({$this->tahun}) - Penulis: {$this->penulis}";
    }
}

echo "\n=== Versi OOP ===\n";
$daftarBuku = [
    new Buku('Laskar Pelangi', 'Andrea Hirata', 2005),
    new Buku('Negeri 5 Menara', 'Ahmad Fuadi', 2009),
    new Buku('Bumi Manusia', 'Pramoedya Ananta Toer', 1980),
];

foreach ($daftarBuku as $item) {
    echo $item->info() . "\n";
}