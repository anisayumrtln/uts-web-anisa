<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: transaksi.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $nama     = $_POST['nama_barang'];
    $kategori = $_POST['kategori'];
    $harga    = (int)$_POST['harga'];
    $stok     = (int)$_POST['stok'];

    $stmt = mysqli_prepare($conn, "INSERT INTO produk (nama_barang, kategori, harga, stok) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssii", $nama, $kategori, $harga, $stok);
    $query = mysqli_stmt_execute($stmt);
    
    if ($query) {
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
                    text: 'Produk baru telah ditambahkan.',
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
        echo "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - UTS Anisa</title>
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

        input, select {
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

        select {
            appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2224%22%20height%3D%2224%22%20viewBox%3D%220%200%2024%2024%22%20fill%3D%22none%22%20stroke%3D%22%252364748b%22%20stroke-width%3D%222%22%20stroke-linecap%3D%22round%22%20stroke-linejoin%3D%22round%22%3E%3Cpolyline%20points%3D%226%209%2012%2015%2018%209%22%3E%3C%2Fpolyline%3E%3C%2Fsvg%3E");
            background-repeat: no-repeat;
            background-position: right 16px center;
            background-size: 16px;
        }

        input:focus, select:focus {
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
        <h2>Tambah Produk Baru</h2>
        <form id="formTambah" action="" method="POST">
            <div class="form-group">
                <label>Nama Produk</label>
                <input type="text" name="nama_barang" required>
            </div>
            
            <div class="form-group">
                <label>Harga (Rupiah)</label>
                <input type="number" name="harga" required>
            </div>
            
            <div class="form-group">
                <label>Stok Awal</label>
                <input type="number" name="stok" required>
            </div>

            <div class="form-group">
                <label>Kategori Produk</label>
                <select name="kategori" required>
                    <option value="Makanan">Makanan</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Kebutuhan Pokok">Kebutuhan Pokok</option>
                    <option value="Kesehatan & Kecantikan">Kesehatan & Kecantikan</option>
                </select>
            </div>
            
            <button type="submit">SIMPAN DATA</button>
            <a href="dashboard.php" class="btn-back">Kembali ke Dashboard</a>
        </form>
    </div>

    <script>
        document.getElementById('formTambah').addEventListener('submit', function(e) {
            e.preventDefault();
            let namaProduk = document.querySelector('input[name="nama_barang"]').value;
            Swal.fire({
                title: 'Apakah Anda yakin?',
                text: "Produk '" + namaProduk + "' akan ditambahkan ke sistem!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Tambahkan!',
                cancelButtonText: 'Batal',
                color: '#212529'
            }).then((result) => {
                if (result.isConfirmed) {
                    let form = e.target;
                    let hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = 'simpan';
                    hiddenInput.value = 'true';
                    form.appendChild(hiddenInput);
                    form.submit();
                }
            });
        });
    </script>
</body>
</html>
