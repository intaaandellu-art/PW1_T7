<!DOCTYPE html>
<html>
<head>
    <title>Tambah Menu</title>
    <style>
        body { font-family: sans-serif; background: #fdf5e6; display: flex; justify-content: center; padding-top: 50px; }
        form { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); width: 300px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; background: #4CAF50; color: white; border: none; padding: 10px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <form action="proses.php?aksi=tambah" method="POST">
        <h3>Tambah Menu Baru</h3>
        <input type="text" name="nama" placeholder="Nama Produk" required>
        <select name="kategori">
            <option value="Kopi">Kopi</option>
            <option value="Non-Kopi">Non-Kopi</option>
            <option value="Makanan">Makanan</option>
        </select>
        <input type="number" name="harga" placeholder="Harga" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <button type="submit">Simpan Menu</button>
        <br><br>
        <a href="index.php" style="font-size: 12px; color: #666;">Kembali</a>
    </form>
</body>
</html>