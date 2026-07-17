<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");

include 'koneksi.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    // Ambil detail satu produk berdasarkan ID
    $stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        // Cari gambar produk yang sesuai
        $nama_barang = $product['nama_barang'];
        $file_gambar = "img/" . $nama_barang . ".JPEG";
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $nama_barang . ".jpeg"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $nama_barang . ".jpg"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $nama_barang . ".png"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/no-image.png"; }

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $img_url = $protocol . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/' . $file_gambar;

        $product['image_url'] = $img_url;

        http_response_code(200);
        echo json_encode([
            "status" => "success",
            "message" => "Detail produk berhasil diambil",
            "data" => $product
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    } else {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Produk tidak ditemukan"
        ], JSON_PRETTY_PRINT);
    }
} else {
    // Ambil daftar semua produk
    $result = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama_barang ASC");
    $products = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $nama_barang = $row['nama_barang'];
        $file_gambar = "img/" . $nama_barang . ".JPEG";
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $nama_barang . ".jpeg"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $nama_barang . ".jpg"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $nama_barang . ".png"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/no-image.png"; }

        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $img_url = $protocol . $_SERVER['HTTP_HOST'] . rtrim(dirname($_SERVER['PHP_SELF']), '/\\') . '/' . $file_gambar;

        $row['image_url'] = $img_url;
        $products[] = $row;
    }

    http_response_code(200);
    echo json_encode([
        "status" => "success",
        "message" => "Semua produk berhasil diambil",
        "total_data" => count($products),
        "data" => $products
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
}
?>
