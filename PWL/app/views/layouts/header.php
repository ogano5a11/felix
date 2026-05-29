<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistem Helpdesk - Kelompok 3</title>
    
    <link rel="stylesheet" href="public_assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="public_assets/css/style.css">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    
    <script src="https://kit.fontawesome.com/2117a8037b.js" crossorigin="anonymous"></script>

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #0d0d0d; color: white; }
        
        header#home { padding: 120px 0 80px; min-height: 80vh; display: flex; align-items: center; }
        
        .r-nav { transition: all 0.3s ease-in-out; z-index: 9999; }
        .nav-scrolled { background-color: #0a0a0a !important; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.8); }
        .nav-link { font-weight: 500; transition: color 0.3s; }
        .nav-link:hover { color: #dc3545 !important; }

        /* ==========================================
           DESAIN INTERAKTIF UNTUK DROPDOWN PROFIL
           ========================================== */
        
        /* Tombol Profil Interaktif */
        .interactive-btn { 
            border: 2px solid #dc3545;
            color: white !important;
            transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
        }
        .interactive-btn:hover, .interactive-btn:focus, .interactive-btn[aria-expanded="true"] { 
            background-color: #dc3545; 
            transform: translateY(-2px); 
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4); 
        }

        /* Tampilan Kotak Dropdown */
        .dropdown-menu-dark-custom {
            background-color: #121212;
            border: 1px solid #333;
            border-radius: 10px;
            padding: 10px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            /* Animasi muncul (Slide Up & Fade) */
            animation: slideUpFade 0.4s ease forwards;
        }

        /* Item di dalam Dropdown */
        .dropdown-hover {
            color: #ccc;
            font-weight: 500;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }
        
        /* Efek saat opsi Dropdown disorot (tulisan bergeser ke kanan) */
        .dropdown-hover:hover {
            background-color: #1a1a1a;
            color: #dc3545 !important;
            padding-left: 25px; /* Teks bergeser interaktif */
        }

        /* Keyframes untuk Animasi Dropdown */
        @keyframes slideUpFade { 
            from { opacity: 0; transform: translateY(15px); } 
            to { opacity: 1; transform: translateY(0); } 
        }
    </style>
</head>
<body>
    
    <nav class="navbar navbar-expand-lg sticky fixed-top r-nav">
        <div class="container">
            <a href="index.php?action=home" class="navbar-brand text-white fw-bold">Kelompok 3</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarId">
                <span><i class="fas fa-bars" style="color:white; font-size: 24px;"></i></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarId">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a href="index.php?action=home" class="nav-link text-white">Home</a></li>
                    <li class="nav-item"><a href="index.php?action=about" class="nav-link text-white">About</a></li>
                    <li class="nav-item"><a href="index.php?action=services" class="nav-link text-white">Services</a></li>
                    
                    <?php if(!isset($_SESSION['user'])): ?>
                        <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                            <a href="index.php?action=login" class="btn btn-danger px-4 rounded-pill fw-bold shadow-sm interactive-btn" style="border:none;">
                                <i class="fa-solid fa-right-to-bracket me-1"></i> Login
                            </a>
                        </li>
                    <?php else: ?>
                        <?php if($_SESSION['user']['role'] === 'karyawan'): ?>
                            <li class="nav-item"><a href="index.php?action=create_ticket" class="nav-link text-white">Buat Laporan</a></li>
                            <li class="nav-item"><a href="index.php?action=cek_tiket" class="nav-link text-white">Lacak Tiket</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a href="index.php?action=admin_dashboard" class="nav-link text-warning fw-bold"><i class="fa-solid fa-table-columns me-1"></i> Dashboard Admin</a></li>
                        <?php endif; ?>
                        
                        <li class="nav-item dropdown ms-lg-4 mt-3 mt-lg-0">
                            <a class="nav-link dropdown-toggle btn rounded-pill px-4 interactive-btn" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa-solid fa-circle-user me-1"></i> <?= htmlspecialchars(explode(' ', trim($_SESSION['user']['nama']))[0]); ?>
                            </a>
                            
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-dark-custom mt-2" aria-labelledby="userDropdown">
                                <li>
                                    <div class="px-4 py-2 mb-1 border-bottom border-secondary">
                                        <p class="mb-0 text-white fw-bold"><?= htmlspecialchars($_SESSION['user']['nama']); ?></p>
                                        <small class="text-secondary"><?= htmlspecialchars($_SESSION['user']['email']); ?></small>
                                    </div>
                                </li>
                                <li>
                                    <a class="dropdown-item dropdown-hover mt-2" href="index.php?action=home">
                                        <i class="fa-solid fa-house fa-fw me-2"></i> Beranda Utama
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item dropdown-hover text-danger fw-bold" href="index.php?action=logout">
                                        <i class="fa-solid fa-right-from-bracket fa-fw me-2"></i> Keluar Sistem
                                    </a>
                                </li>
                            </ul>
                        </li>
                        
                    <?php endif; ?>
                    
                </ul>
            </div>
        </div>
    </nav>