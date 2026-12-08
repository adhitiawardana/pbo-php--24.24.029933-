<?php

declare(strict_types=1);

class Rekening
{
    public string $nomor;
    public string $pemilik;
    private float $saldo = 0;
    private array $riwayat = [];

    public function __construct(string $nomor, string $pemilik)
    {
        $this->nomor = $nomor;
        $this->pemilik = $pemilik;
    }

    public function setor(float $jumlah): bool
    {
        if ($jumlah <= 0) {
            return false;
        }

        $this->saldo += $jumlah;
        $this->riwayat[] = [
            'jenis' => 'setor',
            'jumlah' => $jumlah,
            'saldo' => $this->saldo,
        ];

        return true;
    }

    public function tarik(float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = [
            'jenis' => 'tarik',
            'jumlah' => $jumlah,
            'saldo' => $this->saldo,
        ];

        return true;
    }

    public function transfer(Rekening $tujuan, float $jumlah): bool
    {
        if ($jumlah <= 0 || $jumlah > $this->saldo) {
            return false;
        }

        $this->saldo -= $jumlah;
        $this->riwayat[] = [
            'jenis' => 'transfer_keluar',
            'ke' => $tujuan->nomor,
            'jumlah' => $jumlah,
            'saldo' => $this->saldo,
        ];

        $tujuan->saldo += $jumlah;
        $tujuan->riwayat[] = [
            'jenis' => 'transfer_masuk',
            'dari' => $this->nomor,
            'jumlah' => $jumlah,
            'saldo' => $tujuan->saldo,
        ];

        return true;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayat;
    }
}

class Siswa
{
    private string $nama = '';
    private int $nilai = 0;

    public function setNama(string $nama): bool
    {
        if (trim($nama) === '') {
            return false;
        }

        $this->nama = trim($nama);
        return true;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNilai(int $nilai): bool
    {
        if ($nilai < 0 || $nilai > 100) {
            return false;
        }

        $this->nilai = $nilai;
        return true;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

/*
 * 2 Contoh akses ilegal yang ditolak PHP:
 * 1) Mengakses properti private $saldo langsung dari luar class Rekening:
 *    $rek = new Rekening('001', 'Adit');
 *    echo $rek->saldo; // Error: Cannot access private property Rekening::$saldo
 *
 * 2) Mengakses properti private $nilai langsung dari luar class Siswa:
 *    $s = new Siswa();
 *    $s->nilai = 95; // Error: Cannot access private property Siswa::$nilai
 */

// Pengujian singkat
$rek1 = new Rekening('001', 'Adit');
$rek2 = new Rekening('002', 'Roki');

var_dump($rek1->setor(-5));     // bool(false)
var_dump($rek1->setor(10000));  // bool(true)
var_dump($rek1->tarik(50000));  // bool(false)
var_dump($rek1->transfer($rek2, 4000)); // bool(true)
echo "Saldo rek1: " . $rek1->getSaldo() . PHP_EOL;
echo "Saldo rek2: " . $rek2->getSaldo() . PHP_EOL;

$siswa = new Siswa();
var_dump($siswa->setNama(''));    // bool(false)
var_dump($siswa->setNama('Adit')); // bool(true)
var_dump($siswa->setNilai(120)); // bool(false)
var_dump($siswa->setNilai(88));  // bool(true)
echo "Nilai siswa: " . $siswa->getNilai() . PHP_EOL;