<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (attempt_login($pdo, $email, $password)) {
        set_flash('success', 'Login berhasil. Selamat datang di sistem kasir.');
        redirect('dashboard.php');
    }

    set_flash('error', 'Email atau kata sandi salah. Coba periksa kembali.');
    redirect('index.php');
}

$pageTitle = 'Login | Sistem Kasir Toko Bunga Sunflower';
require_once __DIR__ . '/includes/header.php';
?>
<div class="card login-card">
    <div class="login-logo">🌻</div>
    <h1 class="page-title">Sistem Kasir Toko Bunga Sunflower</h1>
    <p class="page-subtitle">Masuk untuk mulai mencatat penjualan, stok barang, dan nota digital.</p>

    <form class="mt-5" method="post" action="index.php">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
        <div class="form-row">
            <label for="email">Email</label>
            <input class="input" id="email" name="email" type="email" required autocomplete="username" placeholder="Email">
        </div>
        <div class="form-row">
            <label for="password">Kata Sandi</label>
            <input class="input" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
        </div>
        <button class="btn btn-primary btn-lg btn-block" type="submit">Masuk</button>
    </form>


</div>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
