<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .form-section { padding: 120px 0 60px; }
    .ticket-card { background-color: #1a1a1a; border: 1px solid #333; border-radius: 15px; overflow: hidden; }
    .ticket-header { background-color: #dc3545; color: white; padding: 20px; border: none; }
    .form-label { color: #ffffff; font-weight: 500; margin-bottom: 8px; }
    .form-control, .form-select { background-color: #0d0d0d !important; border: 1px solid #444 !important; color: white !important; padding: 12px 15px; border-radius: 8px; }
    .form-control:focus, .form-select:focus { background-color: #0d0d0d; border-color: #dc3545 !important; box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25); color: white; }
    .form-control::placeholder { color: #999999; }
    .btn-submit { background-color: #dc3545; border: none; padding: 15px; font-weight: bold; border-radius: 8px; transition: 0.3s; }
    .btn-submit:hover { background-color: #a71d2a; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3); }
    .element-to-animate { position: relative; }
</style>

<section class="form-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                
                <div class="ticket-card shadow-lg element-to-animate">
                    <div class="ticket-header text-center">
                        <h4 class="mb-0 fw-bold"><i class="fa-solid fa-headset me-2"></i> Kirim Laporan Kendala IT</h4>
                        <p class="small mb-0 mt-1 text-light">Gunakan formulir ini untuk melaporkan masalah infrastruktur teknis.</p>
                    </div>
                    
                    <div class="card-body p-4 p-md-5">
                        <form id="formTiket">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Nama Pelapor (Terkunci)</label>
                                    <input type="text" class="form-control text-secondary" value="<?= htmlspecialchars($_SESSION['user']['nama']); ?>" readonly>
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label class="form-label">Email Kantor (Terkunci)</label>
                                    <input type="email" class="form-control text-secondary" value="<?= htmlspecialchars($_SESSION['user']['email']); ?>" readonly>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Tingkat Prioritas</label>
                                <select name="priority" class="form-select">
                                    <option value="Low">Low - Gangguan Ringan / Non-Kritis</option>
                                    <option value="Medium" selected>Medium - Gangguan Fungsi Parsial</option>
                                    <option value="High">High - Urgent / Sistem Terhenti (Down)</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Subjek Masalah</label>
                                <input type="text" name="subject" class="form-control" placeholder="Contoh: Akses Database Terputus" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Deskripsi Detail Kendala</label>
                                <textarea name="description" class="form-control" rows="5" placeholder="Jelaskan kronologi atau pesan error yang muncul..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger w-100 btn-submit shadow mt-3" id="btnKirim">
                                <i class="fa-solid fa-paper-plane me-2"></i> Kirim Laporan Melalui Secure Server
                            </button>
                        </form>
                        
                        <div id="notifikasi" class="mt-4"></div>
                    </div>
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
            }, index * 200); 
        });

        $('#formTiket').on('submit', function(e) {
            e.preventDefault(); 
            let btn = $('#btnKirim');
            let notif = $('#notifikasi');
            
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Memproses...');
            notif.html('');

            $.ajax({
                url: 'index.php?action=submit_laporan',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        notif.html(`
                            <div class="alert alert-success border-0 shadow">
                                <h5 class="fw-bold text-dark"><i class="fa-solid fa-circle-check text-success me-2"></i> Laporan Diterima!</h5>
                                <p class="text-dark mb-2">${response.message}</p>
                                <div class="bg-white p-3 rounded border">
                                    <p class="mb-0 text-dark small">ID LAPORAN ANDA:</p>
                                    <h4 class="mb-0 text-danger fw-bold">#${response.ticket_id}</h4>
                                </div>
                            </div>
                        `);
                        // Kosongkan form (tapi nama/email aman karena readonly)
                        $('#formTiket')[0].reset(); 
                    } else {
                        notif.html(`<div class="alert alert-danger shadow border-0"><i class="fa-solid fa-circle-exclamation me-2"></i> ${response.message}</div>`);
                    }
                },
                error: function() {
                    notif.html('<div class="alert alert-danger shadow border-0"><i class="fa-solid fa-triangle-exclamation me-2"></i> Gagal terhubung ke server.</div>');
                },
                complete: function() {
                    btn.prop('disabled', false).html('<i class="fa-solid fa-paper-plane me-2"></i> Kirim Laporan Melalui Secure Server');
                }
            });
        });
    });
</script>