<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Detail Transaksi';
$active = 'transaksi';

$id = $_GET['id'] ?? 0;
$stmt = $pdo->prepare("SELECT t.*, u.nama_lengkap FROM transaksi t LEFT JOIN users u ON u.id = t.user_id WHERE t.id = ?");
$stmt->execute([$id]);
$transaksi = $stmt->fetch();

if (!$transaksi) {
    die('Transaksi tidak ditemukan.');
}

$stmt = $pdo->prepare("SELECT * FROM detail_transaksi WHERE transaksi_id = ?");
$stmt->execute([$id]);
$items = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<?php if (isset($_GET['baru'])): ?>
    <div class="alert alert-success no-print">Transaksi berhasil disimpan.</div>
<?php endif; ?>

<div class="panel print-area">
    <div class="panel-head">
        <h2>Struk Transaksi</h2>
        <button class="btn btn-amber btn-sm no-print" onclick="window.print()">
            <i class="bi bi-printer"></i> Print
        </button>
    </div>
    <div class="panel-body">
        <div class="mb-3">
            <div><strong>HANAMARIFSYA</strong> - Struk Penjualan</div>
            <div class="small text-muted">No. Transaksi: <span class="kode"><?= htmlspecialchars($transaksi['no_transaksi']) ?></span></div>
            <div class="small text-muted">Tanggal: <?= date('d/m/Y H:i', strtotime($transaksi['tanggal'])) ?></div>
            <div class="small text-muted">Kasir: <?= htmlspecialchars($transaksi['nama_lengkap'] ?? '-') ?></div>
        </div>

        <table class="table table-ledger">
            <thead><tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?= htmlspecialchars($it['nama_produk_snapshot']) ?></td>
                    <td class="num"><?= $it['jumlah'] ?></td>
                    <td class="num"><?= rupiah($it['harga_satuan']) ?></td>
                    <td class="num"><?= rupiah($it['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><td colspan="3" class="text-end fw-semibold">Total</td><td class="num fw-semibold"><?= rupiah($transaksi['total_bayar']) ?></td></tr>
                <tr><td colspan="3" class="text-end">Uang Bayar</td><td class="num"><?= rupiah($transaksi['uang_bayar']) ?></td></tr>
                <tr><td colspan="3" class="text-end">Kembalian</td><td class="num"><?= rupiah($transaksi['kembalian']) ?></td></tr>
            </tfoot>
        </table>

        <div class="text-center text-muted small mt-3">Terima kasih atas kunjungan Anda.</div>
    </div>
</div>

<a href="transaksi.php" class="btn btn-outline-secondary btn-sm mt-3 no-print">&larr; Kembali</a>

<?php require_once 'includes/footer.php'; ?>
