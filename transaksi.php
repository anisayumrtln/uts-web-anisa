<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
include 'koneksi.php';
include 'layouts/header.php'; 
include 'layouts/navbar.php'; 

$query = mysqli_query($conn, "SELECT * FROM produk WHERE stok > 0 ORDER BY nama_barang ASC");
?>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="custom-container">
    <div class="card-panel">
        
        <h2 style="font-weight: bold; color: var(--primary-color); margin-top: 0px; margin-bottom: 5px; text-align: center; display: block;">Kelola Transaksi Penjualan Produk</h2>
        <p style="color: var(--text-muted); margin: 0 0 25px 0; text-align: center; font-size: 14px;">Pilih daftar produk di bawah ini untuk memulai transaksi baru dan mencetak struk belanja pelanggan.</p>

        <div class="category-filters">
            <button type="button" onclick="filterKategoriTransaksi('Semua')" class="btn-filter-kat btn-filter active-all" id="kat-Semua">
                 Semua
            </button>
            <button type="button" onclick="filterKategoriTransaksi('Makanan')" class="btn-filter-kat btn-filter" id="kat-Makanan">
                 Makanan
            </button>
            <button type="button" onclick="filterKategoriTransaksi('Minuman')" class="btn-filter-kat btn-filter" id="kat-Minuman">
                 Minuman
            </button>
            <button type="button" onclick="filterKategoriTransaksi('Kebutuhan Pokok')" class="btn-filter-kat btn-filter" id="kat-Kebutuhan Pokok">
                 Kebutuhan Pokok
            </button>
            <button type="button" onclick="filterKategoriTransaksi('Kosmetik')" class="btn-filter-kat btn-filter" id="kat-Kosmetik">
                 Kosmetik
            </button>
        </div>

        <div class="search-container">
            <div class="search-wrapper">
                <input type="text" id="inputCariKasir" onkeyup="filterCariKasir()" placeholder="Masukkan nama barang yang dicari..." class="search-input">
            </div>
        </div>

        <form action="proses_pembayaran.php" method="POST" id="formPenjualan">
            
            <div class="table-responsive-custom" style="margin-bottom: 30px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 14px;">
                    <thead>
                        <tr>
                            <th style="width: 60px; text-align: center;">Pilih</th>
                            <th style="width: 80px; text-align: center;">Gambar</th>
                            <th>Nama Produk</th>
                            <th style="width: 140px;">Harga Satuan</th>
                            <th style="width: 110px;">Jumlah Beli</th>
                            <th style="width: 100px;">Diskon (%)</th>
                            <th style="width: 150px;">Subtotal</th>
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
                        <tr class="baris-produk" data-kategori="<?= $row['kategori']; ?>">
                            
                            <td style="text-align: center;" class="cb-custom-td">
                                <input type="checkbox" name="id_barang[]" value="<?= $row['id']; ?>" class="cb-produk" onchange="aktifkanBaris(this, '<?= $row['id']; ?>')">
                            </td>
                            
                            <td style="text-align: center;">
                                <img src="<?= $file_gambar; ?>" class="product-thumbnail">
                            </td>
                            
                            <td class="nama-produk-td" style="font-weight: 600; color: var(--text-main);">
                                <?= $row['nama_barang']; ?>
                            </td>
                            
                            <td style="color: var(--text-muted);">
                                Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                                <input type="hidden" id="harga_<?= $row['id']; ?>" value="<?= $row['harga']; ?>">
                            </td>
                            
                            <td>
                                <input type="number" id="qty_<?= $row['id']; ?>" name="jumlah[<?= $row['id']; ?>]" value="1" min="1" max="<?= $row['stok']; ?>" oninput="onInputRow('<?= $row['id']; ?>')" class="form-input-custom" style="width: 75px; text-align: center;">
                                <div style="font-size: 11px; color: var(--text-light); margin-top: 3px;">Stok: <?= $row['stok']; ?></div>
                            </td>

                            <td>
                                <input type="number" id="diskon_<?= $row['id']; ?>" name="diskon[<?= $row['id']; ?>]" value="0" min="0" max="100" oninput="onInputRow('<?= $row['id']; ?>')" class="form-input-custom" style="width: 70px; text-align: center;">
                            </td>
                            
                            <td style="font-weight: bold; color: var(--text-main);">
                                <span id="teks_subtotal_<?= $row['id']; ?>">Rp 0</span>
                                <input type="hidden" class="subtotal-item-angka" id="subtotal_angka_<?= $row['id']; ?>" value="0">
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <div class="checkout-grid">
                
                <div class="checkout-panel-left">
                    <div style="margin-bottom: 20px;">
                        <label style="display:block; font-weight:600; font-size:14px; margin-bottom: 8px; color: var(--text-main);">Total Belanja Keseluruhan:</label>
                        <input type="text" id="grand_total_teks" value="Rp 0" readonly class="checkout-grand-total">
                        <input type="hidden" id="grand_total_angka" value="0">
                    </div>

                    <div>
                        <label style="display:block; font-weight:600; font-size:14px; margin-bottom: 8px; color: var(--text-main);">Metode Pembayaran:</label>
                        <select name="metode_bayar" id="trans_metode_bayar" onchange="pilihMetodePembayaran()" class="form-input-custom" style="height: 44px; background: white; font-weight: 500;">
                            <option value="Tunai">Tunai (Cash)</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Transfer">Transfer Bank</option>
                        </select>
                    </div>
                </div>

                <div class="checkout-panel-right" id="section_kalkulator_tunai" style="transition: all 0.3s ease;">
                    <div style="margin-bottom: 20px;">
                        <label style="display:block; font-weight:600; font-size:14px; margin-bottom: 8px; color: var(--text-main);">Uang yang Diterima Kasir (Rp):</label>
                        <input type="text" id="trans_uang_bayar" name="uang_dibayar" placeholder="Masukkan nominal uang cash..." class="form-input-custom" style="height: 44px; font-size: 16px; font-weight: bold; color: var(--text-main);">
                    </div>
                    
                    <div>
                        <label style="display:block; font-weight:600; font-size:14px; color: var(--text-muted);">Uang Kembalian:</label>
                        <h2 id="trans_teks_kembalian" style="margin: 8px 0 0 0; color: var(--success); font-weight: bold; font-size: 28px;">Rp 0</h2>
                    </div>
                </div>

            </div>

            <div style="margin-top: 30px; display: flex; gap: 15px; flex-wrap: wrap;">
                <button type="submit" class="btn-modern btn-success-custom" style="flex: 2; padding: 14px; font-size: 16px;">
                    <i class="fas fa-print"></i> Selesai & Cetak Struk Sekarang
                </button>
                <a href="dashboard.php" class="btn-modern btn-secondary-custom" style="flex: 1; padding: 14px; font-size: 16px;">
                    <i class="fas fa-home"></i> Kembali ke Dashboard
                </a>
            </div>

        </form>
    </div>
