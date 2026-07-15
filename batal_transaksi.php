<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: transaksi.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

$kode    = $_GET['kode'] ?? '';
$id_user = (int)($_SESSION['id_user'] ?? 0);

if ($kode === '') {
    header("Location: laporan.php?status=batal_gagal_invalid");
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE kode_transaksi = ?");
mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);
$rows = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($rows) === 0) {
    header("Location: laporan.php?status=batal_gagal_notfound");
    exit;
}

$daftar = [];
while ($r = mysqli_fetch_assoc($rows)) {
    $daftar[] = $r;
}
$baris_pertama = $daftar[0];

// ATURAN KEAMANAN:
// 1. Hanya kasir yang membuat transaksi ini yang boleh membatalkan
// 2. Hanya transaksi di HARI YANG SAMA yang boleh dibatalkan
// 3. Tidak bisa membatalkan transaksi yang sudah dibatalkan sebelumnya
if ((int)$baris_pertama['id_user'] !== $id_user) {
    header("Location: laporan.php?status=batal_gagal_bukan_milik");
    exit;
}

$tanggal_transaksi = date('Y-m-d', strtotime($baris_pertama['tgl_transaksi']));
$tanggal_hari_ini   = date('Y-m-d');
if ($tanggal_transaksi !== $tanggal_hari_ini) {
    header("Location: laporan.php?status=batal_gagal_bukan_hari_ini");
    exit;
}

if ($baris_pertama['status'] === 'DIBATALKAN') {
    header("Location: laporan.php?status=batal_gagal_sudah_dibatalkan");
    exit;
}

// Kembalikan stok tiap produk, lalu tandai transaksi sebagai DIBATALKAN
foreach ($daftar as $item) {
    $stmtStok = mysqli_prepare($conn, "UPDATE produk SET stok = stok + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmtStok, "ii", $item['jumlah'], $item['id_produk']);
    mysqli_stmt_execute($stmtStok);
}

$stmtBatal = mysqli_prepare($conn, "UPDATE transaksi SET status = 'DIBATALKAN' WHERE kode_transaksi = ?");
mysqli_stmt_bind_param($stmtBatal, "s", $kode);
mysqli_stmt_execute($stmtBatal);

header("Location: laporan.php?status=batal_sukses");
exit;
