<?php
require_once __DIR__ . '/admin_panel/config.php';

// prepare dynamic values with sensible defaults
$heroTitle = ayarGetir('hero_baslik') ?? 'İnşaat Şirketi';
$heroHeading = ayarGetir('hero_alt_baslik') ?? "İÇ MEKANLARINIZI  <br>   BİZİMLE DEKORE EDİN";
$contactPhone1 = ayarGetir('telefon1') ?? '0538 455 0340';
$contactPhone2 = ayarGetir('telefon2') ?? '0552 684 0642';
$instagramLink = ayarGetir('instagram') ?? 'https://www.instagram.com/ert_designn?igsh=bWZuYWxidHRsYzN1';

// Galeri görselleri çek
$galeriFoto = [];
if ($pdo) {
    $stmt = $pdo->query("SELECT id, baslik, aciklama, resim_adi FROM galeri ORDER BY upload_tarihi DESC LIMIT 20");
    $galeriFoto = $stmt->fetchAll();
}

?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERT DESİGN-Dönüşüme Sahip Ol</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
</head>
<body>

    <header id="main-header">
        <nav class="container">
           <div class="site-header">
    <div class="logo">
        <a href="#">
            <img src="assets/img/logo.png" alt="Ert Design Logo" class="header-logo-image">
        </a>
    </div>
    </div>
            <ul class="nav-links">
                <li class="nav-item">
                    <a href="#proje">PROJE</a>
                    <ul class="nav-dropdown">
                        <li><a href="#proje-devam">Devam Eden Projeler</a></li>
                        <li><a href="#proje-bitmis">Bitmiş Projeler</a></li>
                    </ul>
                </li>
                <li><a href="#galeri">GALERİ</a></li>
                <li><a href="#lokasyon">LOKASYON</a></li>
                <li><a href="#iletisim" class="btn-contact">İLETİŞİM</a></li>
            </ul>
            <div class="menu-toggle">
                <span></span>
                <span></span>
            </div>
            <button id="theme-toggle" class="theme-toggle" aria-label="Tema değiştir">🌙</button>
        </nav>
    </header>

    <section id="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content container">
            <h5><?php echo $heroTitle; ?></h5>
            <h1><?php echo $heroHeading; ?></h1>
            <p>ERT FARKINI YANSITMAYA EN AZ SİZİN KADAR HEYECANLI !</p>
            <div class="hero-btns">
                <a href="#iletisim" class="btn-primary">TEKLİF ALIN</a>

            </div>
        </div>
    </section>
    <section id="proje" class="section-padding">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-text">
                <h6 class="subtitle">İÇ DİZAYN MI ?</h6>    
                <h2>ERT DESİGN</h2>
                <p>Evinizde değişim zamanı geldi mi? Anahtar teslim dekorasyon çözümlerimizle tanışın, gerisini bize bırakın.</p>
                <p>Yaptığımız İşler Sadece Evlerle Kalmıyor,Aynı Zamanda İş Yerleri İçin de Hizmet Veriyoruz.</p>
            </div>
           
                
            </div>
        </div>

        <div class="features-grid">
            <div class="feature-card">
                <div class="icon-box"></div>
                <h4>Cleep İn Asma Tavan</h4>
                <p>Taş Yünü Asma Tavan</p>
            </div>
            <div class="feature-card">
                <div class="icon-box"></div>
                <h4>Asma Tavan</h4>
                <p>Ahşap Asma Tavan , Metal Asma Tavan </p>
            </div>
            <div class="feature-card">
                <div class="icon-box"></div>
                <h4>Bafflee</h4>
                <p>Petek Asma Tavan </p>
            </div>
        </div>
    </div>
