<?php
// LAB 9 — Exception (bagian PHPUnit dikerjakan lokal, kirim tautan repositori)

class NilaiTidakValidException extends Exception {}

class SaldoTidakCukupException extends Exception {}

class Siswa
{
    private int $nilai = 0;

    public function setNilai(int $nilai): void
    {
        if ($nilai < 0 || $nilai > 100) {
            throw new NilaiTidakValidException("Nilai harus di antara 0 sampai 100.");
        }
        $this->nilai = $nilai;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

class Rekening
{
    public function __construct(
        private float $saldo = 0
    ) {}

    public function tarik(float $jumlah): void
    {
        if ($jumlah > $this->saldo) {
            throw new SaldoTidakCukupException("Saldo tidak mencukupi untuk penarikan.");
        }
        $this->saldo -= $jumlah;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }
}

// Pengujian singkat
try {
    (new Siswa())->setNilai(150);
} catch (NilaiTidakValidException $e) {
    echo 'Tertangkap: ' . $e->getMessage() . "\n";
}

$rek = new Rekening(100000);
$rek->tarik(40000);
echo 'Sisa saldo: ' . $rek->getSaldo();