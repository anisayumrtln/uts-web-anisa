<?php 
ob_start();
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

include 'layouts/header.php'; 
include 'layouts/navbar.php'; 

// Ambang batas stok menipis
$batas_stok_menipis = 20;

$stmtMenipis = mysqli_prepare($conn, "SELECT * FROM produk WHERE stok < ? ORDER BY stok ASC");
mysqli_stmt_bind_param($stmtMenipis, "i", $batas_stok_menipis);
mysqli_stmt_execute($stmtMenipis);
$produkMenipis = mysqli_stmt_get_result($stmtMenipis);
$jumlah_produk_menipis = mysqli_num_rows($produkMenipis);
?>

<style>
    .preloader { display: none !important; opacity: 0 !important; visibility: hidden !important; }
    .main-content-area { display: block !important; width: 100% !important; padding-top: 20px !important; padding-bottom: 20px !important; }
</style>

<div class="main-content-area">
    <div class="custom-container">
        
        <div class="welcome-box">
            <?php if (file_exists('img/logo_toko.png')) : ?>
                <img src="img/logo_toko.png" alt="Logo Toko" class="dashboard-logo" width="150">
            <?php else : ?>
            <?php endif; ?>
            <h1 style="font-weight: 800; color: var(--primary-color); margin-bottom: 10px;">Selamat Datang di Sistem Kasir</h1>
            <p style="font-size: 18px; color: var(--text-muted); margin-bottom: 25px;">Halo <strong><?= $_SESSION['username'] ?? 'Anisa'; ?></strong>, Anda login sebagai Kasir hari ini.</p>
            <span id="jam_besar" class="time-badge"></span>
        </div>

        <?php if ($jumlah_produk_menipis > 0): ?>
        <div class="card-panel" style="border: 1.5px solid rgba(239, 68, 68, 0.3); background: #fff5f5; margin-bottom: 30px;">
            <h4 style="color: #b91c1c; font-weight: 700; margin-bottom: 15px; display:flex; align-items:center; gap:8px;">
                ⚠️ Stok Menipis (<?= $jumlah_produk_menipis; ?> produk di bawah <?= $batas_stok_menipis; ?> unit)
            </h4>
            <div class="table-responsive-custom">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th style="text-align:center;">Sisa Stok</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($p = mysqli_fetch_assoc($produkMenipis)): ?>
                            <tr>
                                <td><?= htmlspecialchars($p['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($p['kategori']); ?></td>
                                <td style="text-align:center; font-weight:bold; color: <?= $p['stok'] <= 5 ? '#dc3545' : '#d97706'; ?>;">
                                    <?= (int)$p['stok']; ?>
                                </td>
                                <td style="text-align:center;">
                                    <a href="edit.php?id=<?= $p['id']; ?>" class="btn-modern btn-warning-custom" style="padding:6px 14px; font-size:12px;">Restok</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>

        <div class="dashboard-grid">
            <div class="stat-card-custom bg-grad-primary">
                <span class="stat-title">Total Stok Barang</span>
                <h3 class="stat-value">
                    <?php 
                        $total_stok = mysqli_query($conn, "SELECT SUM(stok) as total FROM produk");
                        $data_stok = mysqli_fetch_assoc($total_stok);
                        echo number_format($data_stok['total'] ?? 0, 0, ',', '.');
                    ?>
                </h3>
                <span class="stat-desc">Unit produk terdaftar</span>
            </div>
            
            <div class="stat-card-custom bg-grad-success">
                <span class="stat-title">Total Jenis Produk</span>
                <h3 class="stat-value">
                    <?php 
                        $total_produk = mysqli_query($conn, "SELECT COUNT(*) as total FROM produk");
                        $data_prod = mysqli_fetch_assoc($total_produk);
                        echo $data_prod['total'] ?? 0;
                    ?>
                </h3>
                <span class="stat-desc">Kategori produk aktif</span>
            </div>
            
            <div class="stat-card-custom bg-grad-warning">
                <span class="stat-title">Status Printer Kasir</span>
                <h3 class="stat-value" style="color: #212529;">Ready ✅</h3>
                <span class="stat-desc" style="color: #212529; opacity: 0.85;">Koneksi printer stabil</span>
            </div>
            
            <div class="stat-card-custom bg-grad-danger">
                <span class="stat-title">Shift Kerja Aktif</span>
                <?php 
                    $jam = (int)date('H');
                    if ($jam >= 6 && $jam < 14) { $shift = "Pagi <span style='font-size:12px;opacity:0.85;'>(06:00-14:00)</span>"; }
                    elseif ($jam >= 14 && $jam < 22) { $shift = "Siang <span style='font-size:12px;opacity:0.85;'>(14:00-22:00)</span>"; }
                    else { $shift = "Malam <span style='font-size:12px;opacity:0.85;'>(22:00-06:00)</span>"; }
                ?>
                <h3 class="stat-value" style="font-size: 24px; margin-top: 15px;"><?= $shift; ?></h3>
                <span class="stat-desc">Shift kasir berjalan</span>
            </div>
        </div>

    </div>
</div>

<script>
function updateJamBesar() {
    const now = new Date();
    document.getElementById('jam_besar').innerText = "Waktu Digital: " + now.toLocaleTimeString('id-ID') + " WIB";
}
setInterval(updateJamBesar, 1000);
updateJamBesar();
</script>

<?php 
include 'layouts/footer.php'; 
ob_end_flush();
?>
