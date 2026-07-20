<?php
// Deteksi apakah sedang berjalan di komputer lokal (localhost) atau hosting online
if (in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1']) || $_SERVER['HTTP_HOST'] === 'localhost') {
    // Kredensial Database Lokal (XAMPP)
    $host = "localhost";
    $user = "root";
    $pass = "";
    $db   = "db_minimarket";
} else {
    // Kredensial Database Online (Sesuaikan dengan data dari hosting InfinityFree kamu)
    $host = "sql303.infinityfree.com"; 
    $user = "if0_42444433";            
    $pass = "j4SZ5CUOQ7A6Zw";                
    $db   = "if0_42444433_db_minimarket";         
}

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error()); 
}

mysqli_query($conn, "SET time_zone = '+07:00';");