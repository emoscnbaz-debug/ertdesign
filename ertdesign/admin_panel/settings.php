<?php
require_once __DIR__ . '/config.php';
adminKoruma();

$success = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // accepted keys
    $keys = ['telefon1','telefon2','instagram','hero_baslik','hero_alt_baslik'];
    foreach ($keys as $k) {
        if (isset($_POST[$k])) {
            $value = $_POST[$k];
            $stmt = $pdo->prepare(
                "INSERT INTO ayarlar (ayar_anahtar,ayar_deger)
                 VALUES (?,?)
                 ON DUPLICATE KEY UPDATE ayar_deger = VALUES(ayar_deger)"
            );
            $stmt->execute([$k, $value]);
        }
    }
    $success = true;
}

// load current values
$vals = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT ayar_anahtar,ayar_deger FROM ayarlar");
    while ($row = $stmt->fetch()) {
        $vals[$row['ayar_anahtar']] = $row['ayar_deger'];
    }
}
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Site Ayarları</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <h1>Site Ayarları</h1>
    <?php if ($success): ?><p class="success">Ayarlar kaydedildi.</p><?php endif; ?>
    <form method="post">
        <label>Telefon 1
            <input type="text" name="telefon1" value="<?php echo htmlspecialchars($vals['telefon1'] ?? ''); ?>">
        </label>
        <label>Telefon 2
            <input type="text" name="telefon2" value="<?php echo htmlspecialchars($vals['telefon2'] ?? ''); ?>">
        </label>
        <label>Instagram linki
            <input type="text" name="instagram" value="<?php echo htmlspecialchars($vals['instagram'] ?? ''); ?>">
        </label>
        <label>Hero başlık
            <input type="text" name="hero_baslik" value="<?php echo htmlspecialchars($vals['hero_baslik'] ?? ''); ?>">
        </label>
        <label>Hero alt metin (HTML etiketleri kullanılabilir)
            <textarea name="hero_alt_baslik" rows="3"><?php echo htmlspecialchars($vals['hero_alt_baslik'] ?? ''); ?></textarea>
        </label>
        <button type="submit">Kaydet</button>
    </form>
</div>
</body>
</html>