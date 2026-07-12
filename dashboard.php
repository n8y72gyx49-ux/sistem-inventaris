<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Dashboard';
$active = 'dashboard';

$totalProduk = $pdo->query("SELECT COUNT(*) c FROM produk")->fetch()['c'];
$totalKategori = $pdo->query("SELECT COUNT(*) c FROM kategori")->fetch()['c'];
$totalSupplier = $pdo->query("SELECT COUNT(*) c FROM supplier")->fetch()['c'];

$trxHariIni = $pdo->query("SELECT COUNT(*) jml, COALESCE(SUM(total_bayar),0) total FROM transaksi WHERE DATE(tanggal) = CURDATE()")->fetch();

$stokMenipis = $pdo->query("SELECT * FROM produk WHERE stok <= stok_minimum ORDER BY stok ASC LIMIT 8")->fetchAll();

$transaksiTerbaru = $pdo->query("SELECT t.*, u.nama_lengkap FROM transaksi t LEFT JOIN users u ON u.id = t.user_id ORDER BY t.tanggal DESC LIMIT 6")->fetchAll();

// Data penjualan 7 hari terakhir untuk chart
$chartLabels = [];
$chartData = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i day"));
    $chartLabels[] = date('d/m', strtotime($tgl));
    $stmt = $pdo->prepare("SELECT COALESCE(SUM(total_bayar),0) total FROM transaksi WHERE DATE(tanggal) = ?");
    $stmt->execute([$tgl]);
    $chartData[] = (float) $stmt->fetch()['total'];
}

require_once 'includes/header.php';
?>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="stat-label">Total Produk</div>
            <div class="stat-number"><?= $totalProduk ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card ok">
            <div class="stat-label">Kategori</div>
            <div class="stat-number"><?= $totalKategori ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card ok">
            <div class="stat-label">Supplier</div>
            <div class="stat-number"><?= $totalSupplier ?></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card <?= $stokMenipis ? 'warn' : '' ?>">
            <div class="stat-label">Stok Menipis</div>
            <div class="stat-number"><?= count($stokMenipis) ?></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Transaksi Hari Ini</div>
            <div class="stat-number"><?= $trxHariIni['jml'] ?></div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="stat-card">
            <div class="stat-label">Total Penjualan Hari Ini</div>
            <div class="stat-number"><?= rupiah($trxHariIni['total']) ?></div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel mb-3">
            <div class="panel-head">
                <h2>Penjualan 7 Hari Terakhir</h2>
            </div>
            <div class="panel-body">
                <canvas id="chartPenjualan" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head">
                <h2>Stok Menipis</h2>
                <a href="produk.php" class="small">Kelola produk &rarr;</a>
            </div>
            <div class="panel-body p-0">
                <table class="table table-ledger mb-0">
                    <thead><tr><th>Produk</th><th>Stok</th></tr></thead>
                    <tbody>
                    <?php if (!$stokMenipis): ?>
                        <tr><td colspan="2" class="text-center text-muted py-3">Semua stok aman.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($stokMenipis as $p): ?>
                        <tr>
                            <td><?= htmlspecialchars($p['nama_produk']) ?></td>
                            <td class="num"><span class="badge badge-stok-low"><?= $p['stok'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="panel mt-3">
    <div class="panel-head">
        <h2>Transaksi Terbaru</h2>
        <a href="transaksi.php" class="small">Lihat semua &rarr;</a>
    </div>
    <div class="panel-body p-0">
        <table class="table table-ledger mb-0">
            <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Kasir</th><th>Total</th></tr></thead>
            <tbody>
            <?php if (!$transaksiTerbaru): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi.</td></tr>
            <?php endif; ?>
            <?php foreach ($transaksiTerbaru as $t): ?>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartPenjualan'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($chartLabels) ?>,
        datasets: [{
            label: 'Total Penjualan (Rp)',
            data: <?= json_encode($chartData) ?>,
            backgroundColor: '#C69A2E'
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
