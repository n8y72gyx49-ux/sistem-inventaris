<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Produk';
$active = 'produk';

// ==== Simpan (tambah/edit) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $kode = trim($_POST['kode_produk']);
    $nama = trim($_POST['nama_produk']);
    $kategoriId = $_POST['kategori_id'] ?: null;
    $supplierId = $_POST['supplier_id'] ?: null;
    $hargaBeli = (float) $_POST['harga_beli'];
    $hargaJual = (float) $_POST['harga_jual'];
    $stok = (int) $_POST['stok'];
    $stokMin = (int) $_POST['stok_minimum'];

    $foto = $_POST['foto_lama'] ?? null;
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $namaFile = 'produk_' . time() . '_' . rand(100, 999) . '.' . $ext;
        if (move_uploaded_file($_FILES['foto']['tmp_name'], 'uploads/' . $namaFile)) {
            $foto = $namaFile;
        }
    }

    if ($_POST['action'] === 'add') {
        $stmt = $pdo->prepare("INSERT INTO produk (kode_produk, nama_produk, kategori_id, supplier_id, harga_beli, harga_jual, stok, stok_minimum, foto) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->execute([$kode, $nama, $kategoriId, $supplierId, $hargaBeli, $hargaJual, $stok, $stokMin, $foto]);
    } elseif ($_POST['action'] === 'edit') {
        $stmt = $pdo->prepare("UPDATE produk SET kode_produk=?, nama_produk=?, kategori_id=?, supplier_id=?, harga_beli=?, harga_jual=?, stok=?, stok_minimum=?, foto=? WHERE id=?");
        $stmt->execute([$kode, $nama, $kategoriId, $supplierId, $hargaBeli, $hargaJual, $stok, $stokMin, $foto, $_POST['id']]);
    }
    header('Location: produk.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM produk WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: produk.php');
    exit;
}

$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
$supplierList = $pdo->query("SELECT * FROM supplier ORDER BY nama_supplier")->fetchAll();

$search = trim($_GET['q'] ?? '');
if ($search !== '') {
    $stmt = $pdo->prepare("SELECT p.*, k.nama_kategori, s.nama_supplier FROM produk p
        LEFT JOIN kategori k ON k.id = p.kategori_id
        LEFT JOIN supplier s ON s.id = p.supplier_id
        WHERE p.nama_produk LIKE ? OR p.kode_produk LIKE ?
        ORDER BY p.nama_produk");
    $stmt->execute(["%$search%", "%$search%"]);
    $data = $stmt->fetchAll();
} else {
    $data = $pdo->query("SELECT p.*, k.nama_kategori, s.nama_supplier FROM produk p
        LEFT JOIN kategori k ON k.id = p.kategori_id
        LEFT JOIN supplier s ON s.id = p.supplier_id
        ORDER BY p.nama_produk")->fetchAll();
}

require_once 'includes/header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h2>Daftar Produk</h2>
        <div class="d-flex gap-2">
            <form class="d-flex" method="GET">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
            </form>
            <button class="btn btn-amber btn-sm text-nowrap" data-bs-toggle="modal" data-bs-target="#modalProduk" onclick="bukaTambah()">
                <i class="bi bi-plus-lg"></i> Tambah
            </button>
        </div>
    </div>
    <div class="panel-body p-0">
        <table class="table table-ledger mb-0">
            <thead><tr>
                <th>Kode</th><th>Nama Produk</th><th>Kategori</th><th>Supplier</th>
                <th>Harga Beli</th><th>Harga Jual</th><th>Stok</th><th class="no-print">Aksi</th>
            </tr></thead>
            <tbody>
            <?php if (!$data): ?>
                <tr><td colspan="8" class="text-center text-muted py-3">Produk tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td class="kode"><?= htmlspecialchars($row['kode_produk']) ?></td>
                    <td><?= htmlspecialchars($row['nama_produk']) ?></td>
                    <td><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['nama_supplier'] ?? '-') ?></td>
                    <td class="num"><?= rupiah($row['harga_beli']) ?></td>
                    <td class="num"><?= rupiah($row['harga_jual']) ?></td>
                    <td class="num">
                        <span class="badge <?= $row['stok'] <= $row['stok_minimum'] ? 'badge-stok-low' : 'badge-stok-ok' ?>">
                            <?= $row['stok'] ?>
                        </span>
                    </td>
                    <td class="no-print">
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick='bukaEdit(<?= json_encode($row) ?>)'
                            data-bs-toggle="modal" data-bs-target="#modalProduk">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus produk ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalProduk" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content" enctype="multipart/form-data">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="formId">
                <input type="hidden" name="foto_lama" id="formFotoLama">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small">Kode Produk</label>
                        <input type="text" name="kode_produk" id="formKode" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Nama Produk</label>
                        <input type="text" name="nama_produk" id="formNama" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Kategori</label>
                        <select name="kategori_id" id="formKategori" class="form-select">
                            <option value="">- Pilih Kategori -</option>
                            <?php foreach ($kategoriList as $k): ?>
                                <option value="<?= $k['id'] ?>"><?= htmlspecialchars($k['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">Supplier</label>
                        <select name="supplier_id" id="formSupplier" class="form-select">
                            <option value="">- Pilih Supplier -</option>
                            <?php foreach ($supplierList as $s): ?>
                                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['nama_supplier']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Harga Beli</label>
                        <input type="number" step="0.01" name="harga_beli" id="formHargaBeli" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Harga Jual</label>
                        <input type="number" step="0.01" name="harga_jual" id="formHargaJual" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Stok</label>
                        <input type="number" name="stok" id="formStok" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small">Stok Min.</label>
                        <input type="number" name="stok_minimum" id="formStokMin" class="form-control" value="10" required>
                    </div>
                    <div class="col-md-12">
                        <label class="form-label small">Foto Produk (opsional)</label>
                        <input type="file" name="foto" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-amber">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaTambah() {
    document.getElementById('modalTitle').innerText = 'Tambah Produk';
    document.getElementById('formAction').value = 'add';
    ['formId','formKode','formNama','formHargaBeli','formHargaJual','formStok','formFotoLama'].forEach(id => document.getElementById(id).value = '');
    document.getElementById('formStokMin').value = 10;
    document.getElementById('formKategori').value = '';
    document.getElementById('formSupplier').value = '';
}
function bukaEdit(row) {
    document.getElementById('modalTitle').innerText = 'Edit Produk';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value = row.id;
    document.getElementById('formKode').value = row.kode_produk;
    document.getElementById('formNama').value = row.nama_produk;
    document.getElementById('formKategori').value = row.kategori_id ?? '';
    document.getElementById('formSupplier').value = row.supplier_id ?? '';
    document.getElementById('formHargaBeli').value = row.harga_beli;
    document.getElementById('formHargaJual').value = row.harga_jual;
    document.getElementById('formStok').value = row.stok;
    document.getElementById('formStokMin').value = row.stok_minimum;
    document.getElementById('formFotoLama').value = row.foto ?? '';
}
</script>

<?php require_once 'includes/footer.php'; ?>
