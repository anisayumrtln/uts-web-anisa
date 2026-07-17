<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: transaksi.php");
    exit;
}

include 'koneksi.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = mysqli_prepare($conn, "SELECT * FROM produk WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$row = mysqli_fetch_array(mysqli_stmt_get_result($stmt));

if (!$row) {
    die("Produk tidak ditemukan!");
}

if (isset($_POST['update'])) {
    $nama  = trim($_POST['nama_barang']);
    $harga = (int)$_POST['harga'];
    $stok  = (int)$_POST['stok'];

    // Server-side validation
    if (empty($nama) || $harga < 0 || $stok < 0) {
        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body {
                    font-family: 'Poppins', sans-serif;
                    background: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
                    min-height: 100vh;
                    margin: 0;
                }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Input tidak valid (harga & stok tidak boleh negatif).',
                    confirmButtonColor: '#d33'
                }).then(() => {
                    window.location.href = 'edit.php?id=' + <?= $id; ?>;
                });
            </script>
        </body>
        </html>";
        exit;
    }

    $old_nama = $row['nama_barang'];

    $stmtUpdate = mysqli_prepare($conn, "UPDATE produk SET nama_barang = ?, harga = ?, stok = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmtUpdate, "siii", $nama, $harga, $stok, $id);
    $query = mysqli_stmt_execute($stmtUpdate);

    if ($query) {
        // 1. Rename existing image if name changed
        if ($nama !== $old_nama) {
            $extensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
            foreach ($extensions as $ext) {
                $old_file = "img/" . $old_nama . "." . $ext;
                $new_file = "img/" . $nama . "." . $ext;
                if (file_exists($old_file)) {
                    @rename($old_file, $new_file);
                }
            }
        }

        // 2. Handle file upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['gambar']['tmp_name'];
            $fileName = $_FILES['gambar']['name'];
            $fileSize = $_FILES['gambar']['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            if (in_array($fileExtension, $allowedExtensions) && $fileSize <= 2 * 1024 * 1024) {
                // Delete old files first
                $old_extensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
                foreach ($old_extensions as $ext) {
                    $old_file = "img/" . $nama . "." . $ext;
                    if (file_exists($old_file)) {
                        @unlink($old_file);
                    }
                }
                
                $dest_path = "img/" . $nama . "." . $fileExtension;
                move_uploaded_file($fileTmpPath, $dest_path);
            }
        }

        echo "<!DOCTYPE html>
        <html lang='id'>
        <head>
            <meta charset='UTF-8'>
            <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
            <link href='https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap' rel='stylesheet'>
            <style>
                body {
                    font-family: 'Poppins', sans-serif;
                    background: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
                    min-height: 100vh;
                    margin: 0;
                }
            </style>
        </head>
        <body>
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data produk telah diperbarui.',
                    showConfirmButton: false,
                    timer: 2000
                }).then(() => {
                    window.location.href = 'dashboard.php';
                });
            </script>
        </body>
        </html>";
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang - UTS Anisa</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg-gradient: linear-gradient(135deg, #0f072c 0%, #1e104e 50%, #301878 100%);
            --card-bg: rgba(255, 255, 255, 0.95);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-gradient);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-x: hidden;
            position: relative;
            margin: 0;
            padding: 20px;
        }

        /* Background decorative circles */
        .blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 1;
            opacity: 0.4;
            pointer-events: none;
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

        .container {
            position: relative;
            z-index: 10;
            width: 100%;
            max-width: 440px;
            background: var(--card-bg);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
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

        h2 {
            text-align: center;
            color: var(--primary-color, #1E104E);
            margin-bottom: 30px;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 0.5px;
            position: relative;
            padding-bottom: 12px;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 4px;
            background: var(--accent-gradient, linear-gradient(135deg, #00d2ff 0%, #00a8ff 100%));
            border-radius: var(--border-radius-pill, 50px);
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            text-align: left;
        }

        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--primary-color, #1E104E);
            margin-bottom: 2px;
        }

        input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color, #cbd5e1);
            border-radius: 10px;
            font-family: 'Poppins', sans-serif;
            font-size: 14px;
            color: var(--text-color, #1e293b);
            background-color: white;
            transition: all 0.3s ease;
            box-sizing: border-box;
        }

        input:focus {
            outline: none;
            border-color: var(--accent-color, #00d2ff);
            box-shadow: 0 0 0 3px rgba(0, 210, 255, 0.2);
            transform: translateY(-1px);
        }

        button {
            width: 100%;
            padding: 14px;
            background: var(--primary-gradient, linear-gradient(135deg, #1e104e 0%, #2a1a68 50%, #4a3f75 100%));
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(30, 16, 78, 0.15);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(30, 16, 78, 0.25);
        }

        .btn-back {
            display: block;
            text-align: center;
            margin-top: 5px;
            color: var(--text-muted, #64748b);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .btn-back:hover {
            color: var(--primary-color, #1E104E);
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <!-- Background decorative circles -->
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <div class="container">
        <h2>Edit Data Barang</h2>
        <?php
        $file_gambar = "img/" . $row['nama_barang'] . ".JPEG";
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".jpeg"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".jpg"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".png"; }
        if (!file_exists($file_gambar)) { $file_gambar = "img/no-image.png"; }
        ?>
        <form id="formEdit" method="POST" enctype="multipart/form-data">
            <div class="form-group" style="text-align: center; margin-bottom: 15px;">
                <label style="text-align: left; display: block;">Gambar Produk Saat Ini</label>
                <img src="<?= $file_gambar; ?>" style="width: 120px; height: 120px; object-fit: contain; border-radius: 10px; border: 1.5px solid #cbd5e1; background: white; margin-top: 5px; display: inline-block;">
            </div>

            <div class="form-group">
                <label>Ganti Gambar Produk</label>
                <input type="file" name="gambar" accept="image/*" style="padding: 6px 12px; height: auto;">
            </div>

            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Harga (Rupiah)</label>
                <input type="number" name="harga" value="<?= (int)$row['harga']; ?>" required>
            </div>
            
            <div class="form-group">
                <label>Stok Barang</label>
                <input type="number" name="stok" value="<?= (int)$row['stok']; ?>" required>
            </div>
            
            <button type="submit">SIMPAN PERUBAHAN</button>
            <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
        </form>
    </div>

    <script>
        document.getElementById('formEdit').addEventListener('submit', function(e) {
            e.preventDefault();
            let namaProduk = document.querySelector('input[name="nama_barang"]').value;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Data produk '" + namaProduk + "' akan diperbarui!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Update!',
                cancelButtonText: 'Batal',
                color: '#212529'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = e.target;
                    let hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'update';
                    hiddenInput.value = 'true';
                    form.appendChild(hiddenInput);
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
