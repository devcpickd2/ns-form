<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Timbangan_model extends CI_Model {
	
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
				'field' => 'kode_timbangan',
				'label' => 'Scales Code',
				'rules' => 'required'
			], 
			[
				'field' => 'kapasitas',
				'label' => 'Capacity',
				'rules' => 'required'
			],
			[
				'field' => 'model',
				'label' => 'Type',
				'rules' => 'required'
			],
			[
				'field' => 'lokasi', 
				'label' => 'Location',
				'rules' => 'required'
			],
			[
				'field' => 'peneraan_standar',
				'label' => 'Standart of Calibration',
				'rules' => 'required'
			], 
			[ 
				'field' => 'keterangan',
				'label' => 'Notes'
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
		$kode_timbangan = $this->input->post('kode_timbangan');
		$kapasitas = $this->input->post('kapasitas');
		$model = $this->input->post('model');
		$lokasi = $this->input->post('lokasi');
		$peneraan_standar = $this->input->post('peneraan_standar');
		$keterangan = $this->input->post('keterangan');
		$catatan = $this->input->post('catatan');
		$pukul = $this->input->post('pukul');
		$hasil = $this->input->post('hasil');

		$peneraan_hasil = [];
		for ($i = 0; $i < count($pukul); $i++) {
			$peneraan_hasil[] = [
				'pukul' => $pukul[$i],
				'hasil' => isset($hasil[$i]) ? $hasil[$i] : '',
			];
		}

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'kode_timbangan' => $kode_timbangan,
			'kapasitas' => $kapasitas,
			'model' => $model,
			'lokasi' => $lokasi,
			'peneraan_standar' => $peneraan_standar,
			'peneraan_hasil' => json_encode($peneraan_hasil),
			'keterangan' => $keterangan,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('timbangan', $data);
		return($this->db->affected_rows() > 0) ? true :false;
	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$kode_timbangan = $this->input->post('kode_timbangan');
		$kapasitas = $this->input->post('kapasitas');
		$model = $this->input->post('model');
		$lokasi = $this->input->post('lokasi');
		$peneraan_standar = $this->input->post('peneraan_standar');
		$keterangan = $this->input->post('keterangan');
		$catatan = $this->input->post('catatan');

		$pukul = $this->input->post('pukul');
		$hasil = $this->input->post('hasil');

		$peneraan_hasil = [];
		foreach ($pukul as $i => $b) {
			$peneraan_hasil[] = [
				'pukul'   => $b,
				'hasil'  => $hasil[$i],
			];
		}

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'kode_timbangan' => $kode_timbangan,
			'kapasitas' => $kapasitas,
			'model' => $model,
			'lokasi' => $lokasi,
			'peneraan_standar' => $peneraan_standar,
			'peneraan_hasil' => json_encode($peneraan_hasil),
			'keterangan' => $keterangan,
			'catatan' => $catatan,

			'modified_at' => date("Y-m-d H:i:s") 
		);

		$this->db->where('uuid', $uuid)->update('timbangan', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('timbangan', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('timbangan', [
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
		->update('timbangan', [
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
		->update('timbangan', [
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
		->update('timbangan', [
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
			'table' => 'timbangan',

			'mapping' => [
				'Tanggal'        => 'date',
				'Shift'          => 'shift',
				'Kode Timbangan' => 'kode_timbangan',
				'Model'          => 'model',
				'Kapasitas (kg)' => 'kapasitas',
				'Lokasi'         => 'lokasi',
				'Standar (g)'    => 'peneraan_standar',
				'Pukul'          => 'pukul',
				'Hasil'          => 'hasil',
				'Keterangan'     => 'keterangan',
				'Catatan'        => 'catatan',
			],

			'rules' => [
				'date'             => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'            => 'required|in_list[1,2,3]',
				'kode_timbangan'   => 'required',
				'model'            => 'required',
				'kapasitas'        => 'required',
				'lokasi'           => 'required',
				'peneraan_standar' => 'required',
			],

			'master' => [
				'shift' => ['1', '2', '3'],
			],

			// tanggal: serial Excel / dd-mm-yyyy -> yyyy-mm-dd
			'date' => ['date'],
			// jam: serial Excel -> HH:MM
			'time' => ['pukul'],

			// baris lanjutan (pemeriksaan ke-2 dst) boleh kosong di kolom ini
			'fill_down' => ['date', 'shift', 'kode_timbangan'],

			// baris dengan tanggal + shift + kode timbangan sama digabung jadi 1 data
			'group' => ['date', 'shift', 'kode_timbangan'],

			'combine' => function ($rows) {
				$hasil = [];
				$r     = [
					'date'           => $rows[0]['date'] ?? '',
					'shift'          => $rows[0]['shift'] ?? '',
					'kode_timbangan' => $rows[0]['kode_timbangan'] ?? '',
				];

				// field data timbangan: ambil nilai pertama yang terisi dalam grup
				foreach (['model', 'kapasitas', 'lokasi', 'peneraan_standar', 'keterangan', 'catatan'] as $f) {
					$r[$f] = '';
					foreach ($rows as $x) {
						if (isset($x[$f]) && trim((string) $x[$f]) !== '') {
							$r[$f] = trim((string) $x[$f]);
							break;
						}
					}
				}

				foreach ($rows as $x) {
					$pukul = trim((string) ($x['pukul'] ?? ''));
					$h     = trim((string) ($x['hasil'] ?? ''));
					if ($pukul === '' && $h === '') continue;
					$hasil[] = ['pukul' => $pukul, 'hasil' => $h];
				}

				$r['peneraan_hasil'] = json_encode($hasil);
				return $r;
			},

			// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('timbangan')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where('kode_timbangan', $r['kode_timbangan'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, 'TM-01', 'Digital', 30, 'Area Mixing', 500, '08:00', 500, 'OK', 'Contoh catatan (opsional)'],
				['', '', '', '', '', '', '', '12:00', 500, '', ''],
				['', '', '', '', '', '', '', '16:00', 501, '', ''],
				['', '', '', '', '', '', '', '20:00', 500, '', ''],
				['', '', 'TM-02', 'Digital', 6, 'Area Packing', 100, '08:00', 100, '', ''],
				['', '', '', '', '', '', '', '12:00', 100, '', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Satu timbangan = beberapa baris. Satu baris untuk setiap pemeriksaan (Pukul + Hasil). Jumlah pemeriksaan tidak dibatasi.',
				'2. Baris pertama tiap timbangan: isi Kode Timbangan, Model, Kapasitas, Lokasi, dan Standar. Baris di bawahnya cukup Pukul dan Hasil.',
				'3. Tanggal dan Shift cukup diisi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
				'4. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Shift: pilih dari dropdown (1, 2, atau 3).',
				'5. Pukul diisi format jam, contoh 08:00.',
				'6. Untuk timbangan berikutnya, isi Kode Timbangan baru di baris pertama blok tersebut (tidak perlu baris kosong).',
				'7. Keterangan dan Catatan boleh dikosongkan, cukup diisi sekali per timbangan.',
				'8. Data dengan tanggal, shift, dan kode timbangan yang sudah ada di sistem akan dilewati.',
				'9. Isi data di sheet "Data Import". Sheet ini hanya contoh.',
				'10. Jangan mengubah atau menghapus header (baris pertama).',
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
		apply_audit_filter('timbangan_active', 'timbangan');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('timbangan_active timbangan')->row();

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
		$data = $this->db->get('timbangan_active timbangan')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('timbangan_active timbangan', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('timbangan', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('timbangan', ['deleted_at' => null]);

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
    			(SELECT 1 FROM timbangan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = timbangan.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('timbangan_active timbangan');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, username, nama_produksi, tgl_update_produksi, status_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM timbangan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = timbangan.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('timbangan_active timbangan');
    	return $query->row();
    }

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

    private $column_order = [null, 'date', 'shift', 'kode_timbangan', null, 'peneraan_standar', null, null, 'status_spv', null];
    private $column_search = ['date', 'shift', 'kode_timbangan', 'kapasitas', 'model', 'lokasi', 'peneraan_standar', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'timbangan' : 'timbangan_active timbangan');
    	$this->db->select('timbangan.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = timbangan.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = timbangan.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = timbangan.nama_produksi', 'left');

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
		// Halaman Audit: data yang sudah edit audit atau real yg belum diedit
    	if ($this->trash_mode) {
    		// hanya data real yang terhapus (salinan audit ikut otomatis)
    		$this->db->where('timbangan.deleted_at IS NOT NULL', null, false);
    		$this->db->where('timbangan.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM timbangan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = timbangan.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('timbangan');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM timbangan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = timbangan.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('timbangan_active timbangan');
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

    		$this->db->order_by(
    			$this->column_order[$order_idx],
    			$dir
    		);
    	} else {
    		$this->db->order_by('date', 'DESC');
    		$this->db->order_by('modified_at', 'DESC');
    	}

    	if ((int) $length !== -1) {
    		$this->db->limit((int) $length, (int) $start);
    	}

    	return $this->db->get()->result();
    }

    private function get_hasil($peneraan_hasil)
    {
    	$result = json_decode($peneraan_hasil, true);

    	$waktu = [];
    	$hasil = [];

    	if (!empty($result) && is_array($result)) {
    		foreach ($result as $item) {
    			if (isset($item['pukul'])) {
    				$waktu[] = htmlspecialchars($item['pukul']);
    			}

    			if (isset($item['hasil'])) {
    				$hasil[] = htmlspecialchars($item['hasil']);
    			}
    		}
    	}

    	return [
    		'waktu' => $waktu,
    		'hasil' => $hasil
    	];
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');
    	$result = $this->get_hasil($val->peneraan_hasil);
    	$waktu = '<ul class="mb-0">';
    	foreach ($result['waktu'] as $item) {
    		$waktu .= '<li>' . $item . '</li>';
    	}

    	$baris = function ($items, $icon = '') {
    		if (empty($items)) {
    			return '<span class="split-empty">-</span>';
    		}
    		$html = '<div class="split-cell is-compact is-center">';
    		foreach ($items as $item) {
    			$html .= '<div class="split-row"><span class="nilai-pill">' . $icon . html_escape($item) . '</span></div>';
    		}
    		return $html . '</div>';
    	};

    	$waktu = $baris($result['waktu'], '<i class="far fa-clock mr-1"></i>');
    	$hasil = $baris($result['hasil']);

    	$info = function ($label, $nilai) {
    		return '<div class="info-item"><span class="info-label">' . $label . '</span><span class="info-value">' . html_escape($nilai) . '</span></div>';
    	};
    	$kapasitas = '<div class="info-list">'
    	. $info('Kapasitas', $val->kapasitas)
    	. $info('Model', $val->model)
    	. $info('Lokasi', $val->lokasi)
    	. '</div>';
    	$action = '<a href="' . base_url('timbangan/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->kode_timbangan),
    		$kapasitas,
    		html_escape($val->peneraan_standar),
    		$waktu,
    		$hasil,
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');
    	$result = $this->get_hasil($val->peneraan_hasil);
    	$waktu = '<ul class="mb-0">';
    	foreach ($result['waktu'] as $item) {
    		$waktu .= '<li>' . $item . '</li>';
    	}

    	$baris = function ($items, $icon = '') {
    		if (empty($items)) {
    			return '<span class="split-empty">-</span>';
    		}
    		$html = '<div class="split-cell is-compact is-center">';
    		foreach ($items as $item) {
    			$html .= '<div class="split-row"><span class="nilai-pill">' . $icon . html_escape($item) . '</span></div>';
    		}
    		return $html . '</div>';
    	};

    	$waktu = $baris($result['waktu'], '<i class="far fa-clock mr-1"></i>');
    	$hasil = $baris($result['hasil']);

    	$info = function ($label, $nilai) {
    		return '<div class="info-item"><span class="info-label">' . $label . '</span><span class="info-value">' . html_escape($nilai) . '</span></div>';
    	};
    	$kapasitas = '<div class="info-list">'
    	. $info('Kapasitas', $val->kapasitas)
    	. $info('Model', $val->model)
    	. $info('Lokasi', $val->lokasi)
    	. '</div>';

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
		// Kolom Action
    	$action = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('timbangan/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('timbangan/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('timbangan/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		html_escape($val->kode_timbangan),
    		$kapasitas,
    		html_escape($val->peneraan_standar),
    		$waktu,
    		$hasil,
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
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

    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');
    	$result = $this->get_hasil($val->peneraan_hasil);
    	$waktu = '<ul class="mb-0">';
    	foreach ($result['waktu'] as $item) {
    		$waktu .= '<li>' . $item . '</li>';
    	}

    	$baris = function ($items, $icon = '') {
    		if (empty($items)) {
    			return '<span class="split-empty">-</span>';
    		}
    		$html = '<div class="split-cell is-compact is-center">';
    		foreach ($items as $item) {
    			$html .= '<div class="split-row"><span class="nilai-pill">' . $icon . html_escape($item) . '</span></div>';
    		}
    		return $html . '</div>';
    	};

    	$waktu = $baris($result['waktu'], '<i class="far fa-clock mr-1"></i>');
    	$hasil = $baris($result['hasil']);

    	$info = function ($label, $nilai) {
    		return '<div class="info-item"><span class="info-label">' . $label . '</span><span class="info-value">' . html_escape($nilai) . '</span></div>';
    	};
    	$kapasitas = '<div class="info-list">'
    	. $info('Kapasitas', $val->kapasitas)
    	. $info('Model', $val->model)
    	. $info('Lokasi', $val->lokasi)
    	. '</div>';

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('timbangan/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('timbangan/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->kode_timbangan),
    		$kapasitas,
    		html_escape($val->peneraan_standar),
    		$waktu,
    		$hasil,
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
    	->get('timbangan_active timbangan')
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

    	$this->db->insert('timbangan', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$pukul = $this->input->post('pukul');
    	$hasil = $this->input->post('hasil');

    	$peneraan_hasil = [];
    	foreach ($pukul as $i => $b) {
    		$peneraan_hasil[] = [
    			'pukul'   => $b,
    			'hasil'  => $hasil[$i],
    		];
    	}

    	$data = [
    		'date' => $this->input->post('date'),
    		'shift' => $this->input->post('shift'),
    		'kode_timbangan' => $this->input->post('kode_timbangan'),
    		'kapasitas' => $this->input->post('kapasitas'),
    		'model' => $this->input->post('model'),
    		'lokasi' => $this->input->post('lokasi'),
    		'peneraan_standar' => $this->input->post('peneraan_standar'),
    		'peneraan_hasil' => json_encode($peneraan_hasil),
    		'keterangan' => $this->input->post('keterangan'),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('timbangan', $data);

    	return $this->db->affected_rows() > 0;
    }

}