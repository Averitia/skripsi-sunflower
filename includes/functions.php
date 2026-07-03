<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function rupiah($number) {
    return 'Rp ' . number_format((float)$number, 0, ',', '.');
}

function redirect($url) {
    header('Location: ' . $url);
    exit;
}

function set_flash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function current_user() {
    return $_SESSION['user'] ?? null;
}

function is_logged_in() {
    return !empty($_SESSION['user']);
}

function require_login() {
    if (!is_logged_in()) {
        redirect('index.php');
    }
}

function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function check_csrf() {
    $token = $_POST['csrf_token'] ?? '';
    if (!$token || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
        set_flash('error', 'Sesi tidak valid. Silakan ulangi tindakan Anda.');
        redirect($_SERVER['HTTP_REFERER'] ?? 'dashboard.php');
    }
}



function product_image_src($path) {
    $path = trim((string)$path);
    if ($path === '') {
        return '';
    }
    if (preg_match('/^https?:\/\//i', $path)) {
        return $path;
    }
    $path = str_replace('\\', '/', $path);
    $path = ltrim($path, '/');
    if (strpos($path, '..') !== false) {
        return '';
    }
    return $path;
}

function render_product_photo($path, $alt = 'Foto barang', $class = 'product-photo') {
    $src = product_image_src($path);
    if ($src === '') {
        return '<div class="' . e($class) . ' product-photo-empty">Tidak ada foto</div>';
    }
    
    $dimension = '';
    if (strpos($class, 'product-photo-card') !== false) {
        $dimension = ' width="220" height="92"';
    } elseif (strpos($class, 'product-photo-thumb') !== false) {
        $dimension = ' width="46" height="46"';
    }
    return '<img class="' . e($class) . '" src="' . e($src) . '" alt="' . e($alt) . '" loading="lazy"' . $dimension . '>';
}

function save_product_image_upload($fieldName, $oldPath = '') {
    if (empty($_FILES[$fieldName]) || !is_array($_FILES[$fieldName])) {
        return trim((string)$oldPath) ?: null;
    }

    $file = $_FILES[$fieldName];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return trim((string)$oldPath) ?: null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        throw new Exception('Foto gagal diunggah. Coba pilih foto lain.');
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        throw new Exception('Ukuran foto maksimal 2 MB.');
    }

    $tmp = $file['tmp_name'] ?? '';
    if (!is_uploaded_file($tmp)) {
        throw new Exception('File foto tidak valid.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($tmp);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) {
        throw new Exception('Format foto harus JPG, PNG, atau WEBP.');
    }

    $uploadDir = __DIR__ . '/../uploads/products';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            throw new Exception('Folder upload foto belum bisa dibuat.');
        }
    }

    $extension = $allowed[$mime];
    $fileName = 'product_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
    $target = $uploadDir . '/' . $fileName;
    if (!move_uploaded_file($tmp, $target)) {
        throw new Exception('Foto gagal disimpan.');
    }

    return 'uploads/products/' . $fileName;
}

function get_store_settings(PDO $pdo) {
    $stmt = $pdo->query('SELECT * FROM store_settings ORDER BY id ASC LIMIT 1');
    $row = $stmt->fetch();
    if ($row) {
        return $row;
    }
    return [
        'id' => null,
        'store_name' => 'Toko Bunga Sunflower',
        'address' => 'Jln. Baron Km 3',
        'phone' => '-',
        'owner_name' => 'Pemilik Toko',
        'receipt_note' => 'Terima kasih sudah berbelanja.'
    ];
}

function categories() {
  
    return ['Bunga Plastik', 'Pot', 'Vas', 'Dekorasi', 'Aksesoris', 'Lainnya'];
}

function default_product_category() {
    return 'Lainnya';
}

function payment_methods() {
    return ['Tunai', 'QRIS Manual', 'Transfer Manual'];
}

function payment_statuses() {
    return ['Menunggu Pembayaran', 'Lunas', 'Gagal', 'Dibatalkan'];
}

function status_badge_class($status) {
    switch ($status) {
        case 'Lunas': return 'badge badge-success';
        case 'Menunggu Pembayaran': return 'badge badge-warning';
        case 'Gagal': return 'badge badge-danger';
        case 'Dibatalkan': return 'badge badge-muted';
        default: return 'badge';
    }
}

function movement_label($type) {
    switch ($type) {
        case 'IN': return 'Stok Masuk';
        case 'OUT_SALE': return 'Penjualan';
        case 'ADJUSTMENT_IN': return 'Koreksi Tambah';
        case 'ADJUSTMENT_OUT': return 'Koreksi Kurang';
        case 'SET_STOCK': return 'Atur Stok';
        default: return (string)$type;
    }
}

