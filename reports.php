<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Laporan Penjualan | Sistem Kasir Sunflower';

$period = $_GET['period'] ?? 'month';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

if ($period === 'today') {
    $from = date('Y-m-d');
    $to = date('Y-m-d');
} elseif ($period === 'week') {
    $from = date('Y-m-d', strtotime('monday this week'));
    $to = date('Y-m-d', strtotime('sunday this week'));
} elseif ($period === 'month') {
    $from = date('Y-m-01');
    $to = date('Y-m-t');
} elseif ($period === 'all') {
    $from = '2000-01-01';
    $to = date('Y-m-d');
} elseif ($period === 'custom') {
    if ($from === '') $from = date('Y-m-d');
    if ($to === '') $to = date('Y-m-d');
} else {
    $period = 'month';
    $from = date('Y-m-01');
    $to = date('Y-m-t');
}

$summaryStmt = $pdo->prepare("SELECT COALESCE(SUM(grand_total),0) AS total_sales, COUNT(*) AS total_transactions, COALESCE(AVG(grand_total),0) AS avg_transaction FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) BETWEEN ? AND ?");
$summaryStmt->execute([$from, $to]);
$summary = $summaryStmt->fetch();

$itemStmt = $pdo->prepare("SELECT COALESCE(SUM(ti.quantity),0) FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ?");
$itemStmt->execute([$from, $to]);
$totalItemsSold = (int)$itemStmt->fetchColumn();

$topStmt = $pdo->prepare("SELECT ti.product_id, ti.product_name_snapshot, SUM(ti.quantity) AS total_qty, SUM(ti.subtotal) AS total_value FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ? GROUP BY ti.product_id, ti.product_name_snapshot ORDER BY total_qty DESC, total_value DESC LIMIT 8");
$topStmt->execute([$from, $to]);
$topProducts = $topStmt->fetchAll();

$unsoldStmt = $pdo->prepare("SELECT p.name, p.current_stock, p.unit FROM products p WHERE p.is_active = 1 AND p.id NOT IN (SELECT DISTINCT ti.product_id FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ? AND ti.product_id IS NOT NULL) ORDER BY p.name ASC LIMIT 8");
$unsoldStmt->execute([$from, $to]);
$unsoldProducts = $unsoldStmt->fetchAll();

$paymentStmt = $pdo->prepare("SELECT payment_method, COUNT(*) AS total_trx, COALESCE(SUM(grand_total),0) AS total_value FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) BETWEEN ? AND ? GROUP BY payment_method ORDER BY total_trx DESC, total_value DESC");
$paymentStmt->execute([$from, $to]);
$paymentMethods = $paymentStmt->fetchAll();
$bestPayment = $paymentMethods[0]['payment_method'] ?? '-';

$dailyStmt = $pdo->prepare("SELECT DATE(transaction_date) AS sale_date, COUNT(*) AS trx_count, COALESCE(SUM(grand_total),0) AS total_sales FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) BETWEEN ? AND ? GROUP BY DATE(transaction_date) ORDER BY sale_date DESC");
$dailyStmt->execute([$from, $to]);
$dailySales = $dailyStmt->fetchAll();

$latestStmt = $pdo->prepare("SELECT receipt_number, transaction_date, payment_method, grand_total FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) BETWEEN ? AND ? ORDER BY transaction_date DESC LIMIT 8");
$latestStmt->execute([$from, $to]);
$latestTransactions = $latestStmt->fetchAll();

$trackProductId = isset($_GET['track_product_id']) ? (int)$_GET['track_product_id'] : 0;
$productOptions = $pdo->query("SELECT id, name, current_stock, unit FROM products ORDER BY name ASC")->fetchAll();
$trackProduct = null;
$trackSalesSummary = ['total_qty' => 0, 'total_value' => 0, 'total_transactions' => 0];
$trackSalesRows = [];
$trackMovementRows = [];

