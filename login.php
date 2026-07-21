<?php
session_start();
include 'koneksi.php';
include 'google-config.php';

// ---- Generate Google OAuth URL ----
$googleState = bin2hex(random_bytes(16));
$_SESSION['google_oauth_state'] = $googleState;
// Simpan juga di cookie sebagai backup (InfinityFree sering kehilangan session)
setcookie('google_oauth_state', $googleState, time() + 300, '/', '', false, true);
$googleAuthUrl = GOOGLE_AUTH_URL . '?' . http_build_query([
    'client_id'     => GOOGLE_CLIENT_ID,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'response_type' => 'code',
    'scope'         => 'openid email profile',
    'state'         => $googleState,
    'access_type'   => 'online',
    'prompt'        => 'select_account',
]);

$error = false;
if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);
    $cek = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($cek) > 0){
        $row = mysqli_fetch_assoc($cek);

        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['username'] = $username; 
            $_SESSION['id_user'] = $row['id'];
            $_SESSION['role'] = $row['role'];

            header("location:dashboard.php");
            exit;
        } else {
            $error = true;
        }
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kasir Minimarket</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1E104E;
            --primary-light: #2A1A68;
            --accent-color: #00d2ff;
            --bg-gradient: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
            --text-color: #1e293b;
            --text-muted: #64748b;
            --border-color: #cbd5e1;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            position: relative;
        }

        /* Background decorative circles */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
            opacity: 0.4;
        }

        .blob-1 {
            top: -10%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: #3b2a82;
        }

        .blob-2 {
            bottom: -10%;
            right: -10%;
            width: 500px;
            height: 500px;
            background: #100b30;
        }

        .blob-3 {
            top: 40%;
            right: 15%;
            width: 300px;
            height: 300px;
            background: #4A3F75;
            opacity: 0.2;
        }

        .login-container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 420px;
            padding: 20px;
        }

        .login-card {
            background: var(--card-bg);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            text-align: center;
            animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            margin-bottom: 25px;
        }

        .login-header img {
            width: 90px;
            height: 90px;
            border-radius: 22px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.8);
            padding: 4px;
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            box-shadow: 0 10px 25px rgba(30, 16, 78, 0.15), 0 0 15px rgba(0, 210, 255, 0.25);
            margin-bottom: 15px;
            transition: all 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .login-header img:hover {
            transform: translateY(-6px) scale(1.06);
            box-shadow: 0 15px 30px rgba(30, 16, 78, 0.25), 0 0 25px rgba(0, 210, 255, 0.5);
        }

        .login-header h2 {
            color: var(--primary-color);
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        .error-banner {
            background-color: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
            animation: shake 0.4s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-6px); }
            75% { transform: translateX(6px); }
        }

        .error-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
        }

        .input-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .input-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            color: var(--text-muted);
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            transition: color 0.3s ease;
        }

        .input-icon svg {
            width: 20px;
            height: 20px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 1.5px solid var(--border-color);
            border-radius: 12px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            color: var(--text-color);
            outline: none;
            transition: all 0.3s ease;
            background: #f8fafc;
        }

        .input-wrapper input:focus {
            border-color: var(--primary-light);
            background: white;
            box-shadow: 0 0 0 4px rgba(30, 16, 78, 0.15);
        }

        .input-wrapper input:focus ~ .input-icon {
            color: var(--primary-color);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .password-toggle svg {
            width: 20px;
            height: 20px;
        }

        .password-toggle .hidden {
            display: none;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: 0.5px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 8px 20px rgba(30, 16, 78, 0.25);
            margin-top: 10px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 24px rgba(30, 16, 78, 0.35);
            filter: brightness(1.1);
        }

        .btn-login:active {
            transform: translateY(0);
            box-shadow: 0 5px 10px rgba(30, 16, 78, 0.25);
        }

        .btn-icon {
            width: 18px;
            height: 18px;
            transition: transform 0.3s ease;
        }

        .btn-login:hover .btn-icon {
            transform: translateX(4px);
        }

        .login-footer {
            margin-top: 25px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .login-footer a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-footer a:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }

        /* ---- Google Button Styles ---- */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border-color);
        }

        .divider span {
            font-size: 12px;
            font-weight: 500;
            color: var(--text-muted);
            white-space: nowrap;
        }

        .btn-google {
            width: 100%;
            padding: 12px 16px;
            background: #ffffff;
            color: #3c4043;
            border: 1.5px solid #dadce0;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 500;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.25s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            letter-spacing: 0.2px;
        }

        .btn-google:hover {
            background: #f8f9fa;
            border-color: #c5c5c5;
            box-shadow: 0 4px 14px rgba(0,0,0,0.12);
            transform: translateY(-1px);
        }

        .btn-google:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        .btn-google svg {
            flex-shrink: 0;
        }

        /* Error & Info Banners */
        .google-error-banner {
            background-color: #fef3cd;
            border: 1px solid #ffc107;
            color: #856404;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 16px;
            font-size: 13px;
            text-align: left;
            line-height: 1.5;
        }

        .google-error-banner.error {
            background-color: #fee2e2;
            border-color: #fca5a5;
            color: #991b1b;
        }
    </style>
