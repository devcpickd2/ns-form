
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Controller utama untuk halaman Access Control.
// Hanya Superadmin yang diperbolehkan mengakses controller ini.
class Access_control extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Memeriksa hak akses sebelum method controller dijalankan.
        // Semua method di controller ini akan melewati pemeriksaan ini.
        $this->require_superadmin();
    }

    // Memastikan user yang login adalah Superadmin.
    private function require_superadmin()
    {
        // Mengambil tipe user dari session.
        // Tipe user 9 ditetapkan sebagai Superadmin.
        if ((int) $this->session->userdata('tipe_user') !== 9) {
            // Jika bukan Superadmin, tampilkan halaman error HTTP 403
            // (Forbidden: akses ditolak).
            show_error(
                'Halaman Access Control hanya dapat diakses Superadmin.',
                403
            );
            // Menghentikan proses agar kode selanjutnya tidak dijalankan.
            exit;
        }
    }

    // Halaman utama Access Control.
    public function index()
    {
        // Mengarahkan user ke halaman pengelolaan role.
        redirect('access_roles');
    }
}
