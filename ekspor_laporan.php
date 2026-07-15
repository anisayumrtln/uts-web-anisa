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

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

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

// Semua transaksi yang DIBATALKAN dalam rentang (buat statistik tambahan)
$stmtBatal = mysqli_prepare($conn, "SELECT COUNT(DISTINCT kode_transaksi) AS jumlah_batal
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status = 'DIBATALKAN'");
mysqli_stmt_bind_param($stmtBatal, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtBatal);
$ringkasanBatal = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtBatal));

// Produk terlaris (tanpa limit, untuk laporan lengkap)
$stmtTop = mysqli_prepare($conn, "SELECT nama_barang, SUM(jumlah) AS total_terjual, SUM(total_harga) AS total_omzet
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status != 'DIBATALKAN'
    GROUP BY nama_barang ORDER BY total_terjual DESC");
mysqli_stmt_bind_param($stmtTop, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtTop);
$produkTerlaris = mysqli_stmt_get_result($stmtTop);

// Riwayat transaksi (dikelompokkan per kode_transaksi), termasuk kasir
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

// ================= BANGUN SPREADSHEET =================
$spreadsheet = new Spreadsheet();

$warnaHeader = 'FF1E104E';
$borderStyle = [
    'borders' => [
        'allBorders' => [
            'borderStyle' => Border::BORDER_THIN,
            'color' => ['argb' => 'FFE2E8F0'],
        ],
    ],
];

// ---------- SHEET 1: RINGKASAN ----------
$sheetRingkasan = $spreadsheet->getActiveSheet();
$sheetRingkasan->setTitle('Ringkasan');
$sheetRingkasan->setShowGridlines(false);

// Judul besar dengan background warna
$sheetRingkasan->mergeCells('A1:E1');
$sheetRingkasan->setCellValue('A1', 'LAPORAN PENJUALAN - MINIMARKET ANISA');
$sheetRingkasan->getRowDimension(1)->setRowHeight(36);
$sheetRingkasan->getStyle('A1:E1')->getFill()->setFillType(Fill::FILL_SOLID);
$sheetRingkasan->getStyle('A1:E1')->getFill()->getStartColor()->setARGB($warnaHeader);
$sheetRingkasan->getStyle('A1:E1')->getFont()->setBold(true)->setSize(15)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
$sheetRingkasan->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// Subjudul
$sheetRingkasan->mergeCells('A2:E2');
$sheetRingkasan->setCellValue('A2', 'Ringkasan Penjualan & Statistik Transaksi');
$sheetRingkasan->getRowDimension(2)->setRowHeight(22);
$sheetRingkasan->getStyle('A2:E2')->getFont()->setItalic(true)->setSize(10);
$sheetRingkasan->getStyle('A2:E2')->getFont()->getColor()->setARGB('FF64748B');
$sheetRingkasan->getStyle('A2:E2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

// Baris Periode
$sheetRingkasan->mergeCells('A4:B4');
$sheetRingkasan->setCellValue('A4', 'Periode Laporan');
$sheetRingkasan->mergeCells('C4:E4');
$sheetRingkasan->setCellValue('C4', date('d/m/Y', strtotime($dari)) . '   s/d   ' . date('d/m/Y', strtotime($sampai)));

$sheetRingkasan->getRowDimension(4)->setRowHeight(26);
$sheetRingkasan->getStyle('A4:E4')->getFill()->setFillType(Fill::FILL_SOLID);
$sheetRingkasan->getStyle('A4:E4')->getFill()->getStartColor()->setARGB('FFF1F5F9');
$sheetRingkasan->getStyle('A4:B4')->getFont()->setBold(true)->getColor()->setARGB($warnaHeader);
$sheetRingkasan->getStyle('C4:E4')->getFont()->setBold(true);
$sheetRingkasan->getStyle('A4:E4')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
$sheetRingkasan->getStyle('A4:E4')->applyFromArray($borderStyle);

// Fungsi bantu: bikin 1 baris "kartu statistik" berwarna
$tulisKartuStat = function($sheet, $baris, $label, $nilai, $warnaARGB, $formatRp = false) {
    $sheet->mergeCells("A{$baris}:C{$baris}");
    $sheet->setCellValue("A{$baris}", $label);
    $sheet->mergeCells("D{$baris}:E{$baris}");
    $sheet->setCellValue("D{$baris}", $nilai);

    $sheet->getRowDimension($baris)->setRowHeight(32);
    $sheet->getStyle("A{$baris}:E{$baris}")->getFill()->setFillType(Fill::FILL_SOLID);
    $sheet->getStyle("A{$baris}:E{$baris}")->getFill()->getStartColor()->setARGB($warnaARGB);
    $sheet->getStyle("A{$baris}:E{$baris}")->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
    $sheet->getStyle("A{$baris}:E{$baris}")->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);
    $sheet->getStyle("A{$baris}:C{$baris}")->getFont()->setSize(11);
    $sheet->getStyle("D{$baris}:E{$baris}")->getFont()->setSize(14);
    $sheet->getStyle("D{$baris}:E{$baris}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

    if ($formatRp) {
        $sheet->getStyle("D{$baris}:E{$baris}")->getNumberFormat()->setFormatCode('"Rp" #,##0');
    }
};

$tulisKartuStat($sheetRingkasan, 6, 'Total Omzet', (float)$ringkasan['omzet'], 'FF10B981', true);
$tulisKartuStat($sheetRingkasan, 7, 'Jumlah Transaksi Sukses', (int)$ringkasan['jumlah_transaksi'], 'FF1E104E');

$jumlahBatal  = (int)$ringkasanBatal['jumlah_batal'];
$warnaBatal   = ($jumlahBatal > 0) ? 'FFEF4444' : 'FF64748B';
$tulisKartuStat($sheetRingkasan, 8, 'Jumlah Transaksi Dibatalkan', $jumlahBatal, $warnaBatal);

// Footer info cetak
$sheetRingkasan->mergeCells('A10:E10');
$sheetRingkasan->setCellValue('A10', 'Dicetak otomatis oleh Sistem Kasir pada ' . date('d/m/Y H:i') . ' WIB');
$sheetRingkasan->getStyle('A10:E10')->getFont()->setItalic(true)->setSize(9);
$sheetRingkasan->getStyle('A10:E10')->getFont()->getColor()->setARGB('FF94A3B8');

$sheetRingkasan->getColumnDimension('A')->setWidth(16);
$sheetRingkasan->getColumnDimension('B')->setWidth(16);
$sheetRingkasan->getColumnDimension('C')->setWidth(16);
$sheetRingkasan->getColumnDimension('D')->setWidth(16);
$sheetRingkasan->getColumnDimension('E')->setWidth(16);

// ---------- SHEET 2: PRODUK TERLARIS ----------
$sheetTop = $spreadsheet->createSheet();
$sheetTop->setTitle('Produk Terlaris');

$sheetTop->setCellValue('A1', 'No');
$sheetTop->setCellValue('B1', 'Nama Barang');
$sheetTop->setCellValue('C1', 'Total Terjual');
$sheetTop->setCellValue('D1', 'Total Omzet');

$sheetTop->getStyle('A1:D1')->getFill()->setFillType(Fill::FILL_SOLID);
$sheetTop->getStyle('A1:D1')->getFill()->getStartColor()->setARGB($warnaHeader);
$sheetTop->getStyle('A1:D1')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
$sheetTop->getStyle('A1:D1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheetTop->getRowDimension(1)->setRowHeight(24);
$sheetTop->freezePane('A2');
$sheetTop->setShowGridlines(false);

$row = 2;
$no = 1;
while ($p = mysqli_fetch_assoc($produkTerlaris)) {
    $sheetTop->setCellValue('A' . $row, $no);
    $sheetTop->setCellValue('B' . $row, $p['nama_barang']);
    $sheetTop->setCellValue('C' . $row, (int)$p['total_terjual']);
    $sheetTop->setCellValue('D' . $row, (float)$p['total_omzet']);
    $sheetTop->getStyle('D' . $row)->getNumberFormat()->setFormatCode('"Rp" #,##0');
    $sheetTop->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheetTop->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

    // Sorotan emas untuk juara 1 produk terlaris
    if ($no === 1) {
        $sheetTop->getStyle('A' . $row . ':D' . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheetTop->getStyle('A' . $row . ':D' . $row)->getFill()->getStartColor()->setARGB('FFFEF3C7');
        $sheetTop->getStyle('A' . $row . ':D' . $row)->getFont()->setBold(true);
    } elseif ($no % 2 === 0) {
        $sheetTop->getStyle('A' . $row . ':D' . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheetTop->getStyle('A' . $row . ':D' . $row)->getFill()->getStartColor()->setARGB('FFF8FAFC');
    }
    $no++;
    $row++;
}
$lastRowTop = max($row - 1, 1);
$sheetTop->getStyle('A1:D' . $lastRowTop)->applyFromArray($borderStyle);
$sheetTop->getColumnDimension('A')->setWidth(6);
$sheetTop->getColumnDimension('B')->setWidth(35);
$sheetTop->getColumnDimension('C')->setWidth(16);
$sheetTop->getColumnDimension('D')->setWidth(18);

// ---------- SHEET 3: RIWAYAT TRANSAKSI ----------
$sheetTrx = $spreadsheet->createSheet();
$sheetTrx->setTitle('Riwayat Transaksi');

$sheetTrx->setCellValue('A1', 'Tanggal');
$sheetTrx->setCellValue('B1', 'No. Struk');
$sheetTrx->setCellValue('C1', 'Kasir');
$sheetTrx->setCellValue('D1', 'Barang');
$sheetTrx->setCellValue('E1', 'Metode Bayar');
$sheetTrx->setCellValue('F1', 'Total');
$sheetTrx->setCellValue('G1', 'Status');

$sheetTrx->getStyle('A1:G1')->getFill()->setFillType(Fill::FILL_SOLID);
$sheetTrx->getStyle('A1:G1')->getFill()->getStartColor()->setARGB($warnaHeader);
$sheetTrx->getStyle('A1:G1')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'));
$sheetTrx->getStyle('A1:G1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
$sheetTrx->getRowDimension(1)->setRowHeight(24);
$sheetTrx->freezePane('A2');
$sheetTrx->setShowGridlines(false);

$row = 2;
$nomorBaris = 1;
while ($t = mysqli_fetch_assoc($daftarTransaksi)) {
    $dibatalkan = ($t['status'] === 'DIBATALKAN');

    $sheetTrx->setCellValue('A' . $row, date('d/m/Y H:i', strtotime($t['tanggal'])));
    $sheetTrx->setCellValue('B' . $row, $t['kode_transaksi']);
    $sheetTrx->setCellValue('C' . $row, $t['kasir'] ?? '-');
    $sheetTrx->setCellValue('D' . $row, $t['daftar_barang']);
    $sheetTrx->setCellValue('E' . $row, $t['metode_bayar']);
    $sheetTrx->setCellValue('F' . $row, (float)$t['total']);
    $sheetTrx->getStyle('F' . $row)->getNumberFormat()->setFormatCode('"Rp" #,##0');
    $sheetTrx->setCellValue('G' . $row, $dibatalkan ? 'DIBATALKAN' : 'SUKSES');
    $sheetTrx->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
    $sheetTrx->getStyle('G' . $row)->getFont()->setBold(true);

    if ($dibatalkan) {
        $sheetTrx->getStyle('A' . $row . ':G' . $row)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheetTrx->getStyle('A' . $row . ':G' . $row)->getFill()->getStartColor()->setARGB('FFFEE2E2');
        $sheetTrx->getStyle('A' . $row . ':G' . $row)->getFont()->getColor()->setARGB('FFB91C1C');
    } else {
        $sheetTrx->getStyle('G' . $row)->getFont()->getColor()->setARGB('FF10B981');
        if ($nomorBaris % 2 === 0) {
            $sheetTrx->getStyle('A' . $row . ':G' . $row)->getFill()->setFillType(Fill::FILL_SOLID);
            $sheetTrx->getStyle('A' . $row . ':G' . $row)->getFill()->getStartColor()->setARGB('FFF8FAFC');
        }
    }
    $nomorBaris++;
    $row++;
}
$lastRowTrx = max($row - 1, 1);
$sheetTrx->getStyle('A1:G' . $lastRowTrx)->applyFromArray($borderStyle);

$sheetTrx->getColumnDimension('A')->setWidth(18);
$sheetTrx->getColumnDimension('B')->setWidth(24);
$sheetTrx->getColumnDimension('C')->setWidth(14);
$sheetTrx->getColumnDimension('D')->setWidth(45);
$sheetTrx->getColumnDimension('E')->setWidth(14);
$sheetTrx->getColumnDimension('F')->setWidth(16);
$sheetTrx->getColumnDimension('G')->setWidth(14);

// Kembali ke sheet pertama saat file dibuka
$spreadsheet->setActiveSheetIndex(0);

// ================= OUTPUT =================
$namaFile = 'Laporan_Penjualan_' . $dari . '_sd_' . $sampai . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $namaFile . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
