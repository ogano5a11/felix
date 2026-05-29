<?php
class Ticket {
    private $db;

    public function __construct($dbConnection) {
        $this->db = $dbConnection;
    }

    // Fungsi menyimpan laporan dan mengembalikan ID bawaan Database
    public function createTicket($nama, $email, $priority, $subject, $description) {
        try {
            $query = "INSERT INTO tickets (nama, email, priority, subject, description, status) 
                      VALUES (:nama, :email, :priority, :subject, :description, 'Pending')";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':nama', $nama);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':priority', $priority);
            $stmt->bindParam(':subject', $subject);
            $stmt->bindParam(':description', $description);
            
            if ($stmt->execute()) {
                // Mengambil urutan ID terbaru (Primary Key) dari MySQL
                return $this->db->lastInsertId(); 
            }
            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Mengambil semua tiket milik user berdasarkan email (Untuk tabel)
    public function getTicketsByEmail($email) {
        $query = "SELECT * FROM tickets WHERE email = :email ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Menghapus tiket
    public function deleteTicket($id) {
        $query = "DELETE FROM tickets WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Mengambil SEMUA tiket dari seluruh karyawan (Khusus Admin)
    public function getAllTickets() {
        $query = "SELECT * FROM tickets ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Mengubah status tiket (Khusus Admin)
    public function updateStatus($id, $status) {
        $query = "UPDATE tickets SET status = :status WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}