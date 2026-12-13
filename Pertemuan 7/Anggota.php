<?php

namespace App\Models;

use App\Traits\Timestampable;

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nama,
        public string $idAnggota = 'A-001'
    ) {}
}
