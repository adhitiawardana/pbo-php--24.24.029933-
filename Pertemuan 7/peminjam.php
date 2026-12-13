<?php

namespace App\Services;

use App\Models\Buku;
use App\Models\Anggota;
use App\Traits\Timestampable;

class Peminjaman
{
    use Timestampable;

    public function __construct(
        public Anggota $anggota,
        public Buku $buku
    ) {
        $this->touch();
    }

    public function info(): string
    {
        return "[{$this->getCreatedAt()}] {$this->anggota->nama} meminjam buku \"{$this->buku->judul}\"";
    }
}
