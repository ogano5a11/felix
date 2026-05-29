<?php
// Pastikan file konfigurasi database ikut dipanggil agar tidak error 'Class not found'
require_once __DIR__ . '/../config/Database.php';

class User {
    private $db;

    public function __construct() {
        // PERBAIKAN: Buat instansiasi (object) dari class Database terlebih dahulu
        $database = new Database();
        
        // Lalu panggil method connect() dari object tersebut
        $this->db = $database->connect();
    }

    // Fungsi untuk mengecek login berdasarkan email dan password
    public function checkLogin($email, $password) {
        // Menggunakan MD5 sesuai dengan enkripsi data dummy di database
        $md5Password = md5($password);

        $query = "SELECT id, nama, email, role FROM users WHERE email = :email AND password = :password LIMIT 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $md5Password);
        $stmt->execute();

        // Jika ketemu, kembalikan data user berupa array, jika tidak kembalikan false
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } // <-- Ditutup di sini sebelum memulai fungsi baru

    // Fungsi untuk mendaftarkan akun baru (Sekarang posisinya sudah benar)
    public function register($nama, $email, $password) {
        $md5Password = md5($password);
        $role = 'karyawan'; // Semua pendaftar publik otomatis menjadi karyawan
        
        try {
            $query = "INSERT INTO users (nama, email, password, role) VALUES (:nama, :email, :password, :role)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $md5Password);
            $stmt->bindParam(':role', $role);
            
            return $stmt->execute();
        } catch (PDOException $e) {
            // Jika error (biasanya karena email sudah terdaftar / duplicate UNIQUE)
            return false; 
        }
    }
}
