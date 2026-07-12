<?php
require_once 'config/database.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Toko Inventaris</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css?v=2">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="tag" style="font-family:var(--font-data);color:var(--amber-dark);font-size:0.72rem;letter-spacing:0.1em;text-transform:uppercase;">Sistem Inventaris</div>
        <h1>Masuk ke HANAMARIFSYA</h1>
        <div class="auth-sub">Gunakan akun admin/kasir Anda untuk mengelola toko.</div>

        <?php if ($error): ?>
            <div class="alert alert-danger py-2 small"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="mb-3">
                <label class="form-label small">Username</label>
                <div class="input-icon-wrap">
                    <input type="text" name="username" class="form-control input-with-icon" placeholder="Nama pengguna" required autofocus>
                    <svg class="input-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" fill="currentColor"/>
                        <path d="M8 9c-3.31 0-6 1.79-6 4v1a1 1 0 0 0 1 1h10a1 1 0 0 0 1-1v-1c0-2.21-2.69-4-6-4Z" fill="currentColor"/>
                    </svg>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label small">Password</label>
                <div class="input-icon-wrap">
                    <input type="password" name="password" class="form-control input-with-icon" placeholder="Kata Sandi" required>
                    <svg class="input-icon" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.5 7V5a3.5 3.5 0 1 1 7 0v2" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="3" y="7" width="10" height="7" rx="1.5" fill="currentColor"/>
                        <circle cx="8" cy="10.2" r="0.9" fill="#EFEDE6"/>
                    </svg>
                </div>
            </div>
            <button type="submit" class="btn btn-amber w-100">Masuk</button>
        </form>
        <div class="text-center mt-4">
        <a href="index.php"
         class="btn btn-outline-success rounded-pill px-4 py-2 shadow-sm">
            <i class="bi bi-arrow-left-circle me-2"></i>
                Kembali ke Halaman Publik
         </a>
        </div>
        
    </div>
</div>
</body>
</html>
