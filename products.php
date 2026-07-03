<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Barang dan Stok | Sistem Kasir Sunflower';
$editProduct = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $category = 'Bunga Plastik';
            $price = (float)($_POST['selling_price'] ?? 0);
            $stock = (int)($_POST['current_stock'] ?? 0);
            $minimum = (int)($_POST['minimum_stock'] ?? 0);
            $unit = trim($_POST['unit'] ?? 'pcs');
            $oldImage = trim($_POST['old_image_url'] ?? '');
            $image = save_product_image_upload('product_image', $oldImage);
            $description = trim($_POST['description'] ?? '');
            $isActive = isset($_POST['is_active']) ? 1 : 0;

            if ($name === '') throw new Exception('Nama barang wajib diisi.');
            if ($price < 0 || $stock < 0 || $minimum < 0) throw new Exception('Harga dan stok tidak boleh negatif.');
            if ($unit === '') $unit = 'pcs';

            if ($id > 0) {
                $stmt = $pdo->prepare('UPDATE products SET name=?, category=?, selling_price=?, current_stock=?, minimum_stock=?, unit=?, image_url=?, description=?, is_active=?, updated_at=NOW() WHERE id=?');
                $stmt->execute([$name, $category, $price, $stock, $minimum, $unit, $image ?: null, $description ?: null, $isActive, $id]);
                set_flash('success', 'Barang berhasil diperbarui.');
            } else {
                $stmt = $pdo->prepare('INSERT INTO products (name, category, selling_price, current_stock, minimum_stock, unit, image_url, description, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$name, $category, $price, $stock, $minimum, $unit, $image ?: null, $description ?: null, $isActive]);
                set_flash('success', 'Barang berhasil ditambahkan.');
            }
            redirect('products.php');
        }

        if ($action === 'toggle') {
            $id = (int)($_POST['id'] ?? 0);
            $isActive = (int)($_POST['is_active'] ?? 0);
            $stmt = $pdo->prepare('UPDATE products SET is_active = ?, updated_at = NOW() WHERE id = ?');
            $stmt->execute([$isActive, $id]);
            set_flash('success', $isActive ? 'Barang berhasil diaktifkan.' : 'Barang berhasil dinonaktifkan.');
            redirect('products.php');
        }
    } catch (Exception $e) {
        set_flash('error', $e->getMessage());
        redirect('products.php' . (!empty($_POST['id']) ? '?edit=' . (int)$_POST['id'] : ''));
    }
}

if (!empty($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([(int)$_GET['edit']]);
    $editProduct = $stmt->fetch();
}

$q = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? '';

$sql = 'SELECT * FROM products WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND (name LIKE ? OR description LIKE ? OR unit LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($statusFilter === 'active') {
    $sql .= ' AND is_active = 1';
} elseif ($statusFilter === 'inactive') {
    $sql .= ' AND is_active = 0';
}
$sql .= ' ORDER BY is_active DESC, name ASC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <h1 class="page-title">Barang dan Stok</h1>
    <p class="page-subtitle">Tambah, ubah, cari, dan cek stok barang.</p>

    <form class="search-bar search-with-filter mt-5" method="get" action="products.php">
        <div class="form-row mb-0">
            <label for="q">Cari Barang</label>
            <input class="input input-lg" id="q" name="q" value="<?= e($q) ?>" placeholder="Contoh: mawar, vas, pot, pita">
        </div>
        <div class="form-row mb-0">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Semua</option>
                <option value="active" <?= $statusFilter === 'active' ? 'selected' : '' ?>>Aktif</option>
                <option value="inactive" <?= $statusFilter === 'inactive' ? 'selected' : '' ?>>Tidak Aktif</option>
            </select>
        </div>
        <div class="form-row mb-0 search-button-slot">
            <label aria-hidden="true">&nbsp;</label>
            <div class="search-actions search-actions-nowrap">
                <button class="btn btn-primary" type="submit">Cari</button>
                <?php if ($q !== '' || $statusFilter !== ''): ?>
                    <a class="btn btn-ghost" href="products.php">Tampilkan Semua</a>
                <?php endif; ?>
            </div>
        </div>
    </form>
</section>

