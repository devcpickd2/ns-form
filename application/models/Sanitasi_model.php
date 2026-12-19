<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Sanitasi_model extends CI_Model {
	
	public function rules()
	{
		return [
			[
				'field' => 'date',
				'label' => 'Tanggal',
				'rules' => 'required'
			],
			[
				'field' => 'shift',
				'label' => 'Shift',
				'rules' => 'required'
			], 
			[
				'field' => 'waktu',
				'label' => 'Pukul',
				'rules' => 'required'
			],
			[
				'field' => 'std_handbasin',
				'label' => 'Standart',
				'rules' => 'required'
			],
			[
				'field' => 'hand_basin',
				'label' => 'Actual Hand Basin',
				'rules' => 'callback_file_check'
			],
			[
				'field' => 'keterangan',
				'label' => 'Keterangan', 
				'rules' => ''
			],
			[
				'field' => 'catatan',
				'label' => 'Catatan',
				'rules' => ''
			] 
		];
	}

	public function insert($file_name)
	{
		$uuid            = Uuid::uuid4()->toString();
		$username        = $this->session->userdata('username');
		$plant           = $this->session->userdata('plant');
		$date            = $this->input->post('date');
		$shift           = $this->input->post('shift');
		$waktu           = $this->input->post('waktu');
		$catatan         = $this->input->post('catatan');
		$std_handbasin   = $this->input->post('std_handbasin');
		$hand_basin      = $this->input->post('hand_basin');
		$keterangan      = $this->input->post('keterangan');

		$data = array(
			'uuid'            => $uuid,
			'username'        => $username,
			'plant'           => $plant,
			'date'            => $date,
			'shift'           => $shift,
			'waktu'           => $waktu,
			'std_handbasin'   => $std_handbasin,
			'hand_basin'      => $file_name,
			'keterangan'      => $keterangan,
			'catatan'         => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('sanitasi', $data);
		return $this->db->affected_rows() > 0;
	}

	public function update($uuid, $file_name)
	{
		$username = $this->session->userdata('username');
		$date     = $this->input->post('date');
		$shift    = $this->input->post('shift');
		$waktu    = $this->input->post('waktu');
		$catatan  = $this->input->post('catatan');

		$std_handbasin   = $this->input->post('std_handbasin');
		$hand_basin      = $this->input->post('hand_basin');
		$keterangan      = $this->input->post('keterangan');

		$data = array(
			'username'    => $username,
			'date'        => $date,
			'shift'       => $shift,
			'waktu'       => $waktu,
			'std_handbasin'   => $std_handbasin,
			'hand_basin'      => $file_name,
			'keterangan'      => $keterangan,
			'catatan'     => $catatan,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->where('uuid', $uuid)->update('sanitasi', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('sanitasi', ['status_spv' => '0', 'catatan_spv' => '']); 
		return $ok;
	}

	public function verifikasi_update($uuid)
	{
		// MODE AUDIT: hanya salinan audit yang boleh diubah
		if (is_mode_audit()) {
			$this->db->where('is_audit', 1);
		}
		$this->db->where('uuid', $uuid)
		->where('status_produksi', '1')
		->where_in('status_spv', ['0', ''])
		->update('sanitasi', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => $this->input->post('status_spv'),
			'catatan_spv'    => trim((string) $this->input->post('catatan_spv')),
			'tgl_update_spv' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_produksi($uuid)
	{
		// MODE AUDIT: hanya salinan audit yang boleh diubah
		if (is_mode_audit()) {
			$this->db->where('is_audit', 1);
		}
		$this->db->where('uuid', $uuid)
		->where_in('status_produksi', ['0', ''])
		->update('sanitasi', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_produksi' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_multi($tanggal)
	{
		$this->db->where('DATE(date)', $tanggal)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where_in('status_produksi', ['0', ''])
		->update('sanitasi', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_produksi' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function verifikasi_multi($tanggal)
	{
		$this->db->where('DATE(date)', $tanggal)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where('status_produksi', '1')
		->where_in('status_spv', ['0', ''])
		->update('sanitasi', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => '1',
			'catatan_spv'    => '',
			'tgl_update_spv' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function import_config()
	{
		$username = $this->session->userdata('username');
		$plant    = $this->session->userdata('plant');

		return [
			'table' => 'sanitasi',

// a. mapping: tambah kolom foto setelah Standar
			'mapping' => [
				'Tanggal'           => 'date',
				'Pukul'             => 'waktu',
				'Shift'             => 'shift',
				'Standar'           => 'std_handbasin',
				'Foto Hand Basin'   => 'hand_basin',
				'Keterangan'        => 'keterangan',
				'Catatan'           => 'catatan',
			],

// b. opsi baru, taruh di bawah 'time'
			'image' => ['field' => 'hand_basin', 'dir' => FCPATH . 'uploads/'],

// c. example: tambah 1 kolom kosong untuk foto
			'example' => [
				['11-12-2026', '08:00', 1, 'Sesuai', '', '', ''],
				['11-12-2026', '10:00', 1, 'Tidak Sesuai', '', 'Klorin kurang', ''],
			],

			'rules' => [
				'date'          => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'waktu'         => 'required|regex_match[/^\d{2}:\d{2}$/]',
				'shift'         => 'required|in_list[1,2,3]',
				'std_handbasin' => 'required|in_list[Sesuai,Tidak Sesuai]',
			],

			'master' => [
				'shift'         => ['1', '2', '3'],
				'std_handbasin' => ['Sesuai', 'Tidak Sesuai'],
			],

			'date' => ['date'],
			'time' => ['waktu'],

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('sanitasi')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where("TIME_FORMAT(waktu, '%H:%i') =", $r['waktu'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026.',
				'4. Pukul: jam:menit format 24 jam, contoh 08:00 atau 14:30.',
				'5. Shift dan Standar: pilih dari dropdown.',
			// d. notes: ganti poin 6
				'6. Foto Hand Basin (opsional): tempel gambar di kolom Foto Hand Basin pada baris yang sama. Gunakan Insert > Pictures > Place Over Cells, bukan Place in Cell.',
				'7. Jangan mengubah atau menghapus header (baris pertama).',
			],

		// sama seperti insert()
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}

				$r['uuid']            = Uuid::uuid4()->toString();
				$r['username']        = $username;
				$r['plant']           = $plant;
				$r['status_produksi'] = '0';
				$r['nama_produksi']   = null;
				$r['status_spv']      = '0';
				return $r;
			},
		];
	}

	public function get_summary($tanggal = null)
	{
		$this->db->select("COUNT(*) AS total, SUM(status_produksi = '1') AS approved, SUM(status_spv = '1') AS verified", false);
		apply_audit_filter('sanitasi_active', 'sanitasi');
// dan query-nya pakai alias: get('xxx_active xxx')

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('sanitasi_active sanitasi')->row();

		return [
			'total'    => (int) $r->total,
			'approved' => (int) $r->approved,
			'verified' => (int) $r->verified
		];
	}

	public function get_all()
	{
		$this->db->where('is_audit', 0);
		$this->db->order_by('created_at', 'DESC');
		return $this->db->get('sanitasi_active sanitasi')->result();
	}

	public function get_by_uuid($uuid)
	{
		return $this->db->get_where('sanitasi_active sanitasi', array('uuid' => $uuid))->row();
	}

	// public function get_by_uuid_sanitasi($uuid_array)
	// {
	// 	if (empty($uuid_array)) {
	// 		return false; 
	// 	}
	// 	log_message('debug', 'Array UUID yang diterima: ' . print_r($uuid_array, true));

	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$query = $this->db->get('sanitasi_active sanitasi');

	// 	log_message('debug', 'Query yang dijalankan: ' . $this->db->last_query());

	// 	if ($query->num_rows() > 0) {
	// 		return $query->result(); 
	// 	}	
	// 	return false;  
	// }

	// public function get_by_uuid_sanitasi_verif($uuid_array)
	// {
	// 	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, tgl_update_produksi, status_produksi');
	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->order_by('tgl_update_spv', 'DESC');   
	// 	$this->db->limit(1);  
	// 	$query = $this->db->get('sanitasi_active sanitasi');

	// 	$data_sanitasi = $query->row();  
	// 	return $data_sanitasi; 
	// }

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('sanitasi', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('sanitasi', ['deleted_at' => null]);

    	return $this->db->affected_rows() > 0;
    }

    public function get_by_date($tanggal, $audit = false)
    {
    	if (empty($tanggal)) {
    		return false;
    	} 

    	$this->db->where('DATE(date)', $tanggal);
    	if ($audit) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM sanitasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = sanitasi.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('sanitasi_active sanitasi');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, tgl_update_produksi, status_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM sanitasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = sanitasi.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('sanitasi_active sanitasi');
    	return $query->row();
    }

	// untuk fitur audit
    private $audit_mode = false;

    public function set_audit_mode($status = false)
    {
    	$this->audit_mode = $status;
    }

        // fitur restore data deleted
    private $trash_mode = false;

    public function set_trash_mode($status = false)
    {
    	$this->trash_mode = $status;
    }

	// SSR DATATABLES
	// Bagian ini bertugas menangani query database untuk DataTables
	// Server Side Processing.
	// Library datatable_ssr tidak melakukan query database langsung.
	// Library hanya mengambil parameter dari DataTables lalu
	// meneruskannya ke method-method di Model ini.
	// Alur:
	// DataTables
	//     ↓
	// datatable_ssr
	//     ↓
	// count_all()
	// count_filtered()
	// get_datatables()
	//     ↓
	// Database

	// COLUMN ORDER
	// Menentukan kolom database yang boleh digunakan untuk sorting.

    private $column_order = [null, 'date', 'waktu', null, null, 'keterangan', 'status_spv', null];       

    private $column_search = ['shift', 'keterangan', 'status_spv'];
	// MEMBUAT QUERY DASAR DATATABLES
	// Method ini digunakan bersama oleh:
	// - count_filtered()
	// - get_datatables()
	// Tujuannya agar filter tanggal dan search tidak perlu ditulis ulang pada kedua method tersebut.
    private function _datatables_query($tanggal = null, $search = null)
    {
		// Menentukan tabel utama yang digunakan.
    	$this->db->from($this->trash_mode ? 'sanitasi' : 'sanitasi_active sanitasi');
    	$this->db->select('sanitasi.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = sanitasi.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = sanitasi.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = sanitasi.nama_produksi', 'left');
		// FILTER TANGGAL
		// Jika user memilih tanggal dari filter DataTables,
		// maka hanya data pada tanggal tersebut yang diambil.
		// Contoh:
		// $tanggal = '2026-10-02'
		// Maka query akan menjadi kurang lebih:
		// WHERE DATE(date) = '2026-10-02'
    	if (!empty($tanggal)) {
    		$this->db->where('DATE(date)', $tanggal);
    	}
		// FILTER SEARCH
		// Jika DataTables mengirim keyword pencarian, maka pencarian dilakukan pada kolom yang terdapat di $column_search.
    	if (!empty($search)) {
			// group_start() membuat kondisi search menjadi satu kelompok kondisi WHERE.
    		$this->db->group_start();
			// Melakukan pencarian pada setiap kolom yang terdapat di $column_search.
    		foreach ($this->column_search as $i => $col) {
				// Kolom pertama menggunakan WHERE LIKE.
    			if ($i === 0) {
    				$this->db->like($col, $search);
				// Kolom berikutnya menggunakan OR LIKE.
    			} else {
    				$this->db->or_like($col, $search);
    			}
    		}
    		$this->db->group_end();
    	}
				// Halaman Audit: data yang sudah edit audit atau real yg belum diedit
    	if ($this->trash_mode) {
    		// hanya data real yang terhapus (salinan audit ikut otomatis)
    		$this->db->where('sanitasi.deleted_at IS NOT NULL', null, false);
    		$this->db->where('sanitasi.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM sanitasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = sanitasi.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
		// Halaman normal hanya data Real
    		$this->db->where('is_audit', 0);
    	}
    }

	// MENGHITUNG SELURUH DATA
	// Method ini digunakan untuk mendapatkan jumlah seluruh data yang ada di tabel sanitasi.
	// Hasilnya digunakan sebagai: recordsTotal
	// Contoh: Database memiliki 500 data.
	// Maka: recordsTotal = 500
    public function count_all()
    {
    	if ($this->trash_mode) {
    		$this->db->where('deleted_at IS NOT NULL', null, false);
    		$this->db->where('is_audit', 0);
    		return $this->db->count_all_results('sanitasi');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM sanitasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = sanitasi.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('sanitasi_active sanitasi');
    }

	// MENGHITUNG DATA SETELAH FILTER
	// Method ini menghitung jumlah data setelah:
	// - filter tanggal
	// - search
	// diterapkan.
	// Hasilnya digunakan sebagai:
	// recordsFiltered
	// Contoh:
	// Total data       = 500
	// Filter tanggal   = 50
	// Maka:
	// recordsTotal    = 500
	// recordsFiltered = 50
    public function count_filtered($tanggal = null, $search = null)
    {
		// Membuat query dengan filter tanggal dan search.
    	$this->_datatables_query($tanggal, $search);
		// Menjalankan query COUNT dan mengembalikan jumlah hasilnya.
    	return $this->db->count_all_results();
    }

	// MENGAMBIL DATA DATATABLES
	// Method ini mengambil data yang benar-benar akan ditampilkan pada halaman DataTables.
	// Parameter:
	// $tanggal = filter tanggal
	// $search = keyword pencarian
	// $order_idx = index kolom yang ingin di-sort
	// $order_dir = arah sorting ASC / DESC
	// $start = posisi awal data
	// $length = jumlah data yang diminta
    public function get_datatables($tanggal = null, $search = null, $order_idx = null, $order_dir = 'desc', $start = 0, $length = 10) 
    {
		// Membuat query dasar beserta filter tanggal dan search.
    	$this->_datatables_query($tanggal, $search);

    	if (!empty($tanggal)) {
    		$this->db->where('DATE(date)', $tanggal);
    	}
		// SORTING
		// Jika DataTables mengirim index kolom yang valid dan kolom tersebut memiliki nama database di $column_order, maka sorting dilakukan berdasarkan kolom tersebut.
    	if ($order_idx !== null && isset($this->column_order[$order_idx]) &&$this->column_order[$order_idx] !== null) 
    	{
			// Hanya menerima ASC atau DESC.
    		$dir = strtolower($order_dir) === 'asc' ? 'ASC' : 'DESC';
			// Melakukan sorting berdasarkan kolom database.
    		$this->db->order_by($this->column_order[$order_idx], $dir);
		// DEFAULT SORTING
		// Jika user tidak melakukan sorting, gunakan urutan default:
		// 1. Tanggal terbaru
		// 2. Waktu terbaru
		// 3. Data yang terakhir dibuat
    	} else {
    		$this->db->order_by('date', 'DESC');
    		$this->db->order_by('TIME(waktu)', 'DESC', false);
			// Jika tanggal dan waktu sama, gunakan created_at sebagai urutan terakhir. 
    		$this->db->order_by('created_at', 'DESC');
    	}
		// PAGINATION
		// $length menentukan jumlah data yang dikirim.
		// Contoh:
		// start  = 20
		// length = 10
		// Maka database mengambil data:
		// data ke-21 sampai ke-30.
		// Jika length = -1,
		// berarti DataTables meminta seluruh data, sehingga LIMIT tidak diterapkan.
    	if ((int) $length !== -1) {
    		$this->db->limit((int) $length, (int) $start);
    	}
		// EKSEKUSI QUERY
		// Query yang sudah memiliki:
		// - filter tanggal
		// - search
		// - sorting
		// - pagination
		// kemudian dijalankan ke database.
		// result() mengubah hasil query menjadi array berisi object data.
    	return $this->db->get()->result();
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';
    	$waktu = !empty($val->waktu) ? date('H:i', strtotime($val->waktu)) : '-';

    	if ($val->std_handbasin == 'Sesuai') {
    		$html_standar = '<span class="nilai-pill is-ok"><i class="fas fa-check mr-1"></i>Sesuai</span>';
    	} else {
    		$html_standar = '<span class="nilai-pill is-out"><i class="fas fa-times mr-1"></i>Tidak Sesuai</span>';
    	}

    	if (!empty($val->hand_basin)) {
    		$url_foto = base_url('uploads/' . $val->hand_basin);
    		$ext      = strtolower(pathinfo($val->hand_basin, PATHINFO_EXTENSION));

    		if ($ext === 'pdf') {
    			$isi_thumb = '<i class="fas fa-file-pdf"></i>';
    		} else {
    			$isi_thumb = '<img src="' . $url_foto . '" alt="Aktual Hand Basin" loading="lazy">';
    		}

    		$html_handbasin = '<a href="' . $url_foto . '" target="_blank" class="thumb-file" title="Lihat file">' . $isi_thumb . '</a>';
    	} else {
    		$html_handbasin = '-';
    	}
    	
    	$action = '<a href="' . base_url('sanitasi/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		$waktu,
    		$html_standar,
    		$html_handbasin,
    		html_escape(!empty($val->keterangan) ? $val->keterangan : '-'),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';
    	$waktu = !empty($val->waktu) ? date('H:i', strtotime($val->waktu)) : '-';

    	if ($val->std_handbasin == 'Sesuai') {
    		$html_standar = '<span class="nilai-pill is-ok"><i class="fas fa-check mr-1"></i>Sesuai</span>';
    	} else {
    		$html_standar = '<span class="nilai-pill is-out"><i class="fas fa-times mr-1"></i>Tidak Sesuai</span>';
    	}

    	if (!empty($val->hand_basin)) {
    		$url_foto = base_url('uploads/' . $val->hand_basin);
    		$ext      = strtolower(pathinfo($val->hand_basin, PATHINFO_EXTENSION));

    		if ($ext === 'pdf') {
    			$isi_thumb = '<i class="fas fa-file-pdf"></i>';
    		} else {
    			$isi_thumb = '<img src="' . $url_foto . '" alt="Aktual Hand Basin" loading="lazy">';
    		}

    		$html_handbasin = '<a href="' . $url_foto . '" target="_blank" class="thumb-file" title="Lihat file">' . $isi_thumb . '</a>';
    	} else {
    		$html_handbasin = '-';
    	}

    	$uuid    = $val->uuid;
    	$spv_st  = (string) $val->status_spv;
    	$prod_ok = ((string) $val->status_produksi === '1');

    	$tgl_spv  = !empty($val->tgl_update_spv) ? date('d-m-Y H:i', strtotime($val->tgl_update_spv)) : '-';
    	$tgl_prod = !empty($val->tgl_update_produksi) ? date('d-m-Y H:i', strtotime($val->tgl_update_produksi)) : '-';

    // kolom status (data detail dibawa lewat data-*)
    	if ($spv_st === '1' || $spv_st === '2') {
    		$cls = $spv_st === '1' ? 'badge-success' : 'badge-danger';
    		$lbl = $spv_st === '1' ? 'Diverifikasi' : 'Revisi';
    		$spv = '<a href="#" class="badge ' . $cls . ' btn-modal" data-type="detail_spv"'
    		. ' data-uuid="' . $uuid . '"'
    		. ' data-status="' . $lbl . '"'
    		. ' data-nama="' . html_escape($val->nama_spv_lengkap ?? $val->nama_spv ?? '') . '"'
    		. ' data-tgl="' . $tgl_spv . '"'
    		. ' data-catatan="' . html_escape($val->catatan_spv ?? '') . '">SPV: ' . $lbl . '</a>';
    	} else {
    		$spv = '<span class="badge badge-secondary">SPV: Belum Diverifikasi</span>';
    	}

    	$prod = $prod_ok
    	? '<a href="#" class="badge badge-success btn-modal" data-type="detail_produksi"'
    	. ' data-uuid="' . $uuid . '"'
    	. ' data-status="Disetujui"'
    	. ' data-nama="' . html_escape($val->nama_produksi_lengkap ?? $val->nama_produksi ?? '') . '"'
    	. ' data-tgl="' . $tgl_prod . '">Produksi: Disetujui</a>'
    	: '<span class="badge badge-secondary">Produksi: Belum Disetujui</span>';

    	$status = $prod . '<br>' . $spv;

		// Kolom Action
    	$audit = is_mode_audit();
    	$action = '';

    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('sanitasi/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('sanitasi/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('sanitasi/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
    	}

    	if (can_access('can access approve button') && !$prod_ok) {
    		$action .= '<button type="button" class="btn btn-success btn-sm mr-1 btn-modal" data-type="form_produksi" data-uuid="' . $uuid . '" title="Setujui"><i class="fas fa-check"></i></button>';
    	}

    	if (can_access('can access verify button')) {
    		if (in_array($spv_st, ['0', ''], true)) {
    			if ($prod_ok) {
    				$action .= '<button type="button" class="btn btn-success btn-sm btn-modal" data-type="form_spv" data-uuid="' . $uuid . '" title="Verifikasi"><i class="fas fa-clipboard-check"></i></button>';
    			} else {
    				$action .= '<div class="small text-info mt-1"><i class="fas fa-info-circle"></i> Menunggu Disetujui Produksi</div>';
    			}
    		}
    	}

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		$waktu,
    		$html_standar,
    		$html_handbasin,
    		html_escape(!empty($val->keterangan) ? $val->keterangan : '-'),
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
		// Format tanggal dan waktu untuk tampilan tabel.
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';
    	$waktu = !empty($val->waktu) ? date('H:i', strtotime($val->waktu)) : '-';

    	if ($val->std_handbasin == 'Sesuai') {
    		$html_standar = '<span class="nilai-pill is-ok"><i class="fas fa-check mr-1"></i>Sesuai</span>';
    	} else {
    		$html_standar = '<span class="nilai-pill is-out"><i class="fas fa-times mr-1"></i>Tidak Sesuai</span>';
    	}

    	if (!empty($val->hand_basin)) {
    		$url_foto = base_url('uploads/' . $val->hand_basin);
    		$ext      = strtolower(pathinfo($val->hand_basin, PATHINFO_EXTENSION));

    		if ($ext === 'pdf') {
    			$isi_thumb = '<i class="fas fa-file-pdf"></i>';
    		} else {
    			$isi_thumb = '<img src="' . $url_foto . '" alt="Aktual Hand Basin" loading="lazy">';
    		}

    		$html_handbasin = '<a href="' . $url_foto . '" target="_blank" class="thumb-file" title="Lihat file">' . $isi_thumb . '</a>';
    	} else {
    		$html_handbasin = '-';
    	}

    // status: sama dengan index
    	$uuid    = $val->uuid;
    	$spv_st  = (string) $val->status_spv;
    	$prod_ok = ((string) $val->status_produksi === '1');

    	$tgl_spv  = !empty($val->tgl_update_spv) ? date('d-m-Y H:i', strtotime($val->tgl_update_spv)) : '-';
    	$tgl_prod = !empty($val->tgl_update_produksi) ? date('d-m-Y H:i', strtotime($val->tgl_update_produksi)) : '-';

    	if ($spv_st === '1' || $spv_st === '2') {
    		$cls = $spv_st === '1' ? 'badge-success' : 'badge-danger';
    		$lbl = $spv_st === '1' ? 'Diverifikasi' : 'Revisi';
    		$spv = '<a href="#" class="badge ' . $cls . ' btn-modal" data-type="detail_spv"'
    		. ' data-uuid="' . $uuid . '"'
    		. ' data-status="' . $lbl . '"'
    		. ' data-nama="' . html_escape($val->nama_spv_lengkap ?? $val->nama_spv ?? '') . '"'
    		. ' data-tgl="' . $tgl_spv . '"'
    		. ' data-catatan="' . html_escape($val->catatan_spv ?? '') . '">SPV: ' . $lbl . '</a>';
    	} else {
    		$spv = '<span class="badge badge-secondary">SPV: Belum Diverifikasi</span>';
    	}

    	$prod = $prod_ok
    	? '<a href="#" class="badge badge-success btn-modal" data-type="detail_produksi"'
    	. ' data-uuid="' . $uuid . '"'
    	. ' data-status="Disetujui"'
    	. ' data-nama="' . html_escape($val->nama_produksi_lengkap ?? $val->nama_produksi ?? '') . '"'
    	. ' data-tgl="' . $tgl_prod . '">Produksi: Disetujui</a>'
    	: '<span class="badge badge-secondary">Produksi: Belum Disetujui</span>';

    	$html_status = $prod . '<br>' . $spv;

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('sanitasi/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('sanitasi/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ' ;
    	}

    	$nama_input = $val->nama_input ?? '-';
		// Membentuk array sesuai urutan kolom DataTables.
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		$waktu,
    		$html_standar,
    		$html_handbasin,
    		html_escape(!empty($val->keterangan) ? $val->keterangan : '-'),
    		html_escape($nama_input),
    		$html_status,
    		$action
    	];
    }

    public function get_audit_version($source_uuid)
    {
    	return $this->db
    	->where('source_uuid', $source_uuid)
    	->where('is_audit', 1)
    	->get('sanitasi_active sanitasi')
    	->row();
    }

    public function copy_to_audit($uuid)
    {
    	$item = $this->get_by_uuid($uuid);
    	if (!$item) {
    		return false;
    	}

    	if ((int) $item->is_audit === 1) {
    		return $item;
    	}

    	$existing = $this->get_audit_version($item->uuid);
    	if ($existing) {
    		return $existing;
    	}

		// Copy seluruh data asli.
    	$data = (array) $item;
		// ID adalah AUTO_INCREMENT, jadi jangan ikut dicopy.
    	unset($data['id']);
		// Identitas baru untuk data audit.
    	$data['uuid'] = Uuid::uuid4()->toString();
    	$data['is_audit'] = 1;
    	$data['source_uuid'] = $item->uuid;
    	$this->db->insert('sanitasi', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid, $file_name)
    {
    	$data = [
    		'date' => $this->input->post('date'),
    		'shift' => $this->input->post('shift'),
    		'waktu' => $this->input->post('waktu'),
    		'catatan' => $this->input->post('catatan'),
    		'std_handbasin' => $this->input->post('std_handbasin'),
    		'hand_basin' => $file_name,
    		'keterangan' => $this->input->post('keterangan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('sanitasi', $data);

    	return $this->db->affected_rows() > 0;
    }
}