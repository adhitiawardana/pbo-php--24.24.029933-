<?php
// LAB 7 — Trait

trait Timestampable
{
    private ?string $createdAt = null;

    public function touch(): void
    {
        $this->createdAt = date('Y-m-d H:i:s');
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }
}

class Buku
{
    use Timestampable;

    public function __construct(
        public string $judul
    ) {}
}

class Anggota
{
    use Timestampable;

    public function __construct(
        public string $nama
    ) {}
}

// Contoh pengujian
$buku = new Buku('Pemrograman Berorientasi Objek');
$buku->touch();

$anggota = new Anggota('Adit');
$anggota->touch();

echo "Buku: {$buku->judul} | Dibuat pada: {$buku->getCreatedAt()}\n";
echo "Anggota: {$anggota->nama} | Dibuat pada: {$anggota->getCreatedAt()}\n";