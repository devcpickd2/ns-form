<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once(APPPATH . '../vendor/autoload.php');
use Ramsey\Uuid\Uuid;

class Master_audit extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
        $this->load->model(['auth_model', 'Master_audit_model', 'Data_form_model']);

        if (!$this->auth_model->current_user()) {
            redirect('login');
        }
    }

    public function index()
    {
        $form_type = $this->input->get('module', true);
        $per_page = 5;
        $page = max(1, (int) $this->input->get('page'));
        $offset = ($page - 1) * $per_page;

        $total_data = $this->Master_audit_model->count_all($form_type);
        $master = $this->Master_audit_model->get_all($form_type, $per_page, $offset);
        $form_list = $this->Data_form_model->get_all();
        $total_halaman = max(1, (int) ceil($total_data / $per_page));

        if ($page > $total_halaman) {
            $page = $total_halaman;
            $offset = ($page - 1) * $per_page;
            $master = $this->Master_audit_model->get_all($form_type, $per_page, $offset);
        }

        $data = [
            'form_list' => $form_list,
            'active_nav' => 'master_audit',
            'master_audit' => $master,
            'selected_module' => $form_type,
            'total_aturan' => $total_data,
            'total_aktif' => $this->Master_audit_model->count_all($form_type, 1),
            'halaman_sekarang' => $page,
            'total_halaman' => $total_halaman,
            'per_page' => $per_page,
            'offset' => $offset
        ];

        $this->load->view('partials/head', $data);
        $this->load->view('master_audit/master-audit', $data);
        $this->load->view('partials/footer');
    } 


    public function tambah()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $form_type = trim((string) $this->input->post('form_type', true));
        $modul_kebersihan = 'kebersihan_karyawan';
        $modul_peralatan = 'kebersihan_peralatan';
        $modul_kondisikerja = 'kondisi_kerja';
        $modul_ruang = 'kebersihan_ruang';

        if (!in_array($form_type, ['suhu', 'sanitasi', $modul_kebersihan, $modul_peralatan, $modul_kondisikerja, $modul_ruang], true)) {
            $this->Master_audit_model->_flash_redirect('error', 'Modul master audit tidak valid.');
        }

        $items = $this->input->post('items');
        if (!is_array($items)) {
            $this->Master_audit_model->_flash_redirect('error', 'Data parameter audit tidak ditemukan.', $form_type);
        }

        $data_simpan = [];

        if ($form_type === 'suhu') {
            $area = trim((string) $this->input->post('area_suhu', true));

            $parameter_area = [
                'produksi' => [
                    'produksi_0' => 'suhu_produksi',
                    'produksi_1' => 'rh_produksi'
                ],
                'packing' => [
                    'packing_0' => 'suhu_packing',
                    'packing_1' => 'rh_packing'
                ],
                'gudang' => [
                    'gudang_0' => 'suhu_gudang',
                    'gudang_1' => 'rh_gudang'
                ]
            ];

            if (!isset($parameter_area[$area])) {
                $this->Master_audit_model->_flash_redirect('error', 'Silakan pilih area pemeriksaan yang valid.', 'suhu');
            }

            foreach ($parameter_area[$area] as $key => $field_name) {
                if (empty($items[$key]['enabled'])) {
                    continue;
                }

                $min = trim((string) ($items[$key]['standard_min'] ?? ''));
                $max = trim((string) ($items[$key]['standard_max'] ?? ''));

                if ($min === '' || $max === '' || !is_numeric($min) || !is_numeric($max)) {
                    $this->Master_audit_model->_flash_redirect('error', 'Standar minimum dan maksimum wajib berupa angka untuk parameter ' . $field_name . '.', 'suhu');
                }

                if ((float) $min > (float) $max) {
                    $this->Master_audit_model->_flash_redirect('error', 'Standar minimum tidak boleh lebih besar dari maksimum untuk parameter ' . $field_name . '.', 'suhu');
                }

                $data_simpan[] = [
                    'form_type' => 'suhu',
                    'field_name' => $field_name,
                    'standard_min' => $min,
                    'standard_max' => $max,
                    'standard_value' => null
                ];
            }
        } elseif ($form_type === 'sanitasi') {
            $parameter_sanitasi = [
                'sanitasi_0' => 'std_handbasin'
            ];

            foreach ($parameter_sanitasi as $key => $field_name) {
                if (empty($items[$key]['enabled'])) {
                    continue;
                }

                $value = trim((string) ($items[$key]['standard_value'] ?? ''));

                if ($value === '') {
                    $this->Master_audit_model->_flash_redirect('error', 'Nilai standar Handbasin wajib diisi.', 'sanitasi');
                }

                $data_simpan[] = [
                    'form_type' => 'sanitasi',
                    'field_name' => $field_name,
                    'standard_min' => null,
                    'standard_max' => null,
                    'standard_value' => $value
                ];
            }
        } elseif ($form_type === 'kebersihan_karyawan') {
            $parameter_kebersihan = [
                'kebersihan_0' => 'seragam',
                'kebersihan_1' => 'apron',
                'kebersihan_2' => 'tangan_kuku',
                'kebersihan_3' => 'kosmetik',
                'kebersihan_4' => 'perhiasan',
                'kebersihan_5' => 'masker',
                'kebersihan_6' => 'topi_hairnet',
                'kebersihan_7' => 'sepatu'
            ];

            $opsi_valid = ['ok', 'tidak oke', 'tidak dipakai'];

            foreach ($parameter_kebersihan as $key => $field_name) {
                if (empty($items[$key]['enabled'])) {
                    continue;
                }

                $value = strtolower(trim((string) ($items[$key]['standard_value'] ?? '')));

                if (!in_array($value, $opsi_valid, true)) {
                    $this->Master_audit_model->_flash_redirect('error', 'Pilih standar yang valid untuk parameter ' . $field_name . '.', 'kebersihan_karyawan');
                }

                $data_simpan[] = [
                    'form_type' => 'kebersihan_karyawan',
                    'field_name' => $field_name,
                    'standard_min' => null,
                    'standard_max' => null,
                    'standard_value' => $value
                ];
            }
        } elseif ($form_type === 'kebersihan_peralatan') {
            $key = 'kebersihan_peralatan_0';
            $item = $items[$key] ?? [];

            if (empty($item['enabled'])) {
                $this->Master_audit_model->_flash_redirect('error', 'Aktifkan parameter Kondisi Peralatan terlebih dahulu.', $form_type);
            }

            $field_name = trim((string) ($item['field_name'] ?? ''));
            $value = trim((string) ($item['standard_value'] ?? ''));

            if ($field_name !== 'kondisi' || !in_array($value, ['Bersih', 'Kotor'], true)) {
                $this->Master_audit_model->_flash_redirect('error', 'Standar kondisi peralatan tidak valid.', $form_type);
            }

            $data_simpan[] = [
                'form_type' => 'kebersihan_peralatan',
                'field_name' => 'kondisi',
                'standard_min' => null,
                'standard_max' => null,
                'standard_value' => $value
            ];
        } elseif ($form_type === 'kondisi_kerja') {
            $parameter_kondisikerja = [
                'kondisi_kerja_0' => 'kondisi_higiene',
                'kondisi_kerja_1' => 'kondisi_kebersihan'
            ];

            $opsi_valid = ['1', '2', '3', '4', '5', '6', '7', '✓', 'X', '−'];

            foreach ($parameter_kondisikerja as $key => $field_name) {
                if (empty($items[$key]['enabled'])) {
                    continue;
                }

                $value = trim((string) ($items[$key]['standard_value'] ?? ''));

                if (!in_array($value, $opsi_valid, true)) {
                    $label = $field_name === 'kondisi_higiene'
                    ? 'Higiene Karyawan'
                    : 'Kebersihan Area/Ruangan';

                    $this->Master_audit_model->_flash_redirect('error', 'Pilih standar yang valid untuk parameter ' . $label . '.', 'kondisi_kerja');
                }

                $data_simpan[] = [
                    'form_type' => 'kondisi_kerja',
                    'field_name' => $field_name,
                    'standard_min' => null,
                    'standard_max' => null,
                    'standard_value' => $value
                ];
            }
        } elseif ($form_type === 'kebersihan_ruang') {
            $key = 'kebersihan_ruang_0';
            $item = $items[$key] ?? [];

            if (empty($item['enabled'])) {
                $this->Master_audit_model->_flash_redirect('error', 'Aktifkan parameter Kondisi Kebersihan Ruang terlebih dahulu.', $form_type);
            }

            $field_name = trim((string) ($item['field_name'] ?? ''));
            $value = trim((string) ($item['standard_value'] ?? ''));

            if ($field_name !== 'kondisi' || !in_array($value, ['0', '1', '2', '3', '4', '5', '6'], true)) {
                $this->Master_audit_model->_flash_redirect('error', 'Standar kondisi kebersihan ruang tidak valid.', $form_type);
            }

            $data_simpan[] = [
                'form_type' => 'kebersihan_ruang',
                'field_name' => 'kondisi',
                'standard_min' => null,
                'standard_max' => null,
                'standard_value' => $value
            ];
        }

        if (empty($data_simpan)) {
            if ($form_type === 'suhu') {
                $pesan = 'Centang minimal satu parameter Suhu atau RH.';
            } elseif ($form_type === 'sanitasi') {
                $pesan = 'Aktifkan minimal satu parameter Sanitasi.';
            } elseif ($form_type === 'kebersihan_peralatan') {
                $pesan = 'Aktifkan parameter kondisi kebersihan peralatan.';
            } elseif ($form_type === 'kondisi_kerja') {
                $pesan = 'Aktifkan minimal satu parameter Kondisi Kerja.';
            } elseif ($form_type === 'kebersihan_ruang') {
                $pesan = 'Aktifkan parameter kondisi kebersihan ruang.';
            } else {
                $pesan = 'Aktifkan minimal satu parameter.';
            }

            $this->Master_audit_model->_flash_redirect('error', $pesan, $form_type);
        }

        foreach ($data_simpan as $data) {
            if ($this->Master_audit_model->exists_rule($data['form_type'], $data['field_name'])) {
                $this->Master_audit_model->_flash_redirect('error', 'Aturan untuk parameter ' . $data['field_name'] . ' sudah tersedia.', $form_type);
            }
        }

        $this->db->trans_begin();

        foreach ($data_simpan as $data) {
            $data['uuid'] = Uuid::uuid4()->toString();
            $data['is_active'] = 1;

            if (!$this->Master_audit_model->insert($data)) {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Master audit gagal disimpan. Tidak ada aturan yang disimpan.', $form_type);
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->Master_audit_model->_flash_redirect('error', 'Terjadi kesalahan database saat menyimpan master audit.', $form_type);
        }

        $this->db->trans_commit();
        $this->Master_audit_model->_flash_redirect('success', 'Master audit berhasil ditambahkan.', $form_type);
    }

    // edit untuk suhu
    public function edit_area($area)
    {
        $fields = [
            'produksi' => ['suhu_produksi', 'rh_produksi'],
            'packing' => ['suhu_packing', 'rh_packing'],
            'gudang' => ['suhu_gudang', 'rh_gudang']
        ];

        if (!isset($fields[$area]) || $this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $items = $this->input->post('items');

        if (!is_array($items) || empty($items)) {
            $this->Master_audit_model->_flash_redirect('error', 'Data konfigurasi tidak valid.', 'suhu');
        }

        $this->db->trans_begin();

        foreach ($items as $key => $item) {
            if (!is_array($item) || empty($item['field_name'])) {
                continue;
            }

            $field = $item['field_name'];

            if (!in_array($field, $fields[$area], true)) {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Parameter tidak sesuai dengan area pemeriksaan.', 'suhu');
            }

            $expected_key = $area . '_' . (strpos($field, 'suhu_') === 0 ? '0' : '1');

            if ($key !== $expected_key) {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Format data parameter tidak valid.', 'suhu');
            }

            $this->db->where('form_type', 'suhu');
            $this->db->where('field_name', $field);
            $existing = $this->db->get('master_audit')->row();

            $enabled = !empty($item['enabled']);

            if (!$enabled) {
                if ($existing) {
                    $this->db->where('uuid', $existing->uuid);
                    $this->db->update('master_audit', ['is_active' => 0]);
                }
                continue;
            }

            $min = trim((string) ($item['standard_min'] ?? ''));
            $max = trim((string) ($item['standard_max'] ?? ''));

            if ($min === '' || $max === '' || !is_numeric($min) || !is_numeric($max) || (float) $min > (float) $max) {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Standar minimum dan maksimum harus berupa angka valid, dan minimum tidak boleh lebih besar dari maksimum.', 'suhu');
            }

            $data = [
                'standard_min' => $min,
                'standard_max' => $max,
                'standard_value' => null,
                'is_active' => 1
            ];

            if ($existing) {
                $this->db->where('uuid', $existing->uuid);
                $this->db->update('master_audit', $data);
            } else {
                $this->db->insert('master_audit', array_merge($data, [
                    'uuid' => Uuid::uuid4()->toString(),
                    'form_type' => 'suhu',
                    'field_name' => $field
                ]));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->Master_audit_model->_flash_redirect('error', 'Konfigurasi Suhu gagal diperbarui.', 'suhu');
        }

        $this->db->trans_commit();
        $this->Master_audit_model->_flash_redirect('success', 'Konfigurasi Suhu berhasil diperbarui.', 'suhu');
    }

    // edit sanitasi
    public function edit_sanitasi()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $items = $this->input->post('items');

        if (!is_array($items) || !isset($items['sanitasi_0']) || !is_array($items['sanitasi_0'])) {
            $this->Master_audit_model->_flash_redirect('error', 'Data konfigurasi Sanitasi tidak valid.', 'sanitasi');
        }

        $item = $items['sanitasi_0'];
        $field = 'std_handbasin';

        if (isset($item['field_name']) && $item['field_name'] !== $field) {
            $this->Master_audit_model->_flash_redirect('error', 'Parameter Sanitasi tidak valid.', 'sanitasi');
        }

        $this->db->where('form_type', 'sanitasi');
        $this->db->where('field_name', $field);
        $existing = $this->db->get('master_audit')->row();

        $enabled = !empty($item['enabled']);

        $this->db->trans_begin();

        if (!$enabled) {
            if ($existing) {
                $this->db->where('uuid', $existing->uuid);
                $this->db->update('master_audit', ['is_active' => 0]);
            }
        } else {
            $value = trim((string) ($item['standard_value'] ?? ''));

            if ($value === '') {
                $this->db->trans_rollback();
                $this->Master_audit_model->_flash_redirect('error', 'Nilai standar Handbasin wajib diisi.', 'sanitasi');
            }

            $data = [
                'standard_min' => null,
                'standard_max' => null,
                'standard_value' => $value,
                'is_active' => 1
            ];

            if ($existing) {
                $this->db->where('uuid', $existing->uuid);
                $this->db->update('master_audit', $data);
            } else {
                $this->db->insert('master_audit', array_merge($data, [
                    'uuid' => Uuid::uuid4()->toString(),
                    'form_type' => 'sanitasi',
                    'field_name' => $field
                ]));
            }
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            $this->Master_audit_model->_flash_redirect('error', 'Konfigurasi Sanitasi gagal diperbarui.', 'sanitasi');
        }

        $this->db->trans_commit();
        $this->Master_audit_model->_flash_redirect('success', 'Konfigurasi Sanitasi berhasil diperbarui.', 'sanitasi');
    }

    // edit kebersihan karyawan
    public function edit_kebersihankaryawan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $uuid = trim((string) $this->input->post('uuid'));
        $field = trim((string) $this->input->post('field_name'));
        $aktif = $this->input->post('enabled') === '1';
        $value = strtolower(trim((string) $this->input->post('standard_value')));

        $fields = [
            'seragam', 'apron', 'tangan_kuku', 'kosmetik',
            'perhiasan', 'masker', 'topi_hairnet', 'sepatu'
        ];
        $opsi_valid = ['ok', 'tidak oke', 'tidak dipakai'];

        if ($uuid === '' || !in_array($field, $fields, true)) {
            $this->session->set_flashdata('error', 'Data kebersihan karyawan tidak valid.');
            redirect('master_audit');
            return;
        }

        if ($aktif && !in_array($value, $opsi_valid, true)) {
            $this->session->set_flashdata('error', 'Pilih standar kebersihan karyawan yang valid.');
            redirect('master_audit');
            return;
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', 'kebersihan_karyawan')
        ->where('field_name', $field)
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->session->set_flashdata('error', 'Data kebersihan karyawan tidak ditemukan.');
            redirect('master_audit');
            return;
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            $data['standard_value'] = $value;
        }

        $this->db->where('uuid', $uuid)
        ->where('form_type', 'kebersihan_karyawan')
        ->where('field_name', $field)
        ->update('master_audit', $data);

        if ($this->db->error()['code'] === 0) {
            $this->session->set_flashdata('success', 'Aturan kebersihan karyawan berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui aturan kebersihan karyawan.');
        }

        redirect('master_audit');
    }

    // edit kebersihan peralatan
    public function edit_kebersihanperalatan()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $uuid = trim((string) $this->input->post('uuid'));
        $aktif = $this->input->post('enabled') === '1';
        $nilai = trim((string) $this->input->post('standard_value'));

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('plant', $this->session->userdata('plant'))
        ->where('form_type', 'kebersihan_peralatan')
        ->where('field_name', 'kondisi')
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->session->set_flashdata('error', 'Aturan kondisi kebersihan peralatan tidak ditemukan.');
            redirect('master_audit?module=kebersihan_peralatan');
            return;
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!in_array($nilai, ['Bersih', 'Kotor'], true)) {
                $this->session->set_flashdata('error', 'Pilih kondisi peralatan yang valid.');
                redirect('master_audit?module=kebersihan_peralatan');
                return;
            }

            $data['standard_value'] = $nilai;
            $data['standard_min'] = null;
            $data['standard_max'] = null;
        }

        if ($this->Master_audit_model->update_by_uuid($uuid, $data)) {
            $this->session->set_flashdata('success', 'Aturan kondisi kebersihan peralatan berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Aturan kondisi kebersihan peralatan gagal diperbarui.');
        }

        redirect('master_audit?module=kebersihan_peralatan');
    }

    // edit kondisi kerja
    public function edit_kondisi_kerja()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $uuid = trim((string) $this->input->post('uuid'));
        $field = trim((string) $this->input->post('field_name'));
        $aktif = $this->input->post('enabled') === '1';
        $nilai = trim((string) $this->input->post('standard_value'));

        $fields = ['kondisi_higiene', 'kondisi_kebersihan'];
        $opsi_valid = ['1', '2', '3', '4', '5', '6', '7', '✓', 'X', '−'];

        if ($uuid === '' || !in_array($field, $fields, true)) {
            $this->session->set_flashdata('error', 'Data aturan Kondisi Kerja tidak valid.');
            redirect('master_audit?module=kondisi_kerja');
            return;
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('form_type', 'kondisi_kerja')
        ->where('field_name', $field)
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->session->set_flashdata('error', 'Aturan Kondisi Kerja tidak ditemukan.');
            redirect('master_audit?module=kondisi_kerja');
            return;
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!in_array($nilai, $opsi_valid, true)) {
                $this->session->set_flashdata('error', 'Pilih standar Kondisi Kerja yang valid.');
                redirect('master_audit?module=kondisi_kerja');
                return;
            }

            $data['standard_value'] = $nilai;
            $data['standard_min'] = null;
            $data['standard_max'] = null;
        }

        if ($this->Master_audit_model->update_by_uuid($uuid, $data)) {
            $this->session->set_flashdata('success', 'Aturan Kondisi Kerja berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Aturan Kondisi Kerja gagal diperbarui.');
        }

        redirect('master_audit?module=kondisi_kerja');
    }

    // edit kebersihan ruang
    public function edit_kebersihanruang()
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $uuid = trim((string) $this->input->post('uuid'));
        $field = trim((string) $this->input->post('field_name'));
        $aktif = $this->input->post('enabled') === '1';
        $nilai = trim((string) $this->input->post('standard_value'));

        $opsi_valid = ['0', '1', '2', '3', '4', '5', '6'];

        if ($uuid === '' || $field !== 'kondisi') {
            $this->session->set_flashdata('error', 'Data aturan Kebersihan Ruang tidak valid.');
            redirect('master_audit?module=kebersihan_ruang');
            return;
        }

        $existing = $this->db
        ->where('uuid', $uuid)
        ->where('plant', $this->session->userdata('plant'))
        ->where('form_type', 'kebersihan_ruang')
        ->where('field_name', 'kondisi')
        ->get('master_audit')
        ->row();

        if (!$existing) {
            $this->session->set_flashdata('error', 'Aturan Kebersihan Ruang tidak ditemukan.');
            redirect('master_audit?module=kebersihan_ruang');
            return;
        }

        $data = ['is_active' => $aktif ? 1 : 0];

        if ($aktif) {
            if (!in_array($nilai, $opsi_valid, true)) {
                $this->session->set_flashdata('error', 'Pilih standar Kebersihan Ruang yang valid.');
                redirect('master_audit?module=kebersihan_ruang');
                return;
            }

            $data['standard_value'] = $nilai;
            $data['standard_min'] = null;
            $data['standard_max'] = null;
        }

        if ($this->Master_audit_model->update_by_uuid($uuid, $data)) {
            $this->session->set_flashdata('success', 'Aturan Kebersihan Ruang berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Aturan Kebersihan Ruang gagal diperbarui.');
        }

        redirect('master_audit?module=kebersihan_ruang');
    }

    public function edit($uuid)
    {
        $master = $this->Master_audit_model->get_by_uuid($uuid);

        if (!$master) {
            show_404();
        }

        if ($this->input->method(TRUE) !== 'POST') {
            $data = [
                'active_nav' => 'master_audit',
                'master' => $master
            ];

            $this->load->view('partials/head', $data);
            $this->load->view('master_audit/master-audit-edit', $data);
            $this->load->view('partials/footer');
            return;
        }

        $this->_set_rules();

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('master_audit/edit/' . rawurlencode($uuid));
            return;
        }

        $data = $this->Master_audit_model->_get_post_data();

        if ($this->Master_audit_model->exists_rule($data['form_type'], $data['field_name'], $uuid)) {
            $this->session->set_flashdata('error', 'Aturan untuk modul dan kolom tersebut sudah tersedia.');
            redirect('master_audit/edit/' . rawurlencode($uuid));
            return;
        }

        if ($this->Master_audit_model->update_by_uuid($uuid, $data)) {
            $this->session->set_flashdata('success', 'Master audit berhasil diperbarui.');
            redirect('master_audit?module=' . rawurlencode($master->form_type));
            return;
        }

        $this->session->set_flashdata('error', 'Master audit gagal diperbarui.');
        redirect('master_audit/edit/' . rawurlencode($uuid));
    }

    public function nonaktifkan($uuid)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $master = $this->Master_audit_model->get_by_uuid($uuid);

        if (!$master) {
            show_404();
        }

        if ((int) $master->is_active === 0) {
            $this->session->set_flashdata('error', 'Aturan sudah nonaktif.');
            redirect('master_audit?module=' . rawurlencode($master->form_type));
            return;
        }

        if ($this->Master_audit_model->update_by_uuid($uuid, ['is_active' => 0])) {
            $this->session->set_flashdata('success', 'Master audit berhasil dinonaktifkan.');
        } else {
            $this->session->set_flashdata('error', 'Master audit gagal dinonaktifkan.');
        }

        redirect('master_audit?module=' . rawurlencode($master->form_type));
    }

    public function hapus($uuid)
    {
        if ($this->input->method(TRUE) !== 'POST') {
            show_404();
        }

        $item = $this->Master_audit_model->get_by_uuid($uuid);

        if (!$item) {
            show_404();
        }

        $this->db->where('uuid', $uuid);
        $deleted = $this->db->delete('master_audit');

        if ($deleted) {
            $this->session->set_flashdata('success', 'Aturan audit berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Aturan audit gagal dihapus.');
        }

        redirect('master_audit?module=' . rawurlencode($item->form_type));
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('form_type', 'Modul QC', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('field_name', 'Nama Kolom', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('standard_min', 'Standar Minimum', 'trim|numeric');
        $this->form_validation->set_rules('standard_max', 'Standar Maksimum', 'trim|numeric');
        $this->form_validation->set_rules('standard_value', 'Nilai Standar', 'trim|max_length[255]');
    }

}