<?php

class BukuRepository
{
    public function __construct(
        private PDO $pdo
    ) {}

    // CREATE
    public function tambah(string $isbn, string $judul, string $penulis, int $stok): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO buku (isbn, judul, penulis, stok) VALUES (:isbn, :judul, :penulis, :stok)"
        );
        return $stmt->execute([
            ':isbn' => $isbn,
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':stok' => $stok,
        ]);
    }

    // READ (Semua data)
    public function semua(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM buku ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // READ (Cari aman dengan Prepared Statement)
    public function cariByJudulAman(string $keyword): array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM buku WHERE judul LIKE :keyword");
        $stmt->execute([':keyword' => "%{$keyword}%"]);
        return $stmt->fetchAll();
    }

    // UPDATE
    public function ubahStok(int $id, int $stokBaru): bool
    {
        $stmt = $this->pdo->prepare("UPDATE buku SET stok = :stok WHERE id = :id");
        return $stmt->execute([':stok' => $stokBaru, ':id' => $id]);
    }

    // DELETE
    public function hapus(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
