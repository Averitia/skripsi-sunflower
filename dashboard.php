<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Dashboard | Sistem Kasir Sunflower';

$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-t');

$summaryStmt = $pdo->prepare("SELECT COALESCE(SUM(grand_total),0) AS total_sales, COUNT(*) AS total_transactions FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) BETWEEN ? AND ?");
$summaryStmt->execute([$monthStart, $monthEnd]);
$summary = $summaryStmt->fetch();

$itemStmt = $pdo->prepare("SELECT COALESCE(SUM(ti.quantity),0) FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ?");
$itemStmt->execute([$monthStart, $monthEnd]);
$totalItemsSold = (int)$itemStmt->fetchColumn();

$lowStock = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1 AND current_stock <= minimum_stock")->fetchColumn();
$totalProducts = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();

$paymentStmt = $pdo->prepare("SELECT payment_method, COUNT(*) AS total_trx FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) BETWEEN ? AND ? GROUP BY payment_method ORDER BY total_trx DESC");
$paymentStmt->execute([$monthStart, $monthEnd]);
$paymentMethods = $paymentStmt->fetchAll();
$totalPaymentCount = 0;
foreach ($paymentMethods as $row) {
    $totalPaymentCount += (int)$row['total_trx'];
}
$chartColors = ['#df4f91', '#f59e0b', '#16a34a', '#2563eb'];
$segments = [];
$startDeg = 0;
if ($totalPaymentCount > 0) {
    foreach ($paymentMethods as $idx => $row) {
        $deg = ((int)$row['total_trx'] / $totalPaymentCount) * 360;
        $endDeg = $idx === count($paymentMethods) - 1 ? 360 : $startDeg + $deg;
        $color = $chartColors[$idx % count($chartColors)];
        $segments[] = $color . ' ' . round($startDeg, 2) . 'deg ' . round($endDeg, 2) . 'deg';
        $startDeg = $endDeg;
    }
}
$donutStyle = $totalPaymentCount > 0 ? 'background: conic-gradient(' . implode(', ', $segments) . ');' : 'background:#f3f4f6;';

$topStmt = $pdo->prepare("SELECT ti.product_name_snapshot, SUM(ti.quantity) AS total_qty FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ? GROUP BY ti.product_name_snapshot ORDER BY total_qty DESC LIMIT 5");
$topStmt->execute([$monthStart, $monthEnd]);
$topProducts = $topStmt->fetchAll();

$lowStockRows = $pdo->query("SELECT name, current_stock, minimum_stock, unit FROM products WHERE is_active = 1 AND current_stock <= minimum_stock ORDER BY current_stock ASC, name ASC LIMIT 5")->fetchAll();
$latest = $pdo->query("SELECT * FROM transactions ORDER BY transaction_date DESC, id DESC LIMIT 5")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <h1 class="page-title">Dashboard Toko</h1>
    <p class="page-subtitle">Ringkasan penjualan, pembayaran, stok, dan aktivitas terbaru Toko Bunga Sunflower.</p>

    <div class="mt-5">
        <a class="btn btn-primary action-card dashboard-main-action" href="pos.php">
            <span class="icon-box">🛒</span>
            <span><span class="action-title">Mulai Jualan</span><span class="action-sub">Buka halaman kasir untuk transaksi baru</span></span>
        </a>
    </div>
    
</section>

<section class="grid grid-4 mt-5">
    <div class="stat-card">
        <div class="stat-label">Total Penjualan Bulan Ini</div>
        <div class="stat-value"><?= rupiah($summary['total_sales'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Transaksi Bulan Ini</div>
        <div class="stat-value"><?= (int)($summary['total_transactions'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Barang Terjual Bulan Ini</div>
        <div class="stat-value"><?= (int)$totalItemsSold ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Stok Menipis</div>
        <div class="stat-value"><?= (int)$lowStock ?></div>
    </div>
</section>

<section class="grid grid-2 mt-5">
    <div class="card card-pad">
        <h2 class="section-title">Metode Pembayaran Bulan Ini</h2>
        <?php if (!$paymentMethods): ?>
            <div class="empty">Belum ada transaksi lunas bulan ini.</div>
        <?php else: ?>
            <div class="payment-chart-wrap">
                <div class="payment-donut" style="<?= e($donutStyle) ?>"><span><?= (int)$totalPaymentCount ?></span></div>
                <div class="payment-legend">
                    <?php foreach ($paymentMethods as $idx => $row): ?>
                        <div class="payment-legend-row">
                            <span class="payment-dot" style="background:<?= e($chartColors[$idx % count($chartColors)]) ?>"></span>
                            <strong><?= e($row['payment_method']) ?></strong>
                            <span><?= (int)$row['total_trx'] ?> transaksi</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="card card-pad">
        <h2 class="section-title">Produk Paling Laku Bulan Ini</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Barang</th><th>Terjual</th></tr></thead>
                <tbody>
                <?php if (!$topProducts): ?><tr><td colspan="2" class="text-muted">Belum ada produk terjual bulan ini.</td></tr><?php endif; ?>
                <?php foreach ($topProducts as $p): ?>
                    <tr>
                        <td><strong><?= e($p['product_name_snapshot']) ?></strong></td>
                        <td><?= (int)$p['total_qty'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="grid grid-2 mt-5">
    <div class="card card-pad">
        <h2 class="section-title">Barang Stok Menipis</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Barang</th><th>Stok</th><th>Minimum</th></tr></thead>
                <tbody>
                <?php if (!$lowStockRows): ?><tr><td colspan="3" class="text-muted">Tidak ada stok menipis.</td></tr><?php endif; ?>
                <?php foreach ($lowStockRows as $p): ?>
                    <tr>
                        <td><strong><?= e($p['name']) ?></strong></td>
                        <td><span class="badge badge-warning"><?= (int)$p['current_stock'] ?> <?= e($p['unit']) ?></span></td>
                        <td><?= (int)$p['minimum_stock'] ?> <?= e($p['unit']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-pad">
        <div class="inline-actions" style="justify-content:space-between;">
            <h2 class="section-title mb-0">Transaksi Terbaru</h2>
            <a class="btn btn-ghost btn-sm" href="transactions.php">Lihat Semua</a>
        </div>
        <div class="table-wrap mt-4">
            <table>
                <thead><tr><th>Nomor Nota</th><th>Total</th><th>Status</th></tr></thead>
                <tbody>
                <?php if (!$latest): ?><tr><td colspan="3" class="text-muted">Belum ada transaksi.</td></tr><?php endif; ?>
                <?php foreach ($latest as $trx): ?>
                    <tr>
                        <td><a href="receipt.php?id=<?= (int)$trx['id'] ?>"><strong><?= e($trx['receipt_number']) ?></strong></a><br><small class="text-muted"><?= e(date('d/m/Y H:i', strtotime($trx['transaction_date']))) ?></small></td>
                        <td><?= rupiah($trx['grand_total']) ?></td>
                        <td><span class="<?= status_badge_class($trx['payment_status']) ?>"><?= e($trx['payment_status']) ?></span></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
