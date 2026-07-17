<?php 
ob_start();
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

if (isset($_POST['tambah_produk'])) {
    $nama_barang = trim($_POST['nama_barang']);
    $kategori    = trim($_POST['kategori']);
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    // Server-side validation
    if (empty($nama_barang) || empty($kategori) || $harga < 0 || $stok < 0) {
        header("Location: kelola_produk.php?status=error_validasi");
        exit;
    }

    $stmt = mysqli_prepare($conn, "INSERT INTO produk (nama_barang, kategori, harga, stok) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssii", $nama_barang, $kategori, $harga, $stok);
    $insert = mysqli_stmt_execute($stmt);

    if ($insert) {
        // Handle file upload
        if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['gambar']['tmp_name'];
            $fileName = $_FILES['gambar']['name'];
            $fileSize = $_FILES['gambar']['size'];
            $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png'];
            if (in_array($fileExtension, $allowedExtensions) && $fileSize <= 2 * 1024 * 1024) {
                // Delete old files to avoid duplication
                $old_extensions = ['jpg', 'jpeg', 'png', 'JPG', 'JPEG', 'PNG'];
                foreach ($old_extensions as $ext) {
                    $old_file = "img/" . $nama_barang . "." . $ext;
                    if (file_exists($old_file)) {
                        @unlink($old_file);
                    }
                }
                
                $dest_path = "img/" . $nama_barang . "." . $fileExtension;
                move_uploaded_file($fileTmpPath, $dest_path);
            }
        }
        header("Location: kelola_produk.php?status=sukses_tambah");
        exit;
    }
}

if (isset($_POST['edit_produk'])) {
    $id          = (int)$_POST['id'];
    $nama_barang = $_POST['nama_barang'];
    $kategori    = $_POST['kategori'];
    $harga       = (int)$_POST['harga'];
    $stok        = (int)$_POST['stok'];

    $stmt = mysqli_prepare($conn, "UPDATE produk SET nama_barang = ?, kategori = ?, harga = ?, stok = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssiii", $nama_barang, $kategori, $harga, $stok, $id);
    $update = mysqli_stmt_execute($stmt);

    if ($update) {
        header("Location: kelola_produk.php?status=sukses_edit");
        exit;
    }
}

