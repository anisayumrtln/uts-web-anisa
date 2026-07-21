<?php
// ============================================================
// KONFIGURASI GOOGLE OAUTH 2.0 - TEMPLATE
// Salin file ini menjadi google-config.php lalu isi nilainya
// File google-config.php sudah di-ignore di .gitignore
// ============================================================

define('GOOGLE_CLIENT_ID',     'GANTI_DENGAN_CLIENT_ID_ANDA');
define('GOOGLE_CLIENT_SECRET', 'GANTI_DENGAN_CLIENT_SECRET_ANDA');

// URL callback - sesuaikan dengan domain Anda
if ($_SERVER['HTTP_HOST'] === 'localhost') {
    define('GOOGLE_REDIRECT_URI', 'http://localhost/uts-web-anisaayu/google-callback.php');
} else {
    define('GOOGLE_REDIRECT_URI', 'http://minimarket-anisa.infy.click/google-callback.php');
}

// Endpoint resmi Google OAuth (jangan diubah)
define('GOOGLE_AUTH_URL',  'https://accounts.google.com/o/oauth2/v2/auth');
define('GOOGLE_TOKEN_URL', 'https://oauth2.googleapis.com/token');
define('GOOGLE_USER_URL',  'https://www.googleapis.com/oauth2/v3/userinfo');
