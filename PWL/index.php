<?php
// PASTIKAN INI ADA DI BARIS PALING ATAS
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'app/controllers/TicketController.php';
require_once 'app/controllers/AuthController.php';

$action = $_GET['action'] ?? 'home';

switch ($action) {
    // ==========================================
    // 1. RUTE AUTENTIKASI (LOGIN & REGISTER)
    // ==========================================
    case 'login':
        $auth = new AuthController();
        $auth->showLogin();
        break;
    case 'submit_login':
        $auth = new AuthController();
        $auth->loginProcess();
        break;
    case 'logout':
        $auth = new AuthController();
        $auth->logout();
        break;
    case 'register':
        $auth = new AuthController();
        $auth->showRegister();
        break;
    case 'submit_register':
        $auth = new AuthController();
        $auth->registerProcess();
        break;

    // ==========================================
    // 2. RUTE PROTEKSI (WAJIB LOGIN)
    // ==========================================
    case 'create_ticket':
    case 'cek_tiket':
        // Cek jika belum login, tendang ke halaman login!
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?action=login&pesan=harus_login');
            exit;
        }
        $controller = new TicketController();
        if ($action === 'create_ticket') $controller->create();
        if ($action === 'cek_tiket') $controller->cekStatus();
        break;

    // --- RUTE KHUSUS ADMIN ---
    case 'admin_dashboard':
        // Cek keamanan ganda: Jika belum login ATAU bukan admin, tendang ke home!
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: index.php?action=home');
            exit;
        }
        $controller = new TicketController();
        $controller->adminDashboard();
        break;

    // ==========================================
    // 3. RUTE TAMPILAN HALAMAN PUBLIK
    // ==========================================
    case 'home':
        include 'app/views/public/home.php'; 
        break;
    case 'about':
        include 'app/views/public/about.php';
        break;
    case 'services':
        include 'app/views/public/services.php';
        break;
        
    // ==========================================
    // 4. RUTE API AJAX (JANGAN DIHAPUS)
    // ==========================================
    case 'submit_laporan':
        $controller = new TicketController();
        // Pastikan nama method ini sesuai dengan yang ada di TicketController kamu
        // Misalnya: $controller->store(); atau $controller->simpanTiket();
        $controller->store(); 
        break;
        
    case 'cari_tiket_api':
        $controller = new TicketController();
        $controller->cariTiket(); // Sesuaikan dengan nama method di controllermu
        break;
        
    case 'batalkan_tiket_api':
        $controller = new TicketController();
        $controller->batalkanTiket(); // Sesuaikan dengan nama method di controllermu
        break;

    // Default Route jika URL ngawur
    default:
        include 'app/views/public/home.php';
        break;
}