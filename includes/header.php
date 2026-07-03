<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Sistem Kasir Toko Bunga Sunflower';
}
$user = current_user();
$flash = get_flash();
$currentPage = basename($_SERVER['PHP_SELF']);
function nav_active($file) {
    return basename($_SERVER['PHP_SELF']) === $file ? 'active' : '';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body class="app-bg">
<?php if ($user): ?>
<header class="topbar no-print">
    <div class="topbar-inner">
        <a class="brand" href="dashboard.php" aria-label="Dashboard">
            <span class="brand-mark">🌻</span>
            <span>
                <strong>Toko Bunga Sunflower</strong>
                <small>Sistem Kasir & Stok</small>
            </span>
        </a>
        <div class="user-box">
            <span>Halo, <?= e($user['name']) ?></span>
            <a class="btn btn-ghost btn-sm" href="logout.php">Keluar</a>
        </div>
    </div>
</header>

<div class="layout">
    <aside class="sidebar no-print">
        <nav class="menu">
            <a class="<?= nav_active('dashboard.php') ?>" href="dashboard.php"><span>📊</span> Dashboard</a>
            <a class="<?= nav_active('pos.php') ?>" href="pos.php"><span>🛒</span> Kasir</a>
            <a class="<?= nav_active('products.php') ?>" href="products.php"><span>📦</span> Barang dan Stok</a>
            <a class="<?= nav_active('inventory.php') ?>" href="inventory.php"><span>📋</span> Inventory Barang</a>
            <a class="<?= nav_active('stock_in.php') ?>" href="stock_in.php"><span>➕</span> Stok Masuk</a>
            <a class="<?= nav_active('stock_adjust.php') ?>" href="stock_adjust.php"><span>📝</span> Koreksi Stok</a>
            <a class="<?= nav_active('transactions.php') ?>" href="transactions.php"><span>🧾</span> Nota Penjualan</a>
            <a class="<?= nav_active('reports.php') ?>" href="reports.php"><span>📊</span> Laporan Penjualan</a>
        </nav>
    </aside>
    <main class="content">
<?php else: ?>
<main class="login-wrap">
<?php endif; ?>

<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?> no-print">
        <?= e($flash['message']) ?>
    </div>
<?php endif; ?>
