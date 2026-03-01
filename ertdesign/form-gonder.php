<?php
require_once __DIR__ . '/admin_panel/config.php';

// POST kontrol
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$ad_soyad = trim($_POST['ad_soyad'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefon = trim($_POST['telefon'] ?? '');
$mesaj = trim($_POST['mesaj'] ?? '');

// Basit validasyon
if (!$ad_soyad || !$email || !$mesaj) {
    header('Location: index.php?error=Lütfen tüm alanları doldurunuz');
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: index.php?error=Geçerli bir email adresi giriniz');
    exit;
}

// Veritabanına kaydet
if ($pdo) {
    $stmt = $pdo->prepare(
        "INSERT INTO iletisim_mesajlari (ad_soyad, email, telefon, mesaj) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$ad_soyad, $email, $telefon, $mesaj]);
}

// Başarılı yönlendir
header('Location: index.php?success=Mesajınız başarıyla gönderildi. En kısa sürede sizinle iletişime geçeceğiz.');
exit;
