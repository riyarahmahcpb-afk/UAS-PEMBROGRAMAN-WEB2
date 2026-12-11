<?php
require_once 'config/Koneksi.php';

$koneksi = new Koneksi();
$conn = $koneksi->getKoneksi();

$pesan = "";

// PROSES TAMBAH JADWAL
if (isset($_POST['tambah'])) {
    $film_id = (int) $_POST['film_id'];
    $tanggal = $_POST['tanggal_tayang'];
    $jam = $_POST['jam_tayang'];
    $studio = trim($_POST['studio']);
    $harga = (int) $_POST['harga'];

   $stmt = $conn->prepare(
    "INSERT INTO jadwal
    (film_id, tanggal, jam, studio, harga)
    VALUES (?, ?, ?, ?, ?)"
);


    $stmt->bind_param(
        "isssi",
        $film_id,
        $tanggal,
        $jam,
        $studio,
        $harga
    );

    if ($stmt->execute()) {
        header("Location: jadwal.php?status=berhasil");
        exit;
    } else {
        $pesan = "Gagal menyimpan jadwal: " . $stmt->error;
    }
}

// PROSES HAPUS JADWAL
if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];

    $stmt = $conn->prepare("DELETE FROM jadwal WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    header("Location: jadwal.php");
    exit;
}

// AMBIL DATA FILM
$dataFilm = $conn->query(
    "SELECT id, judul FROM film ORDER BY judul ASC"
);

// AMBIL DATA JADWAL
$sql = "SELECT jadwal.*, film.judul
        FROM jadwal
        INNER JOIN film ON jadwal.film_id = film.id
        ORDER BY jadwal.tanggal ASC, jadwal.jam ASC";

$dataJadwal = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Tayang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container py-4">

    <h2 class="mb-4">Jadwal Tayang Film</h2>

    <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success">
            Jadwal berhasil disimpan!
        </div>
    <?php endif; ?>

    <?php if ($pesan != ""): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <!-- FORM TAMBAH JADWAL -->
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Tambah Jadwal Tayang
        </div>

        <div class="card-body">

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Pilih Film</label>

                    <select name="film_id" class="form-select" required>
                        <option value="">-- Pilih Film --</option>

                        <?php while ($film = $dataFilm->fetch_assoc()): ?>
                            <option value="<?= $film['id'] ?>">
                                <?= htmlspecialchars($film['judul']) ?>
                            </option>
                        <?php endwhile; ?>

                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tanggal Tayang</label>
                    <input type="date" name="tanggal_tayang"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jam Tayang</label>
                    <input type="time" name="jam_tayang"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Studio</label>
                    <input type="text" name="studio"
                           class="form-control"
                           placeholder="Contoh: Studio 1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga Tiket</label>
                    <input type="number" name="harga"
                           class="form-control"
                           min="1" placeholder="Contoh: 35000" required>
                </div>

                <button type="submit" name="tambah"
                        class="btn btn-primary">
                    Simpan Jadwal
                </button>

            </form>
        </div>
    </div>

    <!-- TABEL JADWAL -->
    <div class="card">
        <div class="card-header bg-dark text-white">
            Daftar Jadwal Tayang
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped">

                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul Film</th>
                            <th>Tanggal</th>
                            <th>Jam</th>
                            <th>Studio</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($dataJadwal && $dataJadwal->num_rows > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($jadwal = $dataJadwal->fetch_assoc()): ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= htmlspecialchars($jadwal['judul']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($jadwal['tanggal_tayang']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($jadwal['jam_tayang']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($jadwal['studio']) ?>
                                </td>

                                <td>
                                    Rp<?= number_format($jadwal['harga'], 0, ',', '.') ?>
                                </td>

                                <td>
                                    <a href="jadwal.php?hapus=<?= $jadwal['id'] ?>"
                                       class="btn btn-danger btn-sm"
                                       onclick="return confirm('Yakin ingin menghapus jadwal ini?')">
                                        Hapus
                                    </a>
                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada jadwal tayang.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">
        Kembali ke Dashboard
    </a>

</div>

</body>
</html>