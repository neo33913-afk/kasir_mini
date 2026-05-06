<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<a class="btn btn-primary ms-4 mt-4" href="admin.php">KEMBALI</a>
<body class="bg-light">

<div class="container py-5">

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="text-center mb-4">📦 Data Barang</h3>

            <div class="text-end mb-3">
                <a href="barang.php" class="btn btn-primary">➕ Tambah Barang</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php
                    $no = 1;
                    $data = mysqli_query($conn, "SELECT * FROM barang");

                    while ($d = mysqli_fetch_array($data)) {
                    ?>

                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $d['nama_barang']; ?></td>
                            <td>Rp <?= number_format($d['harga']); ?></td>
                            <td><?= $d['stok']; ?></td>
                            <td>
                                <a href="hapus_barang.php?id=<?= $d['id_barang']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin mau hapus barang ini?')">
                                   Hapus
                                </a>
                            </td>
                        </tr>

                    <?php } ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

</body>
</html>