<?php
require_once 'Database.php';
$db = new CafeDB();
$data = $db->tampilkan();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sistem Cafe</title>
    <style>
        body { font-family: sans-serif; background: #fdf5e6; padding: 20px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #6f4e37; color: white; }
        .btn { padding: 8px 15px; text-decoration: none; border-radius: 5px; color: white; font-size: 13px; border: none; cursor: pointer; }
        .btn-tambah { background: #4CAF50; margin-bottom: 10px; display: inline-block; }
        .btn-ubah { background: #2196F3; }
        .btn-hapus { background: #f44336; }
    </style>
</head>
<body>
<div class="container">
    <h2>☕ Daftar Inventaris Cafe</h2>
    <a href="tambah.php" class="btn btn-tambah">+ Tambah Menu</a>
    <table>
        <tr>
            <th>No</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
        </tr>
        <?php $i = 1; while($row = $data->fetch_assoc()): ?>
        <tr>
            <td><?= $i++; ?></td>
            <td><?= $row['nama_produk']; ?></td>
            <td><?= $row['kategori']; ?></td>
            <td>Rp <?= number_format($row['harga']); ?></td>
            <td><?= $row['stok']; ?></td>
            <td>
                <a href="ubah.php?id=<?= $row['id']; ?>" class="btn btn-ubah">Ubah</a>
                <button onclick="konfirmasiHapus(<?= $row['id']; ?>)" class="btn btn-hapus">Hapus</button>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<script>
function konfirmasiHapus(id) {
    if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
        window.location.href = "proses.php?aksi=hapus&id=" + id;
    }
}
</script>
</body>
</html>