<section class="grid products-page-layout mt-5">
    <div class="card card-pad">
        <div class="form-heading">
            <h2 class="section-title"><?= $editProduct ? 'Edit Barang' : 'Tambah Barang Baru' ?></h2>
            <?php if ($editProduct): ?><span class="badge badge-info">Mode Edit</span><?php endif; ?>
        </div>
        <form method="post" action="products.php" enctype="multipart/form-data" data-confirm="Apakah data barang sudah benar?">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="id" value="<?= (int)($editProduct['id'] ?? 0) ?>">
            <input type="hidden" name="old_image_url" value="<?= e($editProduct['image_url'] ?? '') ?>">

            <div class="form-row">
                <label>Nama Barang</label>
                <input class="input input-lg" name="name" required value="<?= e($editProduct['name'] ?? '') ?>" placeholder="Contoh: Mawar Merah">
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Satuan</label>
                    <input class="input" name="unit" value="<?= e($editProduct['unit'] ?? 'pcs') ?>" placeholder="pcs / tangkai / roll">
                </div>
                <div class="form-row">
                    <label>Stok Minimum</label>
                    <input class="input" name="minimum_stock" type="number" min="0" required value="<?= e($editProduct['minimum_stock'] ?? 0) ?>">
                    <span class="helper">Sistem memberi tanda saat stok sama/di bawah angka ini.</span>
                </div>
            </div>
            <div class="grid grid-2">
                <div class="form-row">
                    <label>Harga Jual</label>
                    <input class="input" name="selling_price" type="number" min="0" step="100" required value="<?= e($editProduct['selling_price'] ?? 0) ?>">
                </div>
                <div class="form-row">
                    <label>Stok Saat Ini</label>
                    <input class="input" name="current_stock" type="number" min="0" required value="<?= e($editProduct['current_stock'] ?? 0) ?>">
                </div>
            </div>
            <div class="form-row">
                <label>Foto Barang <span class="text-muted">(opsional)</span></label>
                <?php if (!empty($editProduct['image_url'])): ?>
                    <div class="current-photo-preview mb-2">
                        <?= render_product_photo($editProduct['image_url'], $editProduct['name'] ?? 'Foto barang', 'product-photo-thumb') ?>
                        <span class="helper">Foto saat ini. Pilih file baru jika ingin mengganti.</span>
                    </div>
                <?php endif; ?>
                <input class="input" type="file" name="product_image" accept="image/jpeg,image/png,image/webp">
                <span class="helper">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</span>
            </div>
            <div class="form-row">
                <label>Catatan <span class="text-muted">(opsional)</span></label>
                <textarea name="description" placeholder="Catatan barang"><?= e($editProduct['description'] ?? '') ?></textarea>
            </div>
            <label class="inline-actions mb-4 checkbox-line">
                <input type="checkbox" name="is_active" value="1" <?= (int)($editProduct['is_active'] ?? 1) === 1 ? 'checked' : '' ?>>
                Barang aktif dan tampil di kasir
            </label>
            <div class="inline-actions">
                <button class="btn btn-primary" type="submit">Simpan Barang</button>
                <?php if ($editProduct): ?><a class="btn btn-ghost" href="products.php">Batal Edit</a><?php endif; ?>
            </div>
        </form>
    </div>

    <div class="card card-pad">
        <div class="form-heading">
            <h2 class="section-title">Daftar Barang</h2>
            <span class="badge badge-muted"><?= count($products) ?> data</span>
        </div>
        <div class="table-wrap mt-3">
            <table>
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!$products): ?>
                    <tr><td colspan="6" class="text-muted">Data barang tidak ditemukan.</td></tr>
                <?php endif; ?>
                <?php foreach ($products as $p): ?>
                    <tr>
                        <td class="photo-cell"><?= render_product_photo($p['image_url'] ?? '', $p['name'], 'product-photo-thumb') ?></td>
                        <td>
                            <strong><?= e($p['name']) ?></strong><br>
                            <span class="text-muted">Satuan: <?= e($p['unit']) ?></span>
                        </td>
                        <td><?= rupiah($p['selling_price']) ?></td>
                        <td>
                            <strong><?= (int)$p['current_stock'] ?></strong>
                            <?php if ((int)$p['current_stock'] <= (int)$p['minimum_stock']): ?>
                                <br><span class="badge badge-warning">Stok Menipis</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ((int)$p['is_active'] === 1): ?>
                                <span class="badge badge-success">Aktif</span>
                            <?php else: ?>
                                <span class="badge badge-muted">Tidak Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="product-row-actions">
                                <a class="btn btn-ghost btn-sm" href="products.php?edit=<?= (int)$p['id'] ?>">Edit</a>
                                <form method="post" action="products.php" data-confirm="Ubah status barang ini?">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                                    <input type="hidden" name="is_active" value="<?= (int)$p['is_active'] === 1 ? 0 : 1 ?>">
                                    <button class="btn btn-sm <?= (int)$p['is_active'] === 1 ? 'btn-danger' : 'btn-success' ?>" type="submit">
                                        <?= (int)$p['is_active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
