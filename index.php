<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Kasir Minimarket</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1E104E;
            --primary-light: #2A1A68;
            --accent: #0ea5e9;
            --bg-page: #fafaff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border: rgba(15, 23, 42, 0.08);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ===== BACKGROUND GLOW EFFECTS ===== */
        .grid-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image: radial-gradient(rgba(14, 165, 233, 0.04) 1px, transparent 1px);
            background-size: 24px 24px;
            z-index: -2;
            pointer-events: none;
        }

        .blob {
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.12;
            z-index: -1;
            pointer-events: none;
        }

        .blob-1 {
            top: -100px;
            left: -100px;
            background: #0ea5e9;
        }

        .blob-2 {
            top: 40%;
            right: -150px;
            background: #8b5cf6;
        }

        /* ===== NAVBAR / TOP BAR ===== */
        .top-bar-container {
            width: 100%;
            padding: 20px 24px 0;
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 28px;
            max-width: 1100px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.55);
            border-radius: 16px;
            box-shadow: 0 10px 30px -10px rgba(30, 16, 78, 0.05);
        }

        .top-bar .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: var(--primary);
            letter-spacing: 0.5px;
        }

        .top-bar .brand img.logo-img {
            height: 32px;
            width: auto;
            object-fit: contain;
            border-radius: 6px;
        }

        .top-bar .brand span.icon {
            font-size: 20px;
        }

        .top-bar a.btn-nav {
            background: var(--primary);
            color: white;
            text-decoration: none;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .top-bar a.btn-nav:hover {
            background: var(--primary-light);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(30, 16, 78, 0.15);
        }

        /* ===== HERO ===== */
        .hero {
            max-width: 900px;
            margin: 60px auto 40px;
            text-align: center;
            padding: 0 24px;
            flex-grow: 1;
        }

        .hero .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: linear-gradient(135deg, rgba(30, 16, 78, 0.06), rgba(14, 165, 233, 0.06));
            color: var(--primary);
            font-size: 13px;
            font-weight: 600;
            padding: 8px 18px;
            border-radius: 999px;
            border: 1px solid rgba(30, 16, 78, 0.08);
            margin-bottom: 24px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .hero h1 {
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: clamp(32px, 5.5vw, 50px);
            color: var(--primary);
            line-height: 1.15;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        .hero h1 .highlight {
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero p {
            color: var(--text-muted);
            font-size: 16px;
            max-width: 580px;
            margin: 0 auto 36px;
            line-height: 1.65;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
            color: white;
            text-decoration: none;
            padding: 16px 36px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            box-shadow: 0 10px 25px rgba(30, 16, 78, 0.18);
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 32px rgba(30, 16, 78, 0.28);
        }

        .btn-primary .arrow {
            transition: transform 0.25s ease;
        }

        .btn-primary:hover .arrow {
            transform: translateX(4px);
        }

        /* ===== HERO VISUAL (Mini Dashboard) ===== */
        .hero-visual {
            max-width: 680px;
            margin: 54px auto 0;
            background: rgba(255, 255, 255, 0.85);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 30px 60px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            padding: 0;
        }

        .visual-header {
            display: flex;
            align-items: center;
            padding: 14px 20px;
            background: rgba(15, 23, 42, 0.02);
            border-bottom: 1px solid var(--border);
            gap: 6px;
        }

        .visual-header .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .visual-header .dot.red { background: #ff5f56; }
        .visual-header .dot.yellow { background: #ffbd2e; }
        .visual-header .dot.green { background: #27c93f; }
        .visual-header .visual-title {
            margin-left: 10px;
            font-size: 12px;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.5px;
        }

        .visual-body {
            padding: 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .mock-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px;
            text-align: left;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.02);
        }

        .mock-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(15, 23, 42, 0.05);
        }

        .mock-card.card-gradient {
            border-color: rgba(14, 165, 233, 0.15);
        }

        .mock-card .mock-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-weight: 600;
        }

        .mock-card .trend {
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 99px;
            font-weight: 700;
        }

        .mock-card .trend.positive {
            background: rgba(34, 197, 94, 0.1);
            color: #16a34a;
        }

        .mock-card .trend.alert {
            background: rgba(239, 68, 68, 0.1);
            color: #dc2626;
        }

        .mock-card .mock-value {
            font-family: 'Outfit', sans-serif;
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin: 8px 0;
        }

        .mock-card .highlight-val {
            color: #ef4444;
        }

        .mock-card .mock-bar {
            height: 6px;
            border-radius: 3px;
            background: #f1f5f9;
            overflow: hidden;
        }

        .mock-card .mock-bar span {
            display: block;
            height: 100%;
            background: linear-gradient(90deg, #3b82f6, #06b6d4);
            border-radius: 3px;
        }

        .mock-card .mock-bar.alert-bar span {
            background: linear-gradient(90deg, #ef4444, #f97316);
        }

        .mock-card .mock-footer {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 10px;
        }

        /* ===== FITUR ===== */
        .features {
            max-width: 1000px;
            margin: 80px auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
        }

        .feature-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 30px 24px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.01);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: transparent;
            transition: background 0.3s ease;
        }

        .feature-card:hover::before {
            background: linear-gradient(90deg, #2563eb, #06b6d4);
        }

        .feature-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.05);
            border-color: rgba(14, 165, 233, 0.15);
        }

        .feature-card .feature-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            background: rgba(14, 165, 233, 0.08);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
        }

        .feature-card h3 {
            font-family: 'Outfit', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 10px;
        }

        .feature-card p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.6;
        }

        /* ===== FOOTER ===== */
        footer {
            text-align: center;
            padding: 40px 20px 50px;
            color: var(--text-muted);
            font-size: 14px;
            border-top: 1px solid var(--border);
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }

        @media (max-width: 768px) {
            .top-bar-container { padding: 10px 10px 0; }
            .top-bar { padding: 12px 20px; }
            .visual-body { grid-template-columns: 1fr; }
            .features { grid-template-columns: 1fr; gap: 16px; margin: 40px auto; }
            .hero { margin: 40px auto 20px; }
        }
    </style>