if ($trackProductId > 0) {
    $productStmt = $pdo->prepare("SELECT id, name, current_stock, minimum_stock, unit FROM products WHERE id = ?");
    $productStmt->execute([$trackProductId]);
    $trackProduct = $productStmt->fetch();

    if ($trackProduct) {
        $trackSummaryStmt = $pdo->prepare("SELECT COALESCE(SUM(ti.quantity),0) AS total_qty, COALESCE(SUM(ti.subtotal),0) AS total_value, COUNT(DISTINCT t.id) AS total_transactions FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE ti.product_id = ? AND t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ?");
        $trackSummaryStmt->execute([$trackProductId, $from, $to]);
        $trackSalesSummary = $trackSummaryStmt->fetch() ?: $trackSalesSummary;

        $trackSalesStmt = $pdo->prepare("SELECT t.receipt_number, t.transaction_date, t.payment_method, t.payment_status, ti.product_name_snapshot, ti.unit_price_snapshot, ti.quantity, ti.subtotal FROM transaction_items ti JOIN transactions t ON t.id = ti.transaction_id WHERE ti.product_id = ? AND t.payment_status = 'Lunas' AND DATE(t.transaction_date) BETWEEN ? AND ? ORDER BY t.transaction_date DESC, t.id DESC");
        $trackSalesStmt->execute([$trackProductId, $from, $to]);
        $trackSalesRows = $trackSalesStmt->fetchAll();

        $trackMovementStmt = $pdo->prepare("SELECT sm.movement_type, sm.quantity, sm.stock_before, sm.stock_after, sm.note, sm.created_at, t.receipt_number, t.payment_status FROM stock_movements sm LEFT JOIN transactions t ON t.id = sm.reference_transaction_id WHERE sm.product_id = ? AND DATE(sm.created_at) BETWEEN ? AND ? ORDER BY sm.created_at DESC, sm.id DESC");
        $trackMovementStmt->execute([$trackProductId, $from, $to]);
        $trackMovementRows = $trackMovementStmt->fetchAll();
    }
}

$movementLabels = [
    'IN' => 'Stok Masuk',
    'OUT_SALE' => 'Penjualan',
    'ADJUSTMENT_IN' => 'Koreksi Masuk',
    'ADJUSTMENT_OUT' => 'Koreksi Keluar',
    'SET_STOCK' => 'Set Stok',
];

$lowStock = $pdo->query("SELECT name, current_stock, minimum_stock, unit FROM products WHERE is_active = 1 AND current_stock <= minimum_stock ORDER BY current_stock ASC, name ASC LIMIT 10")->fetchAll();

$paymentColors = [
    'Tunai' => '#df4f91',
    'QRIS Manual' => '#f59e0b',
    'Transfer Manual' => '#2563eb',
];
$totalPaymentCount = 0;
foreach ($paymentMethods as $row) {
    $totalPaymentCount += (int)$row['total_trx'];
}
$donutSegments = [];
$startDeg = 0;
foreach ($paymentMethods as $idx => $row) {
    $count = (int)$row['total_trx'];
    if ($totalPaymentCount <= 0 || $count <= 0) {
        continue;
    }
    $deg = ($count / $totalPaymentCount) * 360;
    $endDeg = $startDeg + $deg;
    $color = $paymentColors[$row['payment_method']] ?? ['#16a34a', '#7c3aed', '#0f766e'][$idx % 3];
    $donutSegments[] = $color . ' ' . round($startDeg, 2) . 'deg ' . round($endDeg, 2) . 'deg';
    $startDeg = $endDeg;
}
$donutStyle = $donutSegments ? implode(', ', $donutSegments) : '#f3f4f6 0deg 360deg';

