<?php
require_once 'TiketBioskop.php';
session_start();

$daftarFilm   = ["3726 MDPL", "Menang Untuk Kalah", "Pulang Kampung"];
$daftarStudio = ["Reguler", "Premiere", "IMAX"];
$daftarJam    = ["13:00", "15:30", "18:00", "20:30", "00:00"];

if (isset($_GET['reset'])) {
    unset($_SESSION['riwayat']);
    header("Location: index.php");
    exit;
}

$tiket = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tiket = new TiketBioskop(
        $_POST['nama'] ?? '',
        $_POST['film'] ?? '',
        $_POST['studio'] ?? '',
        $_POST['jam'] ?? '',
        $_POST['jumlah'] ?? 0
    );

    $error = $tiket->validasiInput();

    if (empty($error)) {
        $_SESSION['riwayat'][] = [
            'nama'   => $tiket->getNamaPembeli(),
            'film'   => $tiket->getJudulFilm(),
            'studio' => $tiket->getJenisStudio(),
            'jam'    => $tiket->getJamTayang(),
            'jumlah' => $tiket->getJumlahTiket(),
            'total'  => $tiket->hitungTotalBayar()
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

    <nav class="navbar navbar-dark bg-dark py-2 mb-3">
        <div class="container">
            <span class="navbar-brand mb-0 h6">Sistem Pemesanan Tiket Bioskop</span>
            <span class="text-secondary small">UAS Pemrograman Web 2</span>
        </div>
    </nav>

    <div class="container pb-4">
        <div class="row justify-content-center g-3">

            <!-- KOLOM KIRI: FORM INPUT -->
            <div class="col-md-5">
                <div class="card border-secondary shadow-sm">
                    <div class="card-header bg-dark text-white py-2">
                        <h6 class="mb-0">Form Pemesanan Tiket</h6>
                    </div>
                    <div class="card-body bg-white py-3">
                        <form method="POST" action="" novalidate>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Nama Pembeli</label>
                                <input type="text" name="nama" class="form-control form-control-sm" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Pilih Film</label>
                                <select name="film" class="form-select form-select-sm">
                                    <!-- Dropdown film diisi di Commit 4 -->
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Jenis Studio</label>
                                <select name="studio" class="form-select form-select-sm">
                                    <!-- Dropdown studio diisi di Commit 4 -->
                                </select>
                                <div class="form-text small">Reguler: Rp 35.000 | Premiere: Rp 65.000 | IMAX: Rp 85.000</div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Jam Tayang</label>
                                <select name="jam" class="form-select form-select-sm">
                                    <!-- Dropdown jam diisi di Commit 4 -->
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold mb-1">Jumlah Tiket (1 - 10)</label>
                                <input type="number" name="jumlah" class="form-control form-control-sm" value="1" min="1" max="10" required>
                                <div class="form-text small">Diskon 10% (3-4 tiket) | Diskon 15% (5+ tiket)</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark btn-sm fw-semibold py-2">Pesan Tiket</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- KOLOM KANAN: OUTPUT STRUK & RIWAYAT -->
            <div class="col-md-7">
                <!-- Output struk dan tabel session diisi di Commit 4 -->
            </div>

        </div>
    </div>

</body>
</html>