<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Suhu_model extends CI_Model {
	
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
				'field' => 'pukul', 
				'label' => 'Pukul',
				'rules' => 'required'
			]
		]; 
	}

	public function insert()
	{
		$uuid       = Uuid::uuid4()->toString();
		$username   = $this->session->userdata('username');
		$plant      = $this->session->userdata('plant'); 
		$date       = $this->input->post('date'); 
		$pukul      = $this->input->post('pukul');
		$shift      = $this->input->post('shift');
		$keterangan = $this->input->post('keterangan');
		$catatan    = $this->input->post('catatan');

		$lokasi_raw = $this->input->post('lokasi'); 
		$lokasi = [];

		foreach ($lokasi_raw as $lok) {
			$parts = explode('|', $lok);
			if (count($parts) === 3) {
				$lokasi[] = [
					'nama' => $parts[0],
					'suhu' => $parts[1],
					'rh'   => $parts[2]
				];
			}
		}

		$data = [
			'uuid'            => $uuid,
			'username'        => $username,
			'plant'           => $plant,
			'date'            => $date,
			'pukul'           => $pukul,
			'shift'           => $shift,
			'lokasi'          => json_encode($lokasi),
			'keterangan'      => $keterangan,
			'catatan'         => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0',
			'created_at'      => date('Y-m-d H:i:s')
		];

		$this->db->insert('suhu', $data);
		return $this->db->affected_rows() > 0;
	}

	public function update($uuid)
	{
		$username   = $this->session->userdata('username');
		$date       = $this->input->post('date');
		$pukul      = $this->input->post('pukul');
		$shift      = $this->input->post('shift');
		$keterangan = $this->input->post('keterangan');
		$catatan    = $this->input->post('catatan');

		$lokasi_raw = $this->input->post('lokasi'); 
		$lokasi = [];

		foreach ($lokasi_raw as $lok) {
			$parts = explode('|', $lok);
			if (count($parts) === 3) {
				$lokasi[] = [
					'nama' => $parts[0],
					'suhu' => $parts[1],
					'rh'   => $parts[2]
				];
			}
		}

		$data = [
			'username'        => $username,
			'date'            => $date,
			'pukul'           => $pukul,
			'shift'           => $shift,
			'lokasi'          => json_encode($lokasi),
			'keterangan'      => $keterangan,
			'catatan'         => $catatan,
			'modified_at'     => date('Y-m-d H:i:s')
		];

		$this->db->where('uuid', $uuid)->update('suhu', $data);
		$ok = $this->db->affected_rows() > 0;
		// kalau sebelumnya Revision, kembalikan ke Created agar SPV bisa verifikasi lagi
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('suhu', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('suhu', [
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
		->update('suhu', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_produksi' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_multi($tanggal, $shift)
	{
		$this->db->where('DATE(date)', $tanggal)
		->where('shift', $shift)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where_in('status_produksi', ['0', ''])
		->update('suhu', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_produksi' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function verifikasi_multi($tanggal, $shift)
	{
		$this->db->where('DATE(date)', $tanggal)
		->where('shift', $shift)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where('status_produksi', '1')
		->where_in('status_spv', ['0', ''])
		->update('suhu', [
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

    // nama lokasi => [kolom suhu, kolom rh] (nama harus sama dengan di form)
		$lokasi = [
			'Ruang Produksi'     => ['rp_suhu', 'rp_rh'],
			'Area Packing'       => ['ap_suhu', 'ap_rh'],
			'Gudang Finish Good' => ['fg_suhu', 'fg_rh'],
		];

		return [
			'table' => 'suhu',

			'mapping' => [
				'Tanggal'                      => 'date',
				'Pukul'                        => 'pukul',
				'Shift'                        => 'shift',
				'Suhu Ruang Produksi (°C)'     => 'rp_suhu',
				'RH Ruang Produksi (%)'        => 'rp_rh',
				'Suhu Area Packing (°C)'       => 'ap_suhu',
				'RH Area Packing (%)'          => 'ap_rh',
				'Suhu Gudang Finish Good (°C)' => 'fg_suhu',
				'RH Gudang Finish Good (%)'    => 'fg_rh',
				'Keterangan'                   => 'keterangan',
				'Catatan'                      => 'catatan',
			],

			'rules' => [
				'date'    => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'pukul'   => 'required|regex_match[/^\d{2}:\d{2}$/]',
				'shift'   => 'required|in_list[1,2,3]',
				'rp_suhu' => 'numeric', 'rp_rh' => 'numeric',
				'ap_suhu' => 'numeric', 'ap_rh' => 'numeric',
				'fg_suhu' => 'numeric', 'fg_rh' => 'numeric',
				'lokasi'  => 'required', 
			],

			'master' => [
				'shift' => ['1', '2', '3'],
			],

			'date' => ['date'],
			'time' => ['pukul'],

        // kolom bantu yang dibuang sebelum insert
			'drop' => ['rp_suhu', 'rp_rh', 'ap_suhu', 'ap_rh', 'fg_suhu', 'fg_rh'],

			// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('suhu')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where("TIME_FORMAT(pukul, '%H:%i') =", $r['pukul'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', '08:00', 1, 26.5, 55, 27, 60, 30, 65, '', ''],
				['11-12-2026', '10:00', 1, 27, 58, '', '', '', '', 'Area Packing tidak dicek', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026.',
				'4. Pukul: jam:menit format 24 jam, contoh 08:00 atau 14:30.',
				'5. Shift: pilih dari dropdown (1, 2, atau 3).',
				'6. Suhu dan RH: angka, boleh pakai titik atau koma (contoh 26.5 atau 26,5).',
				'7. Lokasi yang tidak dicek: kosongkan kolom suhu dan RH-nya. Minimal 1 lokasi harus terisi.',
				'8. Jangan mengubah atau menghapus header (baris pertama).',
			],

			'transform' => function ($r) use ($lokasi, $username, $plant) {
				$arr = [];
				foreach ($lokasi as $nama => $k) {
					foreach ($k as $f) {
						if (isset($r[$f])) $r[$f] = str_replace(',', '.', $r[$f]);
					}
					$suhu = $r[$k[0]] ?? '';
					$rh   = $r[$k[1]] ?? '';
					if ($suhu !== '' || $rh !== '') {
						$arr[] = ['nama' => $nama, 'suhu' => (string) $suhu, 'rh' => (string) $rh];
					}
				}
				$r['lokasi'] = $arr ? json_encode($arr) : '';

				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}

            // sama seperti insert()
				$r['uuid']            = Uuid::uuid4()->toString();
				$r['username']        = $username;
				$r['plant']           = $plant;
				$r['status_produksi'] = '0';
				$r['nama_produksi']   = null;
				$r['status_spv']      = '0';
				$r['created_at']      = date('Y-m-d H:i:s');
				return $r;
			},
		];
	}

	public function get_summary($tanggal = null, $shift = null)
	{
		$this->db->select("COUNT(*) AS total, SUM(status_produksi = '1') AS approved, SUM(status_spv = '1') AS verified", false);
		apply_audit_filter('suhu_active', 'suhu');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}
		if (!empty($shift)) {
			$this->db->where('shift', $shift);
		}

		$r = $this->db->get('suhu_active suhu')->row();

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
		return $this->db->get('suhu_active suhu')->result();
	}

	public function get_by_uuid($uuid)
	{
		return $this->db->get_where('suhu_active suhu', array('uuid' => $uuid))->row();
	}

	public function get_suhu_hari_ini() 
	{
		$today = date('Y-m-d');
		apply_audit_filter('suhu_active', 'suhu');
		$rows = $this->db->select('lokasi, pukul')
		->from('suhu_active suhu')
		->where('is_audit', 0)
		->where('DATE(date)', $today)
		->order_by('id', 'ASC')
		->get()
		->result();
		return $this->format_suhu_data($rows);
	}

	public function get_suhu_by_date($tanggal) 
	{
		apply_audit_filter('suhu_active', 'suhu');
		$rows = $this->db->select('lokasi, pukul')
		->from('suhu_active suhu')
		->where('is_audit', 0)
		->where('DATE(date)', $tanggal)
		->order_by('id', 'ASC')
		->get()
		->result();
		return $this->format_suhu_data($rows);
	}

	private function format_suhu_data($rows) {
		$labels = [];
		$suhu_produksi = $rh_produksi = [];
		$suhu_gudang   = $rh_gudang   = [];
		$suhu_packing  = $rh_packing  = [];

		foreach ($rows as $row) {
			$lokasi_data = json_decode($row->lokasi, true);
			if (!is_array($lokasi_data)) continue; 

			$labels[] = date('H:i', strtotime($row->pukul));

			$v = [
				'produksi' => ['suhu' => null, 'rh' => null],
				'gudang'   => ['suhu' => null, 'rh' => null],
				'packing'  => ['suhu' => null, 'rh' => null],
			];

			foreach ($lokasi_data as $lok) {
				$nama = strtolower($lok['nama'] ?? '');
				$suhu = isset($lok['suhu']) && $lok['suhu'] !== '' ? (float) $lok['suhu'] : null;
				$rh   = isset($lok['rh'])   && $lok['rh']   !== '' ? (float) $lok['rh']   : null;

				if (strpos($nama, 'packing') !== false) {
					$area = 'packing';
				} elseif (strpos($nama, 'produksi') !== false) {
					$area = 'produksi';
				} elseif (strpos($nama, 'gudang') !== false || strpos($nama, 'fg') !== false || strpos($nama, 'finish') !== false) {
					$area = 'gudang';
				} else {
					continue;
				}

				$v[$area]['suhu'] = $suhu;
				$v[$area]['rh']   = $rh;
			}

			$suhu_produksi[] = $v['produksi']['suhu'];
			$rh_produksi[]   = $v['produksi']['rh'];
			$suhu_gudang[]   = $v['gudang']['suhu'];
			$rh_gudang[]     = $v['gudang']['rh'];
			$suhu_packing[]  = $v['packing']['suhu'];
			$rh_packing[]    = $v['packing']['rh'];
		}

		return [
			'labels'        => $labels,
			'suhu_produksi' => $suhu_produksi,
			'rh_produksi'   => $rh_produksi,
			'suhu_gudang'   => $suhu_gudang,
			'rh_gudang'     => $rh_gudang,
			'suhu_packing'  => $suhu_packing,
			'rh_packing'    => $rh_packing,
        // alias lama, kalau ada halaman lain yang masih memakainya
			'suhu_fg'       => $suhu_gudang,
			'rh_fg'         => $rh_gudang,
		];
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('suhu', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('suhu', ['deleted_at' => null]);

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
    			(SELECT 1 FROM suhu_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = suhu.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('pukul', 'ASC');
    	return $this->db->get('suhu_active suhu')->result();
    }

    public function get_by_date_verif($tanggal, $audit = false)
    {
    	if (empty($tanggal)) {
    		return null;
    	}

    	$this->db->where('DATE(suhu.date)', $tanggal);

    	if ($audit) {
    		$this->db->group_start();
    		$this->db->where('suhu.is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('suhu.is_audit', 0);
    		$this->db->where("NOT EXISTS (SELECT 1 FROM suhu_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = suhu.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('suhu.is_audit', 0);
    	}

    	$this->db->order_by('suhu.pukul', 'ASC');
    	$query = $this->db->get('suhu_active suhu');
    	$result = $query->result();

    	return !empty($result) ? $result[0] : null;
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
    private $column_order = [null, 'date', 'pukul', null, null, 'keterangan', 'status_spv', null];
    private $column_search = ['shift', 'lokasi', 'keterangan', 'nama_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'suhu' : 'suhu_active suhu');

    	$this->db->select('suhu.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = suhu.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = suhu.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = suhu.nama_produksi', 'left');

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
    		$this->db->where('suhu.deleted_at IS NOT NULL', null, false);
    		$this->db->where('suhu.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM suhu_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = suhu.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('suhu');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM suhu_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = suhu.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('suhu_active suhu');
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

    	$shift = $this->input->post('shift');
    	if (!empty($shift)) {
    		$this->db->where('shift', $shift);
    	}

    	if ($order_idx !== null && isset($this->column_order[$order_idx]) && $this->column_order[$order_idx] !== null) {
    		$dir = strtolower($order_dir) === 'asc' ? 'ASC' : 'DESC';
    		$this->db->order_by($this->column_order[$order_idx], $dir);
    	} else {
    		$this->db->order_by('date', 'DESC');
    		$this->db->order_by('TIME(pukul)', 'DESC', false);
    		$this->db->order_by('created_at', 'DESC');
    	}

    	if ((int) $length !== -1) {
    		$this->db->limit((int) $length, (int) $start);
    	}

    	return $this->db->get()->result();
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$lokasi_data = json_decode($val->lokasi, true);

// Standar per lokasi: [min, max]
    	$standar = [
    		'Ruang Produksi'     => ['suhu' => [20, 30], 'rh' => [40, 70]],
    		'Area Packing'       => ['suhu' => [20, 30], 'rh' => [40, 70]],
    		'Gudang Finish Good' => ['suhu' => [28, 36], 'rh' => [40, 80]],
    	];

    	$pill = function ($nilai, $unit, $range) {
    		$out   = $range && is_numeric($nilai) && ($nilai < $range[0] || $nilai > $range[1]);
    		$cls   = $out ? ' is-out' : '';
    		$title = $out ? ' title="Di luar standar (' . $range[0] . ' - ' . $range[1] . ' ' . $unit . ')"' : '';
    		return '<span class="nilai-pill' . $cls . '"' . $title . '>' . html_escape($nilai) . ' ' . $unit . '</span>';
    	};

    	if (is_array($lokasi_data)) {
    		$html_lokasi = '';
    		$html_suhu   = '';
    		foreach ($lokasi_data as $item) {
    			$nama = isset($item['nama']) ? $item['nama'] : '-';
    			$suhu = isset($item['suhu']) ? $item['suhu'] : '-';
    			$rh   = isset($item['rh']) ? $item['rh'] : '-';
    			$std  = isset($standar[$nama]) ? $standar[$nama] : ['suhu' => null, 'rh' => null];

    			$html_lokasi .= '<div class="nilai-row"><i class="fas fa-map-marker-alt lokasi-icon"></i>' . html_escape($nama) . '</div>';
    			$html_suhu   .= '<div class="nilai-row">' . $pill($suhu, '&deg;C', $std['suhu']) . $pill($rh, '%', $std['rh']) . '</div>';
    		}
    	} else {
    		$html_lokasi = '<em>Format lokasi tidak valid</em>';
    		$html_suhu   = '<em>-</em>';
    	}

    	$action = '<a href="' . base_url('suhu/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($val->date)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		date('H:i', strtotime($val->pukul)),
    		$html_lokasi,
    		$html_suhu,
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$lokasi_data = json_decode($val->lokasi, true);

// Standar per lokasi: [min, max]
    	$standar = [
    		'Ruang Produksi'     => ['suhu' => [20, 30], 'rh' => [40, 70]],
    		'Area Packing'       => ['suhu' => [20, 30], 'rh' => [40, 70]],
    		'Gudang Finish Good' => ['suhu' => [28, 36], 'rh' => [40, 80]],
    	];

    	$pill = function ($nilai, $unit, $range) {
    		$out   = $range && is_numeric($nilai) && ($nilai < $range[0] || $nilai > $range[1]);
    		$cls   = $out ? ' is-out' : '';
    		$title = $out ? ' title="Di luar standar (' . $range[0] . ' - ' . $range[1] . ' ' . $unit . ')"' : '';
    		return '<span class="nilai-pill' . $cls . '"' . $title . '>' . html_escape($nilai) . ' ' . $unit . '</span>';
    	};

    	if (is_array($lokasi_data)) {
    		$html_lokasi = '';
    		$html_suhu   = '';

    		foreach ($lokasi_data as $item) {
    			$nama = isset($item['nama']) ? $item['nama'] : '-';
    			$suhu = isset($item['suhu']) ? $item['suhu'] : '-';
    			$rh   = isset($item['rh']) ? $item['rh'] : '-';
    			$std  = isset($standar[$nama]) ? $standar[$nama] : ['suhu' => null, 'rh' => null];

    			$html_lokasi .= '<div class="nilai-row">'
    			. '<i class="fas fa-map-marker-alt lokasi-icon"></i>'
    			. html_escape($nama)
    			. '</div>';

    			$html_suhu .= '<div class="nilai-row">'
    			. $pill($suhu, '&deg;C', $std['suhu'])
    			. $pill($rh, '%', $std['rh'])
    			. '</div>';
    		}
    	} else {
    		$html_lokasi = '<em>Format lokasi tidak valid</em>';
    		$html_suhu   = '<em>-</em>';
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
    		$action .= '<a href="' . base_url('suhu/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('suhu/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('suhu/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		'<div>' . date('d-m-Y', strtotime($val->date)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		date('H:i', strtotime($val->pukul)),
    		$html_lokasi,
    		$html_suhu,
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';
    	$pukul = !empty($val->pukul) ? date('H:i', strtotime($val->pukul)) : '-';

    	$lokasi_data = json_decode($val->lokasi, true);

// Standar per lokasi: [min, max]
    	$standar = [
    		'Ruang Produksi'     => ['suhu' => [20, 30], 'rh' => [40, 70]],
    		'Area Packing'       => ['suhu' => [20, 30], 'rh' => [40, 70]],
    		'Gudang Finish Good' => ['suhu' => [28, 36], 'rh' => [40, 80]],
    	];

    	$pill = function ($nilai, $unit, $range) {
    		$out   = $range && is_numeric($nilai) && ($nilai < $range[0] || $nilai > $range[1]);
    		$cls   = $out ? ' is-out' : '';
    		$title = $out ? ' title="Di luar standar (' . $range[0] . ' - ' . $range[1] . ' ' . $unit . ')"' : '';
    		return '<span class="nilai-pill' . $cls . '"' . $title . '>' . html_escape($nilai) . ' ' . $unit . '</span>';
    	};

    	if (is_array($lokasi_data)) {
    		$html_lokasi = '';
    		$html_suhu   = '';
    		foreach ($lokasi_data as $item) {
    			$nama = isset($item['nama']) ? $item['nama'] : '-';
    			$suhu = isset($item['suhu']) ? $item['suhu'] : '-';
    			$rh   = isset($item['rh']) ? $item['rh'] : '-';
    			$std  = isset($standar[$nama]) ? $standar[$nama] : ['suhu' => null, 'rh' => null];

    			$html_lokasi .= '<div class="nilai-row"><i class="fas fa-map-marker-alt lokasi-icon"></i>' . html_escape($nama) . '</div>';
    			$html_suhu   .= '<div class="nilai-row">' . $pill($suhu, '&deg;C', $std['suhu']) . $pill($rh, '%', $std['rh']) . '</div>';
    		}
    	} else {
    		$html_lokasi = '<em>Format lokasi tidak valid</em>';
    		$html_suhu   = '<em>-</em>';
    	}

    	$last_updated = !empty($val->modified_at) ? date('H:i - d/m/Y', strtotime($val->modified_at)) : '-';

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
    		'<a href="' . base_url('suhu/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('suhu/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($val->date)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		$pukul,
    		$html_lokasi,
    		$html_suhu,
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
    	->get('suhu_active suhu')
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

    	$this->db->insert('suhu', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$date       = $this->input->post('date');
    	$pukul      = $this->input->post('pukul');
    	$shift      = $this->input->post('shift');
    	$keterangan = $this->input->post('keterangan');
    	$catatan    = $this->input->post('catatan');
    	$lokasi_raw = $this->input->post('lokasi'); 
    	$lokasi = [];

    	foreach ($lokasi_raw as $lok) {
    		$parts = explode('|', $lok);
    		if (count($parts) === 3) {
    			$lokasi[] = [
    				'nama' => $parts[0],
    				'suhu' => $parts[1],
    				'rh'   => $parts[2]
    			];
    		}
    	}

    	$data = [
    		'date'            => $date,
    		'pukul'           => $pukul,
    		'shift'           => $shift,
    		'lokasi'          => json_encode($lokasi),
    		'keterangan'      => $keterangan,
    		'catatan'         => $catatan
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('suhu', $data);

    	return $this->db->affected_rows() > 0;
    }

}
