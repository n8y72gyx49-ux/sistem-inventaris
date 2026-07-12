<?php
require_once 'config/database.php';

$search = trim($_GET['q'] ?? '');
$kategoriId = $_GET['kategori'] ?? '';
$sort = $_GET['sort'] ?? 'nama';

$sql = "SELECT p.*, k.nama_kategori FROM produk p LEFT JOIN kategori k ON k.id = p.kategori_id WHERE p.stok > 0";
$params = [];

if ($search !== '') {
    $sql .= " AND p.nama_produk LIKE ?";
    $params[] = "%$search%";
}
if ($kategoriId !== '') {
    $sql .= " AND p.kategori_id = ?";
    $params[] = $kategoriId;
}

switch ($sort) {
    case 'harga_asc':  $sql .= " ORDER BY p.harga_jual ASC"; break;
    case 'harga_desc': $sql .= " ORDER BY p.harga_jual DESC"; break;
    case 'terbaru':    $sql .= " ORDER BY p.created_at DESC"; break;
    default:           $sql .= " ORDER BY p.nama_produk ASC";
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produkList = $stmt->fetchAll();

$kategoriList = $pdo->query("
    SELECT k.*, (SELECT COUNT(*) FROM produk p WHERE p.kategori_id = k.id AND p.stok > 0) AS jml_produk
    FROM kategori k ORDER BY k.nama_kategori
")->fetchAll();

$totalProdukAktif = $pdo->query("SELECT COUNT(*) c FROM produk WHERE stok > 0")->fetch()['c'];
$totalKategori = count($kategoriList);
$totalSupplier = $pdo->query("SELECT COUNT(*) c FROM supplier")->fetch()['c'];

function rupiah($angka) {
    return 'Rp ' . number_format((float)$angka, 0, ',', '.');
}

function qs($overrides = []) {
    $current = $_GET;
    foreach ($overrides as $k => $v) {
        if ($v === null) { unset($current[$k]); } else { $current[$k] = $v; }
    }
    return htmlspecialchars('index.php?' . http_build_query($current));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HANAMARIFSYS - Katalog Produk</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css?v=2">
</head>
<body class="catalog-page">

<nav class="catalog-navbar">
    <div class="container d-flex align-items-center justify-content-between py-2">
        <a href="index.php" class="catalog-brand">
            <span class="brand-mark">TM</span>
            <span>HANAMARIFSYA</span>
        </a>
        <form method="GET" class="catalog-navbar-search d-none d-md-flex">
            <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategoriId) ?>">
            <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
            <i class="bi bi-search"></i>
            <input type="text" name="q" placeholder="Cari produk, mis. beras, sabun..." value="<?= htmlspecialchars($search) ?>">
        </form>
        <a href="login.php" class="btn btn-amber btn-sm">
            <i class="bi bi-box-arrow-in-right"></i> <span class="d-none d-sm-inline">Login</span>
        </a>
    </div>
</nav>

<div class="catalog-hero">
    <div class="hero-glow hero-glow-1"></div>
    <div class="hero-glow hero-glow-2"></div>
    <svg class="hero-grid" viewBox="0 0 100 100" preserveAspectRatio="none" width="100%" height="100%" style="position:absolute;inset:0;opacity:.5;pointer-events:none;"><defs><pattern id="grid" width="8" height="8" patternUnits="userSpaceOnUse"><path d="M 8 0 L 0 0 0 8" fill="none" stroke="rgba(198,154,46,0.12)" stroke-width="0.3"/></pattern></defs><rect width="100" height="100" fill="url(#grid)"/></svg>

    <div class="container position-relative">
        <div class="tag"><span class="dot"></span> Sistem Inventaris &middot; Live Stock</div>
        <h1>Belanja Kebutuhan Harian,<br>Stok Selalu Ter-update</h1>
        <p class="hero-sub">
            Sembako, minuman, alat tulis, dan kebutuhan rumah tangga dengan harga bersaing.
            Cek ketersediaan stok secara real-time langsung dari sistem toko kami.
        </p>

        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num"><?= $totalProdukAktif ?></div>
                <div class="hero-stat-label">Produk Tersedia</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num"><?= $totalKategori ?></div>
                <div class="hero-stat-label">Kategori</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num"><?= $totalSupplier ?></div>
                <div class="hero-stat-label">Supplier Mitra</div>
            </div>
        </div>
    </div>
</div>

<div class="container py-4">

    <form method="GET" class="catalog-mobile-search d-md-none mb-3">
        <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategoriId) ?>">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
        <div class="input-group">
            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
            <input type="text" name="q" class="form-control" placeholder="Cari produk..." value="<?= htmlspecialchars($search) ?>">
            <button class="btn btn-amber" type="submit">Cari</button>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <div class="category-pills">
            <a href="<?= qs(['kategori' => null]) ?>" class="pill <?= $kategoriId === '' ? 'active' : '' ?>">
                Semua
            </a>
            <?php foreach ($kategoriList as $k): ?>
                <a href="<?= qs(['kategori' => $k['id']]) ?>" class="pill <?= (string)$kategoriId === (string)$k['id'] ? 'active' : '' ?>">
                    <?= htmlspecialchars($k['nama_kategori']) ?>
                    <span class="pill-count"><?= $k['jml_produk'] ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <form method="GET" class="sort-select">
            <input type="hidden" name="q" value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategoriId) ?>">
            <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="nama" <?= $sort === 'nama' ? 'selected' : '' ?>>Nama A-Z</option>
                <option value="harga_asc" <?= $sort === 'harga_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                <option value="harga_desc" <?= $sort === 'harga_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                <option value="terbaru" <?= $sort === 'terbaru' ? 'selected' : '' ?>>Terbaru</option>
            </select>
        </form>
    </div>

    <?php if ($search !== ''): ?>
        <div class="mb-3 small text-muted">
            Menampilkan hasil untuk "<strong><?= htmlspecialchars($search) ?></strong>" &middot;
            <a href="<?= qs(['q' => null]) ?>">hapus pencarian</a>
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <?php if (!$produkList): ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-inboxes"></i>
                    <div class="fw-semibold mt-2">Produk tidak ditemukan</div>
                    <div class="small text-muted">Coba kata kunci lain atau reset filter kategori.</div>
                </div>
            </div>
        <?php endif; ?>
        <?php foreach ($produkList as $p):
            $stokRendah = $p['stok'] <= $p['stok_minimum'];
        ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="product-card"
                    role="button" tabindex="0"
                    data-nama="<?= htmlspecialchars($p['nama_produk'], ENT_QUOTES) ?>"
                    data-kategori="<?= htmlspecialchars($p['nama_kategori'] ?? 'Umum', ENT_QUOTES) ?>"
                    data-harga="<?= htmlspecialchars(rupiah($p['harga_jual'] ?? 0), ENT_QUOTES) ?>"
                    data-stok="<?= (int) $p['stok'] ?>"
                    data-kode="<?= htmlspecialchars($p['kode_produk'], ENT_QUOTES) ?>"
                    data-stok-rendah="<?= $stokRendah ? '1' : '0' ?>"
                    data-foto="<?= !empty($p['foto']) && file_exists('uploads/' . $p['foto']) ? htmlspecialchars('uploads/' . $p['foto'], ENT_QUOTES) : '' ?>"
                    onclick="bukaDetailProduk(this)"
                    onkeydown="if(event.key==='Enter') bukaDetailProduk(this)">
                    <div class="thumb">
                        <?php if (!empty($p['foto']) && file_exists('uploads/' . $p['foto'])): ?>
                            <img src="uploads/<?= htmlspecialchars($p['foto']) ?>" alt="<?= htmlspecialchars($p['nama_produk']) ?>">
                        <?php else: ?>
                            <i class="bi bi-box-seam placeholder-icon"></i>
                        <?php endif; ?>

                        <?php if ($stokRendah): ?>
                            <span class="stock-flag stock-flag-low">Stok Terbatas</span>
                        <?php else: ?>
                            <span class="stock-flag stock-flag-ok">Tersedia</span>
                        <?php endif; ?>
                    </div>
                    <div class="body">
                        <div class="kategori-tag"><?= htmlspecialchars($p['nama_kategori'] ?? 'Umum') ?></div>
                        <div class="product-name"><?= htmlspecialchars($p['nama_produk']) ?></div>
                        <div class="d-flex justify-content-between align-items-end mt-2">
                            <div class="harga"><?= rupiah($p['harga_jual'] ?? 0) ?></div>
                            <div class="stok-mini">
                                <i class="bi bi-box2"></i> <?= $p['stok'] ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Modal Detail Produk -->
