<?php

class BukuController
{
    private BukuModel $model;

    public function __construct()
    {
        $this->model = new BukuModel();
    }

    public function index(): void
    {
        $daftarBuku = $this->model->all();
        require __DIR__ . '/../views/buku_index.php';
    }

    public function store(): void
    {
        $this->model->create(
            trim($_POST['isbn'] ?? ''),
            trim($_POST['judul'] ?? ''),
            trim($_POST['penulis'] ?? ''),
            (int) ($_POST['stok'] ?? 1)
        );
        header("Location: index.php?route=/buku");
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $buku = $this->model->find($id);
        if (!$buku) {
            header("Location: index.php?route=/buku");
            exit;
        }
        require __DIR__ . '/../views/buku_edit.php';
    }

    public function update(): void
    {
        $this->model->update(
            (int) ($_POST['id'] ?? 0),
            trim($_POST['isbn'] ?? ''),
            trim($_POST['judul'] ?? ''),
            trim($_POST['penulis'] ?? ''),
            (int) ($_POST['stok'] ?? 1)
        );
        header("Location: index.php?route=/buku");
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        $this->model->delete($id);
        header("Location: index.php?route=/buku");
        exit;
    }
}
