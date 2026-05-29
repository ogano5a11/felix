<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .about-section { padding: 120px 0 80px; min-height: 100vh; display: flex; align-items: center; }
    
    /* Efek Kartu Interaktif */
    .member-card { 
        background-color: #121212; 
        border: 1px solid #333; 
        border-radius: 20px; 
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); 
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .member-card:hover { 
        transform: translateY(-15px); 
        border-color: #dc3545; 
        box-shadow: 0 15px 30px rgba(220, 53, 69, 0.2); 
    }
    
    /* Garis Merah Estetik di Atas Kartu */
    .member-card::before {
        content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 4px;
        background: linear-gradient(90deg, #dc3545, #ff4d5a);
        transform: scaleX(0); transition: transform 0.4s ease; transform-origin: left;
    }
    .member-card:hover::before { transform: scaleX(1); }

    /* Gambar Profil */
    .profile-img { 
        width: 140px; height: 140px; object-fit: cover; 
        border: 3px solid #333; border-radius: 50%; 
        margin-bottom: 20px; padding: 5px;
        transition: all 0.4s ease;
    }
    .member-card:hover .profile-img { border-color: #dc3545; transform: scale(1.05); }

    /* Skill Bar Animasi */
    .skill-section { display: none; text-align: left; margin-top: 25px; padding-top: 20px; border-top: 1px dashed #333; }
    .progress { height: 18px; background-color: #0a0a0a; border-radius: 10px; border: 1px solid #222; overflow: hidden; }
    .progress-bar { 
        background: linear-gradient(90deg, #a71d2a, #dc3545); 
        font-size: 0.75rem; font-weight: bold; line-height: 18px;
    }
    
    .element-to-animate { position: relative; }
</style>

<section class="about-section" id="about">
    <div class="container text-center text-white">
        
        <div class="header-about mb-5 element-to-animate">
            <span class="badge bg-dark text-danger border border-danger mb-3 px-3 py-2 rounded-pill shadow-sm">
                <i class="fa-solid fa-code-branch me-1"></i> Tim Pengembang
            </span>
            <h2 class="mb-3 fw-bold display-5">Di Balik <span class="text-danger">Sistem Helpdesk</span></h2>
            <p class="lead text-secondary mx-auto" style="max-width: 700px;">Kami adalah mahasiswa Informatika yang berfokus pada infrastruktur jaringan, keamanan data, dan pengembangan web.</p>
            <p class="text-secondary small mx-auto" style="max-width: 800px;">Ekosistem IT Helpdesk ini kami kembangkan tidak hanya sebagai simulasi layanan industri nyata, tetapi juga sebagai pemenuhan target kompetensi <strong class="text-light">Desain Web Interaktif berbasis jQuery & Bootstrap</strong>.</p>
        </div>

        <div class="row justify-content-center g-4 mt-2">                
            
            <div class="col-lg-4 col-md-6 mb-4 element-to-animate">
                <div class="card member-card text-white p-4 shadow-lg">
                    <div class="card-body">
                        <img src="public_assets/images/rizal.jpg" class="profile-img shadow" alt="Rizal" onerror="this.src='https://ui-avatars.com/api/?name=Rizal+Wira&background=1a1a1a&color=dc3545&size=150&bold=true'">
                        <h5 class="fw-bold mb-1">Rizal Wira Pambudi</h5>
                        <p class="text-danger small fw-bold mb-4">Frontend / UI Engineer</p> 
                        <button class="btn btn-outline-light btn-sm toggle-btn rounded-pill px-4 w-100" data-target="#skill-rizal">
                            <i class="fa-solid fa-layer-group me-1"></i> Lihat Detail Skill
                        </button>
                        
                        <div class="skill-section" id="skill-rizal">
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>HTML & CSS</span> <span class="text-light">90%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="90%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>JavaScript / jQuery</span> <span class="text-light">85%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="85%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>Bootstrap 5</span> <span class="text-light">80%</span></label>
                            <div class="progress"><div class="progress-bar skill-bar" data-width="80%"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 element-to-animate" style="animation-delay: 0.1s;">
                <div class="card member-card text-white p-4 shadow-lg">
                    <div class="card-body">
                        <img src="public_assets/images/daniel.jpeg" class="profile-img shadow" alt="Daniel" onerror="this.src='https://ui-avatars.com/api/?name=Daniel+Hamonangan&background=1a1a1a&color=dc3545&size=150&bold=true'">
                        <h5 class="fw-bold mb-1">Daniel Hamonangan</h5>
                        <p class="text-danger small fw-bold mb-4">Network & Cybersecurity</p>
                        <button class="btn btn-outline-light btn-sm toggle-btn rounded-pill px-4 w-100" data-target="#skill-daniel">
                            <i class="fa-solid fa-layer-group me-1"></i> Lihat Detail Skill
                        </button>
                        
                        <div class="skill-section" id="skill-daniel">
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>Cisco & Secure Networking</span> <span class="text-light">85%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="85%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>Linux Terminal & Bash</span> <span class="text-light">80%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="80%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>SQL, Python & PHP</span> <span class="text-light">75%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="75%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>IoT Systems (Expoready)</span> <span class="text-light">80%</span></label>
                            <div class="progress"><div class="progress-bar skill-bar" data-width="80%"></div></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4 element-to-animate" style="animation-delay: 0.2s;">
                <div class="card member-card text-white p-4 shadow-lg">
                    <div class="card-body">
                        <img src="public_assets/images/felix.jpeg" class="profile-img shadow" alt="Felix" onerror="this.src='https://ui-avatars.com/api/?name=Felix+Ewaldo&background=1a1a1a&color=dc3545&size=150&bold=true'">
                        <h5 class="fw-bold mb-1">Felix Ewaldo</h5>
                        <p class="text-danger small fw-bold mb-4">System Analyst & Support</p>
                        <button class="btn btn-outline-light btn-sm toggle-btn rounded-pill px-4 w-100" data-target="#skill-felix">
                            <i class="fa-solid fa-layer-group me-1"></i> Lihat Detail Skill
                        </button>
                        
                        <div class="skill-section" id="skill-felix">
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>Public Speaking</span> <span class="text-light">95%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="95%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>System Analysis</span> <span class="text-light">80%</span></label>
                            <div class="progress mb-3"><div class="progress-bar skill-bar" data-width="80%"></div></div>
                            
                            <label class="small text-secondary mb-1 d-flex justify-content-between"><span>UI/UX Layout</span> <span class="text-light">75%</span></label>
                            <div class="progress"><div class="progress-bar skill-bar" data-width="75%"></div></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<script>
    $(document).ready(function() {
        
        // Animasi Masuk (Fade & Slide Up)
        $('.element-to-animate').css({'opacity': 0, 'transform': 'translateY(40px)'});
        $('.element-to-animate').each(function(index) {
            var $el = $(this);
            setTimeout(function() {
                $el.animate({ opacity: 1 }, 800);
                $el.css({'transform': 'translateY(0)', 'transition': 'transform 0.8s ease-out'});
            }, index * 200); 
        });

        // Toggle Skill Interaktif dengan Animasi Lebar (Width)
        $('.toggle-btn').click(function() {
            var targetId = $(this).data('target');
            var $btn = $(this);
            var $skillSection = $(targetId);

            // Ubah tampilan tombol saat diklik
            if($skillSection.is(':hidden')) {
                $btn.html('<i class="fa-solid fa-chevron-up me-1"></i> Tutup Detail').removeClass('btn-outline-light').addClass('btn-danger');
            } else {
                $btn.html('<i class="fa-solid fa-layer-group me-1"></i> Lihat Detail Skill').removeClass('btn-danger').addClass('btn-outline-light');
            }

            // Animasi Buka/Tutup dengan Progress Bar yang "mengisi" secara dinamis
            $skillSection.slideToggle(400, function() {
                if ($(this).is(':visible')) {
                    // Set panjang awal 0, lalu animasikan ke ukuran sebenarnya
                    $(this).find('.skill-bar').css('width', '0%').each(function() {
                        var targetWidth = $(this).data('width');
                        $(this).animate({ width: targetWidth }, 1000, 'swing');
                    });
                } else {
                    // Kembalikan ke 0 saat ditutup
                    $(this).find('.skill-bar').css('width', '0%');
                }
            });
        });

    });
</script>