function movement_badge_class($type) {
    switch ($type) {
        case 'IN':
        case 'ADJUSTMENT_IN': return 'badge badge-success';
        case 'OUT_SALE':
        case 'ADJUSTMENT_OUT': return 'badge badge-warning';
        case 'SET_STOCK': return 'badge badge-info';
        default: return 'badge badge-muted';
    }
}

function get_cart() {
    return $_SESSION['cart'] ?? [];
}

function save_cart($cart) {
    $_SESSION['cart'] = $cart;
}

function clear_cart() {
    unset($_SESSION['cart']);
}

function cart_count() {
    $count = 0;
    foreach (get_cart() as $qty) {
        $count += (int)$qty;
    }
    return $count;
}

function add_to_cart($productId, $qty = 1) {
    $cart = get_cart();
    $productId = (int)$productId;
    $qty = max(1, (int)$qty);
    $cart[$productId] = ($cart[$productId] ?? 0) + $qty;
    save_cart($cart);
}

function update_cart_quantities($quantities) {
    $cart = [];
    foreach ($quantities as $productId => $qty) {
        $productId = (int)$productId;
        $qty = (int)$qty;
        if ($productId > 0 && $qty > 0) {
            $cart[$productId] = $qty;
        }
    }
    save_cart($cart);
}

function load_cart_items(PDO $pdo) {
    $cart = get_cart();
    if (!$cart) {
        return ['items' => [], 'subtotal' => 0, 'errors' => []];
    }

    $ids = array_map('intval', array_keys($cart));
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_active = 1");
    $stmt->execute($ids);
    $products = [];
    foreach ($stmt->fetchAll() as $product) {
        $products[(int)$product['id']] = $product;
    }

    $items = [];
    $subtotal = 0;
    $errors = [];

    foreach ($cart as $productId => $qty) {
        $productId = (int)$productId;
        $qty = (int)$qty;
        if (!isset($products[$productId])) {
            $errors[] = 'Ada barang di keranjang yang sudah tidak aktif atau tidak ditemukan.';
            continue;
        }
        $product = $products[$productId];
        if ($qty > (int)$product['current_stock']) {
            $errors[] = 'Jumlah ' . $product['name'] . ' melebihi stok tersedia.';
        }
        $lineSubtotal = (float)$product['selling_price'] * $qty;
        $subtotal += $lineSubtotal;
        $items[] = [
            'product' => $product,
            'quantity' => $qty,
            'subtotal' => $lineSubtotal,
        ];
    }

    return ['items' => $items, 'subtotal' => $subtotal, 'errors' => $errors];
}

function create_receipt_number(PDO $pdo) {
    $prefix = 'TRX-' . date('Ymd') . '-';
    $stmt = $pdo->prepare('SELECT receipt_number FROM transactions WHERE receipt_number LIKE ? ORDER BY receipt_number DESC LIMIT 1');
    $stmt->execute([$prefix . '%']);
    $last = $stmt->fetchColumn();
    $next = 1;
    if ($last) {
        $lastNumber = (int)substr($last, -4);
        $next = $lastNumber + 1;
    }
    return $prefix . str_pad((string)$next, 4, '0', STR_PAD_LEFT);
}

