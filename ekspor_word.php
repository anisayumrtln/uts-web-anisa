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

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\Settings;

$tempDir = __DIR__ . '/tmp_export';
if (!is_dir($tempDir)) {
    @mkdir($tempDir, 0755, true);
}
Settings::setTempDir($tempDir);

$phpWord = new PhpWord();

// Set default font to Arial
$phpWord->setDefaultFontName('Arial');
$phpWord->setDefaultFontSize(10);

$section = $phpWord->addSection(array(
    'marginTop' => 1440,   // 1 inch
    'marginBottom' => 1440,
    'marginLeft' => 1440,
    'marginRight' => 1440,
));

// Title Section
$section->addText("DATA PRODUK MINIMARKET", 
    array('name' => 'Arial', 'size' => 18, 'bold' => true, 'color' => '1E104E'), 
    array('alignment' => 'center', 'spaceAfter' => 60)
);

$section->addText("Laporan Stok & Harga Produk Terkini", 
    array('name' => 'Arial', 'size' => 11, 'color' => '64748B', 'italic' => true), 
    array('alignment' => 'center', 'spaceAfter' => 300)
);

// Define styles
$styleTable = array(
    'borderSize' => 6,
    'borderColor' => 'D1D5DB',
    'cellMargin' => 120, // generous cell margin/padding for premium look
    'align' => 'center',
);
$phpWord->addTableStyle('ProdukTable', $styleTable);

$styleHeaderCell = array('bgColor' => '1E104E', 'valign' => 'center');
$fontHeader = array('name' => 'Arial', 'size' => 10, 'bold' => true, 'color' => 'FFFFFF');

$fontData = array('name' => 'Arial', 'size' => 10, 'color' => '0F172A');

$alignCenter = array('alignment' => 'center', 'spaceBefore' => 60, 'spaceAfter' => 60);
$alignLeft = array('alignment' => 'left', 'spaceBefore' => 60, 'spaceAfter' => 60);
$alignRight = array('alignment' => 'right', 'spaceBefore' => 60, 'spaceAfter' => 60);

$table = $section->addTable('ProdukTable');

// Add Header Row
$table->addRow();
$table->addCell(800, $styleHeaderCell)->addText('No', $fontHeader, $alignCenter);
$table->addCell(4200, $styleHeaderCell)->addText('Nama Barang', $fontHeader, $alignLeft);
$table->addCell(2500, $styleHeaderCell)->addText('Kategori', $fontHeader, $alignLeft);
$table->addCell(2000, $styleHeaderCell)->addText('Harga', $fontHeader, $alignRight);
$table->addCell(1500, $styleHeaderCell)->addText('Stok', $fontHeader, $alignCenter);

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id ASC");
$no = 1;

while ($data = mysqli_fetch_assoc($query)) {
    $table->addRow();
    
    // Zebra striping style
    $rowBgColor = ($no % 2 === 0) ? 'F8FAFC' : 'FFFFFF';
    $styleCell = array('bgColor' => $rowBgColor, 'valign' => 'center');
    
    $table->addCell(800, $styleCell)->addText($no++, $fontData, $alignCenter);
    $table->addCell(4200, $styleCell)->addText($data['nama_barang'], $fontData, $alignLeft);
    $table->addCell(2500, $styleCell)->addText($data['kategori'], $fontData, $alignLeft);
    
    $formattedHarga = "Rp " . number_format($data['harga'], 0, ',', '.');
    $table->addCell(2000, $styleCell)->addText($formattedHarga, $fontData, $alignRight);
    
    $table->addCell(1500, $styleCell)->addText($data['stok'], $fontData, $alignCenter);
}

$filename = "Data_Produk_Minimarket.docx";

// Simpan ke file sementara dulu (ZipArchive tidak bisa menulis langsung ke php://output),
// baru kirim isinya ke browser, lalu hapus file sementaranya.
$tempFile = $tempDir . '/' . uniqid('produk_', true) . '.docx';

$xmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
$xmlWriter->save($tempFile);

if (!file_exists($tempFile)) {
    die('Gagal membuat berkas Word sementara. Periksa hak akses folder tmp_export/ di server.');
}

header("Content-Description: File Transfer");
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Length: ' . filesize($tempFile));
header('Cache-Control: max-age=0');

readfile($tempFile);
unlink($tempFile);
exit;
?>