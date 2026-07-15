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

require 'vendor/autoload.php';
include 'koneksi.php'; 

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Set Header Titles
$sheet->setCellValue('A1', 'No');
$sheet->setCellValue('B1', 'Nama Barang');
$sheet->setCellValue('C1', 'Kategori');
$sheet->setCellValue('D1', 'Harga');
$sheet->setCellValue('E1', 'Stok');

// Style Header Row
$sheet->getRowDimension(1)->setRowHeight(28);
$sheet->getStyle('A1:E1')->getFill()->setFillType(Fill::FILL_SOLID);
$sheet->getStyle('A1:E1')->getFill()->getStartColor()->setARGB('FF1E104E'); // Primary App color (dark purple)
$sheet->getStyle('A1:E1')->getFont()->setBold(true)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FFFFFFFF'))->setName('Arial')->setSize(11);
$sheet->getStyle('A1:E1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id ASC");
$row_num = 2; 
$no = 1;

while($data = mysqli_fetch_assoc($query)) {
    $sheet->setCellValue('A' . $row_num, $no++); 
    $sheet->setCellValue('B' . $row_num, $data['nama_barang']);
    $sheet->setCellValue('C' . $row_num, $data['kategori']);
    $sheet->setCellValue('D' . $row_num, $data['harga']);
    $sheet->setCellValue('E' . $row_num, $data['stok']);
    
    // Style Data Row
    $sheet->getRowDimension($row_num)->setRowHeight(22);
    
    // Zebra striping
    if ($no % 2 === 1) { // since no was incremented, even index means we color odd steps
        $sheet->getStyle('A' . $row_num . ':E' . $row_num)->getFill()->setFillType(Fill::FILL_SOLID);
        $sheet->getStyle('A' . $row_num . ':E' . $row_num)->getFill()->getStartColor()->setARGB('FFF8FAFC'); // light background
    }
    
    $row_num++;
}

$last_row = $row_num - 1;

// General styling for data rows
$sheet->getStyle('A2:E' . $last_row)->getFont()->setName('Arial')->setSize(10);

// Alignments
$sheet->getStyle('A2:A' . $last_row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getStyle('B2:C' . $last_row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT)->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getStyle('D2:D' . $last_row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT)->setVertical(Alignment::VERTICAL_CENTER);
$sheet->getStyle('E2:E' . $last_row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);

// Price number format (Rp #,##0)
$sheet->getStyle('D2:D' . $last_row)->getNumberFormat()->setFormatCode('Rp #,##0');

// Column Borders
$borderStyle = array(
    'borders' => array(
        'allBorders' => array(
            'borderStyle' => Border::BORDER_THIN,
            'color' => array('argb' => 'FFE2E8F0'), // very clean light gray borders
        ),
    ),
);
$sheet->getStyle('A1:E' . $last_row)->applyFromArray($borderStyle);

// Set column widths
$sheet->getColumnDimension('A')->setWidth(8);
$sheet->getColumnDimension('B')->setWidth(35);
$sheet->getColumnDimension('C')->setWidth(20);
$sheet->getColumnDimension('D')->setWidth(18);
$sheet->getColumnDimension('E')->setWidth(12);

// Output the Excel file
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="Data_Produk_Minimarket.xlsx"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>