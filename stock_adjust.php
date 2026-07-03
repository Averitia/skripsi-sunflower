<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Koreksi Stok | Sistem Kasir Sunflower';

function valid_adjust_date_or_today($value) {
    $value = trim((string)$value);
    if ($value === '') {
        return date('Y-m-d');
    }
    $date = DateTime::createFromFormat('Y-m-d', $value);
    if (!$date || $date->format('Y-m-d') !== $value) {
        throw new Exception('Tanggal koreksi tidak valid.');
    }
    return $value;
}

function adjustment_label($type) {
    if ($type === 'ADJUSTMENT_IN') return 'Tambah';
    if ($type === 'ADJUSTMENT_OUT') return 'Kurangi';
    if ($type === 'SET_STOCK') return 'Atur Stok';
    return $type;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $productId = (int)($_POST['product_id'] ?? 0);
    $adjustType = $_POST['adjust_type'] ?? '';
    $reason = trim($_POST['reason'] ?? 'Koreksi manual');
    $quantity = (int)($_POST['quantity'] ?? 0);
    $movementDate = $_POST['movement_date'] ?? date('Y-m-d');
    $note = trim($_POST['note'] ?? '');

    try {
        if ($productId <= 0) throw new Exception('Pilih barang terlebih dahulu.');
        if (!in_array($adjustType, ['add', 'subtract', 'set'], true)) throw new Exception('Tipe koreksi tidak valid.');
        if ($quantity < 0) throw new Exception('Jumlah tidak boleh negatif.');
        if ($adjustType !== 'set' && $quantity <= 0) throw new Exception('Jumlah koreksi harus lebih dari 0.');
        if ($reason === '') $reason = 'Koreksi manual';
        $movementDate = valid_adjust_date_or_today($movementDate);
        $createdAt = $movementDate . ' ' . date('H:i:s');

        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1 FOR UPDATE');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();
        if (!$product) throw new Exception('Barang tidak ditemukan atau sudah tidak aktif.');

        $before = (int)$product['current_stock'];
        if ($adjustType === 'add') {
            $after = $before + $quantity;
            $movementType = 'ADJUSTMENT_IN';
        } elseif ($adjustType === 'subtract') {
            $after = $before - $quantity;
            $movementType = 'ADJUSTMENT_OUT';
            if ($after < 0) throw new Exception('Stok tidak boleh menjadi negatif. Stok saat ini hanya ' . $before . '.');
        } else {
            $after = $quantity;
            $movementType = 'SET_STOCK';
        }

        $update = $pdo->prepare('UPDATE products SET current_stock = ?, updated_at = NOW() WHERE id = ?');
        $update->execute([$after, $productId]);

        $movementQty = ($adjustType === 'set') ? abs($after - $before) : $quantity;
        $fullNote = trim($reason . ($note ? ' - ' . $note : ''));
        $movement = $pdo->prepare('INSERT INTO stock_movements (product_id, product_name_snapshot, movement_type, quantity, stock_before, stock_after, note, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $movement->execute([$productId, $product['name'], $movementType, $movementQty, $before, $after, $fullNote, $createdAt]);

        $pdo->commit();
        set_flash('success', 'Koreksi stok berhasil disimpan. Stok ' . $product['name'] . ' berubah dari ' . $before . ' menjadi ' . $after . '.');
        redirect('stock_adjust.php');
    } catch (Exception $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        set_flash('error', $e->getMessage());
        redirect('stock_adjust.php');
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

$movementSql = "SELECT * FROM stock_movements WHERE movement_type IN ('ADJUSTMENT_IN','ADJUSTMENT_OUT','SET_STOCK')";
$movementParams = [];
if ($q !== '') {
    $movementSql .= ' AND product_name_snapshot LIKE ?';
    $movementParams[] = '%' . $q . '%';
}
$movementSql .= ' ORDER BY created_at DESC, id DESC LIMIT 15';
$stmt = $pdo->prepare($movementSql);
$stmt->execute($movementParams);
$movements = $stmt->fetchAll();
$reasons = ['Barang rusak', 'Barang hilang', 'Salah catat stok', 'Koreksi manual'];

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <h1 class="page-title">Koreksi Stok</h1>
    <p class="page-subtitle">Halaman jika jumlah stok perlu diperbaiki.</p>

    <form class="search-bar search-simple mt-5" method="get" action="stock_adjust.php">
        <div class="form-row mb-0">
            <label for="q">Cari Barang</label>
            <input class="input input-lg" id="q" name="q" value="<?= e($q) ?>" placeholder="Ketik nama barang yang akan dikoreksi">
        </div>
        <div class="form-row mb-0 search-button-slot">
            <label aria-hidden="true">&nbsp;</label>
            <div class="search-actions search-actions-nowrap">
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if ($q !== ''): ?>
                    <a class="btn btn-ghost" href="stock_adjust.php">Tampilkan Semua</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</section>

<section class="grid grid-2 mt-5 stock-workspace">
    <div class="card card-pad-lg">
        <div class="form-heading">
            <div>
                <h2 class="section-title">Form Koreksi Stok</h2>
                <p class="helper mb-0">Pilih barang, pilih jenis perubahan, lalu simpan.</p>
            </div>
            <span class="badge badge-warning">Periksa dulu</span>
        </div>

        <?php if ($q !== '' && count($products) === 1): ?>
            <div class="selected-hint mt-4">
                Barang ditemukan: <strong><?= e($products[0]['name']) ?></strong> dengan stok sekarang <strong><?= (int)$products[0]['current_stock'] ?></strong> <?= e($products[0]['unit']) ?>.
            </div>
        <?php elseif ($q !== '' && count($products) === 0): ?>
            <div class="alert alert-warning mt-4">Barang tidak ditemukan. Coba kata kunci lain atau cek daftar barang.</div>
        <?php endif; ?>

        <form class="mt-5" method="post" action="stock_adjust.php" data-confirm="Apakah data koreksi stok sudah benar?">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <div class="form-row">
                <label>Pilih Barang</label>
                <select name="product_id" required data-stock-preview="#stock-adjust-preview">
                    <option value="">-- Pilih barang --</option>
                    <?php foreach ($products as $p): ?>
                        <option value="<?= (int)$p['id'] ?>" data-stock="<?= (int)$p['current_stock'] ?>" data-unit="<?= e($p['unit']) ?>" data-name="<?= e($p['name']) ?>" data-image="<?= e(product_image_src($p['image_url'] ?? '')) ?>" <?= count($products) === 1 ? 'selected' : '' ?>><?= e($p['name']) ?> - stok sekarang <?= (int)$p['current_stock'] ?> <?= e($p['unit']) ?></option>
                    <?php endforeach; ?>
                </select>
                <span class="helper">Cari nama barang di atas agar pilihan tidak terlalu panjang.</span>
                <div id="stock-adjust-preview" class="mini-stock-preview">Pilih barang untuk melihat stok saat ini.</div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Alasan Koreksi</label>
                    <select name="reason" required>
                        <?php foreach ($reasons as $r): ?><option value="<?= e($r) ?>"><?= e($r) ?></option><?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label>Aksi Stok</label>
                    <select name="adjust_type" required>
                        <option value="subtract">Kurangi Stok</option>
                        <option value="add">Tambah Stok</option>
                        <option value="set">Ubah Stok Menjadi Angka Ini</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Jumlah</label>
                    <input class="input input-lg" type="number" name="quantity" min="0" required placeholder="Masukkan jumlah">
                    <span class="helper">Untuk “Ubah Stok Menjadi”, isi stok akhir yang benar.</span>
                </div>
                <div class="form-row">
                    <label>Tanggal Koreksi</label>
                    <input class="input input-lg" type="date" name="movement_date" value="<?= e(date('Y-m-d')) ?>" required>
                </div>
            </div>
            <div class="form-row">
                <label>Catatan <span class="text-muted">(opsional)</span></label>
                <textarea name="note" placeholder="Contoh: barang rusak"></textarea>
            </div>
            <button class="btn btn-primary btn-lg btn-block" type="submit">Simpan Koreksi Stok</button>
        </form>
    </div>

    <div class="card card-pad">
        <div class="form-heading">
            <h2 class="section-title">Koreksi Terbaru</h2>
            <a class="btn btn-ghost btn-sm" href="products.php">Cek Stok</a>
        </div>
        <div class="table-wrap mt-3">
            <table>
                <thead><tr><th>Tanggal</th><th>Barang</th><th>Aksi</th><th>Stok</th></tr></thead>
                <tbody>
                <?php if (!$movements): ?><tr><td colspan="4" class="text-muted">Belum ada koreksi stok.</td></tr><?php endif; ?>
                <?php foreach ($movements as $m): ?>
                    <tr>
                        <td><?= e(date('d/m/Y H:i', strtotime($m['created_at']))) ?></td>
                        <td>
                            <strong><?= e($m['product_name_snapshot']) ?></strong><br>
                            <span class="text-muted"><?= e($m['note']) ?></span>
                        </td>
                        <td><span class="badge <?= $m['movement_type'] === 'ADJUSTMENT_OUT' ? 'badge-danger' : ($m['movement_type'] === 'ADJUSTMENT_IN' ? 'badge-success' : 'badge-info') ?>"><?= e(adjustment_label($m['movement_type'])) ?></span></td>
                        <td><?= (int)$m['stock_before'] ?> → <strong><?= (int)$m['stock_after'] ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
