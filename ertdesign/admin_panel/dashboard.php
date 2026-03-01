<?php
require_once __DIR__ . '/config.php';
adminKoruma();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Admin Paneli</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <h1>Hoşgeldiniz, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h1>
    <p>Bu panelden site içeriğini ve ayarlarını yönetebilirsiniz.</p>
</div>
</body>
</html>