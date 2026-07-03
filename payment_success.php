<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Pembayaran Berhasil | Sistem Kasir Sunflower';
$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    set_flash('error', 'Transaksi tidak ditemukan.');
    redirect('transactions.php');
}

$transaction = fetch_transaction($pdo, $id);
if (!$transaction) {
    set_flash('error', 'Transaksi tidak ditemukan.');
    redirect('transactions.php');
}

if ($transaction['payment_status'] === 'Menunggu Pembayaran') {
    redirect('payment_waiting.php?id=' . $id);
}

$items = fetch_transaction_items($pdo, $id);
$isPaid = $transaction['payment_status'] === 'Lunas';

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <div class="success-hero">
        <div class="success-icon">✓</div>
        <div>
            <h1 class="page-title"><?= $isPaid ? 'Pembayaran Berhasil' : 'Transaksi Tersimpan' ?></h1>
            <p class="page-subtitle">
                <?php if ($isPaid): ?>
                    Transaksi sudah tersimpan, stok barang sudah diperbarui, dan nota digital sudah siap dilihat.
                <?php else: ?>
                    Transaksi sudah tersimpan dengan status <strong><?= e($transaction['payment_status']) ?></strong>.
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
            <div class="stat-label">Metode</div>
            <div class="stat-value" style="font-size:22px;"><?= e($transaction['payment_method']) ?></div>
        </div>
    </div>

    <div class="inline-actions mt-5">
        <a class="btn btn-primary btn-lg" href="receipt.php?id=<?= (int)$transaction['id'] ?>">Lihat Nota</a>
        <a class="btn btn-success btn-lg" href="pos.php">Transaksi Baru</a>
        <a class="btn btn-ghost btn-lg" href="transactions.php">Riwayat Nota</a>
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
