<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

$id_produk = (int)($_GET['id'] ?? 0);
$id_user   = (int)($_SESSION['id_user'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id_produk);
mysqli_stmt_execute($stmt);
$produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$produk) {
    die("Produk tidak ditemukan!");
}

$jumlah = 1;

if ($produk['stok'] < $jumlah) {
    echo "<script>alert('Stok tidak mencukupi!'); window.location='produk.php';</script>";
    exit;
}

$total_harga = $produk['harga'] * $jumlah;
$kode        = 'TRX-' . date('YmdHis') . '-' . rand(100, 999);

$stmtUpdate = mysqli_prepare($conn, "UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?");
mysqli_stmt_bind_param($stmtUpdate, "iii", $jumlah, $id_produk, $jumlah);
mysqli_stmt_execute($stmtUpdate);

if (mysqli_stmt_affected_rows($stmtUpdate) === 0) {
    echo "<script>alert('Stok tidak mencukupi!'); window.location='produk.php';</script>";
    exit;
}

$stmtTrx = mysqli_prepare($conn, "INSERT INTO transaksi 
    (kode_transaksi, tgl_transaksi, id_user, id_produk, nama_barang, harga_satuan, jumlah, total_harga, metode_bayar, uang_bayar, kembalian) 
    VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, 'Tunai', ?, 0)");
mysqli_stmt_bind_param(
    $stmtTrx,
    "siisiiii",
    $kode,
    $id_user,
    $id_produk,
    $produk['nama_barang'],
    $produk['harga'],
    $jumlah,
    $total_harga,
    $total_harga
);
mysqli_stmt_execute($stmtTrx);

header("Location: struk.php?kode=" . urlencode($kode));
exit;
