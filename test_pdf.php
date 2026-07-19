<?php
// Script tes ekspor PDF tanpa login
date_default_timezone_set('Asia/Jakarta');
require 'vendor/autoload.php';
include 'koneksi.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$dari = date('Y-m-d');
$sampai = date('Y-m-d');
$dari_dt = $dari . ' 00:00:00';
$sampai_dt = $sampai . ' 23:59:59';

// Ringkasan
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(total_harga),0) AS omzet, COUNT(DISTINCT kode_transaksi) AS jumlah_transaksi
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status != 'DIBATALKAN'");
mysqli_stmt_bind_param($stmt, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmt);
$ringkasan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$html = '
<!DOCTYPE html>
<html>
<body>
    <h1>TEST PDF LAPORAN</h1>
    <p>Omzet: Rp ' . number_format($ringkasan['omzet'], 0, ',', '.') . '</p>
    <p>Transaksi: ' . (int)$ringkasan['jumlah_transaksi'] . '</p>
</body>
</html>';

$options = new Options();
$options->set('isHtml5ParserEnabled', true);
$dompdf = new Dompdf($options);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream("test.pdf", array("Attachment" => false));
exit;
?>
