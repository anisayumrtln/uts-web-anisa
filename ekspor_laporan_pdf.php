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
require 'vendor/autoload.php';
include 'koneksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;

// ================= FILTER TANGGAL (sama seperti laporan.php) =================
$dari   = $_GET['dari'] ?? date('Y-m-d');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari))   { $dari = date('Y-m-d'); }
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) { $sampai = date('Y-m-d'); }

$dari_dt   = $dari . ' 00:00:00';
$sampai_dt = $sampai . ' 23:59:59';

// ================= AMBIL DATA =================

// Ringkasan
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(total_harga),0) AS omzet, COUNT(DISTINCT kode_transaksi) AS jumlah_transaksi
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status != 'DIBATALKAN'");
mysqli_stmt_bind_param($stmt, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmt);
$ringkasan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Jumlah Transaksi Dibatalkan
$stmtBatal = mysqli_prepare($conn, "SELECT COUNT(DISTINCT kode_transaksi) AS jumlah_batal
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status = 'DIBATALKAN'");
mysqli_stmt_bind_param($stmtBatal, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtBatal);
$ringkasanBatal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBatal));

// Produk terlaris
$stmtTop = mysqli_prepare($conn, "SELECT nama_barang, SUM(jumlah) AS total_terjual, SUM(total_harga) AS total_omzet
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status != 'DIBATALKAN'
    GROUP BY nama_barang ORDER BY total_terjual DESC");
mysqli_stmt_bind_param($stmtTop, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtTop);
$produkTerlaris = mysqli_stmt_get_result($stmtTop);

// Riwayat transaksi
$stmtList = mysqli_prepare($conn, "SELECT t.kode_transaksi, MIN(t.tgl_transaksi) AS tanggal, MAX(t.metode_bayar) AS metode_bayar,
        SUM(t.total_harga) AS total, GROUP_CONCAT(CONCAT(t.nama_barang, ' x', t.jumlah) SEPARATOR ', ') AS daftar_barang,
        MAX(t.id_user) AS id_user, MAX(t.status) AS status, MAX(u.username) AS kasir
    FROM transaksi t
    LEFT JOIN users u ON u.id = t.id_user
    WHERE t.tgl_transaksi BETWEEN ? AND ?
    GROUP BY t.kode_transaksi
    ORDER BY tanggal ASC");
mysqli_stmt_bind_param($stmtList, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtList);
$daftarTransaksi = mysqli_stmt_get_result($stmtList);

// ================= BANGUN TEMPLATE HTML =================
$html = '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body { font-family: "Helvetica Neue", Helvetica, Arial, sans-serif; font-size: 11px; color: #2d3748; line-height: 1.5; margin: 10px; }
        .header { text-align: center; border-bottom: 2px solid #1E104E; padding-bottom: 8px; margin-bottom: 15px; }
        .header h1 { color: #1E104E; margin: 0; font-size: 18px; font-weight: bold; text-transform: uppercase; }
        .header p { margin: 4px 0 0 0; font-size: 10px; color: #718096; }
        
        .period-box { font-size: 12px; font-weight: bold; margin-bottom: 15px; background: #edf2f7; padding: 8px 12px; border-radius: 4px; border-left: 4px solid #1E104E; }
        
        /* Statistik Cards */
        .stat-table { width: 100%; margin-bottom: 20px; border-spacing: 10px; border-collapse: separate; }
        .stat-td { width: 33.33%; }
        .stat-card { border: 1px solid #e2e8f0; border-radius: 6px; padding: 12px; text-align: center; }
        .stat-card.omzet { background: #f0fdf4; border-color: #bbf7d0; color: #166534; }
        .stat-card.sukses { background: #f5f3ff; border-color: #ddd6fe; color: #5b21b6; }
        .stat-card.batal { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .stat-title { font-size: 9px; text-transform: uppercase; font-weight: bold; margin-bottom: 4px; letter-spacing: 0.5px; }
        .stat-value { font-size: 16px; font-weight: 800; }
        
        /* Table data */
        .title-sec { font-size: 13px; font-weight: bold; color: #1E104E; margin-bottom: 8px; padding-bottom: 3px; border-bottom: 1px solid #cbd5e1; }
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data-table th { background: #1E104E; color: white; padding: 6px 8px; font-weight: bold; text-align: left; font-size: 10px; border: 1px solid #1E104E; }
        table.data-table td { padding: 6px 8px; border: 1px solid #e2e8f0; vertical-align: middle; }
        table.data-table tr:nth-child(even) td { background: #f7fafc; }
        
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .status-badge { font-weight: bold; padding: 2px 5px; border-radius: 3px; font-size: 9px; display: inline-block; }
        .status-badge.sukses { background: #dcfce7; color: #15803d; }
        .status-badge.batal { background: #fee2e2; color: #b91c1c; }
        
        .footer-info { font-size: 9px; font-style: italic; color: #a0aec0; text-align: right; margin-top: 25px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENJUALAN - MINIMARKET ANISA</h1>
        <p>Jl. Jambangan-Suroboyo &bull; Shift Kerja Kasir Digital &bull; Email: 1202407020@students.itspku.ac.id</p>
    </div>

    <div class="period-box">
        Periode Laporan: ' . date('d/m/Y', strtotime($dari)) . ' s/d ' . date('d/m/Y', strtotime($sampai)) . '
    </div>

    <table class="stat-table">
        <tr>
            <td class="stat-td">
                <div class="stat-card omzet">
                    <div class="stat-title">Total Pendapatan (Omzet)</div>
                    <div class="stat-value">Rp ' . number_format($ringkasan['omzet'], 0, ',', '.') . '</div>
                </div>
            </td>
            <td class="stat-td">
                <div class="stat-card sukses">
                    <div class="stat-title">Transaksi Sukses</div>
                    <div class="stat-value">' . (int)$ringkasan['jumlah_transaksi'] . ' Transaksi</div>
                </div>
            </td>
            <td class="stat-td">
                <div class="stat-card batal">
                    <div class="stat-title">Transaksi Dibatalkan</div>
                    <div class="stat-value">' . (int)$ringkasanBatal['jumlah_batal'] . ' Transaksi</div>
                </div>
            </td>
        </tr>
    </table>

    <div class="title-sec">🏆 Produk Terlaris</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 8%;" class="text-center">No</th>
                <th>Nama Produk</th>
                <th style="width: 25%;" class="text-center">Total Terjual</th>
                <th style="width: 25%;" class="text-right">Total Omzet</th>
            </tr>
        </thead>
        <tbody>';
        
        $no = 1;
        if (mysqli_num_rows($produkTerlaris) === 0) {
            $html .= '<tr><td colspan="4" class="text-center" style="color: #a0aec0;">Belum ada penjualan di periode ini</td></tr>';
        }
        while ($p = mysqli_fetch_assoc($produkTerlaris)) {
            $html .= '
            <tr>
                <td class="text-center">' . $no++ . '</td>
                <td style="font-weight: bold;">' . htmlspecialchars($p['nama_barang']) . '</td>
                <td class="text-center">' . (int)$p['total_terjual'] . ' unit</td>
                <td class="text-right">Rp ' . number_format($p['total_omzet'], 0, ',', '.') . '</td>
            </tr>';
        }

$html .= '
        </tbody>
    </table>

    <div class="title-sec" style="page-break-before: always;">🧾 Riwayat Transaksi</div>
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 14%;">Tanggal</th>
                <th style="width: 22%;">No. Struk</th>
                <th style="width: 12%;">Kasir</th>
                <th>Daftar Belanja</th>
                <th style="width: 16%;" class="text-right">Total</th>
                <th style="width: 12%;" class="text-center">Status</th>
            </tr>
        </thead>
        <tbody>';

        if (mysqli_num_rows($daftarTransaksi) === 0) {
            $html .= '<tr><td colspan="6" class="text-center" style="color: #a0aec0;">Belum ada transaksi di periode ini</td></tr>';
        }
        while ($t = mysqli_fetch_assoc($daftarTransaksi)) {
            $dibatalkan = ($t['status'] === 'DIBATALKAN');
            $html .= '
            <tr' . ($dibatalkan ? ' style="color: #a0aec0; text-decoration: line-through;"' : '') . '>
                <td>' . date('d/m/Y H:i', strtotime($t['tanggal'])) . '</td>
                <td style="font-family: monospace;">' . htmlspecialchars($t['kode_transaksi']) . '</td>
                <td>' . htmlspecialchars($t['kasir'] ?? '-') . '</td>
                <td style="font-size: 9.5px;">' . htmlspecialchars($t['daftar_barang']) . '</td>
                <td class="text-right" style="font-weight: bold;">Rp ' . number_format($t['total'], 0, ',', '.') . '</td>
                <td class="text-center">
                    <span class="status-badge ' . ($dibatalkan ? 'batal' : 'sukses') . '">' . ($dibatalkan ? 'BATAL' : 'SUKSES') . '</span>
                </td>
            </tr>';
        }

$html .= '
        </tbody>
    </table>

    <div class="footer-info">
        Laporan Penjualan digenerate otomatis oleh sistem pada ' . date('d-m-Y H:i:s') . ' WIB
    </div>
</body>
</html>';

// Inisialisasi Dompdf
$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', true);

$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$namaFile = 'Laporan_Penjualan_' . $dari . '_sd_' . $sampai . '.pdf';

// Tampilkan file PDF langsung di browser
$dompdf->stream($namaFile, array("Attachment" => false));
exit;
?>
