<?php
session_start();
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'];
    $password = $_POST['password'];
    $konfirmasi = $_POST['konfirmasi'];

    if ($password !== $konfirmasi) {
        $_SESSION['pesan_reset'] = "Konfirmasi password tidak cocok.";
        header("Location: reset_password.php?token=" . urlencode($token));
        exit;
    }

    // Validasi ulang token (jangan percaya token dari form begitu saja)
    $stmt = mysqli_prepare($conn, "SELECT id, reset_token_expiry FROM users WHERE reset_token = ?");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user || strtotime($user['reset_token_expiry']) < time()) {
        $_SESSION['pesan_reset'] = "Link reset password tidak valid atau sudah kedaluwarsa.";
        header("Location: lupa_password.php");
        exit;
    }

    // Hash password baru dan hapus token (sekali pakai)
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt2 = mysqli_prepare($conn, "UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
    mysqli_stmt_bind_param($stmt2, "si", $hashedPassword, $user['id']);
    mysqli_stmt_execute($stmt2);

    $_SESSION['pesan_lupa'] = "Password berhasil diubah. Silakan login dengan password baru.";
    header("Location: login.php");
    exit;
}
