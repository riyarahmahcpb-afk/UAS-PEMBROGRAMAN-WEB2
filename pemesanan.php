<?php
require_once __DIR__ . '/classes/pemesanan.php';

$pemesanan = new Pemesanan();

$pesan = "";
$status = "";

$nama = "";
$jadwal_id = 0;
$jumlah = 1;

// PROSES PEMESANAN
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama = trim($_POST["nama_pembeli"] ?? "");
    $jadwal_id = (int) ($_POST["jadwal_id"] ?? 0);
    $jumlah = (int) ($_POST["jumlah_tiket"] ?? 0);

    if ($nama == "" || $jadwal_id <= 0 || $jumlah <= 0) {

        $pesan = "Lengkapi semua data pemesanan dengan benar!";
        $status = "error";

    } else {

        $jadwalDipilih = $pemesanan->ambilJadwal($jadwal_id);

        if (!$jadwalDipilih) {

            $pesan = "Jadwal film tidak ditemukan!";
            $status = "error";

        } else {

            $total = (int) $jadwalDipilih["harga"] * $jumlah;

            if ($pemesanan->tambahPemesanan(
                $nama,
                $jadwal_id,
                $jumlah,
                $total
            )) {

                header("Location: pemesanan.php?status=berhasil");
                exit;

            } else {

                $pesan = "Pemesanan gagal disimpan!";
                $status = "error";

            }
        }
    }
}

// NOTIFIKASI
if (isset($_GET["status"]) && $_GET["status"] == "berhasil") {
    $pesan = "Pemesanan tiket berhasil disimpan!";
    $status = "success";
}

// AMBIL DATA JADWAL
$jadwal = $pemesanan->tampilJadwal();

// FUNGSI NAMA FILM
function namaFilm($data) {

    $kolom = ["judul_film", "nama_film", "judul", "nama"];

    foreach ($kolom as $key) {

        if (!empty($data[$key])) {
            return $data[$key];
        }
    }

    return "Film ID " . ($data["film_id"] ?? "-");
}

// FORMAT RUPIAH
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
            background: linear-gradient(135deg, #101827, #312e81);
            color: white;
            min-height: 100vh;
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

        input:focus, select:focus {
            outline: none;
            border-color: #facc15;
        }

        .total-box {
            margin-top: 20px;
            padding: 18px;
            background: #0f172a;
            border: 1px solid #475569;
            border-radius: 10px;
        }

        .total-box p {
            color: #cbd5e1;
            margin: 0 0 8px;
        }

        .total-box h2 {
            color: #facc15;
            margin: 0;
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

        .kembali:hover {
            text-decoration: underline;
        }

        .info {
            margin-top: 25px;
            padding: 15px;
            background: #334155;
            border-radius: 8px;
            color: #cbd5e1;
            font-size: 14px;
            line-height: 1.6;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>🎬 BIOSKOP XXI</h1>

    <p class="subjudul">
        Form Pemesanan Tiket Bioskop
    </p>

    <!-- NOTIFIKASI -->
    <?php if ($pesan != ""): ?>

        <div class="pesan <?= htmlspecialchars($status) ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>

    <?php endif; ?>

    <!-- FORM PEMESANAN -->
    <form method="POST">

        <label>Nama Pembeli</label>

        <input
            type="text"
            name="nama_pembeli"
            placeholder="Masukkan nama pembeli"
            value="<?= htmlspecialchars($nama) ?>"
            maxlength="100"
            required
        >

        <label>Pilih Film dan Jadwal</label>

        <select name="jadwal_id" id="jadwal_id" required>

            <option value="">-- Pilih Jadwal Film --</option>

            <?php if ($jadwal && $jadwal->num_rows > 0): ?>

                <?php while ($row = $jadwal->fetch_assoc()): ?>

                    <?php
                    $idJadwal = $row["jadwal_id"] ?? $row["id"] ?? 0;
                    ?>

                    <option
                        value="<?= (int) $idJadwal ?>"
                        data-harga="<?= (int) $row['harga'] ?>"
                        <?= ($jadwal_id == $idJadwal) ? 'selected' : '' ?>
                    >

                        <?= htmlspecialchars(namaFilm($row)) ?>
                        |
                        <?= htmlspecialchars($row["tanggal"]) ?>
                        |
                        <?= htmlspecialchars($row["jam"]) ?>
                        |
                        <?= htmlspecialchars($row["studio"]) ?>
                        |
                        <?= rupiah($row["harga"]) ?>

                    </option>

                <?php endwhile; ?>

            <?php endif; ?>

        </select>

        <label>Jumlah Tiket</label>

        <input
            type="number"
            name="jumlah_tiket"
            id="jumlah_tiket"
            min="1"
            max="20"
            value="<?= max(1, $jumlah) ?>"
            required
        >

        <!-- TOTAL HARGA -->
        <div class="total-box">

            <p>Estimasi Total Pembayaran</p>

            <h2 id="total_harga">Rp 0</h2>

        </div>

        <button type="submit">
            🎟️ PESAN TIKET SEKARANG
        </button>

    </form>

    <div class="info">

        <strong>Informasi Pemesanan</strong>

        <p>
            Silakan pilih film dan jadwal tayang yang tersedia.
            Total harga akan dihitung secara otomatis berdasarkan
            jumlah tiket yang dipesan.
        </p>

    </div>

    <a href="index.php" class="kembali">
        ← Kembali ke Halaman Utama
    </a>

</div>

<script>

// MENGHITUNG TOTAL HARGA OTOMATIS

const pilihanJadwal = document.getElementById("jadwal_id");
const jumlahTiket = document.getElementById("jumlah_tiket");
const totalHarga = document.getElementById("total_harga");

function hitungTotal() {

    const option = pilihanJadwal.options[pilihanJadwal.selectedIndex];

    const harga = Number(option.dataset.harga || 0);
    const jumlah = Number(jumlahTiket.value || 0);

    const total = harga * jumlah;

    totalHarga.textContent = "Rp " + total.toLocaleString("id-ID");
}

pilihanJadwal.addEventListener("change", hitungTotal);
jumlahTiket.addEventListener("input", hitungTotal);

hitungTotal();

</script>

</body>
</html>