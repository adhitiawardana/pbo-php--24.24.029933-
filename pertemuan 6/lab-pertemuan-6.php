<?php

declare(strict_types=1);

abstract class BangunDatar
{
    abstract public function luas(): float;

    abstract public function keliling(): float;
}

class Lingkaran extends BangunDatar
{
    public function __construct(
        public float $r
    ) {}

    public function luas(): float
    {
        return pi() * ($this->r ** 2);
    }

    public function keliling(): float
    {
        return 2 * pi() * $this->r;
    }
}

class Persegi extends BangunDatar
{
    public function __construct(
        public float $sisi
    ) {}

    public function luas(): float
    {
        return $this->sisi * $this->sisi;
    }

    public function keliling(): float
    {
        return 4 * $this->sisi;
    }
}

class PersegiPanjang extends BangunDatar
{
    public function __construct(
        public float $p,
        public float $l
    ) {}

    public function luas(): float
    {
        return $this->p * $this->l;
    }

    public function keliling(): float
    {
        return 2 * ($this->p + $this->l);
    }
}

class Segitiga extends BangunDatar
{
    public function __construct(
        public float $alas,
        public float $tinggi,
        public float $sisiA,
        public float $sisiB,
        public float $sisiC
    ) {}

    public function luas(): float
    {
        return 0.5 * $this->alas * $this->tinggi;
    }

    public function keliling(): float
    {
        return $this->sisiA + $this->sisiB + $this->sisiC;
    }
}

interface Notifikasi
{
    public function kirim(string $pesan): string;
}

class Email implements Notifikasi
{
    public function __construct(
        public string $alamatEmail = 'adit@example.com'
    ) {}

    public function kirim(string $pesan): string
    {
        return "Email ke {$this->alamatEmail}: {$pesan}";
    }
}

class WhatsApp implements Notifikasi
{
    public function __construct(
        public string $nomorHp = '081234567890'
    ) {}

    public function kirim(string $pesan): string
    {
        return "WhatsApp ke {$this->nomorHp}: {$pesan}";
    }
}

class SMS implements Notifikasi
{
    public function __construct(
        public string $nomorTujuan = '081234567890'
    ) {}

    public function kirim(string $pesan): string
    {
        return "SMS ke {$this->nomorTujuan}: {$pesan}";
    }
}

/**
 * @param array<int, Notifikasi> $notifikasi
 * @return array<int, string>
 */
function kirimSemua(array $notifikasi, string $pesan): array
{
    $hasil = [];
    foreach ($notifikasi as $kanal) {
        if ($kanal instanceof Notifikasi) {
            $hasil[] = $kanal->kirim($pesan);
        }
    }

    return $hasil;
}

// Uji BangunDatar
$lingkaran = new Lingkaran(7);
$persegi = new Persegi(5);
$persegiPanjang = new PersegiPanjang(3, 4);
$segitiga = new Segitiga(6, 4, 6, 5, 5);

echo 'Lingkaran(7) -> Luas: ' . round($lingkaran->luas(), 2) . ', Keliling: ' . round($lingkaran->keliling(), 2) . PHP_EOL;
echo 'Persegi(5) -> Luas: ' . $persegi->luas() . ', Keliling: ' . $persegi->keliling() . PHP_EOL;
echo 'PersegiPanjang(3,4) -> Luas: ' . $persegiPanjang->luas() . ', Keliling: ' . $persegiPanjang->keliling() . PHP_EOL;
echo 'Segitiga -> Luas: ' . $segitiga->luas() . ', Keliling: ' . $segitiga->keliling() . PHP_EOL;

// Uji Notifikasi & Polimorfisme kirimSemua()
$kanalNotifikasi = [
    new Email('m.aditya.wardana@mhs.umpr.ac.id'),
    new WhatsApp('085200000000'),
    new SMS('085200000000'),
];

$hasilKirim = kirimSemua($kanalNotifikasi, 'Jadwal kuliah PBO berjalan normal.');
foreach ($hasilKirim as $baris) {
    echo $baris . PHP_EOL;
}