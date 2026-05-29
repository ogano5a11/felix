<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .table-section { padding: 120px 0 80px; min-height: 80vh; }
    .dashboard-card { background-color: #1a1a1a; border: 1px solid #333; border-radius: 15px; overflow: hidden; }
    .card-header-custom { background-color: #dc3545; color: white; padding: 20px; border: none; }
    
    .table-dark-custom { color: #fff; vertical-align: middle; }
    .table-dark-custom thead th { background-color: #0a0a0a; border-bottom: 2px solid #dc3545; color: #aaa; font-weight: 500; text-transform: uppercase; font-size: 0.85rem; padding: 15px; }
    .table-dark-custom tbody td { background-color: #1a1a1a; border-bottom: 1px solid #333; padding: 15px; }
    .table-dark-custom tbody tr:hover td { background-color: #222; }
    
    .badge-status { padding: 6px 12px; font-weight: 500; border-radius: 6px; font-size: 0.8rem; }
    .element-to-animate { position: relative; }
</style>

<section class="table-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-12"> <div class="dashboard-card shadow-lg element-to-animate">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-clock-rotate-left me-2"></i> Riwayat Laporan Saya</h5>
                        <span class="badge bg-dark text-light border border-secondary">
                            <i class="fa-solid fa-user me-1"></i> <?= htmlspecialchars($_SESSION['user']['nama']); ?>
                        </span>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark-custom mb-0 w-100">
                                <thead>
                                    <tr>
                                        <th>Tracking ID</th>
                                        <th>Subjek Kendala</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                        <th>Tanggal Lapor</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($tiketSaya)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-secondary py-5">
                                                <i class="fa-solid fa-inbox fs-1 mb-3 d-block"></i>
                                                Belum ada laporan yang Anda buat.<br>
                                                <a href="index.php?action=create_ticket" class="text-danger mt-2 d-inline-block text-decoration-none">Buat Laporan Baru &rarr;</a>
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach($tiketSaya as $tiket): ?>
                                            <tr>
                                                <td class="fw-bold text-danger"><?= htmlspecialchars($tiket['tracking_id']) ?></td>
                                                <td><?= htmlspecialchars($tiket['subject']) ?></td>
                                                <td>
                                                    <?php 
                                                        if($tiket['priority'] == 'High') echo '<span class="text-danger fw-bold"><i class="fa-solid fa-angles-up me-1"></i> High</span>';
                                                        elseif($tiket['priority'] == 'Medium') echo '<span class="text-warning"><i class="fa-solid fa-angle-up me-1"></i> Medium</span>';
                                                        else echo '<span class="text-info"><i class="fa-solid fa-minus me-1"></i> Low</span>';
                                                    ?>
                                                </td>
                                                <td>
                                                    <?php 
                                                        if($tiket['status'] == 'Pending') echo '<span class="badge badge-status bg-secondary text-white">Pending</span>';
                                                        elseif($tiket['status'] == 'In Progress') echo '<span class="badge badge-status bg-primary text-white">In Progress</span>';
                                                        else echo '<span class="badge badge-status bg-success text-white">Resolved</span>';
                                                    ?>
                                                </td>
                                                <td class="text-secondary small">
                                                    <?= date('d M Y, H:i', strtotime($tiket['created_at'])) ?>
                                                </td>
                                                
                                                <td class="text-center">
                                                    <?php if($tiket['status'] == 'Pending'): ?>
                                                        <button class="btn btn-sm btn-outline-danger btn-batalkan" data-id="<?= $tiket['id'] ?>">
                                                            <i class="fa-solid fa-trash-can"></i> Batal
                                                        </button>
                                                    <?php else: ?>
                                                        <span class="text-secondary small"><i class="fa-solid fa-lock"></i> Terkunci</span>
                                                    <?php endif; ?>
                                                </td>
                                                
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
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
        // Animasi Tampil
        $('.element-to-animate').css({'opacity': 0, 'transform': 'translateY(30px)'});
        setTimeout(function() {
            $('.element-to-animate').animate({ opacity: 1 }, 800);
            $('.element-to-animate').css({'transform': 'translateY(0)', 'transition': 'transform 0.8s ease-out'});
        }, 150); 

        // LOGIKA AJAX UNTUK MEMBATALKAN TIKET DARI TABEL
        $('.btn-batalkan').on('click', function() {
            if (confirm('Apakah Anda yakin ingin membatalkan laporan ini? Data akan dihapus.')) {
                let btn = $(this);
                let ticketId = btn.data('id'); // Mengambil ID dari atribut HTML (data-id)
                
                // Ubah tombol jadi loading
                btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

                $.ajax({
                    url: 'index.php?action=batalkan_tiket_api',
                    type: 'POST',
                    data: { ticket_id: ticketId },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status === 'success') {
                            alert(response.message);
                            // Refresh halaman untuk memperbarui tabel
                            location.reload(); 
                        } else {
                            alert(response.message);
                            btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Batal');
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat terhubung ke server.');
                        btn.prop('disabled', false).html('<i class="fa-solid fa-trash-can"></i> Batal');
                    }
                });
            }
        });
    });
</script>