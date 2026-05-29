<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .login-section { padding: 120px 0 80px; min-height: 80vh; display: flex; align-items: center; }
    .login-card { background-color: #1a1a1a; border: 1px solid #333; border-radius: 15px; overflow: hidden; }
    .login-header { background-color: #dc3545; color: white; padding: 25px; border: none; }
    .form-label { color: #ffffff; font-weight: 500; margin-bottom: 8px; }
    .form-control { background-color: #0d0d0d !important; border: 1px solid #444 !important; color: white !important; padding: 12px 15px; border-radius: 8px; }
    .form-control:focus { background-color: #0d0d0d; border-color: #dc3545 !important; box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25); color: white; }
    .btn-login { background-color: #dc3545; border: none; padding: 12px; font-weight: bold; border-radius: 8px; transition: 0.3s; }
    .btn-login:hover { background-color: #a71d2a; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3); }
    .element-to-animate { position: relative; }
</style>

<section class="login-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7">
                
                <div class="login-card shadow-lg element-to-animate">
                    <div class="login-header text-center">
                        <h4 class="mb-0 fw-bold"><i class="fa-solid fa-user-plus me-2"></i> Buat Akun Baru</h4>
                        <p class="small mb-0 mt-1 text-light">Daftar untuk membuat laporan kendala IT</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5 text-white">
                        <form id="formRegister">
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fa-solid fa-user"></i></span>
                                    <input type="text" name="nama" class="form-control" placeholder="Nama Anda" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email Kantor</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fa-solid fa-envelope"></i></span>
                                    <input type="email" name="email" class="form-control" placeholder="email@gmail.com" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fa-solid fa-key"></i></span>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label class="form-label">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fa-solid fa-check-double"></i></span>
                                    <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password" required>
                                </div>
                            </div>
                            
                            <button type="submit" class="btn btn-danger w-100 btn-login shadow" id="btnRegister">
                                <i class="fa-solid fa-paper-plane me-2"></i> Daftarkan Akun
                            </button>
                        </form>
                        
                        <div id="notifRegister" class="mt-4"></div>
                    </div>
                </div>

                <div class="text-center mt-4 element-to-animate">
                    <p class="text-light small">Sudah memiliki akun? <a href="index.php?action=login" class="text-danger fw-bold text-decoration-none">Login di sini &rarr;</a></p>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<script>
    $(document).ready(function() {
        $('.element-to-animate').css({'opacity': 0, 'transform': 'translateY(30px)'});
        $('.element-to-animate').each(function(index) {
            var $el = $(this);
            setTimeout(function() {
                $el.animate({ opacity: 1 }, 800);
                $el.css({'transform': 'translateY(0)', 'transition': 'transform 0.8s ease-out'});
            }, index * 150); 
        });

        $('#formRegister').on('submit', function(e) {
            e.preventDefault(); 
            let btn = $('#btnRegister');
            let notif = $('#notifRegister');
            
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Memproses...');
            notif.html('');

            $.ajax({
                url: 'index.php?action=submit_register',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        notif.html(`<div class="alert alert-success border-0 shadow"><i class="fa-solid fa-circle-check me-2"></i> ${response.message}</div>`);
                        $('#formRegister')[0].reset();
                        setTimeout(function() {
                            window.location.href = 'index.php?action=login';
                        }, 2000);
                    } else {
                        notif.html(`<div class="alert alert-danger border-0 shadow"><i class="fa-solid fa-triangle-exclamation me-2"></i> ${response.message}</div>`);
                        btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i> Daftarkan Akun');
                    }
                },
                error: function() {
                    notif.html('<div class="alert alert-danger border-0 shadow">Gagal terhubung ke server!</div>');
                    btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i> Daftarkan Akun');
                }
            });
        });
    });
</script>