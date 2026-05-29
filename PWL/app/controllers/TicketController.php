<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Ticket.php';

class TicketController {
    private Ticket $ticketModel;

    public function __construct() {
        $database = new Database();
        $db = $database->connect();
        $this->ticketModel = new Ticket($db);
    }

    public function create(): void {
        include __DIR__ . '/../views/public/create_ticket.php';
    }

    public function cekStatus(): void {
        $email = $_SESSION['user']['email'];
        $tiketSaya = $this->ticketModel->getTicketsByEmail($email);
        include __DIR__ . '/../views/public/cek_tiket.php';
    }

    // Memanggil halaman Dashboard Admin
    public function adminDashboard(): void {
        // Ambil SEMUA data tiket dari database
        $semuaTiket = $this->ticketModel->getAllTickets();
        
        // Panggil tampilan dashboard admin (Perhatikan folder 'admin')
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    // API Simpan Laporan dengan ID Sederhana
    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Memanfaatkan data session agar karyawan tidak memanipulasi identitas
            $nama = $_SESSION['user']['nama'];
            $email = $_SESSION['user']['email'];
            
            $priority = htmlspecialchars(strip_tags($_POST['priority'] ?? ''));
            $subject = htmlspecialchars(strip_tags($_POST['subject'] ?? ''));
            $description = htmlspecialchars(strip_tags($_POST['description'] ?? ''));

            if (empty($priority) || empty($subject) || empty($description)) {
                echo json_encode(['status' => 'error', 'message' => 'Lengkapi detail laporan Anda!']);
                return;
            }

            $ticket_id = $this->ticketModel->createTicket($nama, $email, $priority, $subject, $description);

            if ($ticket_id) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Laporan berhasil dikirim!',
                    'ticket_id' => $ticket_id
                ]);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan laporan.']);
            }
            exit;
        }
    }

    public function batalkanTiket(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['ticket_id'] ?? 0);
            if ($this->ticketModel->deleteTicket($id)) {
                echo json_encode(['status' => 'success', 'message' => 'Laporan berhasil dihapus dari sistem.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Sistem gagal menghapus laporan.']);
            }
            exit;
        }
    }

    // API untuk Admin mengupdate status tiket
    public function updateStatus(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['ticket_id'] ?? 0);
            $status = htmlspecialchars(strip_tags($_POST['status'] ?? ''));

            if (empty($id) || empty($status)) {
                echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap.']);
                return;
            }

            if ($this->ticketModel->updateStatus($id, $status)) {
                echo json_encode(['status' => 'success', 'message' => 'Status laporan berhasil diperbarui!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui status.']);
            }
            exit;
        }
    }
}