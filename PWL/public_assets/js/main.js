$(document).ready(function() {
    
    // ==========================================
    // 1. FITUR KIRIM LAPORAN BARU (CREATE)
    // ==========================================
    $('#formTiket').on('submit', function(e) {
        e.preventDefault(); 
        let btn = $('#btnKirim');
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Mengirim...');

        $.ajax({
            url: 'index.php?action=submit_laporan',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#notifikasi').html(`
                        <div class="alert alert-success border-0 shadow">
                            <h5>Berhasil!</h5>
                            <p>${response.message}</p>
                            <hr>
                            <p class="mb-0">SIMPAN TRACKING ID ANDA: <strong>${response.tracking_id}</strong></p>
                            <a href="index.php?action=cek_tiket" class="btn btn-sm btn-success mt-2">Cek Status Laporan</a>
                        </div>
                    `);
                    $('#formTiket')[0].reset(); 
                } else {
                    $('#notifikasi').html(`<div class="alert alert-danger">${response.message}</div>`);
                }
            },
            error: function() {
                $('#notifikasi').html('<div class="alert alert-danger">Gagal terhubung ke server!</div>');
            },
            complete: function() {
                btn.prop('disabled', false).text('Kirim Laporan Melalui Secure Server');
            }
        });
    });


    // ==========================================
    // 2. FITUR CARI TIKET (READ)
    // ==========================================
    let currentTicketId = null; 

    $('#formCekTiket').on('submit', function(e) {
        e.preventDefault();
        let btn = $('#btnCari');
        btn.prop('disabled', true).text('Mencari...');

        $.ajax({
            url: 'index.php?action=cari_tiket_api',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    $('#notifCari').html(''); 
                    
                    let t = response.data;
                    currentTicketId = t.id; 

                    $('#resTracking').text(t.tracking_id);
                    $('#resSubject').text(t.subject);
                    $('#resPriority').text(t.priority);
                    $('#resStatus').text(t.status);
                    $('#resDesc').text(t.description);

                    // Hanya tampilkan tombol batal jika status masih Pending
                    if (t.status !== 'Pending') {
                        $('#btnBatalkan').hide();
                    } else {
                        $('#btnBatalkan').show();
                    }

                    $('#hasilTiket').slideDown();
                } else {
                    $('#hasilTiket').slideUp();
                    $('#notifCari').html(`<div class="alert alert-danger shadow border-0">${response.message}</div>`);
                }
            },
            complete: function() {
                btn.prop('disabled', false).text('Cari Laporan');
            }
        });
    });


    // ==========================================
    // 3. FITUR BATALKAN TIKET (DELETE)
    // ==========================================
    $('#btnBatalkan').on('click', function() {
        if (confirm('Apakah Anda yakin ingin membatalkan laporan ini? Data tidak dapat dipulihkan.')) {
            let btn = $(this);
            btn.prop('disabled', true).text('Membatalkan...');

            $.ajax({
                url: 'index.php?action=batalkan_tiket_api',
                type: 'POST',
                data: { ticket_id: currentTicketId },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        alert(response.message);
                        $('#hasilTiket').slideUp(); 
                        $('#formCekTiket')[0].reset(); 
                    } else {
                        alert(response.message);
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).text('Batalkan Laporan Ini');
                }
            });
        }
    });

    

    // ==========================================
    // A. ANIMASI UI/UX WEBSITE (Syarat Tugas jQuery)
    // ==========================================
    
    // 1. Smooth Scrolling untuk link yang pakai anchor (#)
    $('.smooth-scroll').on('click', function(event) {
        if (this.hash !== "") {
            event.preventDefault();
            let hash = this.hash;
            $('html, body').animate({
                scrollTop: $(hash).offset().top - 70 // Dikurangi 70px agar tidak tertutup navbar
            }, 800);
        }
    });

    // 2. Animasi Fade-In saat halaman di-scroll ke bawah
    $('.fade-in-element').css('opacity', '0'); // Sembunyikan elemen awalnya
    
    $(window).on('scroll', function() {
        $('.fade-in-element').each(function() {
            let elementTop = $(this).offset().top;
            let windowBottom = $(window).scrollTop() + $(window).height();
            
            // Jika elemen sudah masuk ke layar bawah
            if (windowBottom > elementTop + 100) {
                $(this).animate({'opacity': '1'}, 800);
            }
        });
    });

    // Jalankan satu kali saat web pertama dimuat agar bagian atas langsung muncul
    $(window).trigger('scroll');

    // 3. Efek Hover Interaktif menggunakan jQuery
    $('.tech-card, .feature-card, .team-card').hover(
        function() { 
            // Saat mouse masuk (Mouseenter)
            $(this).css({
                'transform': 'translateY(-10px)',
                'transition': 'all 0.3s ease',
                'border-color': '#dc3545'
            });
            $(this).addClass('shadow-lg');
        },
        function() { 
            // Saat mouse keluar (Mouseleave)
            $(this).css({
                'transform': 'translateY(0)',
                'border-color': '#6c757d'
            });
            $(this).removeClass('shadow-lg');
        }
    );

});