</head>
<body>

    <!-- Background Gradients -->
    <div class="grid-bg"></div>
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>

    <div class="top-bar-container">
        <div class="top-bar">
            <div class="brand">
                <?php if (file_exists('img/logo_toko.png')): ?>
                    <img src="img/logo_toko.png" alt="Logo" class="logo-img">
                <?php elseif (file_exists('img/logo_toko.jpeg')): ?>
                    <img src="img/logo_toko.jpeg" alt="Logo" class="logo-img">
                <?php else: ?>
                    <span class="icon">🛒</span>
                <?php endif; ?>
                <span>KASIR MINIMARKET</span>
            </div>
            <a href="login.php" class="btn-nav">Masuk <span class="arrow">&rarr;</span></a>
        </div>
    </div>

    <div class="hero">
        <span class="eyebrow">✨ Sistem Kasir Digital</span>
        <h1>Kelola toko lebih <span class="highlight">mudah</span>,<br>dari transaksi sampai laporan.</h1>
        <p>Satu sistem terintegrasi untuk menangani transaksi kasir, pencatatan stok barang, hingga laporan penjualan berkala secara otomatis.</p>
        <div class="hero-actions">
            <a href="login.php" class="btn-primary">Masuk ke Sistem <span class="arrow">&rarr;</span></a>
        </div>

        <div class="hero-visual">
            <div class="visual-header">
                <span class="dot red"></span>
                <span class="dot yellow"></span>
                <span class="dot green"></span>
                <span class="visual-title">Preview Ringkasan Toko</span>
            </div>
            <div class="visual-body">
                <div class="mock-card card-gradient">
                    <div class="mock-label">
                        <span>Total Pendapatan</span>
                        <span class="trend positive">↑ 12%</span>
                    </div>
                    <div class="mock-value">Rp 1.240.000</div>
                    <div class="mock-bar"><span style="width:78%"></span></div>
                    <div class="mock-footer">Hari ini &bull; Live Update</div>
                </div>
                <div class="mock-card">
                    <div class="mock-label">
                        <span>Stok Menipis</span>
                        <span class="trend alert">5 Produk</span>
                    </div>
                    <div class="mock-value">Sisa <span class="highlight-val">Sedikit</span></div>
                    <div class="mock-bar alert-bar"><span style="width:25%"></span></div>
                    <div class="mock-footer">Segera tambah stok</div>
                </div>
            </div>
        </div>
    </div>

    <div class="features">
        <div class="feature-card">
            <div class="feature-icon">⚡</div>
            <h3>Transaksi Cepat</h3>
            <p>Layani pelanggan dengan mudah dalam hitungan detik, dari pilih barang hingga cetak struk pembayaran.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📦</div>
            <h3>Kelola Stok</h3>
            <p>Stok produk berkurang otomatis setiap ada transaksi, lengkap dengan notifikasi peringatan stok kritis.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon">📊</div>
            <h3>Laporan Penjualan</h3>
            <p>Pantau omzet harian, bulanan, dan produk terlaris secara visual tanpa perlu perhitungan manual.</p>
        </div>
    </div>

    <footer>
        <p>&copy; <?= date('Y'); ?> Minimarket Anisa &middot; Jl. Jambangan-Suroboyo</p>
    </footer>

</body>
</html>
