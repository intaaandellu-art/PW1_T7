<?php
require_once 'Database.php';
$cafe = new CafeDB();
$daftarMenu = $cafe->ambilSemuaMenu();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Menu Cafe</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #fdf5e6; /* Warna cream */
            display: flex;
            justify-content: center;
            padding-top: 50px;
        }
        .cafe-card {
            width: 80%;
            max-width: 900px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-top: 10px solid #6f4e37; /* Warna cokelat kopi */
        }
        h1 { text-align: center; color: #6f4e37; margin-bottom: 30px; }
        table { width: 100%; border-collapse: collapse; }
        th { background-color: #6f4e37; color: white; padding: 15px; }
        td { padding: 12px; border-bottom: 1px solid #ddd; text-align: center; }
        tr:hover { background-color: #fff8f0; }
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8em;
            color: white;
            background: #d2a679;
        }
    </style>
</head>
<body>

<div class="cafe-card">
    <h1>☕ Coffee Shop Menu</h1>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            foreach ($daftarMenu as $item): 
            ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><strong><?= $item['nama_produk']; ?></strong></td>
                <td><span class="badge"><?= $item['kategori']; ?></span></td>
                <td>Rp <?= number_format($item['harga'], 0, ',', '.'); ?></td>
                <td><?= $item['stok']; ?> pcs</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

</body>
</html>