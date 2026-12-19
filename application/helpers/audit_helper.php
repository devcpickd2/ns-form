<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * HELPER MODE AUDIT
 * Fungsi bantu yang bisa dipanggil dari controller, model, view, dan hook.
 * Dimuat otomatis lewat config/autoload.php: 'audit'
 */

if (!function_exists('is_mode_audit')) {
    /**
     * Cek apakah user sedang dalam Mode Audit.
     * Session is_auditor diisi saat login SSO (Sso.php).
     *
     * @return bool true = Mode Audit, false = Mode Normal
     */
    function is_mode_audit()
    {
        // (int) agar session kosong dianggap 0 (Mode Normal)
        return (int) get_instance()->session->userdata('is_auditor') === 1;
    }
}

if (!function_exists('apply_audit_filter')) {
    /**
     * Menambahkan filter data ke query sesuai mode.
     * Panggil SEBELUM query dijalankan (sebelum get()).
     *
     * Normal : hanya data asli (is_audit = 0).
     * Audit  : salinan audit + data asli yang belum punya salinan.
     *
     * Contoh:
     *   apply_audit_filter('suhu_active', 'suhu');
     *   $this->db->get('suhu_active suhu');
     *
     * @param string $table Tabel/view pembanding, mis. 'suhu_active'
     * @param string $alias Alias tabel pada query utama
     */
    function apply_audit_filter($table, $alias)
    {
        $db = get_instance()->db;

        // MODE NORMAL: cukup data asli
        if (!is_mode_audit()) {
            $db->where("{$alias}.is_audit", 0);
            return;
        }

        // MODE AUDIT:
        // - ambil semua salinan audit
        // - ambil data asli yang uuid-nya belum menjadi source_uuid salinan mana pun
        // Tujuannya agar data asli dan salinannya tidak tampil ganda.
        // Parameter FALSE: kondisi ditulis mentah, jangan di-escape CI.
        // $table dan $alias hanya boleh diisi dari kode, bukan dari input user.
        $db->where("({$alias}.is_audit = 1 OR ({$alias}.is_audit = 0 AND NOT EXISTS (
            SELECT 1 FROM {$table} ax
            WHERE ax.is_audit = 1 AND ax.source_uuid = {$alias}.uuid)))", NULL, FALSE);
    }
}

if (!function_exists('uuid_audit')) {
    /**
     * MODE AUDIT: kembalikan uuid salinan audit (dibuat jika belum ada).
     * Mode Normal: uuid dikembalikan apa adanya.
     *
     * @param object $model Model form yang punya copy_to_audit()
     * @param string $uuid  uuid data yang diklik
     * @return string|null  null jika salinan gagal dibuat
     */
    function uuid_audit($model, $uuid)
    {
        if (!is_mode_audit()) {
            return $uuid;
        }

        $row = $model->copy_to_audit($uuid);
        return $row ? $row->uuid : null;
    }
}