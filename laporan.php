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

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';

include 'layouts/header.php';
include 'layouts/navbar.php';

// Filter tanggal (default: hari ini)
$dari = $_GET['dari'] ?? date('Y-m-d');
$sampai = $_GET['sampai'] ?? date('Y-m-d');

// Validasi sederhana format tanggal supaya tidak dipakai untuk hal aneh-aneh
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dari))   { $dari = date('Y-m-d'); }
if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $sampai)) { $sampai = date('Y-m-d'); }

$dari_dt   = $dari . ' 00:00:00';
$sampai_dt = $sampai . ' 23:59:59';

// ================= RINGKASAN OMZET =================
$stmt = mysqli_prepare($conn, "SELECT COALESCE(SUM(total_harga),0) AS omzet, COUNT(DISTINCT kode_transaksi) AS jumlah_transaksi
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status != 'DIBATALKAN'");
mysqli_stmt_bind_param($stmt, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmt);
$ringkasan = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// ================= PRODUK TERLARIS =================
$stmtTop = mysqli_prepare($conn, "SELECT nama_barang, SUM(jumlah) AS total_terjual, SUM(total_harga) AS total_omzet
    FROM transaksi WHERE tgl_transaksi BETWEEN ? AND ? AND status != 'DIBATALKAN'
    GROUP BY nama_barang ORDER BY total_terjual DESC LIMIT 5");
mysqli_stmt_bind_param($stmtTop, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtTop);
$produkTerlaris = mysqli_stmt_get_result($stmtTop);

// ================= DAFTAR TRANSAKSI (dikelompokkan per kode_transaksi) =================
$stmtList = mysqli_prepare($conn, "SELECT kode_transaksi, MIN(tgl_transaksi) AS tanggal, MAX(metode_bayar) AS metode_bayar,
        SUM(total_harga) AS total, GROUP_CONCAT(CONCAT(nama_barang, ' x', jumlah) SEPARATOR ', ') AS daftar_barang,
        MAX(id_user) AS id_user, MAX(status) AS status
    FROM transaksi
    WHERE tgl_transaksi BETWEEN ? AND ?
    GROUP BY kode_transaksi
    ORDER BY tanggal DESC");
mysqli_stmt_bind_param($stmtList, "ss", $dari_dt, $sampai_dt);
mysqli_stmt_execute($stmtList);
$daftarTransaksi = mysqli_stmt_get_result($stmtList);

$id_user_login = (int)($_SESSION['id_user'] ?? 0);
$hari_ini = date('Y-m-d');
?>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if (isset($_GET['status'])) {
    $pesan_batal = "";
    $tipe_batal  = "success";
    switch ($_GET['status']) {
        case 'batal_sukses':
            $pesan_batal = "Transaksi berhasil dibatalkan, stok telah dikembalikan.";
            $tipe_batal  = "success";
            break;
        case 'batal_gagal_bukan_milik':
            $pesan_batal = "Anda hanya bisa membatalkan transaksi yang Anda buat sendiri!";
            $tipe_batal  = "error";
            break;
        case 'batal_gagal_bukan_hari_ini':
            $pesan_batal = "Transaksi hanya bisa dibatalkan pada hari yang sama saat transaksi dibuat!";
            $tipe_batal  = "error";
            break;
        case 'batal_gagal_sudah_dibatalkan':
            $pesan_batal = "Transaksi ini sudah dibatalkan sebelumnya!";
            $tipe_batal  = "error";
            break;
        case 'batal_gagal_notfound':
            $pesan_batal = "Transaksi tidak ditemukan!";
            $tipe_batal  = "error";
            break;
        case 'batal_gagal_invalid':
            $pesan_batal = "Kode transaksi tidak valid!";
            $tipe_batal  = "error";
            break;
    }
    if ($pesan_batal !== "") {
        echo "<script>
            Swal.fire({
                icon: '" . $tipe_batal . "',
                title: '" . ($tipe_batal === 'success' ? 'Berhasil!' : 'Gagal!') . "',
                text: " . json_encode($pesan_batal) . ",
                confirmButtonColor: '" . ($tipe_batal === 'success' ? '#28a745' : '#dc3545') . "'
            }).then(() => {
                window.location.href = 'laporan.php';
            });
        </script>";
    }
}
?>

<div class="custom-container">
    <div class="card-panel">

        <h2 style="text-align:center; display:block;">📊 Laporan Penjualan</h2>

        <form method="GET" style="display:flex; gap:15px; flex-wrap:wrap; align-items:flex-end; margin-bottom:25px;">
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Dari Tanggal:</label>
                <input type="date" name="dari" value="<?= htmlspecialchars($dari); ?>" class="form-input-custom">
            </div>
            <div>
                <label style="display:block; font-size:13px; font-weight:600; margin-bottom:6px;">Sampai Tanggal:</label>
                <input type="date" name="sampai" value="<?= htmlspecialchars($sampai); ?>" class="form-input-custom">
            </div>
            <button type="submit" class="btn-modern btn-primary-custom" style="height:40px;">Tampilkan</button>
            <a href="ekspor_laporan.php?dari=<?= urlencode($dari); ?>&sampai=<?= urlencode($sampai); ?>"
               class="btn-modern btn-success-custom" style="height:40px;" target="_blank">
                📥 Export Laporan (Excel)
            </a>
            <a href="ekspor_laporan_pdf.php?dari=<?= urlencode($dari); ?>&sampai=<?= urlencode($sampai); ?>"
               class="btn-modern btn-danger-custom" style="height:40px;" target="_blank">
                📥 Export Laporan (PDF)
            </a>
        </form>

        <div class="dashboard-grid" style="margin-bottom:30px;">
            <div class="stat-card-custom bg-grad-success">
                <span class="stat-title">Total Omzet</span>
                <h3 class="stat-value">Rp <?= number_format($ringkasan['omzet'], 0, ',', '.'); ?></h3>
                <span class="stat-desc">Periode <?= htmlspecialchars($dari); ?> s/d <?= htmlspecialchars($sampai); ?></span>
            </div>
            <div class="stat-card-custom bg-grad-primary">
                <span class="stat-title">Jumlah Transaksi</span>
                <h3 class="stat-value"><?= (int)$ringkasan['jumlah_transaksi']; ?></h3>
                <span class="stat-desc">Struk yang tercatat</span>
            </div>
        </div>

        <h4 style="color: var(--primary-color); font-weight:700; margin-bottom:15px;">🏆 Produk Terlaris</h4>
        <div class="table-responsive-custom" style="margin-bottom:35px;">
            <table>
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th style="text-align:center;">Total Terjual</th>
                        <th style="text-align:right;">Total Omzet</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($produkTerlaris) === 0): ?>
                        <tr><td colspan="3" style="text-align:center; color:#999;">Belum ada penjualan di periode ini</td></tr>
                    <?php endif; ?>
                    <?php while ($p = mysqli_fetch_assoc($produkTerlaris)): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nama_barang']); ?></td>
                            <td style="text-align:center;"><?= (int)$p['total_terjual']; ?></td>
                            <td style="text-align:right;">Rp <?= number_format($p['total_omzet'], 0, ',', '.'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <h4 style="color: var(--primary-color); font-weight:700; margin-bottom:15px;">🧾 Riwayat Transaksi</h4>
        <div class="table-responsive-custom">
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>No. Struk</th>
                        <th>Barang</th>
                        <th>Metode</th>
                        <th style="text-align:right;">Total</th>
                        <th style="text-align:center;">Status</th>
                        <th style="text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($daftarTransaksi) === 0): ?>
                        <tr><td colspan="7" style="text-align:center; color:#999;">Belum ada transaksi di periode ini</td></tr>
                    <?php endif; ?>
                    <?php while ($t = mysqli_fetch_assoc($daftarTransaksi)): 
                        $sudah_dibatalkan = ($t['status'] === 'DIBATALKAN');
                        $transaksi_milik_sendiri = ((int)$t['id_user'] === $id_user_login);
                        $transaksi_hari_ini = (date('Y-m-d', strtotime($t['tanggal'])) === $hari_ini);
                        $boleh_batalkan = (!$sudah_dibatalkan && $transaksi_milik_sendiri && $transaksi_hari_ini);
                    ?>
                        <tr style="<?= $sudah_dibatalkan ? 'opacity:0.5;' : ''; ?>">
                            <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])); ?></td>
                            <td><?= htmlspecialchars($t['kode_transaksi']); ?></td>
                            <td style="font-size:13px; <?= $sudah_dibatalkan ? 'text-decoration:line-through;' : ''; ?>"><?= htmlspecialchars($t['daftar_barang']); ?></td>
                            <td><?= htmlspecialchars($t['metode_bayar']); ?></td>
                            <td style="text-align:right; font-weight:bold;">Rp <?= number_format($t['total'], 0, ',', '.'); ?></td>
                            <td style="text-align:center;">
                                <?php if ($sudah_dibatalkan): ?>
                                    <span style="color:#dc3545; font-weight:700; font-size:12px;">DIBATALKAN</span>
                                <?php else: ?>
                                    <span style="color:#10b981; font-weight:700; font-size:12px;">SUKSES</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align:center;">
                                <?php if ($boleh_batalkan): ?>
                                    <a href="batal_transaksi.php?kode=<?= urlencode($t['kode_transaksi']); ?>" 
                                       class="btn-modern btn-danger-custom" style="padding:6px 12px; font-size:12px;"
                                       onclick="return konfirmasiBatalkan(event, '<?= htmlspecialchars($t['kode_transaksi'], ENT_QUOTES); ?>', this.href);">
                                        Batalkan
                                    </a>
                                <?php else: ?>
                                    <span style="color:#ccc; font-size:12px;">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
function konfirmasiBatalkan(e, kodeTransaksi, url) {
    e.preventDefault();

    Swal.fire({
        title: 'Apakah Anda yakin?',
        text: "Transaksi '" + kodeTransaksi + "' akan dibatalkan dan stok akan dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Batalkan!',
        cancelButtonText: 'Tutup',
        color: '#212529'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });

    return false;
}
</script>

<?php
include 'layouts/footer.php';
ob_end_flush();
?>
