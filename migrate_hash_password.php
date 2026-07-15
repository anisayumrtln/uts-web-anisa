<?php
// SKRIP SEKALI JALAN - hapus file ini setelah dijalankan sekali!
// Fungsinya: mengubah password lama yang masih tersimpan plain text
// (Admin123, Anisa123, Ayu12345) menjadi hash yang aman.

require 'koneksi.php';

$result = mysqli_query($conn, "SELECT id, password FROM users");

$count = 0;
while ($row = mysqli_fetch_assoc($result)) {
    $plain = $row['password'];

    // Lewati kalau password sepertinya sudah di-hash sebelumnya
    if (password_get_info($plain)['algo'] !== null) {
        continue;
    }

    $hashed = password_hash($plain, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "si", $hashed, $row['id']);
    mysqli_stmt_execute($stmt);
    $count++;
}

echo "Selesai. $count password berhasil di-hash. Sekarang HAPUS file ini dari server.";
