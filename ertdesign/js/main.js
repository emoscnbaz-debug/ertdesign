$(document).ready(function() {
    // Scroll Event: Header Değişimi
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('#main-header').addClass('scrolled');
        } else {
            $('#main-header').removeClass('scrolled');
        }
    });

    // Yumuşak Kaydırma (Smooth Scroll)
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if (target.length) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 80
            }, 800);
        }
    });

    // Tema değiştirici: localStorage ile tercih saklama
    var savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        document.body.classList.add('dark');
        $('#theme-toggle').text('☀️');
    } else {
        $('#theme-toggle').text('🌙');
    }

    $('#theme-toggle').on('click', function() {
        document.body.classList.toggle('dark');
        var isDark = document.body.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        $(this).text(isDark ? '☀️' : '🌙');
    });
});
// Galeri Slider Başlatma (Güncellenmiş & Optimize Edilmiş)
var swiper = new Swiper('.gallery-slider', {
    slidesPerView: 1,
    spaceBetween: 10, // Slaytlar arası küçük boşluk
    loop: true, // Sonsuz döngü
    centeredSlides: true,
    
    // Performans için Lazy Loading aktif
    lazy: {
        loadPrevNext: true, // Önceki ve sonraki fotoğrafı da önceden yükle
    },

    // Otomatik oynatma (Lüks hissi için)
    autoplay: {
        delay: 5000, // 5 saniyede bir değiştir
        disableOnInteraction: false, // Kullanıcı dokunsa bile devam et
    },

    pagination: {
        el: '.swiper-pagination',
        clickable: true,
        dynamicBullets: true, // Noktaları dinamik boyutta yap (şık görünür)
    },
    navigation: {
        nextEl: '.swiper-button-next',
        prevEl: '.swiper-button-prev',
    },
    
    // Klavye ile kontrol
    keyboard: {
        enabled: true,
    },
});