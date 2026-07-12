<?php
// $active dipakai untuk menandai menu aktif di sidebar, contoh: $active = 'produk';
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>Toko Inventaris</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar no-print">
        <div class="brand">
            <div class="tag">Sistem Inventaris</div>
            <div class="brand-font" style="font-size:1.15rem;color:#fff;">HANAMARIFSYA</div>
        </div>
        <nav>
            <div class="nav-section">Utama</div>
            <a href="dashboard.php" class="nav-link <?= ($active ?? '') === 'dashboard' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2 me-1"></i> Dashboard
            </a>

            <div class="nav-section">Master Data</div>
            <a href="kategori.php" class="nav-link <?= ($active ?? '') === 'kategori' ? 'active' : '' ?>">
                <i class="bi bi-tags me-1"></i> Kategori
            </a>
            <a href="supplier.php" class="nav-link <?= ($active ?? '') === 'supplier' ? 'active' : '' ?>">
                <i class="bi bi-truck me-1"></i> Supplier
            </a>
            <a href="produk.php" class="nav-link <?= ($active ?? '') === 'produk' ? 'active' : '' ?>">
                <i class="bi bi-box-seam me-1"></i> Produk
            </a>
            <?php if ($user['role'] === 'admin'): ?>
            <a href="user.php" class="nav-link <?= ($active ?? '') === 'user' ? 'active' : '' ?>">
                <i class="bi bi-people me-1"></i> Pengguna
            </a>
            <?php endif; ?>

            <div class="nav-section">Transaksi</div>
            <a href="transaksi.php" class="nav-link <?= ($active ?? '') === 'transaksi' ? 'active' : '' ?>">
                <i class="bi bi-cart-check me-1"></i> Penjualan
            </a>
            <a href="laporan.php" class="nav-link <?= ($active ?? '') === 'laporan' ? 'active' : '' ?>">
                <i class="bi bi-bar-chart-line me-1"></i> Laporan
            </a>

            <div class="nav-section">Publik</div>
            <a href="index.php" target="_blank" class="nav-link">
                <i class="bi bi-shop-window me-1"></i> Lihat Katalog Publik
            </a>
        </nav>
        <div class="user-box">
            <div style="color:#fff;font-weight:500;"><?= htmlspecialchars($user['nama']) ?></div>
            <div style="color:#8A9490;text-transform:capitalize;"><?= htmlspecialchars($user['role']) ?></div>
            <a href="logout.php" class="d-inline-block mt-1"><i class="bi bi-box-arrow-right me-1"></i>Keluar</a>
        </div>
    </aside>

    <div class="main-content">
        <div class="topbar no-print">
            <h1 class="h5 mb-0"><?= htmlspecialchars($pageTitle ?? '') ?></h1>
            <div class="text-muted small"><?= date('l, d F Y') ?></div>
        </div>
        <div class="content-body">
