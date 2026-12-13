<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Buku - MVC</title>
</head>
<body>
    <h2>Tambah Buku Baru</h2>
    <form method="POST" action="index.php?route=/buku/store">
        <input type="text" name="isbn" placeholder="ISBN" required>
        <input type="text" name="judul" placeholder="Judul Buku" required>
        <input type="text" name="penulis" placeholder="Penulis" required>
        <input type="number" name="stok" placeholder="Stok" min="1" value="1" required>
        <button type="submit">Tambah</button>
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
            <td><?= htmlspecialchars((string) $b['id']) ?></td>
            <td><?= htmlspecialchars($b['isbn']) ?></td>
            <td><?= htmlspecialchars($b['judul']) ?></td>
            <td><?= htmlspecialchars($b['penulis']) ?></td>
            <td><?= htmlspecialchars((string) $b['stok']) ?></td>
            <td>
                <a href="index.php?route=/buku/edit&id=<?= htmlspecialchars((string) $b['id']) ?>">Ubah</a> |
                <form method="POST" action="index.php?route=/buku/delete" style="display:inline;" onsubmit="return confirm('Hapus buku ini?')">
                    <input type="hidden" name="id" value="<?= htmlspecialchars((string) $b['id']) ?>">
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
    <br>
    <a href="index.php?route=/">&larr; Kembali ke Beranda</a>
</body>
</html>
