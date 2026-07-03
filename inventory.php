<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Inventory Barang | Sistem Kasir Sunflower';

$q = trim($_GET['q'] ?? '');
$sort = $_GET['sort'] ?? 'stock_asc';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($q !== '') {
    $sql .= " AND (name LIKE ? OR unit LIKE ? OR description LIKE ?)";
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

if ($status === 'safe') {
    $sql .= " AND is_active = 1 AND current_stock > minimum_stock";
} elseif ($status === 'low') {
    $sql .= " AND is_active = 1 AND current_stock > 0 AND current_stock <= minimum_stock";
} elseif ($status === 'empty') {
    $sql .= " AND is_active = 1 AND current_stock <= 0";
} elseif ($status === 'inactive') {
    $sql .= " AND is_active = 0";
}

$orderBy = " ORDER BY current_stock ASC, name ASC";
if ($sort === 'stock_desc') {
    $orderBy = " ORDER BY current_stock DESC, name ASC";
} elseif ($sort === 'name_asc') {
    $orderBy = " ORDER BY name ASC";
} elseif ($sort === 'name_desc') {
    $orderBy = " ORDER BY name DESC";
}
$sql .= $orderBy;

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

$totalActive = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1")->fetchColumn();
$totalLow = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1 AND current_stock > 0 AND current_stock <= minimum_stock")->fetchColumn();
$totalEmpty = (int)$pdo->query("SELECT COUNT(*) FROM products WHERE is_active = 1 AND current_stock <= 0")->fetchColumn();
$totalSafe = max(0, $totalActive - $totalLow - $totalEmpty);

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <h1 class="page-title">Inventory Barang</h1>

    <div class="grid grid-4 mt-5">
        <div class="stat-card">
            <div class="stat-label">Barang Aktif</div>
            <div class="stat-value"><?= (int)$totalActive ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Aman</div>
            <div class="stat-value"><?= (int)$totalSafe ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Menipis</div>
            <div class="stat-value"><?= (int)$totalLow ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Stok Habis</div>
            <div class="stat-value"><?= (int)$totalEmpty ?></div>
        </div>
    </div>

    <form class="search-bar search-with-filter mt-5" method="get" action="inventory.php">
        <div class="form-row mb-0">
            <label for="q">Cari Barang</label>
            <input class="input input-lg" id="q" name="q" value="<?= e($q) ?>" placeholder="Contoh: mawar, vas, pot">
        </div>
        <div class="form-row mb-0">
            <label for="sort">Urutkan</label>
            <select id="sort" name="sort">
                <option value="stock_asc" <?= $sort === 'stock_asc' ? 'selected' : '' ?>>Stok Terendah</option>
                <option value="stock_desc" <?= $sort === 'stock_desc' ? 'selected' : '' ?>>Stok Tertinggi</option>
                <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>Nama A-Z</option>
                <option value="name_desc" <?= $sort === 'name_desc' ? 'selected' : '' ?>>Nama Z-A</option>
            </select>
        </div>
        <div class="form-row mb-0">
            <label for="status">Status Stok</label>
            <select id="status" name="status">
                <option value="" <?= $status === '' ? 'selected' : '' ?>>Semua</option>
                <option value="safe" <?= $status === 'safe' ? 'selected' : '' ?>>Aman</option>
                <option value="low" <?= $status === 'low' ? 'selected' : '' ?>>Stok Menipis</option>
                <option value="empty" <?= $status === 'empty' ? 'selected' : '' ?>>Stok Habis</option>
                <option value="inactive" <?= $status === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
        </div>
        <div class="form-row mb-0 search-button-slot">
            <label aria-hidden="true">&nbsp;</label>
            <div class="search-actions search-actions-nowrap">
                <button class="btn btn-primary" type="submit">Tampilkan</button>
                <a class="btn btn-ghost" href="inventory.php">Tampilkan Semua</a>
            </div>
            
        </div>
    </form>
</section>

<section class="card card-pad mt-5">
    <h2 class="section-title">Daftar Inventory</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Stok Saat Ini</th>
                    <th>Stok Minimum</th>
                    <th>Satuan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!$products): ?>
                    <tr><td colspan="5" class="text-muted">Data barang tidak ditemukan.</td></tr>
                <?php endif; ?>
                <?php foreach ($products as $p): ?>
                    <?php
                        $stock = (int)$p['current_stock'];
                        $min = (int)$p['minimum_stock'];
                        $active = (int)$p['is_active'] === 1;
                        if (!$active) {
                            $statusText = 'Tidak Aktif';
                            $badge = 'badge-muted';
                        } elseif ($stock <= 0) {
                            $statusText = 'Stok Habis';
                            $badge = 'badge-danger';
                        } elseif ($stock <= $min) {
                            $statusText = 'Stok Menipis';
                            $badge = 'badge-warning';
                        } else {
                            $statusText = 'Aman';
                            $badge = 'badge-success';
                        }
                    ?>
                    <tr>
                        <td><strong><?= e($p['name']) ?></strong></td>
                        <td><strong><?= $stock ?></strong></td>
                        <td><?= $min ?></td>
                        <td><?= e($p['unit']) ?></td>
                        <td><span class="badge <?= $badge ?>"><?= e($statusText) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
