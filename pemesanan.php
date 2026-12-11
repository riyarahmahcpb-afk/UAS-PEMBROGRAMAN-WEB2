<?php
require_once __DIR__ . '/classes/pemesanan.php';

$pemesanan = new Pemesanan();
$pesan = "";
$status = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama_pembeli"] ?? "");
    $jadwal_id = (int) ($_POST["jadwal_id"] ?? 0);
    $jumlah = (int) ($_POST["jumlah_tiket"] ?? 0);

    if ($nama == "" || $jadwal_id <= 0 || $jumlah <= 0) {
        $pesan = "Lengkapi semua data pemesanan!";
        $status = "error";
    } else {
        $jadwalDipilih = $pemesanan->ambilJadwal($jadwal_id);

        if (!$jadwalDipilih) {
            $pesan = "Jadwal tidak ditemukan!";
            $status = "error";
        } else {
            $total = $jadwalDipilih["harga"] * $jumlah;

            if ($pemesanan->tambahPemesanan(
                $nama,
                $jadwal_id,
                $jumlah,
                $total
            )) {
                $pesan = "Pemesanan berhasil disimpan!";
                $status = "success";
            } else {
                $pesan = "Pemesanan gagal disimpan!";
                $status = "error";
            }
        }
    }
}

$jadwal = $pemesanan->tampilJadwal();

function namaFilm($data) {
    $kolom = ["judul_film", "nama_film", "judul", "nama"];

    foreach ($kolom as $key) {
        if (!empty($data[$key])) {
            return $data[$key];
        }
    }

    return "Film ID " . $data["film_id"];
}

function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ",", ".");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan Tiket Bioskop</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #101827;
            color: white;
        }

        .container {
            max-width: 750px;
            margin: auto;
            background: #1e293b;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,.3);
        }

        h1 {
            text-align: center;
            color: #facc15;
            margin-bottom: 10px;
        }

        .subjudul {
            text-align: center;
            color: #cbd5e1;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, select {
            width: 100%;
            padding: 13px;
            border: 1px solid #475569;
            border-radius: 8px;
            background: #0f172a;
            color: white;
            font-size: 15px;
        }

        button {
            width: 100%;
            margin-top: 25px;
            padding: 14px;
            background: #eab308;
            color: #111827;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #facc15;
        }

        .pesan {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 8px;
        }

        .success {
            background: #14532d;
            color: #bbf7d0;
        }

        .error {
            background: #7f1d1d;
            color: #fecaca;
        }

        .kembali {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #facc15;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>BIOSKOP XXI</h1>
    <p class="subjudul">Form Pemesanan Tiket Bioskop</p>

    <?php if ($pesan != ""): ?>
        <div class="pesan <?= $status ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label>Nama Pembeli</label>
        <input
            type="text"
            name="nama_pembeli"
            placeholder="Masukkan nama pembeli"
            required
        >

        <label>Pilih Film dan Jadwal</label>
        <select name="jadwal_id" required>
            <option value="">-- Pilih Jadwal Film --</option>

            <?php if ($jadwal && $jadwal->num_rows > 0): ?>
                <?php while ($row = $jadwal->fetch_assoc()): ?>

                    <option value="<?= $row['jadwal_id'] ?>">
                        <?= htmlspecialchars(namaFilm($row)) ?>
                        |
                        <?= htmlspecialchars($row['tanggal']) ?>
                        |
                        <?= htmlspecialchars($row['jam']) ?>
                        |
                        <?= htmlspecialchars($row['studio']) ?>
                        |
                        <?= rupiah($row['harga']) ?>
                    </option>

                <?php endwhile; ?>
            <?php endif; ?>

        </select>

        <label>Jumlah Tiket</label>
        <input
            type="number"
            name="jumlah_tiket"
            min="1"
            placeholder="Masukkan jumlah tiket"
            required
        >

        <button type="submit">
            PESAN TIKET SEKARANG
        </button>

    </form>

    <a href="index.php" class="kembali">
        Kembali ke Halaman Utama
    </a>

</div>

</body>
</html>