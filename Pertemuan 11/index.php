<?php

require_once 'Database.php';
require_once 'BukuRepository.php';

$pdo = (new Database())->getConnection();
$repo = new BukuRepository($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $repo->tambah(
        $_POST['isbn'],
        $_POST['judul'],
        $_POST['penulis'],
        (int) $_POST['stok']
    );
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $repo->hapus((int) $_GET['hapus']);
    header("Location: index.php");
    exit;
}

$daftarBuku = $repo->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>CRUD Buku - PDO Repository</title>
</head>
<body>
    <h2>Tambah Data Buku</h2>
    <form method="POST">
        <input type="text" name="isbn" placeholder="ISBN" required>
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="number" name="stok" placeholder="Stok" min="1" value="1" required>
        <button type="submit" name="simpan">Simpan Buku</button>
    </form>

    <h2>Daftar Koleksi Buku</h2>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>ISBN</th>
            <th>Judul</th>
            <th>Penulis</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>
        <?php foreach ($daftarBuku as $b): ?>
        <tr>
            <td><?= htmlspecialchars($b['id']) ?></td>
            <td><?= htmlspecialchars($b['isbn']) ?></td>
            <td><?= htmlspecialchars($b['judul']) ?></td>
            <td><?= htmlspecialchars($b['penulis']) ?></td>
            <td><?= htmlspecialchars($b['stok']) ?></td>
            <td><a href="?hapus=<?= $b['id'] ?>" onclick="return confirm('Hapus buku ini?')">Hapus</a></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
