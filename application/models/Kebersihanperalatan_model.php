<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Kebersihanperalatan_model extends CI_Model {
	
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
				'field' => 'catatan',
				'label' => 'Catatan' 
			],
		]; 
	}

	public function insert()
	{
		$uuid = Uuid::uuid4()->toString(); 
		$username = $this->session->userdata('username');
		$plant = $this->session->userdata('plant');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$catatan = $this->input->post('catatan');

		$nama_alat = $this->input->post('peralatan'); 
		$kondisi = $this->input->post('kondisi');
		$problem = $this->input->post('problem');
		$tindakan = $this->input->post('tindakan');

		$daftar_peralatan = [];
		if (is_array($nama_alat)) {
			foreach ($nama_alat as $i => $nama) {
				$daftar_peralatan[] = [
					'nama' => $nama,
					'kondisi' => $kondisi[$i] ?? '',
					'problem' => $problem[$i] ?? '',
					'tindakan' => $tindakan[$i] ?? ''
				];
			}
		}

		$data = [
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'catatan' => $catatan,
			'peralatan' => json_encode($daftar_peralatan),
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		];

		$this->db->insert('kebersihan_peralatan', $data);
		return $this->db->affected_rows() > 0;
	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$catatan = $this->input->post('catatan');

    // Ambil input peralatan
		$nama_alat = $this->input->post('peralatan'); 
		$kondisi = $this->input->post('kondisi');
		$problem = $this->input->post('problem');
		$tindakan = $this->input->post('tindakan');

		$daftar_peralatan = [];
		if (is_array($nama_alat)) {
			foreach ($nama_alat as $i => $nama) {
				$daftar_peralatan[] = [
					'nama' => $nama,
					'kondisi' => $kondisi[$i] ?? '',
					'problem' => $problem[$i] ?? '',
					'tindakan' => $tindakan[$i] ?? ''
				];
			}
		}

		$data = [
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'catatan' => $catatan,
			'peralatan' => json_encode($daftar_peralatan),
			'modified_at' => date("Y-m-d H:i:s")
		];

		$this->db->where('uuid', $uuid)->update('kebersihan_peralatan', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('kebersihan_peralatan', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('kebersihan_peralatan', [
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
		->update('kebersihan_peralatan', [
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
		->update('kebersihan_peralatan', [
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
		->update('kebersihan_peralatan', [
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

		// daftar peralatan dari master, tampil di 1 kolom (Peralatan)
		$alat    = $this->peralatan_model->get_all();
		$prefill = [];
		$example = [];
		foreach ($alat as $i => $a) {
			// kolom: Tanggal, Shift, Peralatan, Kondisi, Problem, Tindakan, Catatan
			$prefill[] = ['', '', $a->peralatan, '', '', '', ''];

			// contoh: Tanggal & Shift hanya di baris pertama, sisanya diisi Kondisi
			$example[] = [
				$i === 0 ? '11-12-2026' : '',
				$i === 0 ? 1 : '',
				$a->peralatan,
				($i === 1) ? 'Kotor' : 'Bersih',
				($i === 1) ? 'Ada sisa produksi' : '',
				($i === 1) ? 'Dicuci ulang' : '',
				$i === 0 ? 'Contoh catatan (opsional)' : '',
			];
		}

		return [
			'table' => 'kebersihan_peralatan',

			'mapping' => [
				'Tanggal'    => 'date',
				'Shift'      => 'shift',
				'Peralatan'  => 'alat',
				'Kondisi'    => 'kondisi',
				'Problem'    => 'problem',
				'Tindakan'   => 'tindakan',
				'Catatan'    => 'catatan',
			],

			'rules' => [
				'date'      => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'     => 'required|in_list[1,2,3]',
				'peralatan' => 'required',
			],

			'master' => [
				'shift'   => ['1', '2', '3'],
				'kondisi' => ['Bersih', 'Kotor'],
			],

			'date'      => ['date'],
			'prefill'   => $prefill,

			// Tanggal dan Shift cukup diisi di baris pertama
			'fill_down' => ['date', 'shift'],

			// baris Excel dengan tanggal + shift sama digabung jadi 1 data
			'group' => ['date', 'shift'],

			'combine' => function ($rows) {
				$daftar  = [];
				$err     = '';
				$catatan = '';

				foreach ($rows as $x) {
					if ($catatan === '' && !empty($x['catatan'])) $catatan = (string) $x['catatan'];

					$nama = trim((string) ($x['alat'] ?? ''));
					$kond = ucfirst(strtolower(trim((string) ($x['kondisi'] ?? ''))));

					// peralatan yang kondisinya kosong dianggap tidak dicek
					if ($nama === '' || $kond === '') continue;

					if (!in_array($kond, ['Bersih', 'Kotor'], true)) {
						$err = "Kondisi \"{$x['kondisi']}\" tidak valid (peralatan $nama)";
						continue;
					}

					$daftar[] = [
						'nama'     => $nama,
						'kondisi'  => $kond,
						'problem'  => (string) ($x['problem'] ?? ''),
						'tindakan' => (string) ($x['tindakan'] ?? ''),
					];
				}

				$r = [
					'date'      => $rows[0]['date'] ?? '',
					'shift'     => $rows[0]['shift'] ?? '',
					'peralatan' => $daftar ? json_encode($daftar) : '',
					'catatan'   => $catatan,
				];
				if ($err !== '') $r['_error'] = $err;
				return $r;
			},

			// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('kebersihan_peralatan')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => $example,

			'notes' => [
				'CARA MENGISI:',
				'1. Kolom Peralatan sudah terisi otomatis dari master. Jangan diubah.',
				'2. Tanggal dan Shift cukup diisi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
				'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Shift: pilih dari dropdown (1, 2, atau 3).',
				'4. Kondisi: pilih dari dropdown (Bersih / Kotor). Peralatan yang tidak dicek: kosongkan Kondisi-nya. Minimal 1 peralatan harus terisi.',
				'5. Problem, Tindakan, dan Catatan boleh dikosongkan. Catatan cukup diisi sekali per tanggal dan shift.',
				'6. Untuk tanggal atau shift lain: salin seluruh blok peralatan ke bawah, lalu isi Tanggal dan Shift baru di baris pertama blok tersebut.',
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
		apply_audit_filter('kebersihan_peralatan_active', 'kebersihan_peralatan');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('kebersihan_peralatan_active kebersihan_peralatan')->row();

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
		return $this->db->get('kebersihan_peralatan_active kebersihan_peralatan')->result();
	}

	public function get_by_uuid($uuid)
	{
		return $this->db->get_where('kebersihan_peralatan_active kebersihan_peralatan', array('uuid' => $uuid))->row();
	}

	// public function get_by_uuid_kebersihanperalatan($uuid_array)
	// {
	// 	if (empty($uuid_array)) {
	// 		return false; 
	// 	}
	// 	log_message('debug', 'Array UUID yang diterima: ' . print_r($uuid_array, true));

	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->where('is_audit', 0);
	// 	$query = $this->db->get('kebersihan_peralatan_active kebersihan_peralatan');

	// 	log_message('debug', 'Query yang dijalankan: ' . $this->db->last_query());

	// 	if ($query->num_rows() > 0) {
	// 		return $query->result(); 
	// 	}	
	// 	return false;  
	// }

	// public function get_by_uuid_kebersihanperalatan_verif($uuid_array)
	// {
	// 	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, tgl_update_produksi, status_produksi');
	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->where('is_audit', 0);
	// 	$this->db->order_by('tgl_update_spv', 'DESC');   
	// 	$this->db->limit(1);  
	// 	$query = $this->db->get('kebersihan_peralatan_active kebersihan_peralatan');

	// 	$data_kebersihan_peralatan = $query->row();  
	// 	return $data_kebersihan_peralatan; 
	// }

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('kebersihan_peralatan', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('kebersihan_peralatan', ['deleted_at' => null]);

    	return $this->db->affected_rows() > 0;
    }

    public function get_by_date($tanggal, $shift = null, $audit = false)
    {
    	if (empty($tanggal)) return false;

    	$this->db->where('DATE(date)', $tanggal);

    	if (!empty($shift)) {
    		$this->db->where('shift', $shift);
    	}

    	if ($audit) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kebersihan_peralatan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_peralatan.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('kebersihan_peralatan_active kebersihan_peralatan');

    	if ($query->num_rows() > 0) return $query->result();
    	return false;
    }

    public function get_last_verif_by_date($tanggal, $shift = null, $audit = false)
    {
    	if (empty($tanggal)) return false;

    	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, tgl_update_produksi, status_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if (!empty($shift)) {
    		$this->db->where('shift', $shift);
    	}
    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kebersihan_peralatan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_peralatan.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);

    	return $this->db->get('kebersihan_peralatan_active kebersihan_peralatan')->row();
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

    private $column_order = [null, 'date', 'shift', 'status_spv', null];
    private $column_search = ['shift', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'kebersihan_peralatan' : 'kebersihan_peralatan_active kebersihan_peralatan');
    	$this->db->select('kebersihan_peralatan.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = kebersihan_peralatan.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = kebersihan_peralatan.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = kebersihan_peralatan.nama_produksi', 'left');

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
    		$this->db->where('kebersihan_peralatan.deleted_at IS NOT NULL', null, false);
    		$this->db->where('kebersihan_peralatan.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kebersihan_peralatan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_peralatan.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('kebersihan_peralatan');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kebersihan_peralatan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_peralatan.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('kebersihan_peralatan_active kebersihan_peralatan');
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

    	$action = '<a href="' . base_url('kebersihanperalatan/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->shift),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';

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

    	$audit = is_mode_audit();
		// Kolom Action
    	$action = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('kebersihanperalatan/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('kebersihanperalatan/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('kebersihanperalatan/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		html_escape($tanggal),
    		html_escape($val->shift),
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

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('kebersihanperalatan/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('kebersihanperalatan/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		html_escape($tanggal . ' / ' . $val->shift),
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
    	->get('kebersihan_peralatan_active kebersihan_peralatan')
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
		    // Kosongkan problem dan tindakan pada setiap peralatan.
    	$peralatan = json_decode($data['peralatan'], true);
    	if (is_array($peralatan)) {
    		foreach ($peralatan as &$alat) {
    			$alat['problem'] = '';
    			$alat['tindakan'] = '';
    		}
    		unset($alat);
    		$data['peralatan'] = json_encode($peralatan);
    	}
		// Identitas baru untuk data audit.
    	$data['uuid'] = Uuid::uuid4()->toString();
    	$data['is_audit'] = 1;
    	$data['source_uuid'] = $item->uuid;

    	$this->db->insert('kebersihan_peralatan', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    // Ambil input peralatan
    	$nama_alat = $this->input->post('peralatan'); 
    	$kondisi = $this->input->post('kondisi');
    	$problem = $this->input->post('problem');
    	$tindakan = $this->input->post('tindakan');

    	$daftar_peralatan = [];
    	if (is_array($nama_alat)) {
    		foreach ($nama_alat as $i => $nama) {
    			$daftar_peralatan[] = [
    				'nama' => $nama,
    				'kondisi' => $kondisi[$i] ?? '',
    				'problem' => $problem[$i] ?? '',
    				'tindakan' => $tindakan[$i] ?? ''
    			];
    		}
    	}

    	$data = [
    		'date' => $this->input->post('date'),
    		'shift' => $this->input->post('shift'),
    		'peralatan' => json_encode($daftar_peralatan),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('kebersihan_peralatan', $data);

    	return $this->db->affected_rows() > 0;
    }

}