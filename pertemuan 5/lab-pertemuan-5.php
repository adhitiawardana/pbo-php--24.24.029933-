<?php

declare(strict_types=1);

class Pegawai
{
    public function __construct(
        public string $nama,
        public float $gajiPokok
    ) {}

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return sprintf(
            'Nama: %s | Gaji: Rp %s',
            $this->nama,
            number_format($this->hitungGaji(), 0, ',', '.')
        );
    }
}

class Guru extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        public int $jamMengajar = 0
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + ($this->jamMengajar * 50000);
    }
}

class Staf extends Pegawai
{
    public function __construct(
        string $nama,
        float $gajiPokok,
        public float $tunjangan = 0.0
    ) {
        parent::__construct($nama, $gajiPokok);
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}

class Honorer extends Pegawai
{
    public function __construct(
        string $nama,
        public float $gajiPerJam,
        public int $jamKerja = 0
    ) {
        parent::__construct($nama, 0.0);
    }

    public function hitungGaji(): float
    {
        return $this->gajiPerJam * $this->jamKerja;
    }
}

class Sekolah
{
    /** @var array<int, Pegawai> */
    private array $pegawai = [];

    public function __construct(
        public string $nama = ''
    ) {}

    public function tambahPegawai(Pegawai $pegawai): void
    {
        $this->pegawai[] = $pegawai;
    }

    public function totalGaji(): float
    {
        $total = 0.0;
        foreach ($this->pegawai as $p) {
            $total += $p->hitungGaji();
        }

        return $total;
    }
}

/*
 * Percobaan override method final info() pada class anak dan catatan error-nya:
 *
 * class GuruOverride extends Guru
 * {
 *     public function info(): string
 *     {
 *         return 'Override info';
 *     }
 * }
 *
 * Catatan Error PHP 8.3:
 * Fatal error: Cannot override final method Pegawai::info()
 */

$guru = new Guru('Budi', 4000000, 24);
$staf = new Staf('Sari', 3500000, 500000);
$honorer = new Honorer('Roki', 25000, 80);

$sekolah = new Sekolah('SMKN 1');
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

echo $guru->info() . PHP_EOL;
echo $staf->info() . PHP_EOL;
echo $honorer->info() . PHP_EOL;
echo 'Total Gaji Sekolah: Rp ' . number_format($sekolah->totalGaji(), 0, ',', '.') . PHP_EOL;