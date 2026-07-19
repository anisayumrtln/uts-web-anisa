<?php
header("Content-Type: text/plain");
$zipFile = 'uts-web-anisaayu-vendor.zip';

if (!file_exists($zipFile)) {
    die("Error: File $zipFile tidak ditemukan di server.\nPastikan Anda sudah mengunggah file tersebut ke folder htdocs menggunakan opsi 'Upload Files'.");
}

echo "Memulai ekstraksi file $zipFile...\n";
$zip = new ZipArchive;
if ($zip->open($zipFile) === TRUE) {
    // Ekstrak langsung ke folder saat ini (htdocs)
    $zip->extractTo('.');
    $zip->close();
    echo "Ekstraksi BERHASIL! Folder 'vendor' kini sudah terpasang dengan lengkap di server.\n";
    
    // Hapus file zip untuk menghemat kapasitas disk hosting
    if (unlink($zipFile)) {
        echo "File zip berhasil dihapus untuk menghemat ruang disk.\n";
    }
} else {
    echo "Gagal membuka file zip. File mungkin rusak atau tidak terunggah sempurna.\n";
}
?>
