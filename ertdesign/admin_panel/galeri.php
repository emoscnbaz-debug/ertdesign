<?php
require_once __DIR__ . '/config.php';
adminKoruma();

$success = false;
$error = '';

// Resim yükleme
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['resim'])) {
    $baslik = $_POST['baslik'] ?? '';
    $aciklama = $_POST['aciklama'] ?? '';
    $file = $_FILES['resim'];
    
    // Dosya kontrolleri
    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed)) {
        $error = 'Sadece JPEG, PNG veya WebP formatında resim yükleyebilirsiniz.';
    } elseif ($file['size'] > 5 * 1024 * 1024) {
        $error = 'Resim boyutu 5MB\'dan küçük olmalıdır.';
    } else {
        // Dosya adını unique yap
        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'galeri_' . time() . '.' . $ext;
        $uploadDir = __DIR__ . '/../assets/img/';
        $uploadPath = $uploadDir . $filename;
        
        // Directory kontrolü
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        // Dosyayı kopyala
        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
            // Veritabanına kaydet
            $stmt = $pdo->prepare(
                "INSERT INTO galeri (baslik, aciklama, resim_adi) VALUES (?, ?, ?)"
            );
            $stmt->execute([$baslik, $aciklama, $filename]);
            $success = true;
        } else {
            $error = 'Dosya yüklenirken hata oluştu.';
        }
    }
}

// Resim silme
if (isset($_GET['sil'])) {
    $id = (int)$_GET['sil'];
    $stmt = $pdo->prepare("SELECT resim_adi FROM galeri WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $filePath = __DIR__ . '/../assets/img/' . $row['resim_adi'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $delStmt = $pdo->prepare("DELETE FROM galeri WHERE id = ?");
        $delStmt->execute([$id]);
        $success = true;
    }
}

// Tüm görselleri çek
$stmt = $pdo->query("SELECT id, baslik, aciklama, resim_adi, upload_tarihi FROM galeri ORDER BY upload_tarihi DESC");
$gorseller = $stmt->fetchAll();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>Galeri Yönetimi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <h1>Galeri Yönetimi</h1>
    
    <?php if ($success): ?><p class="success">✓ İşlem başarılı.</p><?php endif; ?>
    <?php if ($error): ?><p class="error">✗ <?php echo htmlspecialchars($error); ?></p><?php endif; ?>
    
    <div class="form-box">
        <h2>Yeni Resim Ekle</h2>
        <form method="post" enctype="multipart/form-data" novalidate>
            <input type="text" name="baslik" placeholder="Resim başlığı (opsiyonel)" />
            <textarea name="aciklama" placeholder="Resim açıklaması (opsiyonel)" rows="3"></textarea>
            <input type="file" name="resim" accept="image/*" required />
            <button type="submit">Resim Yükle</button>
        </form>
    </div>
    
    <h2>Yüklü Resimler (<?php echo count($gorseller); ?>)</h2>
    <div class="gallery-grid">
        <?php foreach ($gorseller as $g): ?>
        <div class="gallery-item">
            <img src="../assets/img/<?php echo htmlspecialchars($g['resim_adi']); ?>" alt="">
            <h3><?php echo htmlspecialchars($g['baslik'] ?? 'Başlıksız'); ?></h3>
            <p><?php echo htmlspecialchars(substr($g['aciklama'] ?? '', 0, 50)); ?></p>
            <small><?php echo $g['upload_tarihi']; ?></small>
            <form method="get" style="margin-top:8px">
                <input type="hidden" name="sil" value="<?php echo $g['id']; ?>">
                <button type="submit" class="delete-btn" onclick="return confirm('Silmek istediğinize emin misiniz?')">Sil</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>