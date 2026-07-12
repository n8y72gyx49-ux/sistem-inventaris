<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Transaksi Penjualan';
$active = 'transaksi';
$error = '';

// ==== Simpan transaksi baru ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'simpan') {
    $items = json_decode($_POST['items_json'] ?? '[]', true);
    $uangBayar = (float) $_POST['uang_bayar'];

    if (empty($items)) {
        $error = 'Keranjang masih kosong.';
    } else {
        try {
            $pdo->beginTransaction();

            $total = 0;
            foreach ($items as $it) {
                $total += (float)$it['harga'] * (int)$it['qty'];
            }

            if ($uangBayar < $total) {
                throw new Exception('Uang bayar kurang dari total belanja.');
            }

            $noTransaksi = noTransaksiBaru($pdo);
            $stmt = $pdo->prepare("INSERT INTO transaksi (no_transaksi, tanggal, user_id, total_bayar, uang_bayar, kembalian) VALUES (?, NOW(), ?, ?, ?, ?)");
            $stmt->execute([$noTransaksi, $_SESSION['user_id'], $total, $uangBayar, $uangBayar - $total]);
            $transaksiId = $pdo->lastInsertId();

            foreach ($items as $it) {
                $produkId = (int) $it['id'];
                $qty = (int) $it['qty'];
                $harga = (float) $it['harga'];
                $subtotal = $qty * $harga;

                // Cek & kurangi stok
                $stmt = $pdo->prepare("SELECT stok, nama_produk FROM produk WHERE id = ? FOR UPDATE");
                $stmt->execute([$produkId]);
                $produk = $stmt->fetch();
                if (!$produk || $produk['stok'] < $qty) {
                    throw new Exception('Stok tidak cukup untuk produk: ' . ($produk['nama_produk'] ?? $produkId));
                }

                $stmt = $pdo->prepare("UPDATE produk SET stok = stok - ? WHERE id = ?");
                $stmt->execute([$qty, $produkId]);

                $stmt = $pdo->prepare("INSERT INTO detail_transaksi (transaksi_id, produk_id, nama_produk_snapshot, jumlah, harga_satuan, subtotal) VALUES (?,?,?,?,?,?)");
                $stmt->execute([$transaksiId, $produkId, $produk['nama_produk'], $qty, $harga, $subtotal]);
            }

            $pdo->commit();
            header('Location: transaksi_detail.php?id=' . $transaksiId . '&baru=1');
            exit;
        } catch (Exception $e) {
            $pdo->rollBack();
            $error = $e->getMessage();
        }
    }
}

$produkList = $pdo->query("SELECT id, kode_produk, nama_produk, harga_jual, stok FROM produk WHERE stok > 0 ORDER BY nama_produk")->fetchAll();
$riwayat = $pdo->query("SELECT t.*, u.nama_lengkap FROM transaksi t LEFT JOIN users u ON u.id = t.user_id ORDER BY t.tanggal DESC LIMIT 30")->fetchAll();

