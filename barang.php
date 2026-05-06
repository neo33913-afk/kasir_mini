<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Barang</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<a class="btn btn-primary ms-4 mt-4" href="admin.php">KEMBALI</a>
<body class="bg-light">

<div class="container py-5" style="margin-top: 150px;">

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="text-center mb-4">📦 Tambah Barang</h3>

            <div class="text-center mb-3">
                <a href="tampil_barang.php" class="btn btn-secondary">
                    📋 Lihat Data Barang
                </a>
            </div>

            <form method="POST">

                <div class="mb-3">
                    <label class="form-label">Nama Barang</label>
                    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama barang" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" placeholder="Masukkan harga" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number" name="stok" class="form-control" placeholder="Masukkan stok" required>
                </div>

                <button type="submit" class="btn btn-primary w-100">
                    💾 Simpan Barang
                </button>

            </form>

        </div>
    </div>

</div>

</body>
</html>

<?php
if (isset($_POST['nama'])) {
    mysqli_query($conn, "INSERT INTO barang VALUES ('', '$_POST[nama]', '$_POST[harga]', '$_POST[stok]')");
    echo "<script>alert('Barang berhasil ditambahkan'); window.location='tampil_barang.php';</script>";
}
?>