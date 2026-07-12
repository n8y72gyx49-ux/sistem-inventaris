<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Laporan Penjualan';
$active = 'laporan';

$tglMulai = $_GET['tgl_mulai'] ?? date('Y-m-01');
$tglSelesai = $_GET['tgl_selesai'] ?? date('Y-m-d');

$stmt = $pdo->prepare("
    SELECT t.*, u.nama_lengkap
    FROM transaksi t
    LEFT JOIN users u ON u.id = t.user_id
    WHERE DATE(t.tanggal) BETWEEN ? AND ?
    ORDER BY t.tanggal ASC
");
$stmt->execute([$tglMulai, $tglSelesai]);
$transaksiList = $stmt->fetchAll();

$totalPenjualan = array_sum(array_column($transaksiList, 'total_bayar'));
$jumlahTransaksi = count($transaksiList);

// Produk terlaris pada rentang tanggal
$stmt = $pdo->prepare("
    SELECT dt.nama_produk_snapshot, SUM(dt.jumlah) AS total_qty, SUM(dt.subtotal) AS total_omzet
    FROM detail_transaksi dt
    JOIN transaksi t ON t.id = dt.transaksi_id
    WHERE DATE(t.tanggal) BETWEEN ? AND ?
    GROUP BY dt.nama_produk_snapshot
    ORDER BY total_qty DESC
    LIMIT 5
");
$stmt->execute([$tglMulai, $tglSelesai]);
$produkTerlaris = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="panel mb-3 no-print">
    <div class="panel-body">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" class="form-control" value="<?= htmlspecialchars($tglMulai) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" class="form-control" value="<?= htmlspecialchars($tglSelesai) ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-amber w-100">Tampilkan</button>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-outline-secondary w-100" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
            </div>
        </form>
    </div>
</div>

<div class="print-area">
    <div class="mb-3 d-none d-print-block">
        <h4 class="mb-0">Laporan Penjualan - HANAMARIFSYA</h4>
        <div class="small text-muted">Periode: <?= date('d/m/Y', strtotime($tglMulai)) ?> s/d <?= date('d/m/Y', strtotime($tglSelesai)) ?></div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Jumlah Transaksi</div>
                <div class="stat-number"><?= $jumlahTransaksi ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card ok">
                <div class="stat-label">Total Penjualan</div>
                <div class="stat-number"><?= rupiah($totalPenjualan) ?></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Rata-rata / Transaksi</div>
                <div class="stat-number"><?= rupiah($jumlahTransaksi ? $totalPenjualan / $jumlahTransaksi : 0) ?></div>
            </div>
        </div>
    </div>

    <div class="panel mb-3">
        <div class="panel-head"><h2>Detail Transaksi</h2></div>
        <div class="panel-body p-0">
            <table class="table table-ledger mb-0">
                <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr></thead>
                <tbody>
                <?php if (!$transaksiList): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($transaksiList as $t): ?>
                    <tr>
                        <td class="kode"><?= htmlspecialchars($t['no_transaksi']) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($t['tanggal'])) ?></td>
                        <td><?= htmlspecialchars($t['nama_lengkap'] ?? '-') ?></td>
                        <td class="num"><?= rupiah($t['total_bayar']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="panel">
        <div class="panel-head"><h2>Produk Terlaris</h2></div>
        <div class="panel-body p-0">
            <table class="table table-ledger mb-0">
                <thead><tr><th>Produk</th><th>Total Terjual</th><th>Total Omzet</th></tr></thead>
                <tbody>
                <?php if (!$produkTerlaris): ?>
                    <tr><td colspan="3" class="text-center text-muted py-3">Belum ada data.</td></tr>
                <?php endif; ?>
                <?php foreach ($produkTerlaris as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nama_produk_snapshot']) ?></td>
                        <td class="num"><?= $p['total_qty'] ?></td>
                        <td class="num"><?= rupiah($p['total_omzet']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
