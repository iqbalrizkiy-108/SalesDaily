<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SalesDaily — Sistem Informasi Penjualan</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css">
<style>
.lp-navbar { background: linear-gradient(135deg, var(--navbar-from), var(--navbar-to)); padding: 0 32px; height: 64px; display:flex; align-items:center; justify-content:space-between; box-shadow: var(--shadow-md); }
.feature-card { border-radius: var(--radius); padding: 28px 24px; background: var(--card-bg); border: 1px solid var(--border); text-align: center; height: 100%; transition: box-shadow 0.2s, transform 0.2s; }
.feature-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); }
.feature-icon { font-size: 2.5rem; margin-bottom: 14px; display: block; }
</style>
</head>
<body>

<!-- NAVBAR LANDING -->
<nav class="lp-navbar">
    <div class="sd-brand"><i class="bi bi-bar-chart-fill"></i> SalesDaily</div>
    <div style="display:flex;gap:10px;">
        <a href="auth/login.php" class="btn-nav-solid"><i class="bi bi-box-arrow-in-right"></i> Login</a>
        <a href="auth/register.php" class="btn-nav"><i class="bi bi-person-plus"></i> Daftar</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero-section">
    <div class="container">
        <div style="display:inline-block;background:var(--primary-light);color:var(--primary);padding:6px 16px;border-radius:20px;font-size:0.82rem;font-weight:700;margin-bottom:16px;">
            📊 Sistem Informasi Penjualan Harian
        </div>
        <h1 style="font-size:2.5rem;font-weight:800;color:var(--primary);margin-bottom:16px;">
            Kelola Penjualan Harian<br>dengan Mudah & Cepat
        </h1>
        <p style="font-size:1.05rem;color:var(--text-muted);max-width:540px;margin:0 auto 32px;">
            SalesDaily membantu kamu mencatat transaksi, menghitung keuntungan otomatis,
            mengelola stok barang, dan melihat laporan lengkap per user.
        </p>
        <div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
            <a href="auth/login.php" class="btn-sd btn-primary-sd" style="padding:13px 32px;font-size:1rem;">
                <i class="bi bi-rocket-takeoff"></i> Mulai Sekarang
            </a>
            <a href="auth/register.php" class="btn-sd btn-outline-sd" style="padding:13px 32px;font-size:1rem;">
                <i class="bi bi-person-plus"></i> Daftar Gratis
            </a>
        </div>
    </div>
</section>

<!-- FITUR -->
<section style="padding:60px 20px;background:var(--bg);">
    <div class="container">
        <h2 style="text-align:center;font-weight:800;color:var(--text);margin-bottom:40px;">Fitur Lengkap</h2>
        <div class="row g-4">
            <?php
            $features = [
                ['bi-pencil-square','var(--primary)','Catat Penjualan','Input data penjualan dengan form cepat. Tombol +1/+5 untuk jumlah tanpa mengetik ulang.'],
                ['bi-calculator','var(--success)','Hitung Otomatis','Keuntungan, total, dan % laba dihitung otomatis real-time saat input.'],
                ['bi-clipboard-data','var(--warning)','Laporan Stok','Pantau stok barang, sisa, terjual, dan notifikasi otomatis saat stok hampir habis.'],
                ['bi-clock-history','var(--info)','Histori Pembeli','Lihat & hapus histori setiap transaksi pembeli. Stok dikembalikan otomatis saat hapus.'],
                ['bi-person-lock','#7b1fa2','Multi User','Setiap user hanya bisa lihat data miliknya sendiri. Aman & terpisah.'],
                ['bi-filter-circle','var(--danger)','Filter Tanggal','Filter data berdasarkan tanggal atau tampilkan semua data sekaligus.'],
            ];
            foreach($features as [$icon,$clr,$title,$desc]): ?>
            <div class="col-md-4">
                <div class="feature-card">
                    <i class="bi <?= $icon ?> feature-icon" style="color:<?= $clr ?>;"></i>
                    <h5 style="font-weight:800;margin-bottom:10px;"><?= $title ?></h5>
                    <p style="color:var(--text-muted);font-size:0.88rem;margin:0;"><?= $desc ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer style="background:linear-gradient(135deg,var(--navbar-from),var(--navbar-to));color:rgba(255,255,255,0.85);text-align:center;padding:20px;font-size:0.85rem;">
    &copy; 2026 SalesDaily — Sistem Informasi Laporan Penjualan Harian
</footer>

</body>
</html>
