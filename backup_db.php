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

include 'koneksi.php';

// Atur header download file
$filename = "backup_db_minimarket_" . date('Ymd_His') . ".sql";
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Pragma: no-cache');
header('Expires: 0');

echo "-- ======================================================\n";
echo "-- Backup Database db_minimarket\n";
echo "-- Dibuat oleh Sistem Kasir Minimarket pada: " . date('d-m-Y H:i:s') . "\n";
echo "-- ======================================================\n\n";

echo "CREATE DATABASE IF NOT EXISTS `db_minimarket`;\n";
echo "USE `db_minimarket`;\n\n";

// List tabel yang ingin di-backup
$tables = ['users', 'produk', 'transaksi'];

foreach ($tables as $table) {
    // 1. Tulis DROP TABLE & Struktur Tabel (CREATE TABLE)
    $result_structure = mysqli_query($conn, "SHOW CREATE TABLE `$table`");
    if ($result_structure) {
        $row_structure = mysqli_fetch_row($result_structure);
        echo "DROP TABLE IF EXISTS `$table`;\n";
        echo $row_structure[1] . ";\n\n";
    }

    // 2. Tulis Data (INSERT INTO)
    $result_data = mysqli_query($conn, "SELECT * FROM `$table`");
    if ($result_data) {
        $num_fields = mysqli_num_fields($result_data);
        while ($row_data = mysqli_fetch_row($result_data)) {
            echo "INSERT INTO `$table` VALUES(";
            for ($i = 0; $i < $num_fields; $i++) {
                if (is_null($row_data[$i])) {
                    echo "NULL";
                } else {
                    // Escape data agar aman saat di-import kembali
                    $escaped = mysqli_real_escape_string($conn, $row_data[$i]);
                    echo "'" . $escaped . "'";
                }
                if ($i < ($num_fields - 1)) {
                    echo ", ";
                }
            }
            echo ");\n";
        }
        echo "\n";
    }
    echo "\n";
}
exit;
?>
