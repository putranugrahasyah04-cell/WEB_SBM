<?php

require_once dirname(__DIR__) . '/config.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isHoneypotFilled()) {
        $error = 'Permintaan ditolak.';
    } else {
        $admin = loadJson('admin.json', []);
        $user = trim($_POST['username'] ?? '');
        $pass = $_POST['password'] ?? '';

        if ($user === ($admin['username'] ?? '') && password_verify($pass, $admin['password'] ?? '')) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_user'] = $user;
            header('Location: index.php');
            exit;
        }

        $error = 'Username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Sate Madura</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="admin-login-body">
    <form method="POST" class="admin-login-form">
        <h1>Login Admin</h1>
        <p class="login-hint">Default: admin / admin123</p>
        <?php if ($error): ?>
        <div class="flash flash-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="website" class="hp-field" tabindex="-1" autocomplete="off">
        <button type="submit">Masuk</button>
        <a href="../index.php">← Kembali ke Website</a>
    </form>
</body>
</html>
