<?php
declare(strict_types=1);

class Database {
    private string $host = 'localhost';
    private string $db_name = 'project_pwl'; // Sesuaikan jika nama databasemu berbeda
    private string $username = 'root';       // Default XAMPP/MAMP
    private string $password = '';           // Default XAMPP biasanya kosong
    public ?PDO $conn = null;

    // Method untuk membangun koneksi
    public function connect(): ?PDO {
        $this->conn = null;

        try {
            // DSN (Data Source Name)
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Mode error strict
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Ambil data dalam bentuk array asosiatif
                PDO::ATTR_EMULATE_PREPARES   => false,                  // Keamanan ekstra untuk SQL Injection
            ];
            
            $this->conn = new PDO($dsn, $this->username, $this->password, $options);
            
        } catch(PDOException $e) {
            // Tampilkan error jika gagal konek (berguna saat masa development)
            echo "Koneksi Database Gagal: " . $e->getMessage();
        }

        return $this->conn;
    }
}
?>