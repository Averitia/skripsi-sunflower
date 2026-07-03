<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Nota Digital | Sistem Kasir Sunflower';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'Nota tidak ditemukan.');
    redirect('transactions.php');
}
$transaction = fetch_transaction($pdo, $id);
if (!$transaction) {
    set_flash('error', 'Nota tidak ditemukan.');
    redirect('transactions.php');
}
$items = fetch_transaction_items($pdo, $id);
$store = get_store_settings($pdo);

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg no-print">
    <h1 class="page-title">Nota Digital</h1>
    <p class="page-subtitle">Nota tersimpan di database dan dapat dicetak kembali kapan saja.</p>
    <div class="inline-actions mt-4">
        <button class="btn btn-primary" onclick="window.print()" type="button">Cetak Nota</button>
        <a class="btn btn-ghost" href="pos.php">Kembali ke Kasir</a>
        <a class="btn btn-ghost" href="transactions.php">Lihat Riwayat Nota</a>
    </div>
</section>

<section class="card card-pad mt-5">
    <div class="receipt">
        <h2><?= e($store['store_name']) ?></h2>
        <div class="center">
            <?= nl2br(e($store['address'])) ?><br>
            Telp: <?= e($store['phone']) ?>
        </div>
        <div class="receipt-line"></div>
        <div><strong>No Nota:</strong> <?= e($transaction['receipt_number']) ?></div>
        <div><strong>Tanggal:</strong> <?= e(date('d/m/Y H:i', strtotime($transaction['transaction_date']))) ?></div>
        <div><strong>Metode:</strong> <?= e($transaction['payment_method']) ?></div>
        <div><strong>Status:</strong> <?= e($transaction['payment_status']) ?></div>
        <?php if ($transaction['payment_status'] === 'Dibatalkan'): ?>
            <div class="alert alert-warning mt-3">Transaksi ini telah dibatalkan. Stok barang sudah dikembalikan.</div>
        <?php endif; ?>
        <div class="receipt-line"></div>

        <?php foreach ($items as $item): ?>
            <div class="receipt-item">
                <div>
                    <strong><?= e($item['product_name_snapshot']) ?></strong><br>
                    <span class="text-muted"><?= (int)$item['quantity'] ?> x <?= rupiah($item['unit_price_snapshot']) ?></span>
                </div>
                <div><?= rupiah($item['subtotal']) ?></div>
            </div>
        <?php endforeach; ?>

        <div class="receipt-line"></div>
        <div class="receipt-item"><span>Subtotal</span><strong><?= rupiah($transaction['subtotal']) ?></strong></div>
        <div class="receipt-item"><span>Diskon</span><strong><?= rupiah($transaction['discount']) ?></strong></div>
        <div class="receipt-item receipt-total"><span>Total</span><span><?= rupiah($transaction['grand_total']) ?></span></div>
        <div class="receipt-line"></div>
        <div class="center"><?= nl2br(e($store['receipt_note'])) ?></div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
