<?php
require_once __DIR__ . '/../config/koneksi.php';

class Film {
    private $conn;

    public function __construct() {
        $db = new Koneksi();
        $this->conn = $db->getKoneksi();
    }

    // Method untuk menambah data film
    public function tambahFilm($judul, $genre, $durasi, $harga) {
        $query = "INSERT INTO film (judul, genre, durasi, harga) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("ssii", $judul, $genre, $durasi, $harga);
        
        return $stmt->execute();
    }

    // Method untuk mengambil semua data film
    public function tampilFilm() {
        $query = "SELECT * FROM film ORDER BY id DESC";
        $result = $this->conn->query($query);
        $data = [];
        
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }

    // Method untuk menghapus film
    public function hapusFilm($id) {
        $query = "DELETE FROM film WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        
        return $stmt->execute();
    }
}
?>