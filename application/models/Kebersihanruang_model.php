<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Kebersihanruang_model extends CI_Model {

	protected $table = 'kebersihan_ruang';
	
	public function rules()
	{
		return [
			[
				'field' => 'date',
				'label' => 'Date',
				'rules' => 'required'
			], 
			[
				'field' => 'shift',
				'label' => 'Shift'
			],
			[
				'field' => 'lokasi',
				'label' => 'Location',
				'rules' => 'required'
			],
			[
				'field' => 'bagian[]', 
				'label' => 'Part'
			],
			[ 
				'field' => 'kondisi[]',
				'label' => 'Condition'
			],
			[
				'field' => 'problem[]',
				'label' => 'Problem'
			],
			[
				'field' => 'tindakan[]',
				'label' => 'Corrective Action'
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
		$lokasi = $this->input->post('lokasi');
		$bagian   = $this->input->post('bagian');
		$problem  = $this->input->post('problem');
		$tindakan = $this->input->post('tindakan');
		$kondisi  = $this->input->post('kondisi'); 

		$detail = [];
		foreach ($bagian as $i => $nama) {
			$k = isset($kondisi[$i]) ? (array) $kondisi[$i] : [];
			$k = array_values(array_unique(array_filter($k, 'strlen')));
			sort($k);

			$detail[] = [
				'bagian'   => $nama,
				'kondisi'  => implode(',', $k),  
				'problem'  => $problem[$i] ?? '',
				'tindakan' => $tindakan[$i] ?? '',
			];
		}

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'lokasi' => $lokasi,
			'detail' => json_encode($detail), 
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('kebersihan_ruang', $data);
		return ($this->db->affected_rows() > 0) ? true : false;
	}


	public function update($uuid)
	{
    // Ambil data detail dari form
		$bagian   = $this->input->post('bagian');
		$problem  = $this->input->post('problem');
		$tindakan = $this->input->post('tindakan');
		$kondisi  = $this->input->post('kondisi'); 

		$detail = [];
		foreach ($bagian as $i => $nama) {
			$k = isset($kondisi[$i]) ? (array) $kondisi[$i] : [];
			$k = array_values(array_unique(array_filter($k, 'strlen')));
			sort($k);

			$detail[] = [
				'bagian'   => $nama,
				'kondisi'  => implode(',', $k),   
				'problem'  => $problem[$i] ?? '',
				'tindakan' => $tindakan[$i] ?? '',
			];
		}

		$updateData = [
			'date'       => $this->input->post('date'),
			'shift'      => $this->input->post('shift'),
			'username'      => $this->session->userdata('username'),
			'detail'     => json_encode($detail),
			'modified_at' => date('Y-m-d H:i:s'),
		];

		$this->db->where('uuid', $uuid)->update('kebersihan_ruang', $updateData);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('kebersihan_ruang', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('kebersihan_ruang', [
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
		->update('kebersihan_ruang', [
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
		->update('kebersihan_ruang', [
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
		->update('kebersihan_ruang', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => '1',
			'catatan_spv'    => '',
			'tgl_update_spv' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function import_config($lokasi = null)
	{
		$username = $this->session->userdata('username');
		$plant    = $this->session->userdata('plant');

// template: isi otomatis Lokasi dan semua Bagian dari master ruang (urut sesuai master)
		$prefill = [];
		if (!empty($lokasi)) {
			foreach ($this->ruang_model->get_all() as $item) {
				if (!in_array($item->lokasi, (array) $lokasi, true)) continue;
				$areas = json_decode($item->area, true);
				foreach ((is_array($areas) ? $areas : []) as $n => $a) {
					$prefill[] = ['', '', $n === 0 ? $item->lokasi : '', $a['nama'] ?? '', '', '', ''];
				}
			}
		}

		return [
			'table' => 'kebersihan_ruang',

			'mapping' => [
				'Tanggal'  => 'date',
				'Shift'    => 'shift',
				'Lokasi'   => 'lokasi',
				'Bagian'   => 'bagian',
				'Kondisi'  => 'kondisi',
				'Problem'  => 'problem',
				'Tindakan' => 'tindakan',
			],

			'rules' => [
				'date'   => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'  => 'required|in_list[1,2,3]',
				'lokasi' => 'required',
				'detail' => 'required',
			],

			'master' => [
				'shift' => ['1', '2', '3'],
			],

			'date'    => ['date'],
			'prefill' => $prefill,

			'fill_down' => ['date', 'shift', 'lokasi'],
		// baris Excel dengan tanggal + shift + lokasi sama digabung jadi 1 data
			'group' => ['date', 'shift', 'lokasi'],

			'combine' => function ($rows) {
				$detail = [];
				$err    = '';

				foreach ($rows as $x) {
					$bagian = trim((string) ($x['bagian'] ?? ''));
					if ($bagian === '') continue;

				// sama seperti form: "bersih" atau kode 1-6 (boleh lebih dari satu)
					$raw   = strtolower(trim((string) ($x['kondisi'] ?? '')));
					$codes = [];
					if ($raw === 'bersih' || $raw === '0') {
						$codes = ['bersih'];
					} elseif ($raw !== '') {
						if (preg_match('/^[1-6]([^0-9a-z]+[1-6])*$/', $raw)) {
							$codes = array_values(array_unique(preg_split('/[^1-6]+/', $raw, -1, PREG_SPLIT_NO_EMPTY)));
							sort($codes);
						} else {
							$err = "Kondisi \"{$x['kondisi']}\" tidak valid (bagian $bagian)";
						}
					}

					$detail[] = [
						'bagian'   => $bagian,
						'kondisi'  => implode(',', $codes),
						'problem'  => (string) ($x['problem'] ?? ''),
						'tindakan' => (string) ($x['tindakan'] ?? ''),
					];
				}

				$r = [
					'date'   => $rows[0]['date'] ?? '',
					'shift'  => $rows[0]['shift'] ?? '',
					'lokasi' => $rows[0]['lokasi'] ?? '',
					'detail' => $detail ? json_encode($detail) : '',
				];
				if ($err !== '') $r['_error'] = $err;
				return $r;
			},

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('kebersihan_ruang')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where('lokasi', $r['lokasi'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, 'Ruang Produksi', 'Lantai', 'bersih', '', ''],
				['', '', '', 'Dinding', '1;3', 'Berdebu dan pecah', 'Dibersihkan'],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Kolom Lokasi dan Bagian sudah terisi dari master. Jangan diubah.',
				'2. Tanggal dan Shift cukup diisi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
				'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Shift: pilih dari dropdown.',
				'4. Kondisi: tulis bersih, atau kode 1 = Berdebu, 2 = Basah, 3 = Pecah/Retak, 4 = Sisa produksi, 5 = Noda, 6 = Pertumbuhan mikroorganisme.',
				'   Lebih dari satu kode: pisahkan dengan titik koma, contoh 1;3. "bersih" tidak boleh digabung dengan kode lain.',
				'5. Problem dan Tindakan boleh dikosongkan.',
				'6. Template bisa berisi beberapa lokasi. Tanggal dan Shift cukup diisi sekali di baris pertama, otomatis berlaku untuk semua lokasi di bawahnya. Untuk tanggal atau shift lain, isi nilai baru di baris pertama blok lokasi yang bersangkutan.',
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
		apply_audit_filter('kebersihan_ruang_active', 'kebersihan_ruang');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('kebersihan_ruang_active kebersihan_ruang')->row();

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
		return $this->db->get('kebersihan_ruang_active kebersihan_ruang')->result();
	}

	public function get_by_uuid($uuid)
	{
		return $this->db->get_where('kebersihan_ruang_active kebersihan_ruang', array('uuid' => $uuid))->row();
	}

	public function get_bagian_by_uuid($uuid)
	{
		return $this->db->get_where('kebersihan_ruang_active kebersihan_ruang', ['uuid' => $uuid])->result_array();
	}

	// public function get_details_by_uuid($uuid)
	// {
	// 	return $this->db->get_where('kebersihanruang_detail', ['uuid_kebersihanruang' => $uuid])->result_array();
	// }

	// public function get_by_uuid_kebersihanruang($uuid_array)
	// {
	// 	if (empty($uuid_array)) {
	// 		return false; 
	// 	}
	// 	log_message('debug', 'Array UUID yang diterima: ' . print_r($uuid_array, true));

	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->where('is_audit', 0);
	// 	$query = $this->db->get('kebersihan_ruang_active kebersihan_ruang');

	// 	log_message('debug', 'Query yang dijalankan: ' . $this->db->last_query());

	// 	if ($query->num_rows() > 0) {
	// 		return $query->result(); 
	// 	}	
	// 	return false;  
	// }

	// public function get_by_uuid_kebersihanruang_verif($uuid_array)
	// {
	// 	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, status_produksi, tgl_update_produksi');
	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->where('is_audit', 0);
	// 	$this->db->order_by('tgl_update_spv', 'DESC');   
	// 	$this->db->limit(1);  
	// 	$query = $this->db->get('kebersihan_ruang_active kebersihan_ruang');

	// 	$data_kebersihan_ruang = $query->row();  
	// 	return $data_kebersihan_ruang; 
	// }

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('kebersihan_ruang', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('kebersihan_ruang', ['deleted_at' => null]);

    	return $this->db->affected_rows() > 0;
    }

    public function get_by_date($tanggal, $audit = false)
    {
    	if (empty($tanggal)) return false;

    	$this->db->where('DATE(date)', $tanggal);
    	if ($audit) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kebersihan_ruang_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_ruang.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('kebersihan_ruang_active kebersihan_ruang');

    	if ($query->num_rows() > 0) return $query->result();
    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	if (empty($tanggal)) return false;

    	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, status_produksi, tgl_update_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kebersihan_ruang_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_ruang.uuid)))", NULL, FALSE);
    	}
    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);

    	return $this->db->get('kebersihan_ruang_active kebersihan_ruang')->row();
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

    private $column_order = [null, 'date', 'lokasi', null, 'status_spv', null];
    private $column_search = ['date', 'shift', 'lokasi', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'kebersihan_ruang' : 'kebersihan_ruang_active kebersihan_ruang');

    	$this->db->select('kebersihan_ruang.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = kebersihan_ruang.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = kebersihan_ruang.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = kebersihan_ruang.nama_produksi', 'left');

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
    		$this->db->where('kebersihan_ruang.deleted_at IS NOT NULL', null, false);
    		$this->db->where('kebersihan_ruang.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kebersihan_ruang_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_ruang.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('kebersihan_ruang');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kebersihan_ruang_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_ruang.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('kebersihan_ruang_active kebersihan_ruang');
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
    		$this->db->limit(
    			(int) $length,
    			(int) $start
    		);
    	}

    	return $this->db->get()->result();
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date)
    	? date('d-m-Y', strtotime($val->date))
    	: '-';

    	$details = json_decode($val->detail, true);

    	$kondisiMap = [
    		'0' => 'Bersih',
    		'1' => 'Berdebu',
    		'2' => 'Basah',
    		'3' => 'Pecah/Retak',
    		'4' => 'Sisa produksi (terigu/produk)',
    		'5' => 'Noda (tinta, karat)',
    		'6' => 'Pertumbuhan mikroorganisme (jamur/bau busuk)'
    	];

    	$detailJson = htmlspecialchars(
    		json_encode([
    			'lokasi' => $val->lokasi,
    			'details' => $details ?: [],
    			'kondisiMap' => $kondisiMap
    		]),
    		ENT_QUOTES,
    		'UTF-8'
    	);

    	$detailButton =
    	'<button type="button" class="btn btn-info btn-icon-split btn-detail-ruang" ' .
    	'data-detail="' . $detailJson . '">' .
    	'<span class="icon"><i class="fas fa-eye"></i></span>' .
    	'<span class="text">Lihat</span>' .
    	'</button> ';

    	$action = '<a href="' . base_url('kebersihanruang/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->lokasi),
    		$detailButton,
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';

    	$details = json_decode($val->detail, true);

    	$kondisiMap = [
    		'0' => 'Bersih',
    		'1' => 'Berdebu',
    		'2' => 'Basah',
    		'3' => 'Pecah/Retak',
    		'4' => 'Sisa produksi (terigu/produk)',
    		'5' => 'Noda (tinta, karat)',
    		'6' => 'Pertumbuhan mikroorganisme (jamur/bau busuk)'
    	];

    	$detailJson = htmlspecialchars(
    		json_encode([
    			'lokasi' => $val->lokasi,
    			'details' => $details ?: [],
    			'kondisiMap' => $kondisiMap
    		]),
    		ENT_QUOTES,
    		'UTF-8'
    	);

    	$detailButton =
    	'<button type="button" class="btn btn-info btn-icon-split btn-detail-ruang" ' .
    	'data-detail="' . $detailJson . '">' .
    	'<span class="icon"><i class="fas fa-eye"></i></span>' .
    	'<span class="text">Lihat</span>' .
    	'</button> ';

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
    		$action .= '<a href="' . base_url('kebersihanruang/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('kebersihanruang/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('kebersihanruang/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		html_escape($val->lokasi),
    		// $detailButton,
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';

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

    	$details = json_decode($val->detail, true);

    	$kondisiMap = [
    		'0' => 'Bersih',
    		'1' => 'Berdebu',
    		'2' => 'Basah',
    		'3' => 'Pecah/Retak',
    		'4' => 'Sisa produksi (terigu/produk)',
    		'5' => 'Noda (tinta, karat)',
    		'6' => 'Pertumbuhan mikroorganisme (jamur/bau busuk)'
    	];

    	$detailJson = htmlspecialchars(
    		json_encode([
    			'lokasi' => $val->lokasi,
    			'details' => $details ?: [],
    			'kondisiMap' => $kondisiMap
    		]),
    		ENT_QUOTES,
    		'UTF-8'
    	);

    	$detail_button =
    	'<button type="button" class="btn btn-info btn-icon-split btn-detail-ruang" ' .
    	'data-detail="' . $detailJson . '">' .
    	'<span class="icon"><i class="fas fa-eye"></i></span>' .
    	'<span class="text">Lihat</span>' .
    	'</button> ';

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('kebersihanruang/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('kebersihanruang/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->lokasi),
    		$detail_button,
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
    	->get('kebersihan_ruang_active kebersihan_ruang')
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
    	$detail = json_decode($data['detail'] ?? '[]', true);
    	if (is_array($detail)) {
    		foreach ($detail as &$row) {
    			$row['problem'] = '';
    			$row['tindakan'] = '';
    		}
    		unset($row);
    		$data['detail'] = json_encode($detail);
    	}
		// Identitas baru untuk data audit.
    	$data['uuid'] = Uuid::uuid4()->toString();
    	$data['is_audit'] = 1;
    	$data['source_uuid'] = $item->uuid;

    	$this->db->insert('kebersihan_ruang', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$bagian   = $this->input->post('bagian');
    	$problem  = $this->input->post('problem');
    	$tindakan = $this->input->post('tindakan');
    	$kondisi  = $this->input->post('kondisi'); 

    	$detail = [];
    	foreach ($bagian as $i => $nama) {
    		$k = isset($kondisi[$i]) ? (array) $kondisi[$i] : [];
    		$k = array_values(array_unique(array_filter($k, 'strlen')));
    		sort($k);

    		$detail[] = [
    			'bagian'   => $nama,
    			'kondisi'  => implode(',', $k),   
    			'problem'  => $problem[$i] ?? '',
    			'tindakan' => $tindakan[$i] ?? '',
    		];
    	}

    	$data = [
    		'date' => $this->input->post('date'),
    		'shift' => $this->input->post('shift'),
    		'lokasi' => $this->input->post('lokasi'),
    		'detail'     => json_encode($detail)
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('kebersihan_ruang', $data);

    	return $this->db->affected_rows() > 0;
    }
}