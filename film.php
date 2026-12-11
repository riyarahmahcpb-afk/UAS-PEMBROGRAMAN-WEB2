<?php
require_once 'classes/film.php';

$film = new Film();
$pesan = "";
$jenisPesan = "";

// Proses tambah film
if (isset($_POST['tambah'])) {

    $judul = trim($_POST['judul']);
    $genre = trim($_POST['genre']);
    $durasi = (int) $_POST['durasi'];
    $harga = (int) $_POST['harga'];

    if ($judul == "" || $genre == "" || $durasi <= 0 || $harga <= 0) {
        $pesan = "Semua data harus diisi dengan benar!";
        $jenisPesan = "error";
    } else {

        if ($film->tambahFilm($judul, $genre, $durasi, $harga)) {
            $pesan = "Film berhasil ditambahkan!";
            $jenisPesan = "success";
        } else {
            $pesan = "Film gagal ditambahkan!";
            $jenisPesan = "error";
        }
    }
}

// Proses hapus film
if (isset($_GET['hapus'])) {

    $id = (int) $_GET['hapus'];

    if ($id > 0 && $film->hapusFilm($id)) {
        header("Location: film.php?status=hapus");
        exit;
    } else {
        $pesan = "Film gagal dihapus. Periksa apakah film sudah memiliki jadwal.";
        $jenisPesan = "error";
    }
}

if (isset($_GET['status']) && $_GET['status'] == 'hapus') {
    $pesan = "Film berhasil dihapus!";
    $jenisPesan = "success";
}

$dataFilm = $film->tampilFilm();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Film - Cinema Ticket</title>
    <link rel="stylesheet" href="style.css?v=3">

    <style>
        .content-box {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .content-box h2 {
            color: #39234f;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            font-size: 14px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
        }

        .btn {
            display: inline-block;
            padding: 11px 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            font-weight: bold;
            margin-top: 18px;
        }

        .btn-primary {
            background: #70469a;
            color: white;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 8px 12px;
            margin: 0;
        }

        .table-wrap {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 600px;
        }

        th, td {
            padding: 14px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #39234f;
            color: white;
        }

        .pesan {
            padding: 13px;
            border-radius: 8px;
            margin-top: 15px;
        }

        .success {
            background: #d9f5e3;
            color: #176b39;
        }

        .error {
            background: #ffe0e0;
            color: #a21c1c;
        }

        @media(max-width: 650px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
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
        <a href="dashboard.php">🏠 Dashboard</a>
        <a href="film.php" class="active">🎞️ Data Film</a>
        <a href="jadwal.php">🗓️ Jadwal Tayang</a>
        <a href="pemesanan.php">🎟️ Pemesanan Tiket</a>
        <a href="riwayat.php">📋 Riwayat Transaksi</a>
    </div>

    <div class="sidebar-footer">
        Sistem Tiket Bioskop<br>
        Tahun 2026
    </div>
</div>

<div class="main">

    <div class="topbar">
        <div>
            <h1>Data Film</h1>
            <p>Kelola daftar film bioskop.</p>
        </div>

        <div class="admin">
            <strong>Riya Datul Rahmah</strong>
            <small>Administrator</small>
        </div>
    </div>

    <?php if ($pesan != ""): ?>
        <div class="pesan <?= $jenisPesan ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="content-box">
        <h2>➕ Tambah Film Baru</h2>

        <form method="POST" action="film.php">

            <div class="form-grid">

                <div class="form-group">
                    <label>Judul Film</label>
                    <input type="text" name="judul"
                           placeholder="Masukkan judul film" required>
                </div>

                <div class="form-group">
                    <label>Genre Film</label>
                    <input type="text" name="genre"
                           placeholder="Contoh: Action, Drama" required>
                </div>

                <div class="form-group">
                    <label>Durasi (Menit)</label>
                    <input type="number" name="durasi"
                           min="1" placeholder="Contoh: 120" required>
                </div>

                <div class="form-group">
                    <label>Harga Tiket (Rp)</label>
                    <input type="number" name="harga"
                           min="1" placeholder="Contoh: 35000" required>
                </div>

            </div>

            <button type="submit" name="tambah"
                    class="btn btn-primary">
                + Simpan Film
            </button>

        </form>
    </div>

    <div class="content-box">
        <h2>🎬 Daftar Film Bioskop</h2>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Film</th>
                        <th>Genre</th>
                        <th>Durasi</th>
                        <th>Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

<?php if (!empty($dataFilm) && is_array($dataFilm)): ?>
    <?php $no = 1; ?>
    <?php foreach ($dataFilm as $row): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($row['judul']) ?></td>
            <td><?= htmlspecialchars($row['genre']) ?></td>
            <td><?= (int)$row['durasi'] ?> menit</td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td>
                <a class="btn btn-delete"
                   href="film.php?hapus=<?= (int)$row['id'] ?>"
                   onclick="return confirm('Yakin ingin menghapus film ini?')">
                   Hapus
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="6" style="text-align:center;">
            Belum ada data film. Silakan tambahkan film baru.
        </td>
    </tr>
<?php endif; ?>

                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>