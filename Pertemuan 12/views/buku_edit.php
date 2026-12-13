<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ubah Data Buku</title>
</head>
<body>
    <h2>Ubah Data Buku</h2>
    <form method="POST" action="index.php?route=/buku/update">
        <input type="hidden" name="id" value="<?= htmlspecialchars((string) $buku['id']) ?>">
        <p>ISBN: <input type="text" name="isbn" value="<?= htmlspecialchars($buku['isbn']) ?>" required></p>
        <p>Judul: <input type="text" name="judul" value="<?= htmlspecialchars($buku['judul']) ?>" required></p>
        <p>Penulis: <input type="text" name="penulis" value="<?= htmlspecialchars($buku['penulis']) ?>" required></p>
        <p>Stok: <input type="number" name="stok" value="<?= htmlspecialchars((string) $buku['stok']) ?>" min="0" required></p>
        <button type="submit">Simpan Perubahan</button>
        <a href="index.php?route=/buku">Batal</a>
    </form>
</body>
</html>
