<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Kasir | Sistem Kasir Sunflower';

function json_response($payload, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload);
    exit;
}

// bagian keranjang deh
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // pake js biar otomastis kesimpen keranjangnya
    if ($action === 'update_cart_ajax') {
        $token = $_POST['csrf_token'] ?? '';
        if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            json_response(['success' => false, 'message' => 'Sesi tidak valid. Silakan muat ulang halaman.'], 403);
        }
        update_cart_quantities($_POST['qty'] ?? []);
        $cartDataAjax = load_cart_items($pdo);
        json_response([
            'success' => true,
            'message' => 'Keranjang tersimpan.',
            'subtotal' => (float)$cartDataAjax['subtotal'],
            'cart_count' => cart_count(),
            'errors' => $cartDataAjax['errors'],
        ]);
    }

    check_csrf();

    try {
        if ($action === 'add') {
            $productId = (int)($_POST['product_id'] ?? 0);
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_active = 1');
            $stmt->execute([$productId]);
            $product = $stmt->fetch();
            if (!$product) throw new Exception('Barang tidak ditemukan.');
            $currentCart = get_cart();
            $currentQty = (int)($currentCart[$productId] ?? 0);
            if ($currentQty + 1 > (int)$product['current_stock']) {
                throw new Exception('Jumlah yang dijual melebihi stok tersedia.');
            }
            add_to_cart($productId, 1);
            set_flash('success', $product['name'] . ' ditambahkan ke keranjang.');
            redirect('pos.php');
        }

        if ($action === 'clear_cart') {
            clear_cart();
            set_flash('success', 'Keranjang dikosongkan.');
            redirect('pos.php');
        }

        if ($action === 'checkout') {
            // abis cek out trus ke proses pembayaran 
            update_cart_quantities($_POST['qty'] ?? []);

            $paymentMethod = $_POST['payment_method'] ?? '';
            $discount = (float)($_POST['discount'] ?? 0);
            $note = trim($_POST['note'] ?? '');
            $createdBy = current_user()['name'] ?? 'Admin';

            $transactionId = create_transaction_from_cart($pdo, $paymentMethod, $discount, $note, $createdBy);

            set_flash('success', 'Transaksi dibuat. Silakan konfirmasi pembayaran.');
            redirect('payment_waiting.php?id=' . $transactionId);
        }
    } catch (Exception $e) {
        set_flash('error', $e->getMessage());
        redirect('pos.php');
    }
}


$stmt = $pdo->query('SELECT * FROM products WHERE is_active = 1 ORDER BY name ASC');
$products = $stmt->fetchAll();

$cartData = load_cart_items($pdo);
$cartItems = $cartData['items'];
$cartSubtotal = $cartData['subtotal'];
$cartErrors = $cartData['errors'];

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg">
    <h1 class="page-title">Kasir</h1>
    <p class="page-subtitle">Klik tambah untuk pilih barang, atur jumlahnya, lalu pilih pembayaran.</p>
</section>

