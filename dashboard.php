<?php

require_once 'config/Koneksi.php';

$koneksi = new Koneksi();
$conn = $koneksi->getKoneksi();

// Menghitung jumlah film
$queryFilm = mysqli_query($conn, "SELECT COUNT(*) AS total FROM film");
$totalFilm = mysqli_fetch_assoc($queryFilm)['total'];

// Menghitung jumlah jadwal
$queryJadwal = mysqli_query($conn, "SELECT COUNT(*) AS total FROM jadwal");
$totalJadwal = mysqli_fetch_assoc($queryJadwal)['total'];

// Menghitung jumlah pemesanan
$queryPemesanan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM pemesanan");
$totalPemesanan = mysqli_fetch_assoc($queryPemesanan)['total'];

// Menghitung total pendapatan
$queryPendapatan = mysqli_query($conn, "SELECT SUM(total_harga) AS total FROM pemesanan");
$totalPendapatan = mysqli_fetch_assoc($queryPendapatan)['total'] ?? 0;

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard Cinema Ticket</title>

    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: #f3eafa;
        }

        h1 {
            color: purple;
        }

        .quick-access {
            margin-top: 30px;
        }

        .quick-menu {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            margin: 20px 0;
        }

        .quick-menu a {
            display: inline-block;
            background: purple;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .quick-menu a:hover {
            background: #5e239d;
            transform: translateY(-2px);
        }
    </style>
</head>

<body>

<div class="sidebar">

    <div class="logo">
        <h2>🎬 CINEMA</h2>
        <p>Ticket Management</p>
    </div>

    <div class="menu">
        <a href="dashboard.php" class="active">🏠 Dashboard</a>
        <a href="film.php">🎞️ Data Film</a>
        <a href="jadwal.php">🗓️ Jadwal Tayang</a>
        <a href="pemesanan.php">🎟️ Pemesanan Tiket</a>
        <a href="riwayat.php">📋 Riwayat Transaksi</a>
    </div>

    <div class="sidebar-footer">
        Sistem Tiket Bioskop
        <br>
        Tahun 2026
    </div>

</div>

<div class="main">

    <div class="topbar">
        <div>
            <h1>Dashboard</h1>
            <p>Selamat datang di sistem pengelolaan tiket bioskop.</p>
        </div>

        <div class="admin">
            <strong>Riya Datul Rahmah</strong>
            <small>Administrator</small>
        </div>
    </div>

    <div class="identity">
        <h2>Selamat Datang, Riya!</h2>
        <p>
            Sistem Informasi Pengelolaan Tiket Bioskop
            <br>
            Nama: Riya Datul Rahmah | NIM: 701250046
        </p>
    </div>

    <h2 class="section-title">Ringkasan Data</h2>

    <div class="cards">

        <div class="card purple">
            <div class="card-icon">🎬</div>
            <p>Total Film</p>
            <h2><?= $totalFilm ?></h2>
        </div>

        <div class="card blue">
            <div class="card-icon">🗓️</div>
            <p>Total Jadwal</p>
            <h2><?= $totalJadwal ?></h2>
        </div>

        <div class="card pink">
            <div class="card-icon">🎟️</div>
            <p>Total Pemesanan</p>
            <h2><?= $totalPemesanan ?></h2>
        </div>

        <div class="card orange">
            <div class="card-icon">💰</div>
            <p>Total Pendapatan</p>
            <h2>Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
        </div>

    </div>

    <div class="quick-access">

        <h2 class="section-title">Akses Cepat</h2>

        <div class="quick-menu">
            <a href="film.php">🎬 Kelola Film</a>
            <a href="jadwal.php">🗓️ Kelola Jadwal</a>
            <a href="pemesanan.php">🎟️ Pesan Tiket</a>
            <a href="riwayat.php">📋 Lihat Riwayat</a>
        </div>

    </div>

    <div class="information">

        <h2>Informasi Aplikasi</h2>

        <p>
            Aplikasi ini dibuat untuk membantu pengelolaan
            data film, jadwal tayang, pemesanan tiket,
            serta riwayat transaksi bioskop.
        </p>

        <p>
            Seluruh data dikelola melalui sistem berbasis web
            menggunakan PHP dan MySQL.
        </p>

    </div>

    <footer>
        © 2026 Cinema Ticket Management System
    </footer>

</div>

</body>
</html>