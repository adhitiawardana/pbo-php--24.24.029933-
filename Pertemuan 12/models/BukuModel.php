<?php

class BukuModel
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function all(): array
    {
        return $this->pdo->query("SELECT * FROM buku ORDER BY id DESC")->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM buku WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $isbn, string $judul, string $penulis, int $stok): bool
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

    public function update(int $id, string $isbn, string $judul, string $penulis, int $stok): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE buku SET isbn = :isbn, judul = :judul, penulis = :penulis, stok = :stok WHERE id = :id"
        );
        return $stmt->execute([
            ':id' => $id,
            ':isbn' => $isbn,
            ':judul' => $judul,
            ':penulis' => $penulis,
            ':stok' => $stok,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM buku WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
