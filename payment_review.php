<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Konfirmasi Transaksi | Sistem Kasir Sunflower';
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'Transaksi tidak ditemukan.');
    redirect('transactions.php');
}

$transaction = fetch_transaction($pdo, $id);
if (!$transaction) {
    set_flash('error', 'Transaksi tidak ditemukan.');
    redirect('transactions.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $action = $_POST['action'] ?? '';

    if ($action === 'continue_success') {
        redirect('payment_success.php?id=' . $id);
    }
}

$transaction = fetch_transaction($pdo, $id);
$items = fetch_transaction_items($pdo, $id);
$isPaid = $transaction['payment_status'] === 'Lunas';
$isCancelled = $transaction['payment_status'] === 'Dibatalkan';

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <div class="success-hero">
        <div class="success-icon"><?= $isCancelled ? '!' : '✓' ?></div>
        <div>
            <h1 class="page-title"><?= $isCancelled ? 'Transaksi Dibatalkan' : 'Periksa Transaksi' ?></h1>
            <p class="page-subtitle">
                <?php if ($isCancelled): ?>
                    Transaksi ini sudah dibatalkan dan stok barang sudah dikembalikan.
                <?php else: ?>
                    Pembayaran sudah dicatat. Periksa ringkasan transaksi, lalu lanjutkan ke halaman pembayaran berhasil.
                <?php endif; ?>
            </p>
        </div>
    </div>

    <div class="grid grid-3 mt-5">
        <div class="stat-card">
            <div class="stat-label">Nomor Nota</div>
            <div class="stat-value" style="font-size:22px;"><?= e($transaction['receipt_number']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Total Pembayaran</div>
            <div class="stat-value" style="font-size:24px;"><?= rupiah($transaction['grand_total']) ?></div>
        </div>
        <div class="stat-card">
            <div class="stat-label">Status</div>
            <div class="stat-value" style="font-size:22px;"><?= e($transaction['payment_status']) ?></div>
        </div>
    </div>

    <div class="tip-box mt-5">
        <?php if ($isPaid): ?>
            Jika data transaksi sudah benar, klik <strong>Lanjutkan</strong> untuk membuka halaman pembayaran berhasil.
        <?php elseif ($isCancelled): ?>
            Transaksi ini tidak akan dihitung pada laporan penjualan.
        <?php else: ?>
            Transaksi berstatus <strong><?= e($transaction['payment_status']) ?></strong>.
        <?php endif; ?>
    </div>

    <div class="inline-actions mt-5">
        <?php if ($isPaid): ?>
            <form method="post" action="payment_review.php" style="display:inline-flex;">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <input type="hidden" name="action" value="continue_success">
                <input type="hidden" name="id" value="<?= (int)$transaction['id'] ?>">
                <button class="btn btn-primary btn-lg" type="submit">Lanjutkan</button>
            </form>
        <?php endif; ?>
        <a class="btn btn-ghost btn-lg" href="transactions.php">Riwayat Nota</a>
        <a class="btn btn-soft btn-lg" href="pos.php">Kembali ke Kasir</a>
    </div>
</section>

<section class="card card-pad mt-5">
    <h2 class="section-title">Ringkasan Barang</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['product_name_snapshot']) ?></td>
                        <td><?= (int)$item['quantity'] ?></td>
                        <td><?= rupiah($item['subtotal']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
