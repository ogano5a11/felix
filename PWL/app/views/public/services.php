<?php include __DIR__ . '/../layouts/header.php'; ?>

<style>
    .services-section { padding: 120px 0 60px; }
    .service-icon {
        font-size: 3rem;
        color: #dc3545;
        margin-bottom: 20px;
    }
    
    /* Kustomisasi Tabs Bootstrap untuk Tema Dark/Red */
    .nav-pills .nav-link { color: #fff; border-radius: 50px; margin: 0 10px; border: 1px solid #333; padding: 10px 25px; transition: all 0.3s; }
    .nav-pills .nav-link:hover { border-color: #dc3545; }
    .nav-pills .nav-link.active, .nav-pills .show>.nav-link { background-color: #dc3545; color: white; border-color: #dc3545; box-shadow: 0 4px 10px rgba(220, 53, 69, 0.4); }
    
    /* Kustomisasi Accordion Bootstrap */
    .accordion-button { background-color: #1a1a1a; color: white; border-bottom: 1px solid #333; }
    .accordion-button:not(.collapsed) { background-color: #dc3545; color: white; box-shadow: none; }
    .accordion-item { border: none; background-color: transparent; margin-bottom: 10px; border-radius: 10px !important; overflow: hidden; }
    .accordion-body { background-color: #121212; color: #adb5bd; border: 1px solid #333; border-top: none; }
    .accordion-button::after { filter: invert(1); }
</style>

<section class="services-section">
    <div class="container text-white">
        
        <div class="text-center mb-5 element-to-animate">
            <h2 class="fw-bold">Layanan <span class="text-danger">IT Support</span></h2>
            <p class="lead text-secondary">Solusi cepat untuk infrastruktur jaringan, keamanan data, dan perangkat keras Anda.</p>
        </div>

        <div class="row mb-5 element-to-animate">
            <div class="col-12 text-center mb-4">
                <ul class="nav nav-pills justify-content-center" id="pills-tab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#pills-network" type="button">Infrastruktur Jaringan</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-security" type="button">Keamanan & Basis Data</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#pills-hardware" type="button">Hardware & Software</button>
                    </li>
                </ul>
            </div>
            
            <div class="col-lg-8 mx-auto">
                <div class="tab-content bg-dark p-5 rounded-4 border border-secondary shadow-lg text-center" id="pills-tabContent">
                    
                    <div class="tab-pane fade show active" id="pills-network" role="tabpanel">
                        <i class="fa-solid fa-network-wired service-icon"></i>
                        <h4 class="fw-bold">Troubleshooting Jaringan (LAN/WAN)</h4>
                        <p class="text-secondary">Tim kami menangani pemeliharaan koneksi internet kantor, perbaikan routing Cisco, hingga penanganan akses VPN yang terputus agar operasional perusahaan tetap berjalan stabil.</p>
                    </div>

                    <div class="tab-pane fade" id="pills-security" role="tabpanel">
                        <i class="fa-solid fa-shield-halved service-icon"></i>
                        <h4 class="fw-bold">Manajemen Keamanan & Akun</h4>
                        <p class="text-secondary">Layanan pengaturan hak akses sistem, pemulihan (reset) password kredensial database SQL, serta mitigasi insiden anomali keamanan siber pada server utama.</p>
                    </div>

                    <div class="tab-pane fade" id="pills-hardware" role="tabpanel">
                        <i class="fa-solid fa-server service-icon"></i>
                        <h4 class="fw-bold">Maintenance Perangkat IT</h4>
                        <p class="text-secondary">Pemasangan dan konfigurasi perangkat keras server, switch, serta instalasi sistem operasi berbasis Linux terminal dan Bash shell programming untuk kebutuhan operasional.</p>
                    </div>
                    
                </div>
            </div>
        </div>

        <div class="row justify-content-center mt-5 element-to-animate">
            <div class="col-lg-8">
                <h3 class="text-center fw-bold mb-4">Panduan <span class="text-danger">Mandiri (FAQ)</span></h3>
                <p class="text-center text-secondary mb-4">Coba langkah mitigasi dasar ini sebelum Anda membuka tiket laporan kepada teknisi kami.</p>
                
                <div class="accordion shadow-lg" id="faqAccordion">
                    
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                1. Bagaimana cara mengatasi koneksi VPN yang sering terputus?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                <ul>
                                    <li>Pastikan koneksi Wi-Fi atau LAN lokal Anda stabil.</li>
                                    <li>Lakukan <i>restart</i> pada aplikasi klien VPN Anda.</li>
                                    <li>Jalankan perintah <code>ping 8.8.8.8</code> di terminal. Jika <i>Request Time Out</i>, masalah ada pada ISP lokal Anda.</li>
                                    <li>Jika masalah berlanjut, laporkan dengan prioritas <strong>Medium</strong>.</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                2. Saya lupa kata sandi login akses Database SQL.
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Demi alasan keamanan integritas data, reset password database hanya dapat diproses melalui pembuatan tiket resmi. Silakan buka laporan baru, pilih kategori prioritas <strong>High</strong>, dan sertakan ID Karyawan Anda pada deskripsi masalah.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                3. Perangkat komputer saya mengalami Blue Screen (BSOD).
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Matikan komputer secara paksa dengan menahan tombol <i>Power</i> selama 10 detik. Cabut kabel daya, tunggu 1 menit, lalu nyalakan kembali. Jika masih gagal masuk ke sistem operasi Windows/Linux, segera buat tiket laporan bantuan perangkat keras.
                            </div>
                        </div>
                    </div>

                </div>
                
                <div class="text-center mt-5 p-4 border border-secondary rounded bg-dark">
                    <h5 class="text-white mb-3">Tidak menemukan solusi dari masalah Anda?</h5>
                    <a href="index.php?action=create_ticket" class="btn btn-danger btn-lg rounded-pill px-5 shadow hover-scale">Buat Tiket Laporan</a>
                </div>

            </div>
        </div>

    </div>
</section>

<script>
    $(document).ready(function() {
        // Mencegah layar hitam: Set awal transparan via JS
        $('.element-to-animate').css({'opacity': 0, 'transform': 'translateY(30px)'});
        
        // Eksekusi animasi memunculkan elemen secara berurutan
        $('.element-to-animate').each(function(index) {
            var $el = $(this);
            setTimeout(function() {
                $el.animate({ opacity: 1 }, 800);
                $el.css({
                    'transform': 'translateY(0)',
                    'transition': 'transform 0.8s ease-out' 
                });
            }, index * 250); 
        });
    });
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>