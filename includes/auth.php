<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: dashboard.php?error=akses_ditolak');
        exit;
    }
}

function currentUser() {
    return [
        'id'   => $_SESSION['user_id'] ?? null,
        'nama' => $_SESSION['nama_lengkap'] ?? '',
        'role' => $_SESSION['role'] ?? '',
    ];
}

function noTransaksiBaru($pdo) {
    $today = date('Ymd');
    $stmt = $pdo->prepare("SELECT COUNT(*) AS jml FROM transaksi WHERE DATE(tanggal) = CURDATE()");
    $stmt->execute();
    $jml = $stmt->fetch()['jml'] + 1;
    return "TRX-{$today}-" . str_pad($jml, 4, '0', STR_PAD_LEFT);
}

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}
