<?php
// LAB 10 — Dari class diagram ke kode (agregasi)
// Diagram: Kelas "1" o-- "0..*" Siswa

class Siswa
{
    public function __construct(
        private string $nis,
        private string $nama
    ) {}

    public function getNama(): string
    {
        return $this->nama;
    }
}

class Kelas
{
    /** @var Siswa[] */
    private array $daftarSiswa = [];

    public function __construct(
        private string $nama
    ) {}

    public function tambahSiswa(Siswa $s): void
    {
        $this->daftarSiswa[] = $s;
    }

    public function jumlahSiswa(): int
    {
        return count($this->daftarSiswa);
    }

    public function daftarNama(): array
    {
        return array_map(fn(Siswa $s) => $s->getNama(), $this->daftarSiswa);
    }
}

// Pengujian singkat
$kelas = new Kelas('XII IPA 1');
$kelas->tambahSiswa(new Siswa('1001', 'Andi'));
$kelas->tambahSiswa(new Siswa('1002', 'Budi'));

echo "Jumlah siswa: " . $kelas->jumlahSiswa() . "\n";
print_r($kelas->daftarNama());