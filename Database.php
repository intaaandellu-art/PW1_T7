<?php
class CafeDB {
    private $host = "localhost", $user = "root", $pass = "", $db = "cafe_db";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
    }

    public function tampilkan() {
        return $this->conn->query("SELECT * FROM menu");
    }

    public function ambilDataPerId($id) {
        return $this->conn->query("SELECT * FROM menu WHERE id = $id")->fetch_assoc();
    }

    public function tambah($nama, $kategori, $harga, $stok) {
        $stmt = $this->conn->prepare("INSERT INTO menu (nama_produk, kategori, harga, stok) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssii", $nama, $kategori, $harga, $stok);
        return $stmt->execute();
    }

    public function ubah($id, $nama, $kategori, $harga, $stok) {
        $stmt = $this->conn->prepare("UPDATE menu SET nama_produk=?, kategori=?, harga=?, stok=? WHERE id=?");
        $stmt->bind_param("ssiii", $nama, $kategori, $harga, $stok, $id);
        return $stmt->execute();
    }

    public function hapus($id) {
        return $this->conn->query("DELETE FROM menu WHERE id = $id");
    }
}
?>