</div>

<script>
const inputUangBayar = document.getElementById('trans_uang_bayar');
let kategoriTerpilih = "Semua";

function filterKategoriTransaksi(kategori) {
    kategoriTerpilih = kategori;
    
    const semuaTombol = document.querySelectorAll('.btn-filter-kat');
    semuaTombol.forEach(tombol => {
        tombol.className = "btn-filter-kat btn-filter";
    });
    
    const tombolAktif = document.getElementById('kat-' + kategori);
    if(kategori === 'Semua') { tombolAktif.classList.add('active-all'); }
    else if(kategori === 'Makanan') { tombolAktif.classList.add('active-makanan'); }
    else if(kategori === 'Minuman') { tombolAktif.classList.add('active-minuman'); }
    else if(kategori === 'Kebutuhan Pokok') { tombolAktif.classList.add('active-pokok'); }
    else if(kategori === 'Kosmetik') { tombolAktif.classList.add('active-kosmetik'); }

    jalankanFilterGabungan();
}

function filterCariKasir() {
    jalankanFilterGabungan();
}

function jalankanFilterGabungan() {
    let kataKunci = document.getElementById("inputCariKasir").value.toUpperCase();
    let barisBarang = document.querySelectorAll(".baris-produk");

    barisBarang.forEach(baris => {
        let kategoriBaris = baris.getAttribute("data-kategori");
        let tdNama = baris.querySelector(".nama-produk-td");
        let namaProduk = tdNama ? (tdNama.textContent || tdNama.innerText).toUpperCase() : "";

        let cocokKategori = (kategoriTerpilih === "Semua" || kategoriBaris === kategoriTerpilih);
        let cocokKataKunci = (namaProduk.indexOf(kataKunci) > -1);

        if (cocokKategori && cocokKataKunci) {
            baris.style.display = "";
        } else {
            baris.style.display = "none";
        }
    });
}

function aktifkanBaris(checkbox, id) {
    if (checkbox.checked) {
        const qtyInput = document.getElementById('qty_' + id);
        const qty = parseInt(qtyInput.value) || 0;
        if (qty < 1) {
            qtyInput.value = 1;
        }
    } else {
        document.getElementById('qty_' + id).value = 1;
        document.getElementById('diskon_' + id).value = 0;
    }
    hitungSubtotalBaris(id);
}

function onInputRow(id) {
    const cb = document.querySelector(`.cb-produk[value="${id}"]`);
    const qtyInput = document.getElementById('qty_' + id);
    const qty = parseInt(qtyInput.value) || 0;

    if (qty >= 1) {
        cb.checked = true;
    } else {
        cb.checked = false;
    }

    hitungSubtotalBaris(id);
}

