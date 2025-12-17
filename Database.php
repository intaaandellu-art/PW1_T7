<?php
class CafeDB {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db   = "cafe_db";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db);
        
        if ($this->conn->connect_error) {
            die("Koneksi Gagal: " . $this->conn->connect_error);
        }
    }

    public function ambilSemuaMenu() {
        $sql = "SELECT * FROM menu";
        $result = $this->conn->query($sql);
        $data = [];
        
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
}
?>