<?php
require_once __DIR__ . '/config.php';

// if already logged in send to dashboard
if (isAdminLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if (adminGirisYap($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Kullanıcı adı veya şifre hatalı.';
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Girişi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Admin Paneli</h1>
</header>
<div class="container login-box">
    <h2>Admin Paneline Giriş</h2>
    <?php if ($error): ?><p class="error"><?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    <form method="post" novalidate>
        <input type="text" name="username" placeholder="Kullanıcı adı" required autofocus>
        <input type="password" name="password" placeholder="Şifre" required>
        <button type="submit">Giriş</button>
    </form>
</div>
</body>
</html>