function hitungSubtotalBaris(id) {
    const cb = document.querySelector(`.cb-produk[value="${id}"]`);
    const subtotalAngkaInput = document.getElementById('subtotal_angka_' + id);
    const teksSubtotal = document.getElementById('teks_subtotal_' + id);

    if (!cb || !cb.checked) {
        subtotalAngkaInput.value = 0;
        teksSubtotal.innerText = "Rp 0";
        hitungGrandTotalTransaksi();
        return;
    }

    const harga = parseInt(document.getElementById('harga_' + id).value) || 0;
    const qty = parseInt(document.getElementById('qty_' + id).value) || 1;
    let diskonPersen = parseInt(document.getElementById('diskon_' + id).value) || 0;

    // Batasi diskon antara 0-100%
    if (diskonPersen < 0) diskonPersen = 0;
    if (diskonPersen > 100) diskonPersen = 100;
    document.getElementById('diskon_' + id).value = diskonPersen;

    const subtotalSebelumDiskon = harga * qty;
    const subtotal = Math.round(subtotalSebelumDiskon * (1 - diskonPersen / 100));
    
    subtotalAngkaInput.value = subtotal;

    if (diskonPersen > 0) {
        teksSubtotal.innerHTML = 
            "Rp " + subtotal.toLocaleString('id-ID') + 
            "<br><span style='font-size:11px; color:#dc3545; font-weight:normal;'>Diskon " + diskonPersen + "%</span>";
    } else {
        teksSubtotal.innerText = "Rp " + subtotal.toLocaleString('id-ID');
    }
    
    hitungGrandTotalTransaksi();
}

function hitungGrandTotalTransaksi() {
    const semuaSubtotalHidden = document.querySelectorAll('.subtotal-item-angka');
    let grandTotal = 0;
    
    semuaSubtotalHidden.forEach(input => {
        grandTotal += parseInt(input.value) || 0;
    });
    
    document.getElementById('grand_total_angka').value = grandTotal;
    document.getElementById('grand_total_teks').value = "Rp " + grandTotal.toLocaleString('id-ID');
    
    hitungKembalianSecaraLive();
}

if (inputUangBayar) {
    inputUangBayar.addEventListener('keyup', function() {
        let nomor = this.value.replace(/[^,\d]/g, '').toString();
        let split = nomor.split(',');
        let sisa = split[0].length % 3;
        let rupiah = split[0].substr(0, sisa);
        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            let separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        this.value = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        hitungKembalianSecaraLive();
    });
}

function hitungKembalianSecaraLive() {
    const total = parseInt(document.getElementById('grand_total_angka').value) || 0;
    const bayarRaw = inputUangBayar.value.replace(/\./g, '');
    const bayar = parseInt(bayarRaw) || 0;

    const kembali = bayar - total;
    const teks = document.getElementById('trans_teks_kembalian');

    if (bayar === 0) {
        teks.innerText = "Rp 0";
        teks.style.color = "#333";
    } else if (kembali >= 0) {
        teks.innerText = "Rp " + kembali.toLocaleString('id-ID');
        teks.style.color = "#28a745"; 
    } else {
        teks.innerText = "Rp 0 (Uang Kurang!)";
        teks.style.color = "#dc3545"; 
    }
}

function pilihMetodePembayaran() {
    let metode = document.getElementById('trans_metode_bayar').value;
    let sectionTunai = document.getElementById('section_kalkulator_tunai');
    
    if (metode === 'Tunai') {
        sectionTunai.style.opacity = '1';
        inputUangBayar.disabled = false;
    } else {
        sectionTunai.style.opacity = '0.3';
        inputUangBayar.disabled = true;
        inputUangBayar.value = '';
        document.getElementById('trans_teks_kembalian').innerText = 'Rp 0';
    }
}

document.getElementById('formPenjualan').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('.cb-produk:checked');
    if (checkboxes.length === 0) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Peringatan!',
            text: 'Pilih/Centang minimal satu barang terlebih dahulu sebelum memproses struk!',
            confirmButtonColor: '#1E104E'
        });
        return;
    }

    // 1. Validasi Stok Barang
    let stokValid = true;
    checkboxes.forEach(cb => {
        const id = cb.value;
        const inputQty = document.getElementById('qty_' + id);
        if (inputQty) {
            const qty = parseInt(inputQty.value) || 0;
            const maxStok = parseInt(inputQty.getAttribute('max')) || 0;
            const namaBarang = cb.closest('tr').querySelector('.nama-produk-td').innerText.trim();
            if (qty > maxStok) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Stok Tidak Cukup!',
                    text: 'Jumlah beli untuk produk "' + namaBarang + '" melebihi stok yang tersedia (Maksimal: ' + maxStok + ' unit)!',
                    confirmButtonColor: '#1E104E'
                });
                stokValid = false;
            }
        }
    });

    if (!stokValid) {
        return;
    }

    // 2. Validasi Nominal Pembayaran Tunai
    const metode = document.getElementById('trans_metode_bayar').value;
    if (metode === 'Tunai') {
        const total = parseInt(document.getElementById('grand_total_angka').value) || 0;
        const bayarRaw = inputUangBayar.value.replace(/\./g, '');
        const bayar = parseInt(bayarRaw) || 0;

        if (bayar < total) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Pembayaran Gagal!',
                text: 'Uang pembayaran kurang! Total belanja: Rp ' + total.toLocaleString('id-ID') + ', Uang dibayar: Rp ' + bayar.toLocaleString('id-ID'),
                confirmButtonColor: '#1E104E'
            });
        }
    }
});
</script>
