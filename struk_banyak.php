<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['id_barang'])) {
    echo "<!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
                min-height: 100vh;
                margin: 0;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'warning',
                title: 'Peringatan!',
                text: 'Tidak ada data transaksi!',
                confirmButtonColor: '#1E104E'
            }).then(() => {
                window.location.href = 'dashboard.php';
            });
        </script>
    </body>
    </html>";
    exit;
}

$metode           = $_POST['metode_bayar'] ?? 'Tunai';
$id_barang_pilih  = $_POST['id_barang'];
$jumlah_pilih     = $_POST['jumlah'] ?? [];
$diskon_pilih     = $_POST['diskon'] ?? [];
$uang_bayar_raw   = $_POST['uang_dibayar'] ?? '0';
$uang_bayar_angka = (int) str_replace('.', '', $uang_bayar_raw);
$id_user          = (int) ($_SESSION['id_user'] ?? 0);

$items_valid = [];
$total_akhir = 0;

foreach ($id_barang_pilih as $id_raw) {
    $id     = (int) $id_raw;
    $qty    = (int) ($jumlah_pilih[$id_raw] ?? $jumlah_pilih[$id] ?? 0);
    $diskon = (int) ($diskon_pilih[$id_raw] ?? $diskon_pilih[$id] ?? 0);
    if ($diskon < 0) $diskon = 0;
    if ($diskon > 100) $diskon = 100;
    if ($qty < 1) continue;

    $stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $produk = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

    // Lewati item yang produknya tidak ada atau stoknya tidak cukup
    if ($produk && $produk['stok'] >= $qty) {
        $subtotal = round($produk['harga'] * $qty * (1 - $diskon / 100));
        $total_akhir += $subtotal;
        $items_valid[] = [
            'id_produk'    => $id,
            'nama_barang'  => $produk['nama_barang'],
            'harga_satuan' => $produk['harga'],
            'jumlah'       => $qty,
            'diskon'       => $diskon,
            'subtotal'     => $subtotal,
        ];
    }
}

if (empty($items_valid)) {
    echo "<!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
                min-height: 100vh;
                margin: 0;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Stok Tidak Cukup!',
                text: 'Semua barang tidak valid atau stok tidak mencukupi!',
                confirmButtonColor: '#1E104E'
            }).then(() => {
                window.location.href = 'dashboard.php';
            });
        </script>
    </body>
    </html>";
    exit;
}

if ($metode === 'Tunai' && $uang_bayar_angka < $total_akhir) {
    echo "<!DOCTYPE html>
    <html lang='id'>
    <head>
        <meta charset='UTF-8'>
        <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
        <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
        <style>
            body {
                font-family: 'Poppins', sans-serif;
                background: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
                min-height: 100vh;
                margin: 0;
            }
        </style>
    </head>
    <body>
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran Gagal!',
                text: 'Uang pembayaran kurang! Total belanja: Rp " . number_format($total_akhir, 0, ',', '.') . ", Uang dibayar: Rp " . number_format($uang_bayar_angka, 0, ',', '.') . "',
                confirmButtonColor: '#1E104E'
            }).then(() => {
                window.location.href = 'transaksi.php';
            });
        </script>
    </body>
    </html>";
    exit;
}

if ($metode === 'QRIS') {
    $uang_bayar_angka = $total_akhir;
}
$kembalian = $uang_bayar_angka - $total_akhir;
$kode = 'TRX-' . date('YmdHis') . '-' . rand(100, 999);

// Simpan tiap item sebagai 1 baris di tabel transaksi, dikelompokkan lewat kode_transaksi
foreach ($items_valid as $item) {
    $stmtTrx = mysqli_prepare($conn, "INSERT INTO transaksi
        (kode_transaksi, tgl_transaksi, id_user, id_produk, nama_barang, harga_satuan, jumlah, diskon_persen, total_harga, metode_bayar, uang_bayar, kembalian)
        VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param(
        $stmtTrx,
        "siisiiiisii",
        $kode,
        $id_user,
        $item['id_produk'],
        $item['nama_barang'],
        $item['harga_satuan'],
        $item['jumlah'],
        $item['diskon'],
        $item['subtotal'],
        $metode,
        $uang_bayar_angka,
        $kembalian
    );
    mysqli_stmt_execute($stmtTrx);

    $stmtStok = mysqli_prepare($conn, "UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?");
    mysqli_stmt_bind_param($stmtStok, "iii", $item['jumlah'], $item['id_produk'], $item['jumlah']);
    mysqli_stmt_execute($stmtStok);
}

header("Location: struk.php?kode=" . urlencode($kode));
exit;
