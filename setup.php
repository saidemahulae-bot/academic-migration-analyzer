<?php
require_once __DIR__ . '/config/database.php';

$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $count === 0) {
    verify_csrf();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $error = 'Isi nama, email yang valid, dan password minimal 10 karakter.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (name,email,password) VALUES (?,?,?)');
        $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
        header('Location: ' . BASE_URL . '/login.php?setup=success');
        exit;
    }
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Setup Administrator</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body class="auth-page"><main class="auth-card"><h1>Setup Administrator</h1>
<?php if ($count > 0): ?><div class="alert">Administrator sudah dibuat. Demi keamanan, hapus file setup.php dari server.</div>
<?php else: ?><p>Buat akun administrator pertama. Password minimal 10 karakter.</p>
<?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Nama</label><input name="name" required><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" minlength="10" required><button class="btn primary">Buat Administrator</button></form><?php endif; ?>
</main></body></html>
