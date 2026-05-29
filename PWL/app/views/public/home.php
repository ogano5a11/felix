<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    /* Mengatur ruang napas agar section utama memakan tinggi layar yang pas */
    header#home { 
        min-height: 75vh; 
        display: flex; 
        align-items: center; 
        padding-top: 60px;
    }
    
    .content-box { position: relative; z-index: 2; }
    
    /* Tombol Interaktif */
    .btn-hero {
        background-color: #dc3545; 
        color: white; 
        border-radius: 50px; 
        padding: 14px 40px; 
        border: 2px solid #dc3545; 
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
    }
    .btn-hero:hover {
        background-color: #0d0d0d;
        color: #dc3545;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.5);
    }

    /* Kustomisasi Kartu Teaser */
    .teaser-section { padding: 80px 0; background-color: #0d0d0d; }
    .teaser-card { 
        background-color: #121212; 
        border: 1px solid #222; 
        border-radius: 15px; 
        padding: 40px 30px; 
        height: 100%;
        transition: all 0.4s ease;
        position: relative;
        overflow: hidden;
    }
    .teaser-icon { 
        font-size: 45px; 
        color: #dc3545; 
        margin-bottom: 25px; 
        transition: transform 0.4s ease;
    }
    
    /* Garis Interaktif saat di-hover dengan jQuery nanti */
    .teaser-card::after {
        content: ''; position: absolute; bottom: 0; left: 0; width: 0%; height: 3px;
        background-color: #dc3545; transition: width 0.4s ease;
    }
    .teaser-card.hovered::after { width: 100%; }
    .teaser-card.hovered { transform: translateY(-10px); border-color: #dc3545; }
    .teaser-card.hovered .teaser-icon { transform: scale(1.1); color: #fff; }

    /* Cursor untuk efek ngetik */
    .typing-cursor {
        display: inline-block;
        width: 3px;
        height: 1em;
        background-color: #dc3545;
        margin-left: 5px;
        animation: blink 0.7s infinite;
        vertical-align: middle;
    }
    @keyframes blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    
    .element-to-animate { position: relative; }
</style>

<header id="home">
    <div class="container header-content">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <div class="content-box element-to-animate">
                    
                    <h1 class="display-4 fw-bold text-white mb-3">
                        Selamat Datang di Portal <br>
                        <span id="typed-text" class="text-danger"></span><span class="typing-cursor"></span>
                    </h1> 
                    
                    <p class="mt-4 mb-5 lead text-secondary mx-auto" style="max-width: 750px; line-height: 1.8;">
                        Sistem pelaporan dan penanganan kendala infrastruktur IT, manajemen jaringan, dan basis data terpadu yang dikembangkan secara profesional oleh Kelompok 3.
                    </p>
                    
                    <a href="index.php?action=create_ticket" class="btn fw-bold btn-hero text-decoration-none">
                        <i class="fa-solid fa-bolt me-2"></i> Buat Laporan Baru
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="teaser-section border-top border-secondary">
    <div class="container">
        <div class="row g-4 justify-content-center text-white text-start">
            
            <div class="col-lg-4 col-md-6">
                <div class="teaser-card shadow-lg element-to-animate">
                    <i class="fa-solid fa-server teaser-icon d-block"></i>
                    <h4 class="mb-3 fw-bold">Katalog Layanan</h4>
                    <p class="text-secondary mb-4 small">Lihat cakupan dukungan teknis kami, mulai dari troubleshooting jaringan LAN/WAN hingga pemeliharaan keamanan server.</p>
                    <a href="index.php?action=services" class="btn btn-outline-light btn-sm rounded-pill px-4">Lihat Layanan &rarr;</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="teaser-card shadow-lg element-to-animate" style="animation-delay: 0.15s;">
                    <i class="fa-solid fa-users-gear teaser-icon d-block"></i>
                    <h4 class="mb-3 fw-bold">Tim Engineer Kami</h4>
                    <p class="text-secondary mb-4 small">Kenali para spesialis jaringan dan pengembang sistem di balik layar operasional ekosistem Helpdesk Kelompok 3.</p>
                    <a href="index.php?action=about" class="btn btn-outline-light btn-sm rounded-pill px-4">Lihat Profil &rarr;</a>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6">
                <div class="teaser-card shadow-lg element-to-animate" style="animation-delay: 0.3s;">
                    <i class="fa-solid fa-satellite-dish teaser-icon d-block"></i>
                    <h4 class="mb-3 fw-bold">Lacak Progres</h4>
                    <p class="text-secondary mb-4 small">Pantau status perbaikan infrastruktur yang Anda laporkan secara real-time menggunakan sistem ID Laporan yang aman.</p>
                    <a href="index.php?action=cek_tiket" class="btn btn-danger btn-sm rounded-pill px-4">Cek Status &rarr;</a>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<script>
    $(document).ready(function() {
        
        // 1. Animasi Masuk (Fade-in & Slide Up)
        $('.element-to-animate').css({'opacity': 0, 'transform': 'translateY(40px)'});
        $('.element-to-animate').each(function(index) {
            var $el = $(this);
            setTimeout(function() {
                $el.animate({ opacity: 1 }, 800);
                $el.css({'transform': 'translateY(0)', 'transition': 'transform 0.8s ease-out'});
            }, index * 200); 
        });

        // 2. Interaktivitas jQuery Hover pada Kartu Teaser
        $('.teaser-card').hover(
            function() {
                // Saat mouse masuk
                $(this).addClass('hovered');
            }, 
            function() {
                // Saat mouse keluar
                $(this).removeClass('hovered');
            }
        );

        // 3. Efek Mengetik Otomatis (Typing Effect) menggunakan murni jQuery & JavaScript
        var textToType = "IT Helpdesk Kelompok 3";
        var typeSpeed = 100; // Kecepatan ngetik dalam milidetik
        var index = 0;
        var $targetElement = $('#typed-text');

        // Fungsi rekursif untuk mengetik huruf satu per satu
        function typeWriter() {
            if (index < textToType.length) {
                $targetElement.append(textToType.charAt(index));
                index++;
                setTimeout(typeWriter, typeSpeed);
            }
        }

        // Jalankan efek mengetik dengan sedikit jeda setelah animasi halaman selesai
        setTimeout(function() {
            typeWriter();
        }, 1000);

    });
</script>