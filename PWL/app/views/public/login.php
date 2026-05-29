<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    /* TRIK SAKTI: Sembunyikan Navbar khusus di halaman ini agar bersih */
    nav.navbar { display: none !important; }
    
    /* Sesuaikan tinggi layar karena navbar sudah hilang */
    .login-section { min-height: 100vh; display: flex; align-items: center; padding: 40px 0; }
    
    .login-card {
        background-color: #1a1a1a;
        border: 1px solid #333;
        border-radius: 15px;
        overflow: hidden;
    }
    
    .login-header { background-color: #dc3545; color: white; padding: 25px; border: none; }
    .form-label { color: #ffffff; font-weight: 500; margin-bottom: 8px; }
    
    .form-control {
        background-color: #0d0d0d !important; 
        border: 1px solid #444 !important;
        color: white !important; 
        padding: 12px 15px; 
        border-radius: 8px;
    }
    
    .form-control:focus {
        background-color: #0d0d0d; 
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25); 
        color: white;
    }
    
    .form-control::placeholder { color: #999999; }
    
    .btn-login {
        background-color: #dc3545; 
        border: none; 
        padding: 12px;
        font-weight: bold; 
        border-radius: 8px; 
        transition: 0.3s;
    }
    
    .btn-login:hover { 
        background-color: #a71d2a; 
        transform: translateY(-2px); 
        box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3); 
    }
    
    .element-to-animate { position: relative; }
</style>

<section class="login-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                
                <?php if(isset($_GET['pesan']) && $_GET['pesan'] == 'harus_login'): ?>
                    <div class="alert alert-warning shadow-sm border-0 mb-4 element-to-animate text-center fw-bold">
                        <i class="fa-solid fa-lock me-2"></i> Akses Ditolak: Anda harus login terlebih dahulu.
                    </div>
                <?php endif; ?>

                <div class="login-card shadow-lg element-to-animate">
                    <div class="login-header text-center">
                        <h4 class="mb-0 fw-bold"><i class="fa-solid fa-user-shield me-2"></i> Secure Login</h4>
                        <p class="small mb-0 mt-1 text-light">Portal IT Helpdesk Kelompok 3</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 text-white">
                        <form id="formLogin">
                            <div class="mb-4">
                                <label class="form-label">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="adminhelpdesk@gmail.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fa-solid fa-key"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100 btn-login shadow mt-2" id="btnLogin">
                                <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem
                            </button>
                        </form>
                        
                        <div id="notifLogin" class="mt-4"></div>
                    </div>
                </div>

                <div class="text-center mt-4 element-to-animate">
                    <p class="text-light small mb-1">
                        Belum punya akun? <a href="index.php?action=register" class="text-danger fw-bold text-decoration-none">Daftar sekarang &rarr;</a>
                    </p>
                    <p class="small">
                        <a href="index.php?action=home" class="text-secondary text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Beranda</a>
                    </p>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<script>
    $(document).ready(function() {
        // Efek transisi muncul yang halus
        $('.element-to-animate').css({'opacity': 0, 'transform': 'translateY(30px)'});
        $('.element-to-animate').each(function(index) {
            var $el = $(this);
            setTimeout(function() {
                $el.animate({ opacity: 1 }, 800);
                $el.css({'transform': 'translateY(0)', 'transition': 'transform 0.8s ease-out'});
            }, index * 150); 
        });

        // Logika Pengiriman AJAX
        $('#formLogin').on('submit', function(e) {
            e.preventDefault(); 
            let btn = $('#btnLogin');
            let notif = $('#notifLogin');
            
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Memverifikasi...');
            notif.html('');

            $.ajax({
                url: 'index.php?action=submit_login',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        notif.html(`<div class="alert alert-success border-0 shadow"><i class="fa-solid fa-circle-check me-2"></i> ${response.message}</div>`);
                        
                        // Redirect ke halaman Home setelah 1 detik
                        setTimeout(function() {
                            window.location.href = 'index.php?action=home';
                        }, 1000);
                    } else {
                        // Tampilkan pesan error (Email/Password salah)
                        notif.html(`<div class="alert alert-danger border-0 shadow"><i class="fa-solid fa-triangle-exclamation me-2"></i> ${response.message}</div>`);
                        btn.prop('disabled', false).html('<i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem');
                    }
                },
                error: function() {
                    notif.html('<div class="alert alert-danger border-0 shadow">Gagal terhubung ke server! Periksa koneksi Anda.</div>');
                    btn.prop('disabled', false).html('<i class="fa-solid fa-right-to-bracket me-2"></i> Masuk ke Sistem');
                }
            });
        });
    });
</script>