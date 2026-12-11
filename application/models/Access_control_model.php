<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Model untuk mengelola pemeriksaan hak akses user.
class Access_control_model extends CI_Model
{
    // Memeriksa apakah role user memiliki permission tertentu.
    // $tipe_user     = tipe user yang sedang login.
    // $permission_key = nama permission yang ingin diperiksa.
    public function can_access($tipe_user, $permission_key)
    {
        // Mengambil ID permission dari tabel permissions.
        return $this->db
            ->select('p.id')
            // Tabel roles menyimpan data role dan tipe user.
            ->from('roles r')
            // Menghubungkan role dengan permission yang diberikan.
            ->join('role_permissions rp', 'rp.role_id = r.id', 'inner')
            // Menghubungkan relasi tersebut dengan data permission.
            ->join('permissions p', 'p.id = rp.permission_id', 'inner')
            // Mencari role berdasarkan tipe user.
            ->where('r.tipe_user', (int) $tipe_user)
            // Mencari permission berdasarkan nama permission_key.
            ->where('p.permission_key', $permission_key)
            // Cukup mencari satu data yang cocok.
            ->limit(1)
            // Menjalankan query database.
            ->get()
            // Mengembalikan true jika ditemukan minimal satu data,
            // atau false jika tidak ditemukan.
            ->num_rows() > 0;
    }
}
