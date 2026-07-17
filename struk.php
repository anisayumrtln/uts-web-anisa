<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

$kode = $_GET['kode'] ?? '';

$stmt = mysqli_prepare($conn, "SELECT * FROM transaksi WHERE kode_transaksi = ? ORDER BY id_transaksi ASC");
mysqli_stmt_bind_param($stmt, "s", $kode);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($items) === 0) {
    echo "Transaksi tidak ditemukan!";
    exit;
}

// Kumpulkan baris jadi array supaya bisa dipakai 2 kali (hitung total & tampilkan)
$daftar_item = [];
$total = 0;
$baris_pertama = null;

while ($row = mysqli_fetch_assoc($items)) {
    if ($baris_pertama === null) $baris_pertama = $row;
    $total += (int)$row['total_harga'];
    $daftar_item[] = $row;
}

$metode     = $baris_pertama['metode_bayar'] ?? 'Tunai';
$uang_bayar = (int)($baris_pertama['uang_bayar'] ?? 0);
$kembalian  = $uang_bayar - $total;
$tanggal    = $baris_pertama['tgl_transaksi'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pembayaran</title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 300px; margin: 20px auto; font-size: 14px; }
        .header { text-align: center; margin-bottom: 10px; }
        .line { border-top: 1px dashed #000; margin: 10px 0; }
        .item-row { display: flex; justify-content: space-between; margin: 5px 0; }
        .total { font-weight: bold; margin-top: 10px; border-top: 1px solid #000; padding-top: 5px; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
        @media print { .no-print { display: none; } }
        .btn { display: block; width: 100%; padding: 10px; background: #6c757d; color: white; text-align: center; text-decoration: none; border-radius: 5px; margin-top: 20px; }
    </style>
</head>
<body>

    <div class="header">
        <?php if (file_exists('img/logo_toko.png')) : ?>
            <img src="img/logo_toko.png" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 10px; border-radius: 8px;">
        <?php else : ?>
            <img src="img/logo_toko.jpeg" style="width: 80px; height: 80px; object-fit: contain; margin-bottom: 10px;">
        <?php endif; ?>
        <h3 style="margin: 5px 0; font-weight: bold;">MINIMARKET ANISA</h3>
        <p style="margin: 0;">Jl. Jambangan-Suroboyo</p>
        <p style="margin: 0;"><?= date('d/m/Y H:i:s', strtotime($tanggal)); ?></p>
        <p style="margin: 0;">Kasir: <?= htmlspecialchars($_SESSION['username'] ?? 'Anisa'); ?></p>
        <p style="margin: 0; font-size: 11px; color: #555;">No. Struk: <?= htmlspecialchars($kode); ?></p>
    </div>

    <div class="line"></div>

    <?php foreach ($daftar_item as $item): ?>
        <div style="display: flex; justify-content: space-between; font-size: 13px; margin-top: 5px;">
            <span style="font-weight: bold;"><?= htmlspecialchars($item['nama_barang']); ?></span>
            <span>Rp <?= number_format($item['total_harga'], 0, ',', '.'); ?></span>
        </div>
        <?php if ($item['jumlah'] > 1): ?>
            <div style="font-size: 12px; color: #555; padding-left: 5px; margin-bottom: 5px; text-align: left;">
                x<?= $item['jumlah']; ?> @ Rp <?= number_format($item['harga_satuan'], 0, ',', '.'); ?>
            </div>
        <?php endif; ?>
        <?php if (!empty($item['diskon_persen']) && $item['diskon_persen'] > 0): ?>
            <div style="font-size: 12px; color: #dc3545; padding-left: 5px; margin-bottom: 5px; text-align: left;">
                Diskon <?= (int)$item['diskon_persen']; ?>%
            </div>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="line"></div>

    <div class="item-row" style="font-weight: bold;">
        <span>TOTAL</span>
        <span>Rp <?= number_format($total, 0, ',', '.'); ?></span>
    </div>

    <div class="item-row">
        <span>METODE BAYAR</span>
        <span style="font-weight: bold; text-transform: uppercase;"><?= htmlspecialchars($metode); ?></span>
    </div>

    <?php if ($metode === 'Tunai') : ?>
        <div class="item-row">
            <span>TUNAI (CASH)</span>
            <span>Rp <?= number_format($uang_bayar, 0, ',', '.'); ?></span>
        </div>
        <div class="line" style="border-top: 1px dotted #000; margin: 5px 0;"></div>
        <div class="item-row" style="font-weight: bold; font-size: 15px;">
            <span>KEMBALIAN</span>
            <span>Rp <?= number_format($kembalian >= 0 ? $kembalian : 0, 0, ',', '.'); ?></span>
        </div>
    <?php else : ?>
        <div class="item-row" style="font-style: italic; color: #555;">
            <span>STATUS</span>
            <span>LUNAS (NON-TUNAI)</span>
        </div>
    <?php endif; ?>

    <div class="line"></div>

    <div class="footer">
        <p>Terima Kasih Telah Belanja!</p>
        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
    </div>

    <div style="text-align: center; margin: 15px 0;">
        <p style="margin: 0 0 5px 0; font-size: 11px; color: #555; font-family: sans-serif;">Pindai QR Code untuk Struk Digital:</p>
        <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=<?= urlencode((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443 ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']); ?>" alt="QR Struk" style="border: 1px solid #ddd; padding: 4px; background: white; border-radius: 4px; width: 100px; height: 100px; display: inline-block;">
    </div>

    <div class="no-print">
        <a href="#" onclick="window.print()" class="btn" style="background: #28a745; margin-bottom: 10px;">Cetak Struk Sekarang</a>
        <a href="dashboard.php" class="btn">Kembali ke Dashboard</a>
    </div>

    <script>window.print();</script>
</body>
</html>
