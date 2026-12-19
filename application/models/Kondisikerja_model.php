<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Kondisikerja_model extends CI_Model {
	
	public function rules()
	{
		return[
			[
				'field' => 'date',
				'label' => 'Date',
				'rules' => 'required'
			],
			[ 
				'field' => 'shift',
				'label' => 'Shift', 
				'rules' => 'required'
			],
			[ 
				'field' => 'area',
				'label' => 'Area',
				'rules' => 'required'
			], 
			[
				'field' => 'waktu',
				'label' => 'Time',
				'rules' => 'required'
			],
			[
				'field' => 'kondisi_higiene',
				'label' => 'Condition',
				'rules' => 'required'
			],
			[
				'field' => 'problem_higiene',
				'label' => 'Problem'
			],
			[
				'field' => 'tindakan_higiene',
				'label' => 'Action'
			],
			[
				'field' => 'kondisi_kebersihan',
				'label' => 'Condition',
				'rules' => 'required'
			],
			[
				'field' => 'problem_kebersihan',
				'label' => 'Problem'
			],
			[
				'field' => 'tindakan_kebersihan',
				'label' => 'Action'
			],
			[
				'field' => 'catatan',
				'label' => 'Notes'
			]
		];
	}

	public function insert()
	{
		$uuid = Uuid::uuid4()->toString();
		$username = $this->session->userdata('username');
		$plant = $this->session->userdata('plant');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$area = $this->input->post('area');
		$waktu = $this->input->post('waktu');
		$kondisi_higiene = $this->input->post('kondisi_higiene');
		$problem_higiene = $this->input->post('problem_higiene');
		$tindakan_higiene = $this->input->post('tindakan_higiene');
		$kondisi_kebersihan = $this->input->post('kondisi_kebersihan');
		$problem_kebersihan = $this->input->post('problem_kebersihan');
		$tindakan_kebersihan = $this->input->post('tindakan_kebersihan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'area' => $area,
			'waktu' => $waktu,
			'kondisi_higiene' => $kondisi_higiene,
			'problem_higiene' => $problem_higiene,
			'tindakan_higiene' => $tindakan_higiene,
			'kondisi_kebersihan' => $kondisi_kebersihan,
			'problem_kebersihan' => $problem_kebersihan,
			'tindakan_kebersihan' => $tindakan_kebersihan,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('kondisi_kerja', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$area = $this->input->post('area');
		$waktu = $this->input->post('waktu');
		$kondisi_higiene = $this->input->post('kondisi_higiene');
		$problem_higiene = $this->input->post('problem_higiene');
		$tindakan_higiene = $this->input->post('tindakan_higiene');
		$kondisi_kebersihan = $this->input->post('kondisi_kebersihan');
		$problem_kebersihan = $this->input->post('problem_kebersihan');
		$tindakan_kebersihan = $this->input->post('tindakan_kebersihan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'area' => $area,
			'waktu' => $waktu,
			'kondisi_higiene' => $kondisi_higiene,
			'problem_higiene' => $problem_higiene,
			'tindakan_higiene' => $tindakan_higiene,
			'kondisi_kebersihan' => $kondisi_kebersihan,
			'problem_kebersihan' => $problem_kebersihan,
			'tindakan_kebersihan' => $tindakan_kebersihan,
			'catatan' => $catatan,

			'modified_at' => date("Y-m-d H:i:s") 
		);

		$this->db->where('uuid', $uuid)->update('kondisi_kerja', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('kondisi_kerja', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('kondisi_kerja', [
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
		->update('kondisi_kerja', [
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
		->update('kondisi_kerja', [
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
		->update('kondisi_kerja', [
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

	// kode kondisi sama seperti di form
		$kondisi = ['✓', '-', 'X', '1', '2', '3', '4', '5', '6', '7'];

		return [
			'table' => 'kondisi_kerja',

			'mapping' => [
				'Tanggal'                     => 'date',
				'Pukul'                       => 'waktu',
				'Shift'                       => 'shift',
				'Area'                        => 'area',
				'Kondisi Higiene Karyawan'    => 'kondisi_higiene',
				'Problem Higiene'             => 'problem_higiene',
				'Tindakan Higiene'            => 'tindakan_higiene',
				'Kondisi Kebersihan Area'     => 'kondisi_kebersihan',
				'Problem Kebersihan'          => 'problem_kebersihan',
				'Tindakan Kebersihan'         => 'tindakan_kebersihan',
				'Catatan'                     => 'catatan',
			],

			'rules' => [
				'date'               => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'waktu'              => 'required|regex_match[/^\d{2}:\d{2}$/]',
				'shift'              => 'required|in_list[1,2,3]',
				'area'               => 'required',
				'kondisi_higiene'    => 'required|in_list[' . implode(',', $kondisi) . ']',
				'kondisi_kebersihan' => 'required|in_list[' . implode(',', $kondisi) . ']',
			],

			'master' => [
				'shift'              => ['1', '2', '3'],
				'kondisi_higiene'    => $kondisi,
				'kondisi_kebersihan' => $kondisi,
			],

			'date' => ['date'],
			'time' => ['waktu'],

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('kondisi_kerja')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where("TIME_FORMAT(waktu, '%H:%i') =", $r['waktu'])
				->where('area', $r['area'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', '08:00', 1, 'Area Produksi', '✓', '', '', '✓', '', '', ''],
				['11-12-2026', '10:00', 1, 'Area Produksi', '✓', '', '', 3, 'Sisa adonan di meja', 'Dibersihkan', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026.',
				'4. Pukul: jam:menit format 24 jam, contoh 08:00 atau 14:30.',
				'5. Shift dan Kondisi: pilih dari dropdown.',
				'6. Kondisi: ✓ = Ok, X = Tidak Ok, - = Tidak ada / tidak digunakan.',
				'   Kode 1-7 = Tidak Ok: 1 Berdebu, 2 Basah/genangan air, 3 Sisa produksi, 4 Noda, 5 Pertumbuhan mikroorganisme, 6 Kontak material non halal, 7 Higiene karyawan tidak sesuai GMP.',
				'7. Problem, Tindakan, dan Catatan boleh dikosongkan.',
				'8. Jangan mengubah atau menghapus header (baris pertama).',
			],

		// sama seperti insert()
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}

			// angka 1-7 dari Excel jadi teks agar lolos in_list
				foreach (['kondisi_higiene', 'kondisi_kebersihan'] as $f) {
					if (isset($r[$f])) $r[$f] = strtoupper(trim((string) $r[$f]));
				}

				foreach (['problem_higiene', 'tindakan_higiene', 'problem_kebersihan', 'tindakan_kebersihan', 'catatan'] as $f) {
					if (!isset($r[$f])) $r[$f] = '';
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
		apply_audit_filter('kondisi_kerja_active', 'kondisi_kerja');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('kondisi_kerja_active kondisi_kerja')->row();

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
		$data = $this->db->get('kondisi_kerja_active kondisi_kerja')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('kondisi_kerja_active kondisi_kerja', array('uuid' => $uuid))->row();
		return $data;
	}

	// public function get_by_uuid_kondisikerja($uuid_array)
	// {
	// 	if (empty($uuid_array)) {
	// 		return false; 
	// 	}
	// 	log_message('debug', 'Array UUID yang diterima: ' . print_r($uuid_array, true));

	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$query = $this->db->get('kondisi_kerja_active kondisi_kerja');

	// 	log_message('debug', 'Query yang dijalankan: ' . $this->db->last_query());

	// 	if ($query->num_rows() > 0) {
	// 		return $query->result(); 
	// 	}	
	// 	return false;  
	// }

	// public function get_by_uuid_kondisikerja_verif($uuid_array)
	// {
	// 	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, area, nama_produksi, status_produksi, tgl_update_produksi');
	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->order_by('tgl_update_spv', 'DESC');   
	// 	$this->db->limit(1);  
	// 	$query = $this->db->get('kondisi_kerja_active kondisi_kerja');

	// 	$data_kondisikerja = $query->row();  
	// 	return $data_kondisikerja; 
	// }

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('kondisi_kerja', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('kondisi_kerja', ['deleted_at' => null]);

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
    			(SELECT 1 FROM kondisi_kerja_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kondisi_kerja.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('kondisi_kerja_active kondisi_kerja');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	if (empty($tanggal)) return false;

    	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, area, nama_produksi, status_produksi, tgl_update_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kondisi_kerja_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kondisi_kerja.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('kondisi_kerja_active kondisi_kerja');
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

    private $column_order = [null, 'date', 'area', null, null, null, null, 'status_spv', null];
    private $column_search = [
    	'shift',
    	'area',
    	'kondisi_higiene',
    	'problem_higiene',
    	'tindakan_higiene',
    	'kondisi_kebersihan',
    	'problem_kebersihan',
    	'tindakan_kebersihan',
    	'status_spv'
    ];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'kondisi_kerja' : 'kondisi_kerja_active kondisi_kerja');

    	$this->db->select('kondisi_kerja.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = kondisi_kerja.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = kondisi_kerja.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = kondisi_kerja.nama_produksi', 'left');

    	if (!empty($tanggal)) {
    		$this->db->where('DATE(date)', $tanggal);
    	}

    	if (!empty($search)) {
    		$this->db->group_start();
    		foreach ($this->column_search as $i => $col) {
    			if ($i === 0) {
    				$this->db->like($col, $search);
    			} else {
    				$this->db->or_like($col, $search);
    			}
    		}
    		$this->db->group_end();
    	}
    	if ($this->trash_mode) {
    		// hanya data real yang terhapus (salinan audit ikut otomatis)
    		$this->db->where('kondisi_kerja.deleted_at IS NOT NULL', null, false);
    		$this->db->where('kondisi_kerja.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kondisi_kerja_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kondisi_kerja.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
		// Halaman normal hanya data Real
    		$this->db->where('is_audit', 0);
    	}

    }

    public function count_all()
    {
    	if ($this->trash_mode) {
    		$this->db->where('deleted_at IS NOT NULL', null, false);
    		$this->db->where('is_audit', 0);
    		return $this->db->count_all_results('kondisi_kerja');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kondisi_kerja_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kondisi_kerja.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('kondisi_kerja_active kondisi_kerja');
    }

    public function count_filtered($tanggal = null, $search = null)
    {
    	$this->_datatables_query($tanggal, $search);
    	return $this->db->count_all_results();
    }

    public function get_datatables($tanggal = null, $search = null, $order_idx = null, $order_dir = 'desc', $start = 0, $length = 10)
    {
    	$this->_datatables_query($tanggal, $search);

    	if (!empty($tanggal)) {
    		$this->db->where('DATE(date)', $tanggal);
    	}

    	if (
    		$order_idx !== null &&
    		isset($this->column_order[$order_idx]) &&
    		$this->column_order[$order_idx] !== null
    	) {
    		$dir = strtolower($order_dir) === 'asc' ? 'ASC' : 'DESC';
    		$this->db->order_by($this->column_order[$order_idx], $dir);
    	} else {
    		$this->db->order_by('date', 'DESC');
    		$this->db->order_by('created_at', 'DESC');
    	}
    	if ((int) $length !== -1) {
    		$this->db->limit((int) $length, (int) $start);
    	}
    	return $this->db->get()->result();
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';

    	$ket = [
    		'1' => 'Berdebu',
    		'2' => 'Basah, ada genangan air',
    		'3' => 'Sisa produksi',
    		'4' => 'Noda (karat, cat, tinta)',
    		'5' => 'Pertumbuhan mikroorganisme',
    		'6' => 'Kontak / kontaminasi material non halal',
    		'7' => 'Higiene karyawan tidak sesuai GMP',
    		'✓' => 'Ok, sesuai SSOP',
    		'X' => 'Tidak Ok, tidak sesuai SSOP',
    		'-' => 'Tidak ada / tidak digunakan',
    	];

    	$split = function ($atas, $bawah, $center = false) {
    		return '<div class="split-cell' . ($center ? ' is-center' : '') . '">'
    		. '<div class="split-row">' . $atas . '</div>'
    		. '<div class="split-row">' . $bawah . '</div>'
    		. '</div>';
    	};

    	$teks = function ($t) {
    		return trim((string) $t) !== '' ? html_escape($t) : '<span class="split-empty">-</span>';
    	};

    	$pill = function ($kode) use ($ket) {
    		$kode = str_replace('−', '-', trim((string) $kode));
    		if ($kode === '✓') {
    			$cls = ' is-ok';
    		} elseif ($kode === '' || $kode === '-') {
    			$cls = ' is-na';
    		} else {
    			$cls = ' is-out';
    		}
    		$title = isset($ket[$kode]) ? ' title="' . html_escape($ket[$kode]) . '"' : '';
    		return '<span class="nilai-pill' . $cls . '"' . $title . '>' . ($kode === '' ? '-' : html_escape($kode)) . '</span>';
    	};

    	$item = $split(
    		'<span class="split-label"><i class="fas fa-user-check"></i>Higiene Karyawan</span>',
    		'<span class="split-label"><i class="fas fa-broom"></i>Kebersihan Area</span>'
    	);
    	$kondisi  = $split($pill($val->kondisi_higiene), $pill($val->kondisi_kebersihan), true);
    	$problem  = $split($teks($val->problem_higiene), $teks($val->problem_kebersihan));
    	$tindakan = $split($teks($val->tindakan_higiene), $teks($val->tindakan_kebersihan));

    	$action = '<a href="' . base_url('kondisikerja/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div class="text-center">' . date('d-m-Y', strtotime($tanggal)) . '</div>'
    		. '<small class="d-block text-center text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->area),
    		$item,
    		$kondisi,
    		$problem,
    		$tindakan,
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';

    	$ket = [
    		'1' => 'Berdebu',
    		'2' => 'Basah, ada genangan air',
    		'3' => 'Sisa produksi',
    		'4' => 'Noda (karat, cat, tinta)',
    		'5' => 'Pertumbuhan mikroorganisme',
    		'6' => 'Kontak / kontaminasi material non halal',
    		'7' => 'Higiene karyawan tidak sesuai GMP',
    		'✓' => 'Ok, sesuai SSOP',
    		'X' => 'Tidak Ok, tidak sesuai SSOP',
    		'-' => 'Tidak ada / tidak digunakan',
    	];

    	$split = function ($atas, $bawah, $center = false) {
    		return '<div class="split-cell' . ($center ? ' is-center' : '') . '">'
    		. '<div class="split-row">' . $atas . '</div>'
    		. '<div class="split-row">' . $bawah . '</div>'
    		. '</div>';
    	};

    	$teks = function ($t) {
    		return trim((string) $t) !== '' ? html_escape($t) : '<span class="split-empty">-</span>';
    	};

    	$pill = function ($kode) use ($ket) {
    		$kode = str_replace('−', '-', trim((string) $kode));
    		if ($kode === '✓') {
    			$cls = ' is-ok';
    		} elseif ($kode === '' || $kode === '-') {
    			$cls = ' is-na';
    		} else {
    			$cls = ' is-out';
    		}
    		$title = isset($ket[$kode]) ? ' title="' . html_escape($ket[$kode]) . '"' : '';
    		return '<span class="nilai-pill' . $cls . '"' . $title . '>' . ($kode === '' ? '-' : html_escape($kode)) . '</span>';
    	};

    	$item = $split(
    		'<span class="split-label"><i class="fas fa-user-check"></i>Higiene Karyawan</span>',
    		'<span class="split-label"><i class="fas fa-broom"></i>Kebersihan Area</span>'
    	);
    	$kondisi  = $split($pill($val->kondisi_higiene), $pill($val->kondisi_kebersihan), true);
    	$problem  = $split($teks($val->problem_higiene), $teks($val->problem_kebersihan));
    	$tindakan = $split($teks($val->tindakan_higiene), $teks($val->tindakan_kebersihan));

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

    	$status = '<div class="d-flex flex-column align-items-center" style="gap:5px;">' . $prod . $spv . '</div>';

// Kolom Action
    	$audit = is_mode_audit();
    	$action_buttons = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action_buttons .= '<a href="' . base_url('kondisikerja/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action_buttons .= '<a href="' . base_url('kondisikerja/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action_buttons .= '<a href="' . base_url('kondisikerja/detail/' . $uuid) . '" class="btn btn-info btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
    	}

    	if (can_access('can access approve button') && !$prod_ok) {
    		$action_buttons .= '<button type="button" class="btn btn-success btn-sm mr-1 btn-modal" data-type="form_produksi" data-uuid="' . $uuid . '" title="Setujui"><i class="fas fa-check"></i></button>';
    	}

    	$action_status = '';

    	if (can_access('can access verify button')) {
    		if (in_array($spv_st, ['0', ''], true)) {
    			if ($prod_ok) {
    				$action_buttons .= '<button type="button" class="btn btn-success btn-sm btn-modal" data-type="form_spv" data-uuid="' . $uuid . '" title="Verifikasi"><i class="fas fa-clipboard-check"></i></button>';
    			} else {
    				$action_status = '<div class="action-status small text-info"><i class="fas fa-info-circle"></i> Menunggu Disetujui Produksi</div>';
    			}
    		}
    	}

    	$action = '<div class="action-wrapper">'
    	. '<div class="action-buttons">' . $action_buttons . '</div>'
    	. $action_status
    	. '</div>';
    	
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->area),
    		$item,
    		$kondisi,
    		// $problem,
    		// $tindakan,
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
    	$formatted_date = '-';
    	if (!empty($val->date)) {
    		try {
    			$formatted_date = (new DateTime($val->date))->format('d-m-Y');
    		} catch (Exception $e) {
    			$formatted_date = '-';
    		}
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

    	$ket = [
    		'1' => 'Berdebu',
    		'2' => 'Basah, ada genangan air',
    		'3' => 'Sisa produksi',
    		'4' => 'Noda (karat, cat, tinta)',
    		'5' => 'Pertumbuhan mikroorganisme',
    		'6' => 'Kontak / kontaminasi material non halal',
    		'7' => 'Higiene karyawan tidak sesuai GMP',
    		'✓' => 'Ok, sesuai SSOP',
    		'X' => 'Tidak Ok, tidak sesuai SSOP',
    		'-' => 'Tidak ada / tidak digunakan',
    	];

    	$split = function ($atas, $bawah, $center = false) {
    		return '<div class="split-cell' . ($center ? ' is-center' : '') . '">'
    		. '<div class="split-row">' . $atas . '</div>'
    		. '<div class="split-row">' . $bawah . '</div>'
    		. '</div>';
    	};

    	$teks = function ($t) {
    		return trim((string) $t) !== '' ? html_escape($t) : '<span class="split-empty">-</span>';
    	};

    	$pill = function ($kode) use ($ket) {
    		$kode = str_replace('−', '-', trim((string) $kode));
    		if ($kode === '✓') {
    			$cls = ' is-ok';
    		} elseif ($kode === '' || $kode === '-') {
    			$cls = ' is-na';
    		} else {
    			$cls = ' is-out';
    		}
    		$title = isset($ket[$kode]) ? ' title="' . html_escape($ket[$kode]) . '"' : '';
    		return '<span class="nilai-pill' . $cls . '"' . $title . '>' . ($kode === '' ? '-' : html_escape($kode)) . '</span>';
    	};

    	$item = $split(
    		'<span class="split-label"><i class="fas fa-user-check"></i>Higiene Karyawan</span>',
    		'<span class="split-label"><i class="fas fa-broom"></i>Kebersihan Area</span>'
    	);
    	$kondisi  = $split($pill($val->kondisi_higiene), $pill($val->kondisi_kebersihan), true);
    	$problem  = $split($teks($val->problem_higiene), $teks($val->problem_kebersihan));
    	$tindakan = $split($teks($val->tindakan_higiene), $teks($val->tindakan_kebersihan));

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('kondisikerja/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('kondisikerja/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no, 
    		'<div>' . htmlspecialchars($formatted_date) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		htmlspecialchars($val->area),
    		$item,
    		$kondisi,
    		$problem,
    		$tindakan,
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
    	->get('kondisi_kerja_active kondisi_kerja')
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
		// Reset status untuk proses verifikasi audit.
    	$data['problem_higiene'] = '';
    	$data['tindakan_higiene'] = '';
    	$data['problem_kebersihan'] = '';
    	$data['tindakan_kebersihan'] = '';

    	$this->db->insert('kondisi_kerja', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$data = [
    		'date' => $this->input->post('date'),
    		'area' => $this->input->post('area'),
    		'shift' => $this->input->post('shift'),
    		'waktu' => $this->input->post('waktu'),
    		'kondisi_higiene' => $this->input->post('kondisi_higiene'),
    		'problem_higiene' => $this->input->post('problem_higiene'),
    		'tindakan_higiene' => $this->input->post('tindakan_higiene'),
    		'kondisi_kebersihan' => $this->input->post('kondisi_kebersihan'),
    		'problem_kebersihan' => $this->input->post('problem_kebersihan'),
    		'tindakan_kebersihan' => $this->input->post('tindakan_kebersihan'),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('kondisi_kerja', $data);

    	return $this->db->affected_rows() > 0;
    }

}