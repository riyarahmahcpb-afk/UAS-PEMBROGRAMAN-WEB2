<?php
require_once __DIR__ . '/config/koneksi.php';

$koneksi = new Koneksi();
$conn = $koneksi->getKoneksi();

// FITUR PENCARIAN
$cari = trim($_GET['cari'] ?? '');

$query = "
    SELECT
        p.id,
        p.nama_pembeli,
        f.judul,
        j.tanggal,
        j.jam,
        j.studio,
        p.jumlah_tiket,
        p.total_harga
    FROM pemesanan p
    JOIN jadwal j ON p.jadwal_id = j.id
    JOIN film f ON j.film_id = f.id
";

if ($cari != "") {

    $query .= "
        WHERE p.nama_pembeli LIKE ?
        OR f.judul LIKE ?
    ";

    $query .= " ORDER BY p.id DESC";

    $stmt = $conn->prepare($query);

    $keyword = "%" . $cari . "%";

    $stmt->bind_param("ss", $keyword, $keyword);
    $stmt->execute();

    $data = $stmt->get_result();

} else {

    $query .= " ORDER BY p.id DESC";

    $data = $conn->query($query);
}

if (!$data) {
    die("Query gagal: " . $conn->error);
}

// MENGAMBIL DATA KE ARRAY
$riwayat = $data->fetch_all(MYSQLI_ASSOC);

// MENGHITUNG RINGKASAN
$totalTransaksi = count($riwayat);
$totalTiket = 0;
$totalPendapatan = 0;

foreach ($riwayat as $row) {
    $totalTiket += (int) $row['jumlah_tiket'];
    $totalPendapatan += (float) $row['total_harga'];
}

// FORMAT RUPIAH
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Riwayat Pemesanan Bioskop</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #0f172a, #312e81);
            color: white;
            padding: 30px 15px;
            margin: 0;
            min-height: 100vh;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: #1e293b;
            padding: 25px;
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

        .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .card {
            background: #334155;
            padding: 20px;
            border-radius: 10px;
            border-left: 5px solid #facc15;
        }

        .card p {
            color: #cbd5e1;
            margin: 0 0 10px;
        }

        .card h2 {
            color: #facc15;
            margin: 0;
            font-size: 23px;
        }

        .pencarian {
            display: flex;
            gap: 10px;
            margin: 25px 0;
        }

        .pencarian input {
            flex: 1;
            min-width: 0;
            padding: 12px;
            border: 1px solid #475569;
            border-radius: 7px;
            background: #0f172a;
            color: white;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            border: none;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
            text-align: center;
        }

        .btn-cari {
            background: #2563eb;
            color: white;
        }

        .btn-reset {
            background: #64748b;
            color: white;
        }

        .btn-kembali {
            background: #facc15;
            color: #0f172a;
            margin-top: 20px;
        }

        .tabel-wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 12px;
            border: 1px solid #475569;
            text-align: center;
        }

        th {
            background: #2563eb;
            color: white;
        }

        tr:nth-child(even) {
            background: #334155;
        }

        tr:hover {
            background: #475569;
        }

        .kosong {
            text-align: center;
            padding: 25px;
            color: #cbd5e1;
        }

        .jumlah-data {
            color: #cbd5e1;
            margin-bottom: 10px;
        }

        footer {
            text-align: center;
            margin-top: 30px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media (max-width: 650px) {

            .cards {
                grid-template-columns: 1fr;
            }

            .pencarian {
                flex-wrap: wrap;
            }

            .pencarian input {
                flex-basis: 100%;
            }

            .container {
                padding: 18px;
            }

            h1 {
                font-size: 22px;
            }
        }

    </style>

</head>

<body>

<div class="container">

    <h1>🎬 RIWAYAT PEMESANAN BIOSKOP</h1>

    <p class="subjudul">
        Data dan laporan transaksi pemesanan tiket bioskop
    </p>

    <!-- RINGKASAN TRANSAKSI -->
    <div class="cards">

        <div class="card">
            <p>Total Transaksi</p>
            <h2><?= $totalTransaksi ?></h2>
        </div>

        <div class="card">
            <p>Total Tiket Terjual</p>
            <h2><?= $totalTiket ?></h2>
        </div>

        <div class="card">
            <p>Total Pendapatan</p>
            <h2><?= rupiah($totalPendapatan) ?></h2>
        </div>

    </div>

    <!-- PENCARIAN -->
    <form method="GET" class="pencarian">

        <input
            type="text"
            name="cari"
            placeholder="Cari nama pembeli atau judul film..."
            value="<?= htmlspecialchars($cari) ?>"
        >

        <button type="submit" class="btn btn-cari">
            Cari
        </button>

        <a href="riwayat.php" class="btn btn-reset">
            Reset
        </a>

    </form>

    <p class="jumlah-data">
        Menampilkan <?= $totalTransaksi ?> transaksi
    </p>

    <!-- TABEL RIWAYAT -->
    <?php if ($totalTransaksi > 0): ?>

        <div class="tabel-wrapper">

            <table>

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Pembeli</th>
                        <th>Judul Film</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Studio</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                    </tr>
                </thead>

                <tbody>

                    <?php $no = 1; ?>

                    <?php foreach ($riwayat as $row): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td>
                                <?= htmlspecialchars($row['nama_pembeli']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['judul']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['tanggal']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['jam']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['studio']) ?>
                            </td>

                            <td>
                                <?= (int) $row['jumlah_tiket'] ?>
                            </td>

                            <td>
                                <?= rupiah($row['total_harga']) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="kosong">
            Tidak ada riwayat pemesanan yang ditemukan.
        </div>

    <?php endif; ?>

    <a href="dashboard.php" class="btn btn-kembali">
        ← Kembali ke Dashboard
    </a>

    <footer>
        © 2026 Cinema Ticket Management System
    </footer>

</div>

</body>
</html>