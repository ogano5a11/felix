<?php
require_once __DIR__ . '/../models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        // Aktifkan session PHP jika belum aktif
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $this->userModel = new User();
    }

    // 1. Menampilkan Halaman Login
    public function showLogin() {
        // Jika sudah login, langsung lempar ke halaman home saja
        if (isset($_SESSION['user'])) {
            header('Location: index.php?action=home');
            exit;
        }
        
        // Panggil view login (akan kita buat di langkah berikutnya)
        include __DIR__ . '/../views/public/login.php';
    }

    // 2. Memproses Login via AJAX
    public function loginProcess() {
        // Pastikan request berupa POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            // Validasi input kosong
            if (empty($email) || empty($password)) {
                echo json_encode(['status' => 'error', 'message' => 'Email dan Password wajib diisi!']);
                return;
            }

            // Cek ke database melalui Model User
            $userData = $this->userModel->checkLogin($email, $password);

            if ($userData) {
                // JIKA COCOK: Simpan data user ke dalam Session PHP
                $_SESSION['user'] = [
                    'id' => $userData['id'],
                    'nama' => $userData['nama'],
                    'email' => $userData['email'],
                    'role' => $userData['role'] // 'karyawan' atau 'admin'
                ];

                // Kirim respon sukses ke jQuery
                echo json_encode([
                    'status' => 'success', 
                    'message' => 'Login berhasil! Menghubungkan ke secure server...',
                    'role' => $userData['role']
                ]);
            } else {
                // JIKA GAGAL
                echo json_encode(['status' => 'error', 'message' => 'Email atau Password Anda salah!']);
            }
        }
    }

    // Menampilkan Halaman Register
    public function showRegister() {
        if (isset($_SESSION['user'])) {
            header('Location: index.php?action=home');
            exit;
        }
        include __DIR__ . '/../views/public/register.php';
    }

    // Memproses Data Register via AJAX
    public function registerProcess() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';
            $konfirmasi = $_POST['konfirmasi_password'] ?? '';

            if (empty($nama) || empty($email) || empty($password)) {
                echo json_encode(['status' => 'error', 'message' => 'Semua kolom wajib diisi!']);
                return;
            }

            if ($password !== $konfirmasi) {
                echo json_encode(['status' => 'error', 'message' => 'Password dan konfirmasi tidak cocok!']);
                return;
            }

            $register = $this->userModel->register($nama, $email, $password);

            if ($register) {
                echo json_encode(['status' => 'success', 'message' => 'Registrasi berhasil! Silakan login.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Email ini sudah terdaftar!']);
            }
        }
    }

    // 3. Proses Logout
    public function logout() {
        // Hapus semua session
        $_SESSION = [];
        session_destroy();
        
        // Lempar kembali ke halaman utama
        header('Location: index.php?action=home');
        exit;
    }
}