<?php

declare(strict_types=1);

class Mahasiswa
{
    public function __construct(
        public string $nim,
        public string $nama,
        public string $prodi,
        public float $ipk
    ) {}

    public function info(): string
    {
        return sprintf(
            'NIM: %s | Nama: %s | Prodi: %s | IPK: %.2f',
            $this->nim,
            $this->nama,
            $this->prodi,
            $this->ipk
        );
    }

    public function predikat(): string
    {
        if ($this->ipk >= 3.51) {
            return 'Cumlaude';
        }

        if ($this->ipk >= 3.01) {
            return 'Sangat Memuaskan';
        }

        return 'Memuaskan';
    }
}
