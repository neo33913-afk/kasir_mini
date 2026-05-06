<!DOCTYPE html>
<html>
<head>
    <title>Transaksi</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<a class="btn btn-primary ms-4 mt-4" href="admin.php">KEMBALI</a>
<body class="bg-light">

<div class="container py-5" style="margin-top: 150px;">

    <div class="card shadow-sm">
        <div class="card-body">

            <h3 class="text-center mb-4">💰 Form Transaksi</h3>

            <form method="POST" action="proses_transaksi.php">

                <div class="mb-3">
                    <label class="form-label">Harga</label>
                    <input type="number" name="harga" class="form-control" placeholder="Masukkan harga" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Diskon (%)</label>
                    <input type="number" name="diskon" class="form-control" placeholder="Contoh: 10">
                </div>

                <div class="mb-3">
                    <label class="form-label">Bayar</label>
                    <input type="number" name="bayar" class="form-control" placeholder="Masukkan uang bayar" required>
                </div>

                <button type="submit" class="btn btn-success w-100">
                    🧾 Proses Transaksi
                </button>

            </form>
              <?php
                session_start();

                if (isset($_SESSION['total'])) {
                    echo "<div class='alert alert-info mt-3'>";
                    echo "Total: Rp " . $_SESSION['total'] . "<br>";
                    echo "Kembalian: Rp " . $_SESSION['kembalian'];
                    echo "</div>";

                    // hapus setelah ditampilkan
                    unset($_SESSION['total']);
                    unset($_SESSION['kembalian']);
                }
            ?>
        </div>
    </div>

</div>

</body>
</html>