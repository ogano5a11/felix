<footer class="text-center" style="background-color: #000; color: #666; padding: 25px 0; border-top: 1px solid #222;">
        <div class="container">
            <p class="mb-0">&copy; 2026 Kelompok 3 | Infrastruktur MVC & Desain Interaktif</p>
        </div>
    </footer>

    <script src="public_assets/js/jquery-4.0.0.min.js"></script>
    
    <script src="public_assets/js/bootstrap.bundle.min.js"></script>
    
    <script src="https://unpkg.com/typed.js@3.0.0/dist/typed.umd.js"></script>
    
    <script>
        $(document).ready(function(){
            // Efek teks mengetik
            if ($('.element').length) {
                var typed = new Typed('.element', {
                    strings: ["IT Support Helpdesk", "Layanan Jaringan Kelompok 3", "Solusi Infrastruktur Cepat"],
                    typeSpeed: 60,
                    backSpeed: 40,
                    loop: true,
                    showCursor: true,
                    cursorChar: '|'
                });
            }

            // Efek Navbar berubah warna saat di-scroll
            $(window).on('scroll', function() {
                if ($(window).scrollTop() > 50) {
                    $('.r-nav').addClass('nav-scrolled');
                } else {
                    $('.r-nav').removeClass('nav-scrolled');
                }
            });
        });
    </script>
</body>
</html>