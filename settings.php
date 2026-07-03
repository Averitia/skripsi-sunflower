<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

$pageTitle = 'Pengaturan Toko | Sistem Kasir Sunflower';
$settings = get_store_settings($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $storeName = trim($_POST['store_name'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $owner = trim($_POST['owner_name'] ?? '');
    $receiptNote = trim($_POST['receipt_note'] ?? '');

    if ($storeName === '') {
        set_flash('error', 'Nama toko wajib diisi.');
        redirect('settings.php');
    }

    if (!empty($settings['id'])) {
        $stmt = $pdo->prepare('UPDATE store_settings SET store_name=?, address=?, phone=?, owner_name=?, receipt_note=?, updated_at=NOW() WHERE id=?');
        $stmt->execute([$storeName, $address, $phone, $owner, $receiptNote, (int)$settings['id']]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO store_settings (store_name, address, phone, owner_name, receipt_note) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$storeName, $address, $phone, $owner, $receiptNote]);
    }
    set_flash('success', 'Pengaturan toko berhasil disimpan.');
    redirect('settings.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card card-pad-lg">
    <h1 class="page-title">Pengaturan Toko</h1>
    <p class="page-subtitle">Data ini akan tampil di nota digital dan nota cetak.</p>

    <form class="mt-5" method="post" action="settings.php" data-confirm="Simpan pengaturan toko?">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="grid grid-2">
            <div class="form-row">
                <label>Nama Toko</label>
                <input class="input" name="store_name" required value="<?= e($settings['store_name']) ?>">
            </div>
            <div class="form-row">
                <label>Nama Pemilik</label>
                <input class="input" name="owner_name" value="<?= e($settings['owner_name']) ?>">
            </div>
        </div>
        <div class="form-row">
            <label>Alamat</label>
            <textarea name="address"><?= e($settings['address']) ?></textarea>
        </div>
        <div class="form-row">
            <label>Nomor Telepon</label>
            <input class="input" name="phone" value="<?= e($settings['phone']) ?>">
        </div>
        <div class="form-row">
            <label>Catatan Nota</label>
            <textarea name="receipt_note"><?= e($settings['receipt_note']) ?></textarea>
        </div>
        <button class="btn btn-primary btn-lg" type="submit">Simpan Pengaturan</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