</section>
<section id="galeri" class="section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <h6 class="subtitle">İŞLERİMİZ</h6>
            <h2>ERT DESİGN</h2>
        </div>
        
        <div class="swiper-container gallery-slider">
            <div class="swiper-wrapper">
                <?php if (!empty($galeriFoto)): ?>
                    <?php foreach ($galeriFoto as $foto): ?>
                    <div class="swiper-slide">
                        <img src="assets/img/<?php echo htmlspecialchars($foto['resim_adi']); ?>" alt="<?php echo htmlspecialchars($foto['baslik']); ?>" loading="lazy">
                        <div class="swiper-lazy-preloader swiper-lazy-preloader-white"></div>
                        <div class="slide-caption"><?php echo htmlspecialchars($foto['baslik'] ?? $foto['aciklama'] ?? 'Galeri'); ?></div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <!-- Galeri boş, örnek slide göster -->
                    <div class="swiper-slide">
                        <div style="width:100%;height:400px;background:#ddd;display:flex;align-items:center;justify-content:center;">
                            <p>Galeri henüz boş. Admin panelinden resim ekleyin.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>

<section id="lokasyon" class="section-padding">
    <div class="container">
        <div class="location-grid">
            <div class="location-info">
                <h6 class="subtitle">KONUM</h6>
                <h2>KONYA KULU</h2>
                <p>İşlerimizi Konum Farketmeksizin Yanınıza Taşıyoruz</p>
               
            </div>
            <div class="location-map">
                <div class="map-placeholder">
                    <iframe class="map-embed" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d49543.22831440565!2d33.03063580198111!3d39.096183650363926!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x14d38aa39085d9cb%3A0x4deb2876ac778fca!2sKulu%2C%20Konya!5e0!3m2!1str!2str!4v1772152556858!5m2!1str!2str" width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
<section id="iletisim" class="section-padding bg-dark">
    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-info">
                <h6 class="subtitle">İLETİŞİM</h6>
                <h2 class="text-white">HEMEN FIRSATLARIMIZDAN YARARLANIN </h2>
                <p class="text-light">Aşağıdaki formuyla bize ulaşın veya Whatsapp ile direkt iletişime geçin</p>
                <div class="contact-direct">
                    <p><strong>OĞUZ YILMAZ:</strong> <?php echo htmlspecialchars($contactPhone1); ?></p>
                    <p><strong>OSMAN YILMAZ:</strong> <?php echo htmlspecialchars($contactPhone2); ?></p>
                    <p class="phone-link">HAYALLERİNİZİ TASARLIYORUZ.</p>
                </div>
            </div>
            
            <div class="contact-form-box">
                <?php if (isset($_GET['error'])): ?>
                    <p style="color:#ff6b6b;margin-bottom:12px;">✗ <?php echo htmlspecialchars($_GET['error']); ?></p>
                <?php endif; ?>
                <?php if (isset($_GET['success'])): ?>
                    <p style="color:#51cf66;margin-bottom:12px;">✓ <?php echo htmlspecialchars($_GET['success']); ?></p>
                <?php endif; ?>
                
                <form method="post" action="form-gonder.php" novalidate style="display:flex;flex-direction:column;gap:12px;">
                    <input type="text" name="ad_soyad" placeholder="Ad Soyad" required style="padding:10px;border:1px solid #ccc;border-radius:4px;background:#fff;color:#222;">
                    <input type="email" name="email" placeholder="Email" required style="padding:10px;border:1px solid #ccc;border-radius:4px;background:#fff;color:#222;">
                    <input type="tel" name="telefon" placeholder="Telefon (opsiyonel)" style="padding:10px;border:1px solid #ccc;border-radius:4px;background:#fff;color:#222;">
                    <textarea name="mesaj" placeholder="Mesajınız" rows="4" required style="padding:10px;border:1px solid #ccc;border-radius:4px;background:#fff;color:#222;"></textarea>
                    <button type="submit" style="padding:10px;background:#007bff;color:#fff;border:none;border-radius:4px;cursor:pointer;">Gönder</button>
                </form>
                
                <div style="margin-top:16px;padding-top:16px;border-top:1px solid #444;">
                    <a href="https://wa.me/905384550340" target="_blank" rel="noopener noreferrer" class="btn-whatsapp" aria-label="WhatsApp ile görüş">📱 WHATSAPP İLE GÖRÜŞ</a>
                </div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="container footer-bottom">
        <p>&copy; 2026 ERT DESİGN. Tüm Hakları Saklıdır.</p>
        <div class="social-links">
            <a href="<?php echo htmlspecialchars($instagramLink); ?>" target="_blank" rel="noopener noreferrer">Instagram</a>
            <a href="#">Linkedin</a>
        </div>
    </div>
</footer>
    

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
