<?php

declare(strict_types=1);

class Rekening
{
    public string $nomor;
    public string $pemilik;
    private float $saldo = 0.0;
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
