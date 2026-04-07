<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';

function page_header(string $title): void
{
    $user = current_user();
    $level = $user['level'] ?? null;
    $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
    if ($base === '.' || $base === '\\') {
        $base = '';
    }
    $homeHref = $base !== '' ? ($base . '/index.php') : 'index.php';
    $barangHref = $base !== '' ? ($base . '/barang.php') : 'barang.php';
    $supplierHref = $base !== '' ? ($base . '/supplier.php') : 'supplier.php';
    $masukHref = $base !== '' ? ($base . '/transaksi_masuk.php') : 'transaksi_masuk.php';
    $keluarHref = $base !== '' ? ($base . '/transaksi_keluar.php') : 'transaksi_keluar.php';
    $logoutHref = $base !== '' ? ($base . '/logout.php') : 'logout.php';
    $cssHref = $base !== '' ? ($base . '/public/css/style.css') : 'public/css/style.css';
    ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= htmlspecialchars($cssHref) ?>" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="<?= htmlspecialchars($homeHref) ?>">Sistem Gudang</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($homeHref) ?>">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($barangHref) ?>">Barang</a></li>
                <?php if ($level === 'Admin'): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($supplierHref) ?>">Supplier</a></li>
                <?php endif; ?>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($masukHref) ?>">Barang Masuk</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= htmlspecialchars($keluarHref) ?>">Barang Keluar</a></li>
            </ul>
            <?php if ($user): ?>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted small">Login sebagai <strong><?= htmlspecialchars($user['username'] ?? '') ?></strong> (<?= htmlspecialchars($level ?? '') ?>)</span>
                    <a class="btn btn-outline-primary btn-sm" href="<?= htmlspecialchars($logoutHref) ?>">Keluar</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>

<main class="container py-4">
    <div class="app-surface p-4">
<?php
}

function page_footer(): void
{
    ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
}

