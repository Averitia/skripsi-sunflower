<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Tambah Stok Masuk | Sistem Kasir Sunflower';

function valid_date_or_today($value) {
    $value = trim((string)$value);
    if ($value === '') {
        return date('Y-m-d');
    }
    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        throw new Exception('Tanggal stok masuk tidak valid.');
    }
    return $value;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $productId = (int)($_POST['product_id'] ?? 0);
    $quantity = (int)($_POST['quantity'] ?? 0);
    $movementDate = $_POST['movement_date'] ?? date('Y-m-d');
    $note = trim($_POST['note'] ?? '');

    try {
        if ($productId <= 0) throw new Exception('Pilih barang terlebih dahulu.');
        if ($quantity <= 0) throw new Exception('Jumlah masuk harus lebih dari 0.');
        $movementDate = valid_date_or_today($movementDate);
        $createdAt = $movementDate . ' ' . date('H:i:s');

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1 FOR UPDATE');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        if (!$product) throw new Exception('Barang tidak ditemukan atau sudah tidak aktif.');

        $before = (int)$product['current_stock'];
        $after = $before + $quantity;
        $update = $pdo->prepare('UPDATE products SET current_stock = ?, updated_at = NOW() WHERE id = ?');
        $update->execute([$after, $productId]);

        $movement = $pdo->prepare('INSERT INTO stock_movements (product_id, product_name_snapshot, movement_type, quantity, stock_before, stock_after, note, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $movement->execute([$productId, $product['name'], 'IN', $quantity, $before, $after, $note ?: 'Stok masuk', $createdAt]);

        $pdo->commit();
        set_flash('success', 'Stok masuk berhasil disimpan. Stok ' . $product['name'] . ' sekarang menjadi ' . $after . '.');
        redirect('stock_in.php');
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash('error', $e->getMessage());
        redirect('stock_in.php');
    }
}