if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];

    $stmt = mysqli_prepare($conn, "DELETE FROM produk WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $delete = mysqli_stmt_execute($stmt);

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
</head>
<body>

<?php if (isset($_GET['status'])): ?>
    <?php 
        $pesan = "";
        $icon = "success";
        $title = "Berhasil!";
        if ($_GET['status'] == 'sukses_tambah') {
            $pesan = "Berhasil! Produk baru telah ditambahkan ke toko.";
        } elseif ($_GET['status'] == 'sukses_edit') {
            $pesan = "Berhasil! Data produk telah diperbarui.";
        } elseif ($_GET['status'] == 'sukses_hapus') {
            $pesan = "Berhasil! Produk telah dihapus dari sistem.";
        } elseif ($_GET['status'] == 'error_validasi') {
            $pesan = "Gagal! Input data tidak valid (harga & stok tidak boleh negatif).";
            $icon = "error";
            $title = "Gagal!";
        }
    ?>
    <?php if ($pesan != ""): ?>
        <script>
            Swal.fire({
                icon: "<?= $icon; ?>",
                title: "<?= $title; ?>",
                text: "<?= $pesan; ?>",
                showConfirmButton: <?= $icon === 'error' ? 'true' : 'false'; ?>,
                timer: <?= $icon === 'error' ? 'null' : '3000'; ?>
            });
            window.location.href = "kelola_produk.php";
        </script>
    <?php endif; ?>
<?php endif; ?>

<div class="custom-container">
    <div class="card-panel">
        
        <h2 style="font-weight: bold; color: var(--primary-color); margin-bottom: 25px; text-align: center; display: block;">Kelola Stok & Data Produk</h2>

        <div style="background: var(--bg-light); padding: 25px; border-radius: var(--border-radius-md); border: 1.5px solid var(--border-color); margin-bottom: 30px;">
            <h4 style="margin-top: 0; margin-bottom: 20px; color: var(--primary-color); font-weight: 700;">➕ Tambah Produk Baru</h4>
            <form id="formTambahProduk" action="kelola_produk.php" method="POST" enctype="multipart/form-data" style="display: flex; flex-wrap: wrap; gap: 15px; align-items: flex-end;">
                <div style="flex: 2; min-width: 200px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Nama Barang:</label>
                    <input type="text" name="nama_barang" id="tambah_nama" required class="form-input-custom" style="height: 40px;">
                </div>
                <div style="flex: 1.5; min-width: 150px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Kategori:</label>
                    <select name="kategori" id="tambah_kategori" class="form-input-custom" style="height: 40px;" required>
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
                <div style="flex: 1.5; min-width: 160px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: var(--text-main);">Gambar Produk:</label>
                    <input type="file" name="gambar" accept="image/*" class="form-input-custom" style="height: 40px; padding: 6px 10px;">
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
                        <th style="width: 60px; text-align: center;">No</th>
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
                    $no = 1;
                    while($row = mysqli_fetch_assoc($query)) { 
                        $file_gambar = "img/" . $row['nama_barang'] . ".JPEG";
                        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".jpeg"; }
                        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".jpg"; }
                        if (!file_exists($file_gambar)) { $file_gambar = "img/" . $row['nama_barang'] . ".png"; }
                        if (!file_exists($file_gambar)) { $file_gambar = "img/no-image.png"; }
                    ?>
                    <!-- 
                        CATATAN PERBAIKAN: sebelumnya ada <form> yang membungkus langsung
                        di dalam <tr> ini. Itu melanggar aturan HTML (isi <tr> cuma boleh <td>),
                        jadi browser terpaksa membetulkan sendiri strukturnya, dan itu yang bikin
                        update kadang tidak benar-benar ter-submit. Sekarang <tr> cuma berisi <td>,
                        dan submit-nya dikendalikan lewat 1 form tersembunyi di luar tabel (lihat 
                        bagian bawah halaman & fungsi konfirmasiUpdate()).
                    -->
                    <tr class="baris-stok" data-kategori="<?= $row['kategori']; ?>" data-id="<?= $row['id']; ?>">
                            <td style="text-align: center; color: var(--text-muted); font-weight: 600;">
                                <?= $no++; ?>
                            </td>

                            <td style="text-align: center;">
                                <img src="<?= $file_gambar; ?>" class="product-thumbnail">
                            </td>
                            
                            <td>
                                <input type="text" name="nama_barang" value="<?= htmlspecialchars($row['nama_barang']); ?>" required class="form-input-custom">
                            </td>
                            
                            <td>
                                <select name="kategori" class="form-input-custom" required>
                                    <option value="Makanan" <?= ($row['kategori'] == 'Makanan') ? 'selected' : ''; ?>>Makanan</option>
                                    <option value="Minuman" <?= ($row['kategori'] == 'Minuman') ? 'selected' : ''; ?>>Minuman</option>
                                    <option value="Kebutuhan Pokok" <?= ($row['kategori'] == 'Kebutuhan Pokok') ? 'selected' : ''; ?>>Kebutuhan Pokok</option>
                                    <option value="Kosmetik" <?= ($row['kategori'] == 'Kosmetik') ? 'selected' : ''; ?>>Kosmetik</option>
                                </select>
                            </td>
                            
                            <td>
                                <input type="number" name="harga" value="<?= (int)$row['harga']; ?>" required class="form-input-custom">
                            </td>
                            
                            <td>
                                <input type="number" name="stok" value="<?= (int)$row['stok']; ?>" required class="form-input-custom" style="text-align: center;">
                            </td>
                            
                            <td style="text-align: center; white-space: nowrap;">
                                <button type="button" class="btn-modern btn-warning-custom" style="padding: 7px 14px; font-size: 13px; border-radius: var(--border-radius-sm);" 
                                        onclick="konfirmasiUpdate(event, this)">
                                    <i class="fas fa-edit"></i> Update
                                </button>
                                <a href="kelola_produk.php?hapus=<?= $row['id']; ?>" class="btn-modern btn-danger-custom" style="padding: 7px 14px; font-size: 13px; border-radius: var(--border-radius-sm); margin-left: 5px;" 
                                   onclick="konfirmasiHapus(event, this)">
                                    <i class="fas fa-trash"></i> Hapus
                                </a>
                            </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<!-- Form tersembunyi bersama, dipakai untuk mengirim data Update dari baris manapun -->
<form id="formEditProduk" action="kelola_produk.php" method="POST" style="display:none;">
    <input type="hidden" name="edit_produk" value="1">
    <input type="hidden" name="id" id="edit_id">
    <input type="hidden" name="nama_barang" id="edit_nama_barang">
    <input type="hidden" name="kategori" id="edit_kategori">
    <input type="hidden" name="harga" id="edit_harga">
    <input type="hidden" name="stok" id="edit_stok">
</form>

<script>
    
let katStokTerpilih = "Semua";

// Cegah dropdown kategori berubah nilai sendiri saat mouse wheel discroll di atasnya.
// Tanpa ini, browser bisa mengganti pilihan dropdown tiap kali roda mouse diputar
// walau dropdown-nya tidak diklik/dibuka -- itu yang bikin tabel terasa "getar"
// saat scroll cepat, karena lebar teks dropdown berubah-ubah berkali-kali.
document.querySelectorAll('#tabelProduk select[name="kategori"]').forEach(function(sel) {
    sel.addEventListener('wheel', function(e) {
        e.preventDefault();
        window.scrollBy(0, e.deltaY);
    }, { passive: false });
});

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
        let tdInput = tr[i].querySelector('input[name="nama_barang"]'); 
        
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
    let baris = tombol.closest('tr');
    let id = baris.getAttribute('data-id');
    let inputNama = baris.querySelector('input[name="nama_barang"]');
    let selectKategori = baris.querySelector('select[name="kategori"]');
    let inputHarga = baris.querySelector('input[name="harga"]');
    let inputStok = baris.querySelector('input[name="stok"]');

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
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama_barang').value = inputNama.value;
            document.getElementById('edit_kategori').value = selectKategori.value;
            document.getElementById('edit_harga').value = inputHarga.value;
            document.getElementById('edit_stok').value = inputStok.value;
            document.getElementById('formEditProduk').submit();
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