<?php if ($cartErrors): ?>
    <div class="alert alert-warning mt-5">
        <?php foreach ($cartErrors as $err): ?>
            <div><?= e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<section class="cart-layout mt-5">
    <div class="card card-pad">
        <h2 class="section-title">Pilih Barang</h2>
        <div class="search-bar search-with-sort js-product-filter">
            <div class="form-row mb-0">
                <label>Cari Nama Barang</label>
                <input class="input search-input js-product-search" type="search" placeholder="Ketik nama barang yang dibeli pelanggan..." autocomplete="off">
            </div>
            <div class="form-row mb-0">
                <label>Urutkan Harga</label>
                <select class="input js-product-sort">
                    <option value="default">Urutan Awal</option>
                    <option value="price_asc">Termurah</option>
                    <option value="price_desc">Termahal</option>
                </select>
            </div>
            <div class="search-actions">
                <button class="btn btn-ghost js-product-reset" type="button">Tampilkan Semua</button>
            </div>
        </div>

        <div class="product-grid mt-5 js-product-grid">
            <?php if (!$products): ?>
                <div class="empty">Belum ada barang aktif.</div>
            <?php endif; ?>
            <div class="empty js-product-empty" style="display:none;">Barang tidak ditemukan.</div>
            <?php foreach ($products as $p): ?>
                <div class="product-card js-product-card" data-product-name="<?= e(strtolower($p['name'] . ' ' . $p['unit'] . ' ' . ($p['description'] ?? ''))) ?>" data-product-price="<?= (float)$p['selling_price'] ?>" data-default-order="<?= (int)$p['id'] ?>">
                    <?= render_product_photo($p['image_url'] ?? '', $p['name'], 'product-photo-card') ?>
                    <div>
                        <div class="product-name"><?= e($p['name']) ?></div>
                        <div class="product-meta">Satuan: <?= e($p['unit']) ?></div>
                    </div>
                    <div class="product-price"><?= rupiah($p['selling_price']) ?></div>
                    <div class="product-meta">Stok tersedia: <strong><?= (int)$p['current_stock'] ?></strong></div>
                    <?php if ((int)$p['current_stock'] <= (int)$p['minimum_stock']): ?>
                        <span class="badge badge-warning">Stok Menipis</span>
                    <?php endif; ?>
                    <form method="post" action="pos.php">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                        <button class="btn btn-primary btn-block" type="submit" <?= (int)$p['current_stock'] <= 0 ? 'disabled' : '' ?>>Tambah</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <aside class="card card-pad cart-panel">
        <h2 class="section-title">Keranjang Belanja</h2>
        <?php if (!$cartItems): ?>
            <div class="empty">Keranjang masih kosong. Tekan tombol <strong>Tambah</strong> pada barang yang dibeli.</div>
        <?php else: ?>
            <form id="cartCheckoutForm" class="js-cart-form" method="post" action="pos.php" data-confirm="Apakah transaksi ini sudah benar?">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="checkout">

                <div class="cart-scroll-area js-cart-scroll-area">
                <div class="js-cart-items">
                    <?php foreach ($cartItems as $item): $p = $item['product']; ?>
                        <div class="cart-row js-cart-row">
                            <div class="cart-row-head">
                                <strong><?= e($p['name']) ?></strong>
                                <span class="js-line-subtotal"><?= rupiah($item['subtotal']) ?></span>
                            </div>
                            <div class="cart-row-meta mt-1">
                                Harga: <?= rupiah($p['selling_price']) ?> / <?= e($p['unit']) ?> &nbsp;•&nbsp; Stok: <?= (int)$p['current_stock'] ?>
                            </div>
                            <div class="cart-control-row mt-3">
                                <div class="qty-control" aria-label="Atur jumlah barang">
                                    <button class="qty-btn js-qty-minus" type="button" aria-label="Kurangi jumlah">−</button>
                                    <input class="input cart-qty js-cart-qty" type="number" min="0" max="<?= (int)$p['current_stock'] ?>" name="qty[<?= (int)$p['id'] ?>]" value="<?= (int)$item['quantity'] ?>" data-price="<?= (float)$p['selling_price'] ?>" data-stock="<?= (int)$p['current_stock'] ?>">
                                    <button class="qty-btn js-qty-plus" type="button" aria-label="Tambah jumlah">+</button>
                                </div>
                                <button class="btn btn-ghost btn-sm js-remove-item" type="button">Hapus</button>
                            </div>
        
                        </div>
                    <?php endforeach; ?>
                </div>

                </div>

                <div class="empty js-cart-empty-message" style="display:none;">Keranjang masih kosong. Tambahkan barang terlebih dahulu.</div>
                <div class="cart-save-status js-cart-save-status" aria-live="polite"></div>

                <div class="cart-summary-fixed">
                    <div class="cart-total-line">
                        <span>Subtotal</span>
                        <strong class="js-cart-subtotal"><?= rupiah($cartSubtotal) ?></strong>
                    </div>
                    <div class="form-row mt-3">
                        <label>Diskon</label>
                        <input class="input js-cart-discount" type="number" min="0" step="100" name="discount" value="0">
                    </div>
                    <div class="form-row">
                        <label>Metode Pembayaran</label>
                        <select name="payment_method" required>
                            <option value="">-- Pilih pembayaran --</option>
                            <?php foreach (payment_methods() as $method): ?>
                                <option value="<?= e($method) ?>"><?= e($method) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="helper">Setelah klik Bayar Sekarang, kasir akan mengonfirmasi pembayaran di halaman berikutnya.</span>
                    </div>
                    <div class="form-row">
                        <label>Catatan <span class="text-muted">(opsional)</span></label>
                        <textarea name="note" placeholder="Catatan transaksi"></textarea>
                    </div>
                    <div class="cart-total-line">
                        <span>Total Belanja</span>
                        <span class="total-big js-cart-grand-total"><?= rupiah($cartSubtotal) ?></span>
                    </div>
                    <button class="btn btn-primary btn-lg btn-block mt-4 js-checkout-button" type="submit">Bayar Sekarang</button>
                </div>
            </form>

            <form class="mt-3 cart-clear-form" method="post" action="pos.php" data-confirm="Kosongkan keranjang?">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="clear_cart">
                <button class="btn btn-danger btn-block" type="submit">Kosongkan Keranjang</button>
            </form>
        <?php endif; ?>
    </aside>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
