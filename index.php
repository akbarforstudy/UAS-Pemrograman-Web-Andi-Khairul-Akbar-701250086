<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Tiket Bioskop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light text-dark">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">Sistem Pemesanan Tiket Bioskop</span>
            <span class="text-secondary small">UAS Pemrograman Web 2</span>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="row justify-content-center g-4">

            <!-- KOLOM KIRI: FORM INPUT -->
            <div class="col-md-5">
                <div class="card border-secondary shadow-sm">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Form Pemesanan Tiket</h5>
                    </div>
                    <div class="card-body bg-white">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Nama Pembeli</label>
                                <input type="text" name="nama" class="form-control" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Pilih Film</label>
                                <select name="film" class="form-select">
                                    <!-- Dropdown film diisi di Commit 4 -->
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jenis Studio</label>
                                <select name="studio" class="form-select">
                                    <!-- Dropdown studio diisi di Commit 4 -->
                                </select>
                                <div class="form-text">Reguler: Rp 35.000 | Premiere: Rp 65.000 | IMAX: Rp 85.000</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jam Tayang</label>
                                <select name="jam" class="form-select">
                                    <!-- Dropdown jam diisi di Commit 4 -->
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">Jumlah Tiket (1 - 10)</label>
                                <input type="number" name="jumlah" class="form-control" value="1" min="1" max="10" required>
                                <div class="form-text">Diskon 10% (3-4 tiket) | Diskon 15% (5+ tiket)</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-dark fw-semibold">Pesan Tiket</button>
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