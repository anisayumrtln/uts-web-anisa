<?php 
ob_start();
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

include 'koneksi.php';

if (isset($_POST['tambah_produk'])) {
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']); 
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    $insert = mysqli_query($conn, "INSERT INTO produk (nama_barang, kategori, harga, stok) VALUES ('$nama_barang', '$kategori', '$harga', '$stok')");
    if ($insert) {
        header("Location: kelola_produk.php?status=sukses_tambah");
        exit;
    }
}

if (isset($_POST['edit_produk'])) {
    $id = (int)$_POST['id'];
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']); 
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];

    $update = mysqli_query($conn, "UPDATE produk SET nama_barang='$nama_barang', kategori='$kategori', harga='$harga', stok='$stok' WHERE id=$id");
    if ($update) {
        header("Location: kelola_produk.php?status=sukses_edit");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $delete = mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    if ($delete) {
        header("Location: kelola_produk.php?status=sukses_hapus");
        exit;
    }
}

include 'layouts/header.php';
include 'layouts/navbar.php';

$query = mysqli_query($conn, "SELECT * FROM produk ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <style>
        /* Custom styling agar Select2 serasi dengan desain form Anda */
        .select2-container--default .select2-selection--single {
            height: 36px !important;
            border: 1px solid #ccc !important;
            border-radius: 4px !important;
            display: flex;
            align-items: center;
        }
        .select2-container {
            width: 100% !important;
        }
    </style>
</head>
<body>

<?php if (isset($_GET['status'])): ?>
    <?php 
        $pesan = "";
        if ($_GET['status'] == 'sukses_tambah') {
            $pesan = "Berhasil! Produk baru telah ditambahkan ke toko.";
        } elseif ($_GET['status'] == 'sukses_edit') {
            $pesan = "Berhasil! Data produk telah diperbarui.";
        } elseif ($_GET['status'] == 'sukses_hapus') {
            $pesan = "Berhasil! Produk telah dihapus dari sistem.";
        }
    ?>
    <?php if ($pesan != ""): ?>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "<?= $pesan; ?>",
                showConfirmButton: false,
                timer: 3000
            });
            window.location.href = "kelola_produk.php";
        </script>
    <?php endif; ?>
<?php endif; ?>

