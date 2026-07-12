<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Supplier';
$active = 'supplier';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $nama = trim($_POST['nama_supplier'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $telp = trim($_POST['no_telepon'] ?? '');

    if ($nama !== '') {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO supplier (nama_supplier, alamat, no_telepon) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $alamat, $telp]);
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE supplier SET nama_supplier = ?, alamat = ?, no_telepon = ? WHERE id = ?");
            $stmt->execute([$nama, $alamat, $telp, $_POST['id']]);
        }
    }
    header('Location: supplier.php');
    exit;
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM supplier WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: supplier.php');
    exit;
}

$data = $pdo->query("SELECT * FROM supplier ORDER BY nama_supplier")->fetchAll();

require_once 'includes/header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h2>Daftar Supplier</h2>
        <button class="btn btn-amber btn-sm" data-bs-toggle="modal" data-bs-target="#modalSupplier" onclick="bukaTambah()">
            <i class="bi bi-plus-lg"></i> Tambah Supplier
        </button>
    </div>
    <div class="panel-body p-0">
        <table class="table table-ledger mb-0">
            <thead><tr><th>Nama Supplier</th><th>Alamat</th><th>No. Telepon</th><th class="no-print">Aksi</th></tr></thead>
            <tbody>
            <?php if (!$data): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada supplier.</td></tr>
            <?php endif; ?>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_supplier']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td class="data"><?= htmlspecialchars($row['no_telepon']) ?></td>
                    <td class="no-print">
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick='bukaEdit(<?= json_encode($row) ?>)'
                            data-bs-toggle="modal" data-bs-target="#modalSupplier">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus supplier ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalSupplier" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="formId">
                <div class="mb-3">
                    <label class="form-label small">Nama Supplier</label>
                    <input type="text" name="nama_supplier" id="formNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Alamat</label>
                    <textarea name="alamat" id="formAlamat" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label small">No. Telepon</label>
                    <input type="text" name="no_telepon" id="formTelp" class="form-control">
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
    document.getElementById('modalTitle').innerText = 'Tambah Supplier';
    document.getElementById('formAction').value = 'add';
    document.getElementById('formId').value = '';
    document.getElementById('formNama').value = '';
    document.getElementById('formAlamat').value = '';
    document.getElementById('formTelp').value = '';
}
function bukaEdit(row) {
    document.getElementById('modalTitle').innerText = 'Edit Supplier';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value = row.id;
    document.getElementById('formNama').value = row.nama_supplier;
    document.getElementById('formAlamat').value = row.alamat ?? '';
    document.getElementById('formTelp').value = row.no_telepon ?? '';
}
</script>

<?php require_once 'includes/footer.php'; ?>
