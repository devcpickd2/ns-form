<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * GERBANG MODE AUDIT
 * Dijalankan otomatis oleh hook (config/hooks.php) pada setiap request,
 * setelah constructor controller dan sebelum method-nya.
 *
 * Mode Normal : tidak melakukan apa pun.
 * Mode Audit  : menolak aksi terlarang, melindungi data asli,
 *               dan mengarahkan cetak ke data audit.
 */
class Audit_gate
{
    /* ===== TAMBAHKAN NAMA FORM YANG SUDAH DIUBAH DI SINI ===== */
    // Syarat: model, controller, dan view index form tersebut sudah disesuaikan.
    // Form yang belum terdaftar akan dialihkan ke halaman /audit.
    private $converted = ['suhu', 'sanitasi', 'kondisikerja', 'kebersihankaryawan', 'kebersihanperalatan', 'kebersihanruang', 'kekuatanmagnet', 'verifikasimagnet', 'timbangan', 'ketidaksesuaian', 'pengayakan', 'lada', 'produksi', 'disposisi', 'pemusnahan', 'retain', 'metal', 'kontaminasi', 'pengemasan', 'releasepacking'];

    /* Aksi yang boleh di Mode Audit untuk form di atas */
    // Catatan: approve/status pada data yang belum disalin akan mengubah data asli.
    private $allowed = ['tambah', 'import_excel', 'approve', 'status'];

    /* controller => tabel */
    // Daftar form yang punya fitur audit. Nama tabel dipakai di guard_row().
    private $modules = [
        'disposisi'           => 'disposisi',
        'kebersihankaryawan'  => 'kebersihan_karyawan',
        'kebersihanperalatan' => 'kebersihan_peralatan',
        'kebersihanruang'     => 'kebersihan_ruang',
        'kekuatanmagnet'      => 'kekuatan_mt',
        'ketidaksesuaian'     => 'ketidaksesuaian',
        'kondisikerja'        => 'kondisi_kerja',
        'kontaminasi'         => 'kontaminasi',
        'lada'                => 'lada',
        'metal'               => 'metal',
        'pemusnahan'          => 'pemusnahan',
        'pengayakan'          => 'pengayakan',
        'pengemasan'          => 'pengemasan',
        'produksi'            => 'mixing',
        'releasepacking'      => 'release_packing',
        'retain'              => 'retain',
        'sanitasi'            => 'sanitasi',
        'suhu'                => 'suhu',
        'timbangan'           => 'timbangan',
        'verifikasimagnet'    => 'verifikasi_mt',
    ];

    /* Modul yang belum punya fitur audit: ditutup penuh */
    private $unsupported = ['falserejection', 'sanitasiwarehouse', 'ketidaksesuian'];

    /* Data master: hanya boleh dilihat */
    private $master = ['produk', 'peralatan', 'ruang', 'departemen', 'plant', 'pegawai',
    'tonase', 'access_roles', 'access_permissions'];

    /* Method yang mengubah data master (ditolak) */
    private $master_write = ['tambah', 'edit', 'edituser', 'editpass', 'delete',
    'create', 'store', 'update', 'permissions', 'save_permissions'];

    /* Aksi yang ditolak pada form audit, kecuali diizinkan lewat $allowed */
    private $blocked = ['tambah', 'import_excel', 'delete', 'trash', 'restore', 'status',
    'approve', 'approve_multi', 'verifikasi', 'verifikasi_multi',
    'diketahui', 'statusprod', 'statuswh'];

    /* Fungsi utama, dipanggil oleh hook */
    public function handle()
    {
        $CI = get_instance();
        $CI->load->helper('audit');

        // Mode Normal: langsung lanjut
        if (!is_mode_audit()) {
            return;
        }

        $class  = strtolower($CI->router->class);   // nama controller
        $method = strtolower($CI->router->method);  // nama fungsi yang dibuka

        // 1. Tutup modul yang belum mendukung audit
        if (in_array($class, $this->unsupported, true)) {
            $this->deny('Modul ini belum mendukung Mode Audit.');
        }

        // 2. Data master tidak boleh diubah
        if (in_array($class, $this->master, true) && in_array($method, $this->master_write, true)) {
            $this->deny('Data ini hanya dapat dilihat pada Mode Audit.');
        }

        // 3. Bukan form audit (dashboard, profil, dll): lewati
        if (!isset($this->modules[$class])) {
            return;
        }

        $siap = in_array($class, $this->converted, true);

        // 4. Tolak aksi terlarang
        if (in_array($method, $this->blocked, true)
            && !($siap && in_array($method, $this->allowed, true))) {
            $this->deny('Aksi ini tidak tersedia pada Mode Audit.');
    }

        // 5. Form yang belum disesuaikan memakai halaman /audit
    if ($method === 'index' && !$siap) {
        redirect($class . '/audit');
    }

        // 6. Cetak/export memakai data audit
    $_GET['mode'] = $_POST['mode'] = 'audit';

        // 7. Cegah data asli dibuka/diedit langsung
    if (in_array($method, ['edit', 'packing', 'detail'], true)) {
            // segmen ke-3 URL = uuid data
        $this->guard_row($class, $method, (string) $CI->uri->rsegment(3));
    }
}

    /*
     * Melindungi data asli.
     * edit/packing : dialihkan ke copy_to_audit (buat atau pakai salinan).
     * detail       : dialihkan ke salinan audit jika sudah ada.
     */
    private function guard_row($class, $method, $uuid)
    {
        $db    = get_instance()->db;
        $table = $this->modules[$class];
        $row   = $db->select('is_audit')->get_where($table, ['uuid' => $uuid])->row();

        // Data tidak ada atau memang salinan audit: biarkan
        if (!$row || (int) $row->is_audit === 1) {
            return;
        }

        if ($method !== 'detail') {
            redirect($class . '/copy-to-audit/' . $uuid);
        }

        $copy = $db->select('uuid')
        ->get_where($table, ['source_uuid' => $uuid, 'is_audit' => 1])->row();
        if ($copy) {
            redirect($class . '/detail/' . $copy->uuid);
        }
    }

    /* Menolak akses: balasan JSON untuk AJAX, halaman 403 untuk lainnya */
    private function deny($message)
    {
        $CI = get_instance();

        if ($CI->input->is_ajax_request()) {
            $CI->output->set_status_header(200)
            ->set_content_type('application/json')
            ->set_output(json_encode(['status' => false, 'message' => $message]))
            ->_display();
            exit; // hentikan agar method controller tidak dijalankan
        }

        show_error($message, 403);
    }
}