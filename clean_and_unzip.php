<?php
header("Content-Type: text/plain");
echo "=== PROSES MANDIRI KASIR START ===\n";

// 1. Bersihkan file sampah backslash di root
echo "1. Membersihkan file sampah ber-backslash...\n";
$files = scandir('.');
$deleted_files = 0;
if ($files !== false) {
    foreach ($files as $file) {
        if (strpos($file, '\\') !== false || strpos($file, 'vendor\\') !== false) {
            if (is_file($file)) {
                if (unlink($file)) {
                    $deleted_files++;
                }
            }
        }
    }
    echo "   Berhasil menghapus $deleted_files file sampah ber-backslash.\n";
}

// 2. Hapus folder vendor lama (jika ada) untuk menghindari konflik
echo "2. Membersihkan sisa folder vendor lama...\n";
function hapusFolder($dir) {
    if (!is_dir($dir)) return;
    $items = scandir($dir);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = $dir . '/' . $item;
        if (is_dir($path)) {
            hapusFolder($path);
        } else {
            unlink($path);
        }
    }
    rmdir($dir);
}
if (is_dir('vendor')) {
    hapusFolder('vendor');
    echo "   Folder 'vendor' lama berhasil dibersihkan.\n";
} else {
    echo "   Tidak ada folder 'vendor' lama.\n";
}

// 3. Ekstrak ZIP yang baru
$zipFile = 'uts-web-anisaayu-vendor.zip';
echo "3. Mengekstrak file zip baru '$zipFile'...\n";
if (file_exists($zipFile)) {
    $zip = new ZipArchive;
    if ($zip->open($zipFile) === TRUE) {
        $zip->extractTo('.');
        $zip->close();
        echo "   Ekstraksi BERHASIL! Folder 'vendor' baru telah terpasang dengan benar.\n";
        unlink($zipFile); // Hapus zip untuk hemat space
        echo "   File zip berhasil dihapus dari server.\n";
    } else {
        echo "   Gagal membuka file zip.\n";
    }
} else {
    echo "   Error: File '$zipFile' tidak ditemukan di server!\n";
}
?>
