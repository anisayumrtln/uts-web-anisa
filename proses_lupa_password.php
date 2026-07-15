<?php
session_start();
require 'koneksi.php';
require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    // Cek apakah email terdaftar
    $stmt = mysqli_prepare($conn, "SELECT id, username FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if (!$user) {
        $_SESSION['pesan_lupa'] = "Email tidak ditemukan.";
        header("Location: lupa_password.php");
        exit;
    }

    // Generate token unik dan waktu kedaluwarsa (1 jam)
    $token = bin2hex(random_bytes(32));
    $expiry = date("Y-m-d H:i:s", strtotime("+1 hour"));

    $stmt2 = mysqli_prepare($conn, "UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt2, "ssi", $token, $expiry, $user['id']);
    mysqli_stmt_execute($stmt2);

    // Link reset password (sesuaikan domain/path project kamu)
    $resetLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/reset_password.php?token=" . $token;

    // Kirim email menggunakan PHPMailer
    $mail = new PHPMailer(true);
    try {
        // --- Konfigurasi SMTP: ganti dengan kredensial email kamu ---
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = '1202407020@students.itspku.ac.id';     
        $mail->Password   = 'nekyuthlfrgotyzy';       
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        $mail->setFrom('1202407020@students.itspku.ac.id', 'Admin Toko');
        $mail->addAddress($email, $user['username']);

        $mail->isHTML(true);
        $mail->Subject = 'Reset Password Akun Kamu';
        $mail->Body    = "Halo <b>" . htmlspecialchars($user['username']) . "</b>,<br><br>
            Klik link berikut untuk reset password kamu (berlaku 1 jam):<br>
            <a href='$resetLink'>$resetLink</a><br><br>
            Jika kamu tidak meminta reset password, abaikan email ini.";

        $mail->send();
        $_SESSION['pesan_lupa'] = "Link reset password telah dikirim ke email kamu.";
    } catch (Exception $e) {
        $_SESSION['pesan_lupa'] = "Gagal mengirim email. Error: {$mail->ErrorInfo}";
    }

    header("Location: lupa_password.php");
    exit;
}
