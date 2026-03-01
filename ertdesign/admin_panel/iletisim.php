<?php
require_once __DIR__ . '/config.php';
adminKoruma();

$success = false;

// Mesaj silme
if (isset($_GET['sil'])) {
    $id = (int)$_GET['sil'];
    $stmt = $pdo->prepare("DELETE FROM iletisim_mesajlari WHERE id = ?");
    $stmt->execute([$id]);
    $success = true;
}

// Tüm mesajları çek
$stmt = $pdo->query("SELECT id, ad_soyad, email, telefon, mesaj, gonderim_tarihi FROM iletisim_mesajlari ORDER BY gonderim_tarihi DESC");
$mesajlar = $stmt->fetchAll();
?>
<!doctype html>
<html lang="tr">
<head>
    <meta charset="utf-8">
    <title>İletişim Mesajları</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<?php include 'header.php'; ?>
<div class="container">
    <a href="dashboard.php" class="back-btn">← Geri Dön</a>
    <h1>İletişim Mesajları (<?php echo count($mesajlar); ?>)</h1>
    
    <?php if ($success): ?><p class="success">✓ Mesaj silindi.</p><?php endif; ?>
    
    <?php if (count($mesajlar) === 0): ?>
        <p class="empty">Henüz mesaj yok.</p>
    <?php else: ?>
    <table>
        <thead>
            <tr>
                <th>Ad Soyad</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Tarih</th>
                <th>İşlem</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($mesajlar as $m): ?>
            <tr>
                <td><?php echo htmlspecialchars($m['ad_soyad']); ?></td>
                <td><a href="mailto:<?php echo htmlspecialchars($m['email']); ?>"><?php echo htmlspecialchars($m['email']); ?></a></td>
                <td><?php echo htmlspecialchars($m['telefon']); ?></td>
                <td><?php echo $m['gonderim_tarihi']; ?></td>
                <td>
                    <button onclick="toggleMessage(<?php echo $m['id']; ?>)">Görüntüle</button>
                    <a href="?sil=<?php echo $m['id']; ?>" onclick="return confirm('Silmek istediğinize emin misiniz?')"><button class="delete-btn">Sil</button></a>
                </td>
            </tr>
            <tr id="msg-<?php echo $m['id']; ?>" class="fade-toggle hidden">
                <td colspan="5">
                    <div class="message-box">
                        <strong>Mesaj:</strong><br>
                        <?php echo nl2br(htmlspecialchars($m['mesaj'])); ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>

<script>
function toggleMessage(id) {
    var row = document.getElementById('msg-' + id);
    if (row.classList.contains('hidden')) {
        row.classList.remove('hidden');
        row.classList.add('visible');
    } else {
        row.classList.remove('visible');
        row.classList.add('hidden');
        // give time for animation before setting display none
        setTimeout(function(){ row.style.display='none'; }, 400);
    }
    row.style.display = 'table-row';
}
</script>
</body>
</html>