</head>
<body>

    <!-- Background decorative elements -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <?php if (file_exists('img/logo_toko.png')) : ?>
                    <img src="img/logo_toko.png" alt="Logo Toko">
                <?php elseif (file_exists('img/logo_toko.jpeg')) : ?>
                    <img src="img/logo_toko.jpeg" alt="Logo Toko">
                <?php endif; ?>
                <h2>LOGIN KASIR</h2>
                <p>Silakan masuk untuk mengakses sistem</p>
            </div>

            <?php if($error) : ?>
                <div class="error-banner">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="error-icon"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                    <span>Username atau password salah!</span>
                </div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="input-group">
                    <label for="username">Username</label>
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" placeholder="Masukkan username" required autocomplete="off">
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        </span>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required>
                        <span class="input-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        </span>
                        <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">
                            <svg id="eyeShow" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle></svg>
                            <svg id="eyeHide" class="hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" name="login" class="btn-login">
                    <span>MASUK KE SISTEM</span>
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="btn-icon"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </button>
            </form>

            <p style="margin-top: 16px; font-size: 13px;">
                <a href="lupa_password.php" style="color: var(--primary-color); font-weight: 600; text-decoration: none;">Lupa Password?</a>
            </p>

            <!-- Divider -->
            <div class="divider">
                <span>atau masuk dengan</span>
            </div>

            <!-- Google Error / Info Banner -->
            <?php if (isset($_GET['google_error'])): ?>
                <?php
                $googleErrMsg = '';
                $googleErrClass = 'error';
                switch ($_GET['google_error']) {
                    case 'not_registered':
                        $em = htmlspecialchars(urldecode($_GET['email'] ?? ''));
                        $googleErrMsg = "Akun Google <strong>$em</strong> belum terdaftar di sistem. Silakan hubungi admin untuk mendaftarkan email Google Anda.";
                        $googleErrClass = '';
                        break;
                    case 'token_failed':
                    case 'userinfo_failed':
                        $googleErrMsg = 'Gagal memproses login Google. Silakan coba lagi.';
                        break;
                    case 'invalid_state':
                        $googleErrMsg = 'Sesi login Google tidak valid. Silakan coba lagi.';
                        break;
                    default:
                        $googleErrMsg = 'Terjadi kesalahan saat login dengan Google. Silakan coba lagi.';
                }
                ?>
                <div class="google-error-banner <?= $googleErrClass ?>">
                    <?= $googleErrMsg ?>
                </div>
            <?php endif; ?>

            <!-- Tombol Continue with Google -->
            <a href="<?= htmlspecialchars($googleAuthUrl) ?>" class="btn-google" id="btn-google-login">
                <!-- Logo Google resmi (SVG) -->
                <svg width="20" height="20" viewBox="0 0 48 48" xmlns="http://www.w3.org/2000/svg">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                    <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    <path fill="none" d="M0 0h48v48H0z"/>
                </svg>
                <span>Continue with Google</span>
            </a>

            <div class="login-footer">
                <p>&copy; <?= date('Y'); ?> Minimarket Anisa. All Rights Reserved.</p>
            </div>
        </div>
    </div>

    <!-- Toggle Password Visibility JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeShow = document.getElementById('eyeShow');
            const eyeHide = document.getElementById('eyeHide');

            togglePassword.addEventListener('click', function() {
                // Toggle the type attribute
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle eye icons
                eyeShow.classList.toggle('hidden');
                eyeHide.classList.toggle('hidden');

                // Adjust aria-label for accessibility
                const label = type === 'password' ? 'Tampilkan password' : 'Sembunyikan password';
                togglePassword.setAttribute('aria-label', label);
            });
        });
    </script>
</body>
</html>
