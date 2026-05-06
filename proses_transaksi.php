<?php
session_start();
include "koneksi.php";

function hitungDiskon($harga, $diskon) {
    return $harga - ($harga * $diskon / 100);
}

function hitungKembalian($bayar, $total) {
    return $bayar - $total;
}

$harga = $_POST['harga'];
$diskon = $_POST['diskon'];
$bayar  = $_POST['bayar'];

$total = hitungDiskon($harga, $diskon);
$kembalian = hitungKembalian($bayar, $total);

// simpan ke session
$_SESSION['total'] = $total;
$_SESSION['kembalian'] = $kembalian;

// simpan ke database
mysqli_query($conn, "INSERT INTO transaksi VALUES ('', NOW(), '$total', '$bayar', '$kembalian', '1')");

// kembali ke halaman transaksi
header("Location: transaksi.php");
exit;
?>