<!DOCTYPE html>
<html>
<head>
    <title>Halaman Admin</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5" style="margin-top: 110px;">

    <!-- Header -->
    <div class="text-center mb-4">
        <h2 class="fw-bold">📠 Dashboard Admin</h2>
        <p class="text-muted">Sistem Kasir Mini</p>
    </div>

    <!-- Card Menu -->
    <div class="row justify-content-center">

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">📦 Barang</h5>
                    <p class="card-text">Kelola data barang</p>
                    <a href="barang.php" class="btn btn-primary w-100">Kelola</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">💰 Transaksi</h5>
                    <p class="card-text">Proses penjualan</p>
                    <a href="transaksi.php" class="btn btn-success w-100">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">📊 Laporan</h5>
                    <p class="card-text">Lihat laporan penjualan</p>
                    <a href="tampil_transaksi.php" class="btn btn-warning w-100">Lihat</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card shadow-sm text-center">
                <div class="card-body">
                    <h5 class="card-title">📦 Barang</h5>
                    <p class="card-text">Lihat data barang</p>
                    <a href="tampil_barang.php" class="btn btn-info w-100">Lihat</a>
                </div>
            </div>
        </div>

    </div>

    <!-- Logout -->
    <div class="text-center mt-4">
        <a href="logout.php" class="btn btn-danger px-4">🚪 Logout</a>
    </div>

</div>

</body>
</html>