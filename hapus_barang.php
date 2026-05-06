<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    mysqli_query($conn, "DELETE FROM barang WHERE id_barang='$id'");

    echo "<script>
        alert('Barang berhasil dihapus');
        window.location='tampil_barang.php';
    </script>";
} else {
    echo "ID tidak ditemukan!";
}
?>