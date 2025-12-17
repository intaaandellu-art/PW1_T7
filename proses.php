<?php
require_once 'Database.php';
$db = new CafeDB();
$aksi = $_GET['aksi'];

if ($aksi == "tambah") {
    $db->tambah($_POST['nama'], $_POST['kategori'], $_POST['harga'], $_POST['stok']);
} elseif ($aksi == "ubah") {
    $db->ubah($_POST['id'], $_POST['nama'], $_POST['kategori'], $_POST['harga'], $_POST['stok']);
} elseif ($aksi == "hapus") {
    $db->hapus($_GET['id']);
}

header("Location: index.php");
?>