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
                                    <?php foreach ($daftarFilm as $f) : ?>
                                        <option value="<?= $f ?>"><?= $f ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Jenis Studio</label>
                                <select name="studio" class="form-select form-select-sm">
                                    <?php foreach ($daftarStudio as $s) : ?>
                                        <option value="<?= $s ?>"><?= $s ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text small">Reguler: Rp 35.000 | Premiere: Rp 65.000 | IMAX: Rp 85.000</div>
                            </div>

                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Jam Tayang</label>
                                <select name="jam" class="form-select form-select-sm">
                                    <?php foreach ($daftarJam as $j) : ?>
                                        <option value="<?= $j ?>"><?= $j ?> WIB</option>
                                    <?php endforeach; ?>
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
                <?php if (!empty($error)) : ?>
                    <div class="alert alert-dark border-dark py-2 small"><?= $error ?></div>
                <?php endif; ?>

                <?php if ($tiket !== null && empty($error)) : ?>
                    <div class="card border-secondary shadow-sm mb-3">
                        <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Struk Pemesanan Terbaru</h6>
                            <span class="badge bg-light text-dark">Terkonfirmasi</span>
                        </div>
                        <div class="card-body bg-white py-2 small">
                            <p class="mb-1"><strong>Nama:</strong> <?= htmlspecialchars($tiket->getNamaPembeli()) ?></p>
                            <p class="mb-1"><strong>Film:</strong> <?= $tiket->getJudulFilm() ?> (<?= $tiket->getJenisStudio() ?> - <?= $tiket->getJamTayang() ?> WIB)</p>
                            <p class="mb-2"><strong>Nomor Kursi:</strong>
                                <?php for ($i = 1; $i <= $tiket->getJumlahTiket(); $i++) : ?>
                                    <span class="badge bg-secondary me-1">A<?= $i ?></span>
                                <?php endfor; ?>
                            </p>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between">
                                <span>Subtotal: Rp <?= number_format($tiket->hitungSubtotal(), 0, ',', '.') ?></span>
                                <span>Diskon: - Rp <?= number_format($tiket->hitungDiskon(), 0, ',', '.') ?></span>
                                <strong>Total: Rp <?= number_format($tiket->hitungTotalBayar(), 0, ',', '.') ?></strong>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="card border-secondary shadow-sm">
                    <div class="card-header bg-dark text-white py-2 d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">Riwayat Pemesanan (Session)</h6>
                        <?php if (!empty($_SESSION['riwayat'])) : ?>
                            <a href="?reset=1" class="btn btn-sm btn-outline-light py-0">Reset</a>
                        <?php endif; ?>
                    </div>
                    <div class="card-body bg-white p-0">
                        <table class="table table-sm table-striped mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama</th>
                                    <th>Film</th>
                                    <th>Studio</th>
                                    <th>Tiket</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($_SESSION['riwayat'])) : ?>
                                    <?php foreach ($_SESSION['riwayat'] as $index => $item) : ?>
                                        <tr>
                                            <td><?= $index + 1 ?></td>
                                            <td><?= htmlspecialchars($item['nama']) ?></td>
                                            <td><?= $item['film'] ?></td>
                                            <td><?= $item['studio'] ?></td>
                                            <td><?= $item['jumlah'] ?></td>
                                            <td>Rp <?= number_format($item['total'], 0, ',', '.') ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-secondary py-3">Belum ada transaksi di sesi ini.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>