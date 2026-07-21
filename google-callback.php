<?php
// ============================================================
// GOOGLE OAUTH CALLBACK HANDLER
// File ini dipanggil otomatis oleh Google setelah user login
// ============================================================
session_start();
include 'koneksi.php';
include 'google-config.php';

// ---- LANGKAH 1: Pastikan ada 'code' dari Google ----
if (!isset($_GET['code'])) {
    header('Location: login.php?google_error=no_code');
    exit;
}

// ---- LANGKAH 2: Verifikasi 'state' untuk mencegah CSRF ----
$sessionState = $_SESSION['google_oauth_state'] ?? '';
$cookieState  = $_COOKIE['google_oauth_state'] ?? '';
$receivedState = $_GET['state'] ?? '';

// Cek dari session ATAU cookie (backup untuk InfinityFree)
if (empty($receivedState) || ($receivedState !== $sessionState && $receivedState !== $cookieState)) {
    header('Location: login.php?google_error=invalid_state');
    exit;
}
// Hapus state setelah diverifikasi
unset($_SESSION['google_oauth_state']);
setcookie('google_oauth_state', '', time() - 3600, '/');

// ---- LANGKAH 3: Tukarkan 'code' dengan Access Token ----
$tokenData = [
    'code'          => $_GET['code'],
    'client_id'     => GOOGLE_CLIENT_ID,
    'client_secret' => GOOGLE_CLIENT_SECRET,
    'redirect_uri'  => GOOGLE_REDIRECT_URI,
    'grant_type'    => 'authorization_code',
];

$ch = curl_init(GOOGLE_TOKEN_URL);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($tokenData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
$tokenResponse = curl_exec($ch);
$curlError     = curl_error($ch);
curl_close($ch);

if ($curlError) {
    header('Location: login.php?google_error=token_failed');
    exit;
}

$tokenJson = json_decode($tokenResponse, true);

if (!isset($tokenJson['access_token'])) {
    header('Location: login.php?google_error=token_failed');
    exit;
}

$accessToken = $tokenJson['access_token'];

// ---- LANGKAH 4: Ambil data profil pengguna dari Google ----
$ch = curl_init(GOOGLE_USER_URL);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $accessToken]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
$userResponse = curl_exec($ch);
$curlError    = curl_error($ch);
curl_close($ch);

if ($curlError) {
    header('Location: login.php?google_error=userinfo_failed');
    exit;
}

$googleUser = json_decode($userResponse, true);

if (!isset($googleUser['email'])) {
    header('Location: login.php?google_error=userinfo_failed');
    exit;
}

$googleEmail = $googleUser['email'];
$googleName  = $googleUser['name'] ?? '';

// ---- LANGKAH 5: Cari email di database ----
$stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $googleEmail);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) === 0) {
    // Email belum terdaftar di sistem
    $encodedEmail = urlencode($googleEmail);
    header("Location: login.php?google_error=not_registered&email=$encodedEmail");
    exit;
}

$user = mysqli_fetch_assoc($result);

// ---- LANGKAH 6: Buat session dan arahkan ke dashboard ----
$_SESSION['login']    = true;
$_SESSION['username'] = $user['username'];
$_SESSION['id_user']  = $user['id'];
$_SESSION['role']     = $user['role'];

header('Location: dashboard.php');
exit;
