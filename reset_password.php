<?php
session_start();
require 'koneksi.php';

$token = isset($_GET['token']) ? $_GET['token'] : '';
$valid = false;

if ($token) {
    $stmt = mysqli_prepare($conn, "SELECT id, reset_token_expiry FROM users WHERE reset_token = ?");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && strtotime($user['reset_token_expiry']) > time()) {
        $valid = true;
    }
}

$pesan = "";
if (isset($_SESSION['pesan_reset'])) {
    $pesan = $_SESSION['pesan_reset'];
    unset($_SESSION['pesan_reset']);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Kasir Minimarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1E104E;
            --primary-light: #2A1A68;
            --bg-gradient: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
            --text-color: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .login-container { width: 100%; max-width: 420px; padding: 20px; }
        .login-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            text-align: center;
        }
        .login-header h2 { color: var(--primary-color); font-size: 22px; font-weight: 700; margin-bottom: 8px; }
        .login-header p { color: var(--text-muted); font-size: 13px; margin-bottom: 25px; }
        .msg-banner {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
            text-align: left;
        }
        .input-group { text-align: left; margin-bottom: 20px; }
        .input-group label {
            display: block; font-size: 13px; font-weight: 600;
            color: var(--primary-color); margin-bottom: 8px;
        }
        .input-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            outline: none;
            background: #f8fafc;
        }
        .input-group input:focus {
            border-color: var(--primary-light);
            background: white;
            box-shadow: 0 0 0 4px rgba(30, 16, 78, 0.15);
        }
        .btn-primary {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(30, 16, 78, 0.25);
        }
        .btn-primary:hover { transform: translateY(-2px); filter: brightness(1.1); }
        .login-footer { margin-top: 20px; font-size: 13px; }
        .login-footer a { color: var(--primary-color); font-weight: 600; text-decoration: none; }
        .login-footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Reset Password</h2>
                <p>Masukkan password baru untuk akun kamu.</p>
            </div>

            <?php if (!empty($pesan)): ?>
                <div class="msg-banner"><?php echo htmlspecialchars($pesan); ?></div>
            <?php endif; ?>

            <?php if ($valid): ?>
                <form action="proses_reset_password.php" method="POST">
                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                    <div class="input-group">
                        <label for="password">Password Baru</label>
                        <input type="password" name="password" id="password" required minlength="6">
                    </div>
                    <div class="input-group">
                        <label for="konfirmasi">Konfirmasi Password</label>
                        <input type="password" name="konfirmasi" id="konfirmasi" required minlength="6">
                    </div>
                    <button type="submit" class="btn-primary">Simpan Password Baru</button>
                </form>
            <?php else: ?>
                <p style="color: var(--text-muted); margin-bottom: 15px;">Link reset password tidak valid atau sudah kedaluwarsa.</p>
                <div class="login-footer"><a href="lupa_password.php">Minta link baru</a></div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
