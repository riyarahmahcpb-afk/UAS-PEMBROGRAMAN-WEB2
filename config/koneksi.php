<?php

class Koneksi {

    private $host = "localhost";
    private $user = "root";
    private $password = "";
    private $database ="db_bioskop";

    public function getKoneksi() {

        $conn = new mysqli(
            $this->host,
            $this->user,
            $this->password,
            $this->database
        );

        if ($conn->connect_error) {
            die("Koneksi Database Gagal: " . $conn->connect_error);
        }

        $conn->set_charset("utf8mb4");

        return $conn;
    }
}

?>