<div class="custom-container">
    <div class="card-panel">
        
        <h2 style="font-weight: bold; color: var(--primary-color); margin-bottom: 25px; text-align: center; display: block;">Kelola Stok & Data Produk</h2>

        <div style="background: #f8fafc; padding: 25px; border-radius: var(--border-radius-md); border: 1.5px solid var(--border-color); margin-bottom: 30px;">
            <h4 style="margin-top: 0; margin-bottom: 20px; color: var(--primary-color); font-weight: 700;">➕ Tambah Produk Baru</h4>
            <form id="formTambahProduk" action="kelola_produk.php" method="POST" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
                <div style="flex: 2; min-width: 200px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Nama Barang:</label>
                    <input type="text" name="nama_barang" id="tambah_nama" required class="form-input-custom" style="height: 40px;">
                </div>
                <div style="flex: 1.5; min-width: 150px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Kategori:</label>
                    <select name="kategori" id="tambah_kategori" class="select2-aktif" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Kebutuhan Pokok">Kebutuhan Pokok</option>
                        <option value="Kosmetik">Kosmetik</option>
                    </select>
                </div>
                <div style="flex: 1.2; min-width: 120px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Harga (Rp):</label>
                    <input type="number" name="harga" required class="form-input-custom" style="height: 40px;">
                </div>
                <div style="flex: 1; min-width: 80px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Stok:</label>
                    <input type="number" name="stok" required class="form-input-custom" style="height: 40px;">
                </div>
                <button type="submit" name="tambah_produk" onclick="konfirmasiTambah(event)" class="btn-modern btn-success-custom" style="height: 40px; padding: 0 25px;">
                    Simpan Produk
                </button>
            </form>
        </div>

        <div class="category-filters">
            <button type="button" onclick="filterKategoriStok('Semua')" class="btn-filter-stok btn-filter active-all" id="stok-Semua">Semua</button>
            <button type="button" onclick="filterKategoriStok('Makanan')" class="btn-filter-stok btn-filter" id="stok-Makanan">Makanan</button>
            <button type="button" onclick="filterKategoriStok('Minuman')" class="btn-filter-stok btn-filter" id="stok-Minuman">Minuman</button>
            <button type="button" onclick="filterKategoriStok('Kebutuhan Pokok')" class="btn-filter-stok btn-filter" id="stok-Kebutuhan Pokok">Kebutuhan Pokok</button>
            <button type="button" onclick="filterKategoriStok('Kosmetik')" class="btn-filter-stok btn-filter" id="stok-Kosmetik">Kosmetik</button>
        </div>

        <div style="margin-bottom: 25px; display: flex; gap: 15px; flex-wrap: wrap; justify-content: space-between; align-items: center;">
            <div class="search-wrapper">
                <input type="text" id="inputCari" onkeyup="fungsiCari()" placeholder="Cari nama produk di tabel..." class="search-input">
            </div>
            
            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                <a href="ekspor.php" class="btn-modern btn-success-custom" style="padding: 10px 18px;">
                    <i class="fas fa-file-excel"></i> Ekspor ke Excel
                </a>
                <a href="import.php" class="btn-modern btn-primary-custom" style="padding: 10px 18px;">
                    <i class="fas fa-file-import"></i> Import dari Excel
                </a>
                <a href="ekspor_word.php" class="btn-modern btn-info-custom" style="padding: 10px 18px;">
                    <i class="fas fa-file-word"></i> Ekspor ke Word
                </a>
            </div>
        </div>

        <div class="table-responsive-custom">
            <table id="tabelProduk">
                <thead>
                    <tr>
                        <th style="width: 60px; text-align: center;">ID</th>
                        <th style="width: 80px; text-align: center;">Gambar</th>
                        <th>Nama Barang</th>
                        <th style="width: 220px;">Kategori</th>
                        <th style="width: 150px;">Harga (Rp)</th>
                        <th style="width: 110px;">Stok</th>
                        <th style="width: 200px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    while($row = mysqli_fetch_assoc($query)) { 
                        $file_gambar = "img/" . $row['nama_barang'] . ".JPEG";
                        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".jpeg"; }
                        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".jpg"; }
                        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".png"; }
                        if (!file_exists($file_gambar)) { $file_gambar = "img/no-image.png"; }
                    ?>
                    <tr class="baris-stok" data-kategori="<?= $row['kategori']; ?>">
                        <form action="kelola_produk.php" method="POST">
                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                            
                            <td style="text-align: center; color: var(--text-muted); font-weight: 600;">
                                <?= $row['id']; ?>
                            </td>

                            <td style="text-align: center;">
                                <img src="<?= $file_gambar; ?>" class="product-thumbnail">
                            </td>
                            
                            <td>
                                <input type="text" name="nama_barang" value="<?= $row['nama_barang']; ?>" required class="form-input-custom">
                            </td>
                            
                            <td>
                                <select name="kategori" class="select2-aktif" required>
                                    <option value="Makanan" <?= ($row['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                                    <option value="Minuman" <?= ($row['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                                    <option value="Kebutuhan Pokok" <?= ($row['kategori'] == 'Kebutuhan Pokok') ? 'selected' : ''; ?>>Kebutuhan Pokok</option>
                                    <option value="Kosmetik" <?= ($row['kategori'] == 'Kosmetik') ? 'selected' : ''; ?>>Kosmetik</option>
                                </select>
                            </td>
                            
                            <td>
                                <input type="number" name="harga" value="<?= $row['harga']; ?>" required class="form-input-custom">
                            </td>
                            
                            <td>
                                <input type="number" name="stok" value="<?= $row['stok']; ?>" required class="form-input-custom" style="text-align: center;">
                            </td>
                            
                            <td style="text-align: center; white-space: nowrap;">
                                <button type="submit" name="edit_produk" class="btn-modern btn-warning-custom" style="padding: 7px 14px; font-size: 13px; border-radius: var(--border-radius-sm);" 
                                        onclick="konfirmasiUpdate(event, this)">
                                    <i class="fas fa-edit"></i> Update
                                </button>
                                <a href="kelola_produk.php?hapus=<?= $row['id']; ?>" class="btn-modern btn-danger-custom" style="padding: 7px 14px; font-size: 13px; border-radius: var(--border-radius-sm); margin-left: 5px;" 
                                   onclick="konfirmasiHapus(event, this)">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                        </form>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
    
$(document).ready(function() {
    $('.select2-aktif').select2();
});

let katStokTerpilih = "Semua";

function filterKategoriStok(kategori) {
    katStokTerpilih = kategori;
    
    const semuaTombol = document.querySelectorAll('.btn-filter-stok');
    semuaTombol.forEach(tombol => {
        tombol.className = "btn-filter-stok btn-filter";
    });
    
    const tombolAktif = document.getElementById('stok-' + kategori);
    if(kategori === 'Semua') { tombolAktif.classList.add('active-all'); }
    else if(kategori === 'Makanan') { tombolAktif.classList.add('active-makanan'); }
    else if(kategori === 'Minuman') { tombolAktif.classList.add('active-minuman'); }
    else if(kategori === 'Kebutuhan Pokok') { tombolAktif.classList.add('active-pokok'); }
    else if(kategori === 'Kosmetik') { tombolAktif.classList.add('active-kosmetik'); }

    jalankanFilterStokGabungan();
}

function fungsiCari() {
    jalankanFilterStokGabungan();
}

function jalankanFilterStokGabungan() {
    let kataKunci = document.getElementById("inputCari").value.toUpperCase();
    let table = document.getElementById("tabelProduk");
    let tr = table.getElementsByTagName("tr");

    for (let i = 1; i < tr.length; i++) {
        let kategoriBaris = tr[i].getAttribute("data-kategori");
        let tdInput = tr[i].getElementsByTagName("input")[1]; 
        
        if (tdInput) {
            let namaProduk = tdInput.value.toUpperCase();
            
            let cocokKategori = (katStokTerpilih === "Semua" || kategoriBaris === katStokTerpilih);
            let cocokKataKunci = (namaProduk.indexOf(kataKunci) > -1);

            if (cocokKategori && cocokKataKunci) {
                tr[i].style.display = "";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
}

// ==========================================
// FUNGSI KONFIRMASI SWEETALERT JAVASCRIPT
// ==========================================

function konfirmasiTambah(e) {
    e.preventDefault(); 

    let form = document.getElementById('formTambahProduk');
    let namaProduk = document.getElementById('tambah_nama').value.trim();
    let kategori = document.getElementById('tambah_kategori').value;
    let harga = form.querySelector('input[name="harga"]').value;
    let stok = form.querySelector('input[name="stok"]').value;

    if (namaProduk === "" || kategori === "" || harga === "" || stok === "") {
        Swal.fire({
            icon: 'error',
            title: 'Gagal Menyimpan!',
            text: 'Semua bidang data produk (Nama, Kategori, Harga, dan Stok) wajib diisi terlebih dahulu!',
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Siap, Saya Isi Dulu'
        });
        return; 
    }
    
    Swal.fire({
        title: 'Tambah Produk Baru?',
        text: "Apakah Anda yakin ingin menambahkan '" + namaProduk + "' ke dalam daftar data stok?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#28a745',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, Simpan!',
        cancelButtonText: 'Batal',
        color: '#212529'
    }).then((result) => {
        if (result.isConfirmed) {
            let hiddenInput = document.createElement('input');
            hiddenInput.type = 'hidden';
            hiddenInput.name = 'tambah_produk';
            hiddenInput.value = 'true';
            form.appendChild(hiddenInput);
            
            form.submit();
        }
    });
}

function konfirmasiUpdate(e, tombol) {
    e.preventDefault();
    
    let baris = tombol.closest('tr');
    let inputNama = baris.querySelector('input[name="nama_barang"]');
    let namaProduk = inputNama ? inputNama.value : "produk ini";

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
            tombol.closest('form').submit();
        }
    });
}

function konfirmasiHapus(e, elemenA) {
    e.preventDefault();
    
    let baris = elemenA.closest('tr');
    let inputNama = baris.querySelector('input[name="nama_barang"]');
    let namaProduk = inputNama ? inputNama.value : "produk ini";
    let urlHapus = elemenA.getAttribute('href');

    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Produk '" + namaProduk + "' akan dihapus permanen!",
        icon: 'error',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = urlHapus;
        }
    });
}
</script>     
</body>
</html>