require_once 'includes/header.php';
?>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="panel">
            <div class="panel-head">
                <h2>Transaksi Baru</h2>
            </div>
            <div class="panel-body">
                <div class="mb-3">
                    <label class="form-label small">Pilih Produk</label>
                    <div class="input-group">
                        <select id="selectProduk" class="form-select">
                            <option value="">- Pilih produk -</option>
                            <?php foreach ($produkList as $p): ?>
                                <option value="<?= $p['id'] ?>"
                                    data-nama="<?= htmlspecialchars($p['nama_produk']) ?>"
                                    data-harga="<?= $p['harga_jual'] ?>"
                                    data-stok="<?= $p['stok'] ?>">
                                    <?= htmlspecialchars($p['kode_produk'] . ' - ' . $p['nama_produk']) ?> (stok: <?= $p['stok'] ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" id="inputQty" class="form-control" style="max-width:90px;" value="1" min="1">
                        <button class="btn btn-amber" id="btnTambahItem" type="button">Tambah</button>
                    </div>
                </div>

                <table class="table table-ledger" id="tableKeranjang">
                    <thead>
                        <tr><th>Produk</th><th>Qty</th><th>Harga</th><th>Subtotal</th><th></th></tr>
                    </thead>
                    <tbody id="bodyKeranjang">
                        <tr id="rowEmpty"><td colspan="5" class="text-center text-muted py-3">Keranjang kosong.</td></tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end fw-semibold">Total</td>
                            <td class="num fw-semibold" id="totalBelanja">Rp 0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <form method="POST" id="formTransaksi">
                    <input type="hidden" name="action" value="simpan">
                    <input type="hidden" name="items_json" id="itemsJson">
                    <div class="row g-2 align-items-end">
                        <div class="col-md-6">
                            <label class="form-label small">Uang Bayar</label>
                            <input type="number" step="0.01" name="uang_bayar" id="inputBayar" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-amber w-100">Simpan Transaksi</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="panel">
            <div class="panel-head">
                <h2>Riwayat Transaksi</h2>
                <a href="laporan.php" class="small">Laporan lengkap &rarr;</a>
            </div>
            <div class="panel-body p-0" style="max-height:520px; overflow:auto;">
                <table class="table table-ledger mb-0">
                    <thead><tr><th>No Transaksi</th><th>Tanggal</th><th>Total</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($riwayat as $t): ?>
                        <tr>
                            <td class="kode"><?= htmlspecialchars($t['no_transaksi']) ?></td>
                            <td><?= date('d/m/y H:i', strtotime($t['tanggal'])) ?></td>
                            <td class="num"><?= rupiah($t['total_bayar']) ?></td>
                            <td><a href="transaksi_detail.php?id=<?= $t['id'] ?>" class="small">Detail</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
let keranjang = [];

function formatRupiah(angka) {
    return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function renderKeranjang() {
    const body = document.getElementById('bodyKeranjang');
    body.innerHTML = '';
    if (keranjang.length === 0) {
        body.innerHTML = '<tr id="rowEmpty"><td colspan="5" class="text-center text-muted py-3">Keranjang kosong.</td></tr>';
    } else {
        keranjang.forEach((item, idx) => {
            const subtotal = item.qty * item.harga;
            body.innerHTML += `
                <tr>
                    <td>${item.nama}</td>
                    <td class="num">${item.qty}</td>
                    <td class="num">${formatRupiah(item.harga)}</td>
                    <td class="num">${formatRupiah(subtotal)}</td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger" onclick="hapusItem(${idx})"><i class="bi bi-x"></i></button></td>
                </tr>
            `;
        });
    }
    const total = keranjang.reduce((s, i) => s + (i.qty * i.harga), 0);
    document.getElementById('totalBelanja').textContent = formatRupiah(total);
    document.getElementById('itemsJson').value = JSON.stringify(keranjang);
}

function hapusItem(idx) {
    keranjang.splice(idx, 1);
    renderKeranjang();
}

document.getElementById('btnTambahItem').addEventListener('click', function () {
    const select = document.getElementById('selectProduk');
    const opt = select.options[select.selectedIndex];
    const id = select.value;
    const qty = parseInt(document.getElementById('inputQty').value) || 1;
    if (!id) { alert('Pilih produk terlebih dahulu.'); return; }

    const stokTersedia = parseInt(opt.dataset.stok);
    const sudahAda = keranjang.find(i => i.id == id);
    const qtyTerpakai = sudahAda ? sudahAda.qty : 0;

    if (qty + qtyTerpakai > stokTersedia) {
        alert('Jumlah melebihi stok tersedia (' + stokTersedia + ').');
        return;
    }

    if (sudahAda) {
        sudahAda.qty += qty;
    } else {
        keranjang.push({
            id: id,
            nama: opt.dataset.nama,
            harga: parseFloat(opt.dataset.harga),
            qty: qty
        });
    }
    renderKeranjang();
});

document.getElementById('formTransaksi').addEventListener('submit', function (e) {
    if (keranjang.length === 0) {
        e.preventDefault();
        alert('Keranjang masih kosong.');
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>
