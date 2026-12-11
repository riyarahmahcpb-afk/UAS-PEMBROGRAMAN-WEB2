<?php
require_once __DIR__ . '/config/koneksi.php';

$koneksi = new Koneksi();
$conn = $koneksi->getKoneksi();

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
    ORDER BY p.id DESC
";

$data = $conn->query($query);

if (!$data) {
    die("Query gagal: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan Bioskop</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #1e293b;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            text-align: center;
            color: #facc15;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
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

        .kembali {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 18px;
            background: #facc15;
            color: #0f172a;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .kosong {
            text-align: center;
            padding: 25px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>RIWAYAT PEMESANAN TIKET BIOSKOP</h1>

    <?php if ($data->num_rows > 0): ?>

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

            <?php while ($row = $data->fetch_assoc()): ?>
            <tr>
                <td><?= $no++; ?></td>

                <td><?= htmlspecialchars($row['nama_pembeli']); ?></td>

                <td><?= htmlspecialchars($row['judul']); ?></td>

                <td><?= htmlspecialchars($row['tanggal']); ?></td>

                <td><?= htmlspecialchars($row['jam']); ?></td>

                <td><?= htmlspecialchars($row['studio']); ?></td>

                <td><?= $row['jumlah_tiket']; ?></td>

                <td>
                    Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <?php else: ?>

        <div class="kosong">
            Belum ada riwayat pemesanan tiket.
        </div>

    <?php endif; ?>

    <a href="index.php" class="kembali">Kembali ke Beranda</a>

</div>

</body>
</html>