<div class="product-modal-overlay" id="productModalOverlay" onclick="if(event.target===this) tutupDetailProduk()">
    <div class="product-modal">
        <button type="button" class="product-modal-close" onclick="tutupDetailProduk()">&times;</button>
        <div class="product-modal-thumb" id="pmThumb"></div>
        <div class="product-modal-body">
            <div class="kategori-tag" id="pmKategori"></div>
            <h3 id="pmNama"></h3>
            <div class="text-muted small mb-2" id="pmKode"></div>
            <div class="harga" id="pmHarga" style="font-size:1.4rem;"></div>
            <div class="d-flex align-items-center gap-2 mt-2">
                <span id="pmStokFlag"></span>
                <span class="stok-mini" id="pmStok"></span>
            </div>
            <hr style="border-color:rgba(255,255,255,0.08);">
            <div class="small" style="color:#B9C2BC;">
                Ingin membeli produk ini? Silakan datang langsung ke toko atau hubungi kasir kami —
                pembelian diproses langsung di kasir toko.
            </div>
        </div>
    </div>
</div>

<script>
function bukaDetailProduk(card) {
    const d = card.dataset;
    document.getElementById('pmKategori').textContent = d.kategori;
    document.getElementById('pmNama').textContent = d.nama;
    document.getElementById('pmKode').textContent = 'Kode: ' + d.kode;
    document.getElementById('pmHarga').textContent = d.harga;
    document.getElementById('pmStok').innerHTML = '<i class="bi bi-box2"></i> Stok: ' + d.stok;

    const flag = document.getElementById('pmStokFlag');
    if (d.stokRendah === '1') {
        flag.innerHTML = '<span class="stock-flag stock-flag-low" style="position:static;display:inline-block;">Stok Terbatas</span>';
    } else {
        flag.innerHTML = '<span class="stock-flag stock-flag-ok" style="position:static;display:inline-block;">Tersedia</span>';
    }

    const thumb = document.getElementById('pmThumb');
    if (d.foto) {
        thumb.innerHTML = '<img src="' + d.foto + '" alt="' + d.nama + '">';
    } else {
        thumb.innerHTML = '<i class="bi bi-box-seam placeholder-icon" style="font-size:3.5rem;"></i>';
    }

    document.getElementById('productModalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function tutupDetailProduk() {
    document.getElementById('productModalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') tutupDetailProduk();
});
</script>
    <div class="container">
        <div class="row gy-3">
            <div class="col-md-4">
                <div class="brand-font" style="color:#fff;font-size:1.1rem;">HANAMARIFSYA</div>
                <div class="small mt-1" style="color:#9aa39d;">Menyediakan kebutuhan harian dengan stok yang selalu diperbarui secara real-time.</div>
            </div>
            <div class="col-md-4">
                <div class="small text-uppercase fw-semibold mb-2" style="color:#C69A2E;letter-spacing:.08em;">Kategori</div>
                <?php foreach (array_slice($kategoriList, 0, 5) as $k): ?>
                    <div class="small mb-1"><a href="<?= qs(['kategori' => $k['id']]) ?>" style="color:#c9c6b8;text-decoration:none;"><?= htmlspecialchars($k['nama_kategori']) ?></a></div>
                <?php endforeach; ?>
            </div>
            <div class="col-md-4">
                <div class="small text-uppercase fw-semibold mb-2" style="color:#C69A2E;letter-spacing:.08em;">Akses</div>
                <a href="login.php" class="small d-block mb-1" style="color:#c9c6b8;text-decoration:none;">Login Admin/Kasir</a>
            </div>
        </div>
        <hr style="border-color:rgba(255,255,255,0.1);margin:1.25rem 0 1rem;">
        <div class="small text-center" style="color:#8A9490;">&copy; <?= date('Y') ?> HANAMARIFSYA . Semua hak dilindungi.</div>
    </div>
</footer>

</body>
</html>
