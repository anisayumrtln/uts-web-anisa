<?php
header("Content-Type: text/plain");
echo "=== CLEANUP PROCESS START ===\n";

$dir = '.';
$files = scandir($dir);
$deleted_count = 0;

if ($files !== false) {
    foreach ($files as $file) {
        // Cari file yang namanya diawali atau mengandung 'vendor\' atau backslash
        if (strpos($file, 'vendor\\') !== false || strpos($file, '\\') !== false) {
            if (is_file($file)) {
                if (unlink($file)) {
                    $deleted_count++;
                }
            }
        }
    }
    echo "Pembersihan selesai!\n";
    echo "Berhasil menghapus $deleted_count file sampah dengan format path Windows '\\'.\n";
} else {
    echo "Gagal memindai folder.\n";
}
?>
