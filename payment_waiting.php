<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Menunggu Pembayaran | Sistem Kasir Sunflower';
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

    try {
        if ($action === 'confirm_payment') {
            complete_pending_transaction($pdo, $id);
            set_flash('success', 'Pembayaran berhasil dikonfirmasi. Stok barang sudah diperbarui.');
            redirect('payment_success.php?id=' . $id);
        }
        if ($action === 'cancel_payment') {
            cancel_pending_transaction($pdo, $id);
            set_flash('success', 'Transaksi dibatalkan. Stok barang tidak berubah.');
            redirect('pos.php');
        }
        throw new Exception('Aksi tidak valid.');
    } catch (Exception $e) {
        set_flash('error', $e->getMessage());
        redirect('payment_waiting.php?id=' . $id);
    }
}

if ($transaction['payment_status'] === 'Lunas') {
    redirect('payment_success.php?id=' . $id);
}
if ($transaction['payment_status'] === 'Dibatalkan') {
    set_flash('error', 'Transaksi ini sudah dibatalkan.');
    redirect('transactions.php');
}

$items = fetch_transaction_items($pdo, $id);
require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg page-card">
    <div class="success-hero waiting-hero">
        <div class="success-icon waiting-icon">⌛</div>
        <div>
            <h1 class="page-title">Menunggu Pembayaran</h1>
            <p class="page-subtitle">
                Pastikan pelanggan sudah membayar melalui <strong><?= e($transaction['payment_method']) ?></strong>. Jika pembayaran sudah diterima, klik tombol konfirmasi di bawah.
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
        <strong>Catatan:</strong> Stok barang belum berkurang pada tahap ini. Stok akan berkurang setelah tombol <strong>Pembayaran Sudah Diterima</strong> ditekan.
    </div>

    <div class="inline-actions mt-5">
        <form method="post" action="payment_waiting.php?id=<?= (int)$transaction['id'] ?>" data-confirm="Konfirmasi bahwa pembayaran sudah diterima?">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="confirm_payment">
            <button class="btn btn-primary btn-lg" type="submit">Pembayaran Sudah Diterima</button>
        </form>
        <form method="post" action="payment_waiting.php?id=<?= (int)$transaction['id'] ?>" data-confirm="Batalkan transaksi ini? Stok barang tidak akan berubah.">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <input type="hidden" name="action" value="cancel_payment">
            <button class="btn btn-danger btn-lg" type="submit">Batalkan Transaksi</button>
        </form>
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