$monthNames = [1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'];
$monthStart = date('Y-m-01', strtotime('-11 months'));
$monthlyStmt = $pdo->prepare("SELECT DATE_FORMAT(transaction_date, '%Y-%m') AS month_key, COALESCE(SUM(grand_total),0) AS total_sales, COUNT(*) AS trx_count FROM transactions WHERE payment_status = 'Lunas' AND DATE(transaction_date) >= ? GROUP BY DATE_FORMAT(transaction_date, '%Y-%m') ORDER BY month_key ASC");
$monthlyStmt->execute([$monthStart]);
$monthlyRows = [];
foreach ($monthlyStmt->fetchAll() as $row) {
    $monthlyRows[$row['month_key']] = $row;
}
$monthlySales = [];
for ($i = 11; $i >= 0; $i--) {
    $key = date('Y-m', strtotime('-' . $i . ' months'));
    $ts = strtotime($key . '-01');
    $monthlySales[] = [
        'month_key' => $key,
        'label' => $monthNames[(int)date('n', $ts)] . ' ' . date('Y', $ts),
        'total_sales' => (float)($monthlyRows[$key]['total_sales'] ?? 0),
        'trx_count' => (int)($monthlyRows[$key]['trx_count'] ?? 0),
    ];
}
$maxMonthlySales = 0;
foreach ($monthlySales as $row) {
    $maxMonthlySales = max($maxMonthlySales, (float)$row['total_sales']);
}

$lineChartWidth = 720;
$lineChartHeight = 260;
$lineChartPadX = 34;
$lineChartPadTop = 24;
$lineChartPadBottom = 52;
$lineChartInnerWidth = $lineChartWidth - ($lineChartPadX * 2);
$lineChartInnerHeight = $lineChartHeight - $lineChartPadTop - $lineChartPadBottom;
$linePoints = [];
$linePathParts = [];
$areaPathParts = [];
$monthlyCount = count($monthlySales);
foreach ($monthlySales as $idx => $row) {
    $x = $lineChartPadX + ($monthlyCount > 1 ? ($idx / ($monthlyCount - 1)) * $lineChartInnerWidth : $lineChartInnerWidth / 2);
    $ratio = $maxMonthlySales > 0 ? ((float)$row['total_sales'] / $maxMonthlySales) : 0;
    $y = $lineChartPadTop + $lineChartInnerHeight - ($ratio * $lineChartInnerHeight);
    $x = round($x, 2);
    $y = round($y, 2);
    $linePoints[] = [
        'x' => $x,
        'y' => $y,
        'label' => $row['label'],
        'total_sales' => (float)$row['total_sales'],
        'trx_count' => (int)$row['trx_count'],
    ];
    $linePathParts[] = ($idx === 0 ? 'M ' : 'L ') . $x . ' ' . $y;
}
$linePath = implode(' ', $linePathParts);
$areaPath = '';
if ($linePoints) {
    $baselineY = $lineChartHeight - $lineChartPadBottom;
    $areaPath = 'M ' . $linePoints[0]['x'] . ' ' . $baselineY . ' ' . $linePath . ' L ' . $linePoints[count($linePoints) - 1]['x'] . ' ' . $baselineY . ' Z';
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <h1 class="page-title">Laporan Penjualan</h1>
    <p class="page-subtitle">Pantau total penjualan, transaksi, barang paling laku, metode pembayaran, stok menipis, dan tracking pergerakan barang dalam satu halaman.</p>

    <form class="grid grid-4 mt-5" method="get" action="reports.php">
        <div class="form-row mb-0">
            <label>Periode</label>
            <select name="period" onchange="this.form.submit()">
                <option value="today" <?= $period === 'today' ? 'selected' : '' ?>>Hari ini</option>
                <option value="week" <?= $period === 'week' ? 'selected' : '' ?>>Minggu ini</option>
                <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>Bulan ini</option>
                <option value="all" <?= $period === 'all' ? 'selected' : '' ?>>Semua data</option>
                <option value="custom" <?= $period === 'custom' ? 'selected' : '' ?>>Pilih tanggal sendiri</option>
            </select>
        </div>
        <div class="form-row mb-0">
            <label>Dari</label>
            <input class="input" type="date" name="from" value="<?= e($from) ?>">
        </div>
        <div class="form-row mb-0">
            <label>Sampai</label>
            <input class="input" type="date" name="to" value="<?= e($to) ?>">
        </div>
        <div class="form-row mb-0" style="align-self:end;">
            <button class="btn btn-primary" type="submit">Tampilkan</button>
        </div>
    </form>
</section>

<section class="grid grid-4 mt-5">
    <div class="stat-card">
        <div class="stat-label">Total Penjualan Periode Ini</div>
        <div class="stat-value"><?= rupiah($summary['total_sales'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Transaksi Lunas</div>
        <div class="stat-value"><?= (int)($summary['total_transactions'] ?? 0) ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Barang Terjual</div>
        <div class="stat-value"><?= (int)$totalItemsSold ?></div>
    </div>
    <div class="stat-card">
        <div class="stat-label">Pembayaran Terbanyak</div>
        <div class="stat-value" style="font-size:22px;"><?= e($bestPayment) ?></div>
    </div>
</section>

<section class="grid grid-2 mt-5">
    <div class="card card-pad chart-card">
        <h2 class="section-title">Grafik Metode Pembayaran</h2>
        <p class="helper mb-4">Perbandingan metode pembayaran berdasarkan jumlah transaksi lunas pada periode yang dipilih.</p>
        <div class="donut-layout">
            <div class="donut-chart" style="background: conic-gradient(<?= e($donutStyle) ?>);">
                <div class="donut-hole">
                    <strong><?= (int)$totalPaymentCount ?></strong>
                    <span>Transaksi</span>
                </div>
            </div>
            <div class="chart-legend">
                <?php if (!$paymentMethods): ?>
                    <div class="empty mini-empty">Belum ada pembayaran lunas pada periode ini.</div>
                <?php endif; ?>
                <?php foreach ($paymentMethods as $idx => $row): ?>
                    <?php
                        $methodColor = $paymentColors[$row['payment_method']] ?? ['#16a34a', '#7c3aed', '#0f766e'][$idx % 3];
                        $percent = $totalPaymentCount > 0 ? round(((int)$row['total_trx'] / $totalPaymentCount) * 100) : 0;
                    ?>
                    <div class="legend-row">
                        <span class="legend-dot" style="background: <?= e($methodColor) ?>;"></span>
                        <div>
                            <strong><?= e($row['payment_method']) ?></strong>
                            <small><?= (int)$row['total_trx'] ?> transaksi · <?= $percent ?>%</small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div class="card card-pad chart-card">
        <h2 class="section-title">Grafik Total Penjualan Bulanan</h2>
        <p class="helper mb-4">Ringkasan total penjualan lunas selama 12 bulan terakhir.</p>

        <style>
            .monthly-line-chart {
                width: 100%;
                overflow-x: auto;
                padding: 6px 0 2px;
            }
            .monthly-line-chart svg {
                width: 100%;
                min-width: 620px;
                height: auto;
                display: block;
            }
            .line-grid { stroke: #f3ddea; stroke-width: 1; }
            .line-axis { stroke: #eadbe3; stroke-width: 1.4; }
            .line-area { fill: rgba(223, 79, 145, .11); }
            .line-main {
                fill: none;
                stroke: var(--primary);
                stroke-width: 4;
                stroke-linecap: round;
                stroke-linejoin: round;
            }
            .line-point {
                fill: #fff;
                stroke: var(--primary);
                stroke-width: 3;
            }
            .line-label {
                fill: var(--muted);
                font-size: 11px;
                font-weight: 800;
            }
            .line-value {
                fill: var(--text-strong);
                font-size: 11px;
                font-weight: 900;
            }
            .monthly-line-list {
                margin-top: 14px;
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
            .monthly-line-row {
                display: flex;
                justify-content: space-between;
                gap: 10px;
                padding: 9px 11px;
                border: 1px solid var(--line-soft);
                border-radius: 14px;
                background: #fffafd;
                font-size: 13px;
            }
            .monthly-line-row strong { color: var(--text-strong); }
            @media (max-width: 720px) {
                .monthly-line-list { grid-template-columns: 1fr; }
            }
        </style>

        <div class="monthly-line-chart" aria-label="Grafik garis total penjualan bulanan">
            <svg viewBox="0 0 <?= (int)$lineChartWidth ?> <?= (int)$lineChartHeight ?>" role="img" aria-label="Grafik garis total penjualan 12 bulan terakhir">
                <line class="line-axis" x1="<?= (int)$lineChartPadX ?>" y1="<?= (int)($lineChartHeight - $lineChartPadBottom) ?>" x2="<?= (int)($lineChartWidth - $lineChartPadX) ?>" y2="<?= (int)($lineChartHeight - $lineChartPadBottom) ?>"></line>
                <?php for ($g = 0; $g <= 3; $g++): ?>
                    <?php $gy = $lineChartPadTop + (($lineChartInnerHeight / 3) * $g); ?>
                    <line class="line-grid" x1="<?= (int)$lineChartPadX ?>" y1="<?= round($gy, 2) ?>" x2="<?= (int)($lineChartWidth - $lineChartPadX) ?>" y2="<?= round($gy, 2) ?>"></line>
                <?php endfor; ?>

                <?php if ($areaPath): ?>
                    <path class="line-area" d="<?= e($areaPath) ?>"></path>
                <?php endif; ?>
                <?php if ($linePath): ?>
                    <path class="line-main" d="<?= e($linePath) ?>"></path>
                <?php endif; ?>

                <?php foreach ($linePoints as $idx => $point): ?>
                    <circle class="line-point" cx="<?= e($point['x']) ?>" cy="<?= e($point['y']) ?>" r="5">
                        <title><?= e($point['label']) ?>: <?= e(rupiah($point['total_sales'])) ?></title>
                    </circle>
                    <?php if ($point['total_sales'] > 0): ?>
                        <text class="line-value" x="<?= e($point['x']) ?>" y="<?= e(max(14, $point['y'] - 11)) ?>" text-anchor="middle"><?= e(rupiah($point['total_sales'])) ?></text>
                    <?php endif; ?>
                    <text class="line-label" x="<?= e($point['x']) ?>" y="<?= (int)($lineChartHeight - 20) ?>" text-anchor="middle"><?= e(str_replace(' 20', "
20", $point['label'])) ?></text>
                <?php endforeach; ?>
            </svg>
        </div>

        <div class="monthly-line-list">
            <?php foreach ($monthlySales as $row): ?>
                <div class="monthly-line-row">
                    <span><?= e($row['label']) ?></span>
                    <strong><?= $row['total_sales'] > 0 ? e(rupiah($row['total_sales'])) : '-' ?></strong>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="grid grid-2 mt-5">
    <div class="card card-pad">
        <h2 class="section-title">Barang Paling Laku</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Barang</th><th>Terjual</th><th>Total</th></tr></thead>
                <tbody>
                <?php if (!$topProducts): ?><tr><td colspan="3" class="text-muted">Belum ada penjualan lunas pada periode ini.</td></tr><?php endif; ?>
                <?php foreach ($topProducts as $p): ?>
                    <tr>
                        <td>
                            <a href="reports.php?<?= e(http_build_query(['period' => $period, 'from' => $from, 'to' => $to, 'track_product_id' => (int)$p['product_id']])) ?>#tracking-barang"><strong><?= e($p['product_name_snapshot']) ?></strong></a>
                            <br><small class="text-muted">Klik untuk melihat tracking</small>
                        </td>
                        <td><?= (int)$p['total_qty'] ?></td>
                        <td><?= rupiah($p['total_value']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-pad">
        <h2 class="section-title">Barang Belum Terjual</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Barang</th><th>Stok</th></tr></thead>
                <tbody>
                <?php if (!$unsoldProducts): ?><tr><td colspan="2" class="text-muted">Semua barang aktif sudah pernah terjual pada periode ini.</td></tr><?php endif; ?>
                <?php foreach ($unsoldProducts as $p): ?>
                    <tr>
                        <td><strong><?= e($p['name']) ?></strong></td>
                        <td><?= (int)$p['current_stock'] ?> <?= e($p['unit']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="card card-pad mt-5" id="tracking-barang">
    <h2 class="section-title">Tracking Barang</h2>
    <p class="helper mb-4">Pilih barang untuk melihat kapan barang tersebut terjual serta riwayat stok masuk, stok keluar, dan koreksi stok pada periode yang dipilih.</p>

    <form class="grid grid-4 mb-4" method="get" action="reports.php#tracking-barang">
        <input type="hidden" name="period" value="<?= e($period) ?>">
        <input type="hidden" name="from" value="<?= e($from) ?>">
        <input type="hidden" name="to" value="<?= e($to) ?>">
        <div class="form-row mb-0" style="grid-column: span 3;">
            <label>Pilih Barang</label>
            <select name="track_product_id">
                <option value="0">Pilih barang yang ingin dilacak</option>
                <?php foreach ($productOptions as $option): ?>
                    <option value="<?= (int)$option['id'] ?>" <?= $trackProductId === (int)$option['id'] ? 'selected' : '' ?>>
                        <?= e($option['name']) ?> - Stok saat ini: <?= (int)$option['current_stock'] ?> <?= e($option['unit']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row mb-0" style="align-self:end;">
            <button class="btn btn-primary" type="submit">Tampilkan Tracking</button>
        </div>
    </form>

    <?php if ($trackProductId > 0 && !$trackProduct): ?>
        <p class="text-muted">Barang yang dipilih tidak ditemukan.</p>
    <?php elseif ($trackProduct): ?>
        <div class="grid grid-4 mb-5">
            <div class="stat-card">
                <div class="stat-label">Barang Dipilih</div>
                <div class="stat-value" style="font-size:22px;"><?= e($trackProduct['name']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Saat Ini</div>
                <div class="stat-value"><?= (int)$trackProduct['current_stock'] ?> <?= e($trackProduct['unit']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Terjual pada Periode Ini</div>
                <div class="stat-value"><?= (int)($trackSalesSummary['total_qty'] ?? 0) ?> <?= e($trackProduct['unit']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Penjualan Barang</div>
                <div class="stat-value" style="font-size:22px;"><?= rupiah($trackSalesSummary['total_value'] ?? 0) ?></div>
            </div>
        </div>

        <section class="grid grid-2">
            <div>
                <h3 class="section-title" style="font-size:18px;">Riwayat Penjualan Barang</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Tanggal</th><th>Nota</th><th>Jumlah</th><th>Subtotal</th><th>Metode</th></tr></thead>
                        <tbody>
                        <?php if (!$trackSalesRows): ?><tr><td colspan="5" class="text-muted">Barang ini belum terjual pada periode yang dipilih.</td></tr><?php endif; ?>
                        <?php foreach ($trackSalesRows as $row): ?>
                            <tr>
                                <td><?= e(date('d/m/Y H:i', strtotime($row['transaction_date']))) ?></td>
                                <td><strong><?= e($row['receipt_number']) ?></strong></td>
                                <td><?= (int)$row['quantity'] ?> <?= e($trackProduct['unit']) ?></td>
                                <td><?= rupiah($row['subtotal']) ?></td>
                                <td><?= e($row['payment_method']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div>
                <h3 class="section-title" style="font-size:18px;">Riwayat Pergerakan Stok</h3>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Tanggal</th><th>Jenis</th><th>Jumlah</th><th>Stok</th><th>Keterangan</th></tr></thead>
                        <tbody>
                        <?php if (!$trackMovementRows): ?><tr><td colspan="5" class="text-muted">Belum ada pergerakan stok barang ini pada periode yang dipilih.</td></tr><?php endif; ?>
                        <?php foreach ($trackMovementRows as $row): ?>
                            <tr>
                                <td><?= e(date('d/m/Y H:i', strtotime($row['created_at']))) ?></td>
                                <td><strong><?= e($movementLabels[$row['movement_type']] ?? $row['movement_type']) ?></strong></td>
                                <td><?= (int)$row['quantity'] ?> <?= e($trackProduct['unit']) ?></td>
                                <td><?= (int)$row['stock_before'] ?> → <?= (int)$row['stock_after'] ?></td>
                                <td>
                                    <?= e($row['note'] ?: '-') ?>
                                    <?php if (!empty($row['receipt_number'])): ?>
                                        <br><small class="text-muted">Nota: <?= e($row['receipt_number']) ?><?= $row['payment_status'] ? ' / ' . e($row['payment_status']) : '' ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    <?php else: ?>
        <p class="text-muted">Pilih salah satu barang atau klik nama barang pada tabel Barang Paling Laku untuk melihat detail tracking.</p>
    <?php endif; ?>
</section>

<section class="grid grid-2 mt-5">
    <div class="card card-pad">
        <h2 class="section-title">Metode Pembayaran</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Metode</th><th>Transaksi</th><th>Total Penjualan</th></tr></thead>
                <tbody>
                <?php if (!$paymentMethods): ?><tr><td colspan="3" class="text-muted">Belum ada pembayaran lunas pada periode ini.</td></tr><?php endif; ?>
                <?php foreach ($paymentMethods as $row): ?>
                    <tr>
                        <td><strong><?= e($row['payment_method']) ?></strong></td>
                        <td><?= (int)$row['total_trx'] ?></td>
                        <td><?= rupiah($row['total_value']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-pad">
        <h2 class="section-title">Stok Menipis</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Barang</th><th>Stok</th><th>Minimum</th></tr></thead>
                <tbody>
                <?php if (!$lowStock): ?><tr><td colspan="3" class="text-muted">Tidak ada stok menipis.</td></tr><?php endif; ?>
                <?php foreach ($lowStock as $p): ?>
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
</section>

<section class="grid grid-2 mt-5">
    <div class="card card-pad">
        <h2 class="section-title">Penjualan per Tanggal</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Total Penjualan</th></tr></thead>
                <tbody>
                <?php if (!$dailySales): ?><tr><td colspan="3" class="text-muted">Belum ada data penjualan.</td></tr><?php endif; ?>
                <?php foreach ($dailySales as $row): ?>
                    <tr>
                        <td><?= e(date('d/m/Y', strtotime($row['sale_date']))) ?></td>
                        <td><?= (int)$row['trx_count'] ?></td>
                        <td><?= rupiah($row['total_sales']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-pad">
        <h2 class="section-title">Transaksi Terbaru</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nota</th><th>Tanggal</th><th>Total</th></tr></thead>
                <tbody>
                <?php if (!$latestTransactions): ?><tr><td colspan="3" class="text-muted">Belum ada transaksi pada periode ini.</td></tr><?php endif; ?>
                <?php foreach ($latestTransactions as $row): ?>
                    <tr>
                        <td><strong><?= e($row['receipt_number']) ?></strong><br><small class="text-muted"><?= e($row['payment_method']) ?></small></td>
                        <td><?= e(date('d/m/Y H:i', strtotime($row['transaction_date']))) ?></td>
                        <td><?= rupiah($row['grand_total']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
