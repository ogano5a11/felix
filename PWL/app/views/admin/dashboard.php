<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .admin-section { padding: 120px 0 80px; min-height: 80vh; }
    .dashboard-card { background-color: #1a1a1a; border: 1px solid #333; border-radius: 15px; overflow: hidden; }
    .card-header-custom { background-color: #ffc107; color: #000; padding: 20px; border: none; }
    
    .table-dark-custom { color: #fff; vertical-align: middle; }
    .table-dark-custom thead th { background-color: #0a0a0a; border-bottom: 2px solid #ffc107; color: #aaa; font-weight: 500; font-size: 0.85rem; padding: 15px; }
    .table-dark-custom tbody td { background-color: #1a1a1a; border-bottom: 1px solid #333; padding: 15px; }
    .table-dark-custom tbody tr:hover td { background-color: #222; }
    
    .badge-status { padding: 6px 12px; font-weight: 500; border-radius: 6px; font-size: 0.8rem; }
</style>

<section class="admin-section">
    <div class="container-fluid px-5">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                
                <div class="dashboard-card shadow-lg mb-4">
                    <div class="card-header-custom d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 fw-bold"><i class="fa-solid fa-server me-2"></i> IT Support Control Panel</h5>
                        <span class="badge bg-dark text-warning border border-secondary px-3 py-2">
                            <i class="fa-solid fa-user-shield me-1"></i> Admin Access
                        </span>
                    </div>
                    
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-dark-custom mb-0 w-100">
                                <thead>
                                    <tr>
                                        <th>ID Laporan</th>
                                        <th>Pelapor</th>
                                        <th>Kendala</th>
                                        <th>Prioritas</th>
                                        <th>Status</th>
                                        <th>Tanggal Lapor</th>
                                        <th class="text-center">Aksi (Update)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(empty($semuaTiket)): ?>
                                        <tr><td colspan="7" class="text-center py-5">Belum ada laporan masuk dari karyawan.</td></tr>
                                    <?php else: ?>
                                        <?php foreach($semuaTiket as $tiket): ?>
                                            <tr>
                                                <td class="fw-bold text-warning">#<?= $tiket['id'] ?></td>
                                                <td>
                                                    <span class="d-block fw-bold"><?= htmlspecialchars($tiket['nama']) ?></span>
                                                    <small class="text-secondary"><?= htmlspecialchars($tiket['email']) ?></small>
                                                </td>
                                                <td><?= htmlspecialchars($tiket['subject']) ?></td>
                                                <td>
                                                    <?php 
                                                        if($tiket['priority'] == 'High') echo '<span class="text-danger fw-bold"><i class="fa-solid fa-angles-up"></i> High</span>';
                                                        elseif($tiket['priority'] == 'Medium') echo '<span class="text-warning"><i class="fa-solid fa-angle-up"></i> Med</span>';
                                                        else echo '<span class="text-info"><i class="fa-solid fa-minus"></i> Low</span>';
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
                                                    <button class="btn btn-sm btn-outline-warning btn-proses" 
                                                            data-id="<?= $tiket['id'] ?>" 
                                                            data-status="<?= $tiket['status'] ?>">
                                                        <i class="fa-solid fa-pen-to-square"></i> Proses
                                                    </button>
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

<div class="modal fade" id="modalUpdateStatus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark text-white border-secondary">
            <div class="modal-header border-secondary">
                <h5 class="modal-title fw-bold text-warning">
                    <i class="fa-solid fa-pen-to-square me-2"></i> Update Status Laporan <span id="modalTicketIdShow" class="text-danger"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="formUpdateStatus">
                <div class="modal-body">
                    <input type="hidden" name="ticket_id" id="inputTicketId">
                    
                    <div class="mb-3">
                        <label class="form-label text-secondary">Ubah Status Pengerjaan:</label>
                        <select class="form-select bg-dark text-white border-secondary" name="status" id="inputStatus" required>
                            <option value="Pending">Pending (Menunggu Antrean)</option>
                            <option value="In Progress">In Progress (Sedang Dikerjakan)</option>
                            <option value="Resolved">Resolved (Masalah Selesai)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning fw-bold" id="btnSimpanStatus">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>

<script>
    $(document).ready(function() {
        
        // 1. Saat tombol 'Proses' diklik
        $('.btn-proses').on('click', function() {
            let id = $(this).data('id');
            let currentStatus = $(this).data('status');
            
            // Masukkan data ke dalam Modal
            $('#modalTicketIdShow').text('#' + id);
            $('#inputTicketId').val(id);
            $('#inputStatus').val(currentStatus); // Set pilihan dropdown sesuai status saat ini
            
            // Tampilkan Modal
            $('#modalUpdateStatus').modal('show');
        });

        // 2. Saat form di dalam Modal disubmit (AJAX)
        $('#formUpdateStatus').on('submit', function(e) {
            e.preventDefault();
            let btn = $('#btnSimpanStatus');
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...');

            $.ajax({
                url: 'index.php?action=update_status_api',
                type: 'POST',
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        // Tutup modal dan refresh halaman untuk melihat status baru
                        $('#modalUpdateStatus').modal('hide');
                        location.reload();
                    } else {
                        alert(response.message);
                        btn.prop('disabled', false).text('Simpan Perubahan');
                    }
                },
                error: function() {
                    alert('Gagal terhubung ke server!');
                    btn.prop('disabled', false).text('Simpan Perubahan');
                }
            });
        });
        
    });
</script>