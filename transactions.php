<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Riwayat Nota Penjualan | Sistem Kasir Sunflower';


$q = trim($_GET['q'] ?? '');
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';
$method = $_GET['method'] ?? '';
$status = $_GET['status'] ?? '';

$sql = 'SELECT * FROM transactions WHERE 1=1';
$params = [];
if ($q !== '') {
    $sql .= ' AND receipt_number LIKE ?';
    $params[] = '%' . $q . '%';
}
if ($from !== '') {
    $sql .= ' AND DATE(transaction_date) >= ?';
    $params[] = $from;
}
if ($to !== '') {
    $sql .= ' AND DATE(transaction_date) <= ?';
    $params[] = $to;
}
if ($method !== '' && in_array($method, payment_methods(), true)) {
    $sql .= ' AND payment_method = ?';
    $params[] = $method;
}
if ($status !== '' && in_array($status, payment_statuses(), true)) {
    $sql .= ' AND payment_status = ?';
    $params[] = $status;
}
$sql .= ' ORDER BY transaction_date DESC, id DESC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$transactions = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg">
    <h1 class="page-title">Riwayat Nota Penjualan</h1>
    <p class="page-subtitle">Cari nota lama, lihat detail transaksi, atau cetak ulang nota bila diperlukan.</p>

    <form class="grid grid-4 mt-5" method="get" action="transactions.php">
        <div class="form-row mb-0">
            <label>Nomor Nota</label>
            <input class="input" name="q" value="<?= e($q) ?>" placeholder="TRX-...">
        </div>
        <div class="form-row mb-0">
            <label>Dari Tanggal</label>
            <input class="input" type="date" name="from" value="<?= e($from) ?>">
        </div>
        <div class="form-row mb-0">
            <label>Sampai Tanggal</label>
            <input class="input" type="date" name="to" value="<?= e($to) ?>">
        </div>
        <div class="form-row mb-0">
            <label>Status</label>
            <select name="status">
                <option value="">Semua status</option>
                <?php foreach (payment_statuses() as $s): ?>
                    <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row mb-0">
            <label>Metode Pembayaran</label>
            <select name="method">
                <option value="">Semua metode</option>
                <?php foreach (payment_methods() as $m): ?>
                    <option value="<?= e($m) ?>" <?= $method === $m ? 'selected' : '' ?>><?= e($m) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-row mb-0" style="align-self:end;">
            <button class="btn btn-primary" type="submit">Cari Nota</button>
        </div>
        <div class="form-row mb-0" style="align-self:end;">
            <a class="btn btn-ghost" href="transactions.php">Reset</a>
        </div>
    </form>
</section>

<section class="card card-pad mt-5">
    <h2 class="section-title">Daftar Transaksi</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor Nota</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$transactions): ?>
                <tr><td colspan="6" class="text-muted">Transaksi tidak ditemukan.</td></tr>
            <?php endif; ?>
            <?php foreach ($transactions as $trx): ?>
                <tr>
                    <td><strong><?= e($trx['receipt_number']) ?></strong></td>
                    <td><?= e(date('d/m/Y H:i', strtotime($trx['transaction_date']))) ?></td>
                    <td><?= rupiah($trx['grand_total']) ?></td>
                    <td><?= e($trx['payment_method']) ?></td>
                    <td><span class="<?= status_badge_class($trx['payment_status']) ?>"><?= e($trx['payment_status']) ?></span></td>
                    <td>
                        <div class="inline-actions transaction-actions">
                            <a class="btn btn-ghost btn-sm" href="receipt.php?id=<?= (int)$trx['id'] ?>">Lihat Nota</a>
                            <?php if ($trx['payment_status'] === 'Menunggu Pembayaran'): ?>
                                <a class="btn btn-primary btn-sm" href="payment_waiting.php?id=<?= (int)$trx['id'] ?>">Lanjutkan</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
