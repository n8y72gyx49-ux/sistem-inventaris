<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireLogin();

$pageTitle = 'Kategori';
$active = 'kategori';
$msg = '';

// ==== Proses simpan (tambah / edit) ====
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $nama = trim($_POST['nama_kategori'] ?? '');
    $ket = trim($_POST['keterangan'] ?? '');

    if ($nama !== '') {
        if ($_POST['action'] === 'add') {
            $stmt = $pdo->prepare("INSERT INTO kategori (nama_kategori, keterangan) VALUES (?, ?)");
            $stmt->execute([$nama, $ket]);
        } elseif ($_POST['action'] === 'edit') {
            $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = ?, keterangan = ? WHERE id = ?");
            $stmt->execute([$nama, $ket, $_POST['id']]);
        }
    }
    header('Location: kategori.php');
    exit;
}

// ==== Proses hapus ====
if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM kategori WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header('Location: kategori.php');
    exit;
}

$data = $pdo->query("SELECT k.*, (SELECT COUNT(*) FROM produk p WHERE p.kategori_id = k.id) AS jml_produk FROM kategori k ORDER BY k.nama_kategori")->fetchAll();

require_once 'includes/header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h2>Daftar Kategori</h2>
        <button class="btn btn-amber btn-sm" data-bs-toggle="modal" data-bs-target="#modalKategori" onclick="bukaTambah()">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </button>
    </div>
    <div class="panel-body p-0">
        <table class="table table-ledger mb-0">
            <thead><tr><th>Nama Kategori</th><th>Keterangan</th><th>Jml Produk</th><th class="no-print">Aksi</th></tr></thead>
            <tbody>
            <?php if (!$data): ?>
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada kategori.</td></tr>
            <?php endif; ?>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['nama_kategori']) ?></td>
                    <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    <td class="num"><?= $row['jml_produk'] ?></td>
                    <td class="no-print">
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick='bukaEdit(<?= json_encode($row) ?>)'
                            data-bs-toggle="modal" data-bs-target="#modalKategori">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus kategori ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah/Edit -->
<div class="modal fade" id="modalKategori" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="formId">
                <div class="mb-3">
                    <label class="form-label small">Nama Kategori</label>
                    <input type="text" name="nama_kategori" id="formNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Keterangan</label>
                    <textarea name="keterangan" id="formKeterangan" class="form-control" rows="2"></textarea>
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
    document.getElementById('modalTitle').innerText = 'Tambah Kategori';
    document.getElementById('formAction').value = 'add';
    document.getElementById('formId').value = '';
    document.getElementById('formNama').value = '';
    document.getElementById('formKeterangan').value = '';
}
function bukaEdit(row) {
    document.getElementById('modalTitle').innerText = 'Edit Kategori';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value = row.id;
    document.getElementById('formNama').value = row.nama_kategori;
    document.getElementById('formKeterangan').value = row.keterangan ?? '';
}
</script>

<?php require_once 'includes/footer.php'; ?>