function deduct_transaction_stock(PDO $pdo, $transactionId) {
    $startedHere = false;
    if (!$pdo->inTransaction()) {
        $pdo->beginTransaction();
        $startedHere = true;
    }

    try {
        $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ? FOR UPDATE');
        $stmt->execute([(int)$transactionId]);
        $transaction = $stmt->fetch();
        if (!$transaction) {
            throw new Exception('Transaksi tidak ditemukan.');
        }
        if ($transaction['payment_status'] !== 'Lunas') {
            throw new Exception('Stok hanya dapat dikurangi jika transaksi sudah Lunas.');
        }
        if ((int)$transaction['stock_deducted'] === 1) {
            if ($startedHere) {
                $pdo->commit();
            }
            return true;
        }

        $itemStmt = $pdo->prepare('SELECT * FROM transaction_items WHERE transaction_id = ?');
        $itemStmt->execute([(int)$transactionId]);
        $items = $itemStmt->fetchAll();
        if (!$items) {
            throw new Exception('Item transaksi kosong.');
        }

        foreach ($items as $item) {
            $productStmt = $pdo->prepare('SELECT * FROM products WHERE id = ? FOR UPDATE');
            $productStmt->execute([(int)$item['product_id']]);
            $product = $productStmt->fetch();
            if (!$product) {
                throw new Exception('Barang tidak ditemukan: ' . $item['product_name_snapshot']);
            }

            $stockBefore = (int)$product['current_stock'];
            $qty = (int)$item['quantity'];
            $stockAfter = $stockBefore - $qty;
            if ($stockAfter < 0) {
                throw new Exception('Stok ' . $product['name'] . ' tidak cukup. Stok tersedia: ' . $stockBefore . '.');
            }

            $update = $pdo->prepare('UPDATE products SET current_stock = ?, updated_at = NOW() WHERE id = ?');
            $update->execute([$stockAfter, (int)$product['id']]);

            $movement = $pdo->prepare('INSERT INTO stock_movements (product_id, product_name_snapshot, movement_type, quantity, stock_before, stock_after, note, reference_transaction_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $movement->execute([
                (int)$product['id'],
                $product['name'],
                'OUT_SALE',
                $qty,
                $stockBefore,
                $stockAfter,
                'Penjualan nota ' . $transaction['receipt_number'],
                (int)$transactionId
            ]);
        }

        $done = $pdo->prepare('UPDATE transactions SET stock_deducted = 1, updated_at = NOW() WHERE id = ?');
        $done->execute([(int)$transactionId]);

        if ($startedHere) {
            $pdo->commit();
        }
        return true;
    } catch (Exception $e) {
        if ($startedHere && $pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function create_transaction_from_cart(PDO $pdo, $paymentMethod, $discount, $note, $createdBy) {
    if (!in_array($paymentMethod, payment_methods(), true)) {
        throw new Exception('Metode pembayaran tidak valid.');
    }

    $cartData = load_cart_items($pdo);
    if (!$cartData['items']) {
        throw new Exception('Keranjang masih kosong.');
    }
    if ($cartData['errors']) {
        throw new Exception(implode(' ', $cartData['errors']));
    }

    $discount = max(0, (float)$discount);
    $subtotal = (float)$cartData['subtotal'];
    if ($discount > $subtotal) {
        throw new Exception('Diskon tidak boleh lebih besar dari total belanja.');
    }
    $grandTotal = $subtotal - $discount;
    // Setelah tombol Bayar Sekarang ditekan, transaksi dibuat sebagai Menunggu Pembayaran.
    // Kasir akan mengonfirmasi pembayaran di halaman berikutnya.
    $status = 'Menunggu Pembayaran';

    $pdo->beginTransaction();
    try {
        // Cek ulang stok dengan lock agar stok tidak minus jika ada transaksi bersamaan.
        foreach ($cartData['items'] as $cartItem) {
            $productId = (int)$cartItem['product']['id'];
            $qty = (int)$cartItem['quantity'];
            $lock = $pdo->prepare('SELECT current_stock, name FROM products WHERE id = ? FOR UPDATE');
            $lock->execute([$productId]);
            $lockedProduct = $lock->fetch();
            if (!$lockedProduct || (int)$lockedProduct['current_stock'] < $qty) {
                throw new Exception('Stok ' . ($lockedProduct['name'] ?? 'barang') . ' tidak cukup.');
            }
        }

        $receiptNumber = create_receipt_number($pdo);
        $stmt = $pdo->prepare('INSERT INTO transactions (receipt_number, transaction_date, subtotal, discount, grand_total, payment_method, payment_status, note, created_by, stock_deducted) VALUES (?, NOW(), ?, ?, ?, ?, ?, ?, ?, 0)');
        $stmt->execute([
            $receiptNumber,
            $subtotal,
            $discount,
            $grandTotal,
            $paymentMethod,
            $status,
            $note,
            $createdBy
        ]);
        $transactionId = (int)$pdo->lastInsertId();

        $itemStmt = $pdo->prepare('INSERT INTO transaction_items (transaction_id, product_id, product_name_snapshot, unit_price_snapshot, quantity, subtotal) VALUES (?, ?, ?, ?, ?, ?)');
        foreach ($cartData['items'] as $cartItem) {
            $product = $cartItem['product'];
            $qty = (int)$cartItem['quantity'];
            $itemStmt->execute([
                $transactionId,
                (int)$product['id'],
                $product['name'],
                (float)$product['selling_price'],
                $qty,
                (float)$cartItem['subtotal']
            ]);
        }

        // Stok belum dikurangi di tahap ini. Stok baru dikurangi saat kasir
        // menekan tombol Pembayaran Sudah Diterima di halaman Menunggu Pembayaran.

        $pdo->commit();
        clear_cart();
        return $transactionId;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}


function complete_pending_transaction(PDO $pdo, $transactionId) {
    $transactionId = (int)$transactionId;
    if ($transactionId <= 0) {
        throw new Exception('Transaksi tidak valid.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ? FOR UPDATE');
        $stmt->execute([$transactionId]);
        $transaction = $stmt->fetch();
        if (!$transaction) {
            throw new Exception('Transaksi tidak ditemukan.');
        }
        if ($transaction['payment_status'] === 'Dibatalkan') {
            throw new Exception('Transaksi ini sudah dibatalkan.');
        }
        if ($transaction['payment_status'] === 'Lunas') {
            $pdo->commit();
            return true;
        }
        if ($transaction['payment_status'] !== 'Menunggu Pembayaran') {
            throw new Exception('Status transaksi tidak dapat dilanjutkan.');
        }

        $update = $pdo->prepare("UPDATE transactions SET payment_status = 'Lunas', updated_at = NOW() WHERE id = ?");
        $update->execute([$transactionId]);

        deduct_transaction_stock($pdo, $transactionId);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function cancel_pending_transaction(PDO $pdo, $transactionId) {
    $transactionId = (int)$transactionId;
    if ($transactionId <= 0) {
        throw new Exception('Transaksi tidak valid.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ? FOR UPDATE');
        $stmt->execute([$transactionId]);
        $transaction = $stmt->fetch();
        if (!$transaction) {
            throw new Exception('Transaksi tidak ditemukan.');
        }
        if ($transaction['payment_status'] === 'Dibatalkan') {
            $pdo->commit();
            return true;
        }
        if ($transaction['payment_status'] !== 'Menunggu Pembayaran') {
            throw new Exception('Hanya transaksi Menunggu Pembayaran yang dapat dibatalkan dari halaman ini.');
        }
        if ((int)$transaction['stock_deducted'] === 1) {
            throw new Exception('Stok transaksi ini sudah berkurang sehingga transaksi tidak dapat dibatalkan dari halaman ini.');
        }

        $update = $pdo->prepare("UPDATE transactions SET payment_status = 'Dibatalkan', updated_at = NOW() WHERE id = ?");
        $update->execute([$transactionId]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function fetch_transaction(PDO $pdo, $id) {
    $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ?');
    $stmt->execute([(int)$id]);
    return $stmt->fetch();
}

function fetch_transaction_items(PDO $pdo, $transactionId) {
    $stmt = $pdo->prepare('SELECT * FROM transaction_items WHERE transaction_id = ? ORDER BY id ASC');
    $stmt->execute([(int)$transactionId]);
    return $stmt->fetchAll();
}

function cancel_lunas_transaction(PDO $pdo, $transactionId) {
    $transactionId = (int)$transactionId;
    if ($transactionId <= 0) {
        throw new Exception('Transaksi tidak valid.');
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('SELECT * FROM transactions WHERE id = ? FOR UPDATE');
        $stmt->execute([$transactionId]);
        $transaction = $stmt->fetch();
        if (!$transaction) {
            throw new Exception('Transaksi tidak ditemukan.');
        }
        if ($transaction['payment_status'] === 'Dibatalkan') {
            throw new Exception('Transaksi ini sudah dibatalkan.');
        }
        if ($transaction['payment_status'] !== 'Lunas') {
            throw new Exception('Hanya transaksi Lunas yang dapat dibatalkan.');
        }
        if ((int)$transaction['stock_deducted'] !== 1) {
            throw new Exception('Stok transaksi ini belum tercatat keluar sehingga tidak dapat dibatalkan otomatis.');
        }

        $itemStmt = $pdo->prepare('SELECT * FROM transaction_items WHERE transaction_id = ? ORDER BY id ASC');
        $itemStmt->execute([$transactionId]);
        $items = $itemStmt->fetchAll();
        if (!$items) {
            throw new Exception('Item transaksi kosong.');
        }

        foreach ($items as $item) {
            $productStmt = $pdo->prepare('SELECT * FROM products WHERE id = ? FOR UPDATE');
            $productStmt->execute([(int)$item['product_id']]);
            $product = $productStmt->fetch();
            if (!$product) {
                throw new Exception('Barang tidak ditemukan: ' . $item['product_name_snapshot']);
            }

            $stockBefore = (int)$product['current_stock'];
            $qty = (int)$item['quantity'];
            $stockAfter = $stockBefore + $qty;

            $update = $pdo->prepare('UPDATE products SET current_stock = ?, updated_at = NOW() WHERE id = ?');
            $update->execute([$stockAfter, (int)$product['id']]);

            $movement = $pdo->prepare('INSERT INTO stock_movements (product_id, product_name_snapshot, movement_type, quantity, stock_before, stock_after, note, reference_transaction_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
            $movement->execute([
                (int)$product['id'],
                $product['name'],
                'ADJUSTMENT_IN',
                $qty,
                $stockBefore,
                $stockAfter,
                'Pembatalan nota ' . $transaction['receipt_number'],
                $transactionId
            ]);
        }

        $updateTransaction = $pdo->prepare("UPDATE transactions SET payment_status = 'Dibatalkan', stock_deducted = 0, updated_at = NOW() WHERE id = ?");
        $updateTransaction->execute([$transactionId]);

        $pdo->commit();
        return true;
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}
