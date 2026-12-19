<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Cek apakah fungsi can_access() belum pernah didefinisikan.
// Mencegah error redeclare function.
if (!function_exists('can_access')) {

    // Helper untuk memeriksa apakah user memiliki permission tertentu.
    // Contoh penggunaan: can_access('can access edit button')
    function can_access($permission_key)
    {
        // Mengambil instance CodeIgniter agar helper bisa mengakses
        // session, model, database, dan komponen CI lainnya.
        $CI =& get_instance();

        // Mengambil tipe user yang sedang login dari session.
        $tipe_user = $CI->session->userdata('tipe_user');

        // Jika tipe user tidak ditemukan di session,
        // akses ditolak.
        if ($tipe_user === null) {
            return false;
        }

        // MODE AUDIT: tombol yang disembunyikan di semua form,
        // termasuk untuk superadmin. Atur daftarnya di sini.
        $disembunyikan = [
            'can access audit mode',
            'can access recycle',
            'can access delete button',
        ];

        if (is_mode_audit() && in_array($permission_key, $disembunyikan, true)) {
            return false;
        }

        // Superadmin (tipe_user = 9) mendapatkan akses penuh
        // tanpa perlu memeriksa permission di database.
        if ((int) $tipe_user === 9) {
            return true;
        }

        // Memuat model Access_control_model untuk memeriksa
        // permission user melalui tabel roles, role_permissions,
        // dan permissions.
        $CI->load->model('Access_control_model');

        // Mengembalikan hasil pemeriksaan permission:
        // true  = user memiliki akses.
        // false = user tidak memiliki akses.
        return $CI->Access_control_model->can_access(
            (int) $tipe_user,
            $permission_key
        );
    }
}
