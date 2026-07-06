<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Kasir Minimarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1E104E;
            --primary-light: #2A1A68;
            --accent: #00d2ff;
            --bg-page: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
        }

        /* ===== HEADER / NAVBAR SEDERHANA ===== */
        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 22px 40px;
            max-width: 1100px;
            margin: 0 auto;
        }
        .top-bar .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 19px;
            color: var(--primary);
        }
        .top-bar .brand span.icon { font-size: 22px; }
        .top-bar a.btn-nav {
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.25s ease;
        }
        .top-bar a.btn-nav:hover {
            background: var(--primary-light);
            transform: translateY(-1px);
        }

        /* ===== HERO ===== */
        .hero {
            max-width: 780px;
            margin: 50px auto 30px;
            text-align: center;
            padding: 0 24px;
        }
        .hero .eyebrow {
            display: inline-block;
            background: rgba(30,16,78,0.07);
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
            padding: 7px 16px;
            border-radius: 999px;
            margin-bottom: 22px;
        }
        .hero h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: clamp(30px, 5vw, 46px);
            color: var(--primary);
            line-height: 1.2;
            margin-bottom: 18px;
        }
        .hero h1 .highlight {
            color: var(--accent);
            -webkit-text-stroke: 0;
        }
        .hero p {
            color: var(--text-muted);
            font-size: 16px;
            max-width: 520px;
            margin: 0 auto 32px;
        }
        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        .btn-primary {
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 15px 32px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 25px rgba(30,16,78,0.25);
            transition: 0.25s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 14px 30px rgba(30,16,78,0.32);
        }

        /* ===== ILUSTRASI HERO (kartu mockup ringan, bukan gambar berat) ===== */
        .hero-visual {
            max-width: 620px;
            margin: 44px auto 0;
            background: white;
            border-radius: 18px;
            border: 1px solid var(--border);
            box-shadow: 0 25px 50px -12px rgba(30,16,78,0.18);
            padding: 22px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .mock-card {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px;
            text-align: left;
        }
        .mock-card .mock-label {
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }
        .mock-card .mock-value {
            font-family: 'Outfit', sans-serif;
            font-size: 22px;
            font-weight: 700;
            color: var(--primary);
            margin-top: 4px;
        }
        .mock-bar {
            height: 8px;
            border-radius: 4px;
            background: var(--border);
            margin-top: 10px;
            overflow: hidden;
        }
        .mock-bar span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--accent));
            border-radius: 4px;
        }

        /* ===== FITUR ===== */
        .features {
            max-width: 1000px;
            margin: 80px auto 60px;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }
        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 26px 22px;
            transition: 0.25s ease;
        }
        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 15px 30px rgba(15,23,42,0.08);
        }
        .feature-card .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(30,16,78,0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            margin-bottom: 14px;
        }
        .feature-card h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 6px;
        }
        .feature-card p {
            font-size: 13.5px;
            color: var(--text-muted);
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 30px 20px 40px;
            color: var(--text-muted);
            font-size: 13px;
        }

        @media (max-width: 700px) {
            .top-bar { padding: 18px 20px; }
            .hero-visual { grid-template-columns: 1fr; }
            .features { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="top-bar">
        <div class="brand"><span class="icon">🛒</span> KASIR MINIMARKET</div>
        <a href="login.php" class="btn-nav">Masuk</a>
    </div>

    <div class="hero">
        <span class="eyebrow">Sistem Kasir Digital</span>
        <h1>Kelola toko lebih <span class="highlight">mudah</span>,<br>dari transaksi sampai laporan.</h1>
        <p>Satu sistem untuk transaksi kasir, stok barang, dan laporan penjualan — semuanya tercatat rapi secara otomatis.</p>
        <div class="hero-actions">
            <a href="login.php" class="btn-primary">Masuk ke Sistem &rarr;</a>
        </div>

        <div class="hero-visual">
            <div class="mock-card">
                <div class="mock-label">Total Omzet Hari Ini</div>
                <div class="mock-value">Rp 842.500</div>
                <div class="mock-bar"><span style="width:70%"></span></div>
            </div>
            <div class="mock-card">
                <div class="mock-label">Transaksi</div>
                <div class="mock-value">24 Struk</div>
                <div class="mock-bar"><span style="width:45%"></span></div>
            </div>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Transaksi Cepat</h3>
            <p>Layani pelanggan dalam hitungan detik, dari pilih barang sampai cetak struk.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📦</div>
            <h3>Kelola Stok</h3>
            <p>Stok berkurang otomatis tiap transaksi, lengkap dengan peringatan stok menipis.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Laporan Penjualan</h3>
            <p>Pantau omzet dan produk terlaris kapan saja, tanpa hitung manual.</p>
        </div>
    </div>

    <footer>
        &copy; <?= date('Y'); ?> Minimarket Anisa &middot; Jl. Jambangan-Suroboyo
    </footer>

</body>
</html>