$q = trim($_GET['q'] ?? '');
$params = [];
$productSql = 'SELECT * FROM products WHERE is_active = 1';
if ($q !== '') {
    $productSql .= ' AND name LIKE ?';
    $params[] = '%' . $q . '%';
}
$productSql .= ' ORDER BY name ASC';
$stmt = $pdo->prepare($productSql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$movementSql = "SELECT * FROM stock_movements WHERE movement_type = 'IN'";
$movementParams = [];
if ($q !== '') {
    $movementSql .= ' AND product_name_snapshot LIKE ?';
    $movementParams[] = '%' . $q . '%';
}
$movementSql .= ' ORDER BY created_at DESC, id DESC LIMIT 15';
$stmt = $pdo->prepare($movementSql);
$stmt->execute($movementParams);
$movements = $stmt->fetchAll();

$trackProductId = isset($_GET['track_product_id']) ? (int)$_GET['track_product_id'] : 0;
$productOptions = $pdo->query('SELECT id, name, current_stock, unit FROM products ORDER BY name ASC')->fetchAll();
$trackProduct = null;
$trackStockInSummary = ['total_in' => 0, 'total_records' => 0];
$trackStockInRows = [];

if ($trackProductId > 0) {
    $trackProductStmt = $pdo->prepare('SELECT id, name, current_stock, unit FROM products WHERE id = ?');
    $trackProductStmt->execute([$trackProductId]);
    $trackProduct = $trackProductStmt->fetch();

    if ($trackProduct) {
        $trackSummaryStmt = $pdo->prepare("SELECT COALESCE(SUM(quantity),0) AS total_in, COUNT(*) AS total_records FROM stock_movements WHERE product_id = ? AND movement_type = 'IN'");
        $trackSummaryStmt->execute([$trackProductId]);
        $trackStockInSummary = $trackSummaryStmt->fetch() ?: $trackStockInSummary;

        $trackRowsStmt = $pdo->prepare("SELECT quantity, stock_before, stock_after, note, created_at FROM stock_movements WHERE product_id = ? AND movement_type = 'IN' ORDER BY created_at DESC, id DESC");
        $trackRowsStmt->execute([$trackProductId]);
        $trackStockInRows = $trackRowsStmt->fetchAll();
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <h1 class="page-title">Tambah Stok Masuk</h1>
    <p class="page-subtitle">Halaman untuk mencatat stok bertambah dan melacak riwayat stok masuk per barang.</p>

    <form class="search-bar search-simple mt-5" method="get" action="stock_in.php">
        <div class="form-row mb-0">
            <label for="q">Cari Barang</label>
            <input class="input input-lg" id="q" name="q" value="<?= e($q) ?>" placeholder="Ketik nama barang, misalnya mawar atau anggrek">
        </div>
        <div class="form-row mb-0 search-button-slot">
            <label aria-hidden="true">&nbsp;</label>
            <div class="search-actions search-actions-nowrap">
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if ($q !== ''): ?>
                    <a class="btn btn-ghost" href="stock_in.php">Tampilkan Semua</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</section>

<section class="grid grid-2 mt-5 stock-workspace">
    <div class="card card-pad-lg">
        <div class="form-heading">
            <div>
                <h2 class="section-title">Form Stok Masuk</h2>
                <p class="helper mb-0">Pilih barang, isi jumlah yang masuk, lalu simpan.</p>
            </div>
            <span class="badge badge-info"><?= count($products) ?> barang</span>
        </div>

        <?php if ($q !== '' && count($products) === 1): ?>
            <div class="selected-hint mt-4">
                Barang ditemukan: <strong><?= e($products[0]['name']) ?></strong> dengan stok sekarang <strong><?= (int)$products[0]['current_stock'] ?></strong> <?= e($products[0]['unit']) ?>.
            </div>
        <?php elseif ($q !== '' && count($products) === 0): ?>
            <div class="alert alert-warning mt-4">Barang tidak ditemukan. Coba kata kunci lain atau tambahkan barang baru di menu Barang & Stok.</div>
        <?php endif; ?>

        <form class="mt-5" method="post" action="stock_in.php" data-confirm="Apakah data stok masuk sudah benar?">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-row">
                <label>Pilih Barang</label>
                <select name="product_id" required data-stock-preview="#stock-in-preview">
                    <option value="">-- Pilih barang --</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" data-stock="<?= (int)$p['current_stock'] ?>" data-unit="<?= e($p['unit']) ?>" data-name="<?= e($p['name']) ?>" data-image="<?= e(product_image_src($p['image_url'] ?? '')) ?>" <?= count($products) === 1 ? 'selected' : '' ?>><?= e($p['name']) ?> - stok sekarang <?= (int)$p['current_stock'] ?> <?= e($p['unit']) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="helper">Tidak menemukan barang? Gunakan kotak pencarian di atas.</span>
                <div id="stock-in-preview" class="mini-stock-preview">Pilih barang untuk melihat stok saat ini.</div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Jumlah Masuk</label>
                    <input class="input input-lg" type="number" name="quantity" min="1" required placeholder="Contoh: 10">
                </div>
                <div class="form-row">
                    <label>Tanggal Masuk</label>
                    <input class="input input-lg" type="date" name="movement_date" value="<?= e(date('Y-m-d')) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <label>Catatan <span class="text-muted">(opsional)</span></label>
                <textarea name="note" placeholder="Contoh: restok"></textarea>
            </div>
            <button class="btn btn-primary btn-lg btn-block" type="submit">Simpan Stok Masuk</button>
        </form>
    </div>

    <div class="card card-pad">
        <div class="form-heading">
            <h2 class="section-title">Stok Masuk Terbaru</h2>
            <a class="btn btn-ghost btn-sm" href="products.php">Cek Stok</a>
        </div>
        <div class="table-wrap mt-3">
            <table>
                <thead><tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Stok</th></tr></thead>
                <tbody>
                <?php if (!$movements): ?><tr><td colspan="4" class="text-muted">Belum ada stok masuk.</td></tr><?php endif; ?>
                <?php foreach ($movements as $m): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></td>
                        <td>
                            <a href="stock_in.php?<?= e(http_build_query(['track_product_id' => (int)$m['product_id']])) ?>#tracking-stok-masuk"><strong><?= e($m['product_name_snapshot']) ?></strong></a>
                            <br><small class="text-muted">Klik untuk melacak stok masuk</small>
                        </td>
                        <td><span class="badge badge-success">+<?= (int)$m['quantity'] ?></span></td>
                        <td><?= (int)$m['stock_before'] ?> → <strong><?= (int)$m['stock_after'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</section>

<section class="card card-pad mt-5" id="tracking-stok-masuk">
    <h2 class="section-title">Lacak Stok Masuk</h2>


    <form class="grid grid-4 mb-4" method="get" action="stock_in.php#tracking-stok-masuk">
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
            <button class="btn btn-primary" type="submit">Tampilkan</button>
        </div>
    </form>

    <?php if ($trackProductId > 0 && !$trackProduct): ?>
        <p class="text-muted">Barang yang dipilih tidak ditemukan.</p>
    <?php elseif ($trackProduct): ?>
        <div class="grid grid-3 mb-5">
            <div class="stat-card">
                <div class="stat-label">Barang Dipilih</div>
                <div class="stat-value" style="font-size:22px;"><?= e($trackProduct['name']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Stok Masuk</div>
                <div class="stat-value">+<?= (int)($trackStockInSummary['total_in'] ?? 0) ?> <?= e($trackProduct['unit']) ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Stok Saat Ini</div>
                <div class="stat-value"><?= (int)$trackProduct['current_stock'] ?> <?= e($trackProduct['unit']) ?></div>
            </div>
        </div>

        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal Masuk</th><th>Jumlah Masuk</th><th>Perubahan Stok</th><th>Catatan</th></tr></thead>
                <tbody>
                <?php if (!$trackStockInRows): ?><tr><td colspan="4" class="text-muted">Belum ada riwayat stok masuk untuk barang ini.</td></tr><?php endif; ?>
                <?php foreach ($trackStockInRows as $row): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($row['created_at']))) ?></td>
                        <td><span class="badge badge-success">+<?= (int)$row['quantity'] ?> <?= e($trackProduct['unit']) ?></span></td>
                        <td><?= (int)$row['stock_before'] ?> → <strong><?= (int)$row['stock_after'] ?></strong></td>
                        <td><?= e($row['note'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p class="text-muted">Pilih salah satu barang atau klik nama barang pada tabel Stok Masuk Terbaru untuk melihat riwayat stok masuk barang tersebut.</p>
    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
