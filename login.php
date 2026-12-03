<?php
require_once __DIR__ . '/config/database.php';
if (!empty($_SESSION['user_id'])) redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = $pdo->prepare('SELECT id,name,password FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([trim($_POST['email'] ?? '')]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['name'];
        redirect('index.php');
    }
    $error = 'Email atau password tidak sesuai.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - <?= e(APP_NAME) ?></title><link rel="stylesheet" href="assets/css/style.css"></head><body class="auth-page"><main class="auth-card"><div class="brand-mark">AM</div><h1>Academic Migration Analyzer</h1><p>Masuk ke panel administrator</p>
<?php if (isset($_GET['setup'])): ?><div class="alert">Administrator berhasil dibuat. Silakan login.</div><?php endif; ?>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Email</label><input type="email" name="email" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="btn primary">Masuk</button></form><small>Belum memiliki akun? Jalankan setup.php terlebih dahulu.</small></main></body></html>
