<?php
require_once 'config/database.php';
require_once 'includes/auth.php';
requireAdmin();

$pageTitle = 'Pengguna';
$active = 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $username = trim($_POST['username']);
    $nama = trim($_POST['nama_lengkap']);
    $role = $_POST['role'];
    $password = $_POST['password'] ?? '';

    if ($_POST['action'] === 'add') {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (?,?,?,?)");
        $stmt->execute([$username, $hash, $nama, $role]);
    } elseif ($_POST['action'] === 'edit') {
        if ($password !== '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET username=?, nama_lengkap=?, role=?, password=? WHERE id=?");
            $stmt->execute([$username, $nama, $role, $hash, $_POST['id']]);
        } else {
            $stmt = $pdo->prepare("UPDATE users SET username=?, nama_lengkap=?, role=? WHERE id=?");
            $stmt->execute([$username, $nama, $role, $_POST['id']]);
        }
    }
    header('Location: user.php');
    exit;
}

if (isset($_GET['delete'])) {
    if ((int)$_GET['delete'] !== (int)$_SESSION['user_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$_GET['delete']]);
    }
    header('Location: user.php');
    exit;
}

$data = $pdo->query("SELECT * FROM users ORDER BY nama_lengkap")->fetchAll();

require_once 'includes/header.php';
?>

<div class="panel">
    <div class="panel-head">
        <h2>Daftar Pengguna</h2>
        <button class="btn btn-amber btn-sm" data-bs-toggle="modal" data-bs-target="#modalUser" onclick="bukaTambah()">
            <i class="bi bi-plus-lg"></i> Tambah Pengguna
        </button>
    </div>
    <div class="panel-body p-0">
        <table class="table table-ledger mb-0">
            <thead><tr><th>Username</th><th>Nama Lengkap</th><th>Role</th><th class="no-print">Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($data as $row): ?>
                <tr>
                    <td class="kode"><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td class="text-capitalize"><?= htmlspecialchars($row['role']) ?></td>
                    <td class="no-print">
                        <button class="btn btn-sm btn-outline-secondary"
                            onclick='bukaEdit(<?= json_encode($row) ?>)'
                            data-bs-toggle="modal" data-bs-target="#modalUser">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <?php if ((int)$row['id'] !== (int)$_SESSION['user_id']): ?>
                        <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger"
                           onclick="return confirm('Hapus pengguna ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" id="formAction" value="add">
                <input type="hidden" name="id" id="formId">
                <div class="mb-3">
                    <label class="form-label small">Username</label>
                    <input type="text" name="username" id="formUsername" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="formNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Role</label>
                    <select name="role" id="formRole" class="form-select">
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small">Password <span id="passHint" class="text-muted"></span></label>
                    <input type="password" name="password" id="formPassword" class="form-control">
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
    document.getElementById('modalTitle').innerText = 'Tambah Pengguna';
    document.getElementById('formAction').value = 'add';
    document.getElementById('formId').value = '';
    document.getElementById('formUsername').value = '';
    document.getElementById('formNama').value = '';
    document.getElementById('formRole').value = 'kasir';
    document.getElementById('formPassword').value = '';
    document.getElementById('formPassword').required = true;
    document.getElementById('passHint').innerText = '';
}
function bukaEdit(row) {
    document.getElementById('modalTitle').innerText = 'Edit Pengguna';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formId').value = row.id;
    document.getElementById('formUsername').value = row.username;
    document.getElementById('formNama').value = row.nama_lengkap;
    document.getElementById('formRole').value = row.role;
    document.getElementById('formPassword').value = '';
    document.getElementById('formPassword').required = false;
    document.getElementById('passHint').innerText = '(kosongkan jika tidak diubah)';
}
</script>

<?php require_once 'includes/footer.php'; ?>
