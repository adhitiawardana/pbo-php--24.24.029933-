<?php

interface NotifikasiInterface
{
    public function kirim(string $pesan): string;
}

class EmailNotifikasi implements NotifikasiInterface
{
    public function kirim(string $pesan): string
    {
        return "[EMAIL] " . $pesan;
    }
}

class WhatsAppNotifikasi implements NotifikasiInterface
{
    public function kirim(string $pesan): string
    {
        return "[WHATSAPP] " . $pesan;
    }
}

interface BukuRepositoryInterface
{
    public function tandaiDipinjam(string $isbn): bool;
}

class BukuRepositoryMySQL implements BukuRepositoryInterface
{
    public function tandaiDipinjam(string $isbn): bool
    {
        return true;
    }
}

// Service menerapkan Constructor Dependency Injection (DIP)
class PeminjamanService
{
    public function __construct(
        private BukuRepositoryInterface $bukuRepo,
        private NotifikasiInterface $notifikasi
    ) {}

    public function prosesPinjam(string $namaAnggota, string $isbn): string
    {
        $this->bukuRepo->tandaiDipinjam($isbn);
        return $this->notifikasi->kirim("Buku ISBN {$isbn} berhasil dipinjam oleh {$namaAnggota}.");
    }
}

// Contoh pengujian dengan injeksi dependensi
$serviceWA = new PeminjamanService(new BukuRepositoryMySQL(), new WhatsAppNotifikasi());
echo $serviceWA->prosesPinjam('Adit', '978-602-001');
