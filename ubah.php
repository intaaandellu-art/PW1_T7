<?php
require_once 'Database.php';
$db = new CafeDB();
$item = $db->ambilDataPerId($_GET['id']);
?>
<!DOCTYPE html>
<html>
<head><title>Ubah Menu</title></head>
<body>
    <form action="proses.php?aksi=ubah" method="POST">
        <h3>Ubah Data Menu</h3>
        <input type="hidden" name="id" value="<?= $item['id']; ?>">
        <input type="text" name="nama" value="<?= $item['nama_produk']; ?>" required>
        <select name="kategori">
            <option value="Kopi" <?= $item['kategori'] == 'Kopi' ? 'selected' : ''; ?>>Kopi</option>
            <option value="Non-Kopi" <?= $item['kategori'] == 'Non-Kopi' ? 'selected' : ''; ?>>Non-Kopi</option>
            <option value="Makanan" <?= $item['kategori'] == 'Makanan' ? 'selected' : ''; ?>>Makanan</option>
        </select>
        <input type="number" name="harga" value="<?= $item['harga']; ?>" required>
        <input type="number" name="stok" value="<?= $item['stok']; ?>" required>
        <button type="submit" style="background: #2196F3;">Simpan Perubahan</button>
    </form>
</body>
</html>