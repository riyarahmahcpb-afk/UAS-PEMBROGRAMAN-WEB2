<?php
require_once __DIR__ . '/../config/koneksi.php';

class Pemesanan {
    private $conn;

    public function __construct() {
        $koneksi = new Koneksi();
        $this->conn = $koneksi->getKoneksi();
    }

    // Mengambil semua jadwal beserta data film
    public function tampilJadwal() {
        $sql = "SELECT 
                    j.id AS jadwal_id,
                    j.film_id,
                    j.tanggal,
                    j.jam,
                    j.studio,
                    j.harga,
                    f.*
                FROM jadwal j
                INNER JOIN film f ON f.id = j.film_id
                ORDER BY j.tanggal ASC, j.jam ASC";

        return $this->conn->query($sql);
    }

    // Mengambil satu jadwal berdasarkan ID
    public function ambilJadwal($id) {
        $stmt = $this->conn->prepare(
            "SELECT id, harga FROM jadwal WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    // Menyimpan pemesanan tiket
    public function tambahPemesanan(
        $nama,
        $jadwal_id,
        $jumlah,
        $total
    ) {
        $stmt = $this->conn->prepare(
            "INSERT INTO pemesanan
            (nama_pembeli, jadwal_id, jumlah_tiket, total_harga)
            VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "siii",
            $nama,
            $jadwal_id,
            $jumlah,
            $total
        );

        return $stmt->execute();
    }

    // Menampilkan daftar pemesanan
    public function tampilPemesanan() {
        return $this->conn->query(
            "SELECT * FROM pemesanan ORDER BY id DESC"
        );
    }
}