<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Pemusnahan_model extends CI_Model {
	
	public function rules()
	{
		return[
			[
				'field' => 'date',
				'label' => 'Date',
				'rules' => 'required'
			],
			[
				'field' => 'nama_produk',
				'label' => 'Product',
				'rules' => 'required'
			],
			[  
				'field' => 'kode_produksi',
				'label' => 'Product Code',
				'rules' => 'required'
			], 
			[
				'field' => 'best_before',
				'label' => 'Best Before',
				'rules' => 'required'
			],
			[
				'field' => 'analisa', 
				'label' => 'Anlysis' 
			],
			[
				'field' => 'keterangan',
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
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$best_before = $this->input->post('best_before');
		$analisa = $this->input->post('analisa');
		$keterangan = $this->input->post('keterangan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'best_before' => $best_before,
			'analisa' => $analisa,
			'keterangan' => $keterangan,
			'status_spv' => '0'
		);

		$this->db->insert('pemusnahan', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$best_before = $this->input->post('best_before');
		$analisa = $this->input->post('analisa');
		$keterangan = $this->input->post('keterangan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi, 
			'best_before' => $best_before,
			'analisa' => $analisa,
			'keterangan' => $keterangan,
			'modified_at' => date("Y-m-d H:i:s") 
		);

		$this->db->where('uuid', $uuid)->update('pemusnahan', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('pemusnahan', ['status_spv' => '0', 'catatan_spv' => '']); 
		return $ok;
	}

	public function verifikasi_update($uuid, $status, $catatan)
	{
		$this->db->where('uuid', $uuid);
		// MODE AUDIT: hanya salinan audit yang boleh diubah
		$this->db->where('is_audit', is_mode_audit() ? 1 : 0);
		$this->db->where('deleted_at IS NULL', null, false);
		$this->db->group_start();
		$this->db->where('status_spv', '0');
		$this->db->or_where('status_spv', '');
		$this->db->or_where('status_spv IS NULL', null, false);
		$this->db->group_end();

		$this->db->update('pemusnahan', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => $status,
			'catatan_spv'    => $status === '2' ? $catatan : '',
			'tgl_update_spv' => date('Y-m-d H:i:s')
		]);

		return $this->db->affected_rows() > 0;
	}

	public function verifikasi_multi($tanggal)
	{
		$besok = date('Y-m-d', strtotime($tanggal . ' +1 day'));

    // Filter tanggal tanpa DATE(), agar pencarian tanggal lebih konsisten.
		$this->db->where('date >=', $tanggal);
		$this->db->where('date <', $besok);

		$this->db->where('is_audit', 0);
		$this->db->where('deleted_at IS NULL', null, false);

    // Status SPV belum diverifikasi.
		$this->db->group_start();
		$this->db->where('status_spv', '0');
		$this->db->or_where('status_spv', '');
		$this->db->or_where('status_spv IS NULL', null, false);
		$this->db->group_end();

		$this->db->update('pemusnahan', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => '1',
			'catatan_spv'    => '',
			'tgl_update_spv' => date('Y-m-d H:i:s')
		]);

    // Simpan query dan error jika perlu diperiksa.
		log_message('error', 'Pemusnahan multi SQL: ' . $this->db->last_query());
		log_message('error', 'Pemusnahan multi DB error: ' . json_encode($this->db->error()));

		return $this->db->affected_rows();
	}

	public function import_config()
	{
		$username = $this->session->userdata('username');
		$plant    = $this->session->userdata('plant');

		return [
			'table' => 'pemusnahan',

			'mapping' => [
				'Tanggal'       => 'date',
				'Nama Produk'   => 'nama_produk',
				'Kode Produksi' => 'kode_produksi',
				'Best Before'   => 'best_before',
				'Analisa'       => 'analisa',
				'Keterangan'    => 'keterangan',
			],

			'rules' => [
				'date'          => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'nama_produk'   => 'required',
				'kode_produksi' => 'required',
				'best_before'   => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
			],

			'date' => ['date', 'best_before'],

		// Tanggal cukup diisi di baris pertama
			'fill_down' => ['date'],

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('pemusnahan')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('nama_produk', $r['nama_produk'])
				->where('kode_produksi', $r['kode_produksi'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 'Lada Putih Bubuk 100 g', 'LPB-1112-01', '11-12-2027', 'Kemasan bocor', ''],
				['', 'Merica Bubuk 50 g', 'MRB-1112-02', '11-06-2027', 'Melewati batas kadar air', 'Dimusnahkan di TPS'],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal cukup diisi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
				'4. Tanggal dan Best Before: hari-bulan-tahun, contoh 11-12-2026.',
				'5. Satu baris = satu produk yang dimusnahkan.',
				'6. Analisa dan Keterangan boleh dikosongkan.',
				'7. Jangan mengubah atau menghapus header (baris pertama).',
			],

		// sama seperti insert() (form ini hanya verifikasi SPV, tanpa approve Produksi)
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['kode_produksi'])) {
					$r['kode_produksi'] = (string) $r['kode_produksi'];
				}
				foreach (['analisa', 'keterangan'] as $f) {
					if (!isset($r[$f])) $r[$f] = '';
				}

				$r['uuid']       = Uuid::uuid4()->toString();
				$r['username']   = $username;
				$r['plant']      = $plant;
				$r['status_spv'] = '0';
				return $r;
			},
		];
	}

	public function get_summary($tanggal = null)
	{
		$this->db->select("
			COUNT(*) AS total,
			COALESCE(SUM(status_spv = '1'), 0) AS verified
			", false);

		apply_audit_filter('pemusnahan_active', 'pemusnahan');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date) =', $tanggal, false);
		}

		$r = $this->db->get('pemusnahan_active pemusnahan')->row();

		return [
			'total'    => (int) $r->total,
			'verified' => (int) $r->verified
		];
	}

	public function get_all()
	{
		$this->db->where('is_audit', 0);
		$this->db->order_by('created_at', 'DESC');
		$data = $this->db->get('pemusnahan_active pemusnahan')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('pemusnahan_active pemusnahan', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('pemusnahan', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('pemusnahan', ['deleted_at' => null]);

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
    			(SELECT 1 FROM pemusnahan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pemusnahan.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('pemusnahan_active pemusnahan');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, username, date');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM pemusnahan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pemusnahan.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('pemusnahan_active pemusnahan');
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

    private $column_order = [null, 'date', 'nama_produk', 'kode_produksi', 'best_before', 'analisa', 'status_spv', null];
    private $column_search = ['date', 'nama_produk', 'kode_produksi', 'best_before', 'analisa', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'pemusnahan' : 'pemusnahan_active pemusnahan');
    	$this->db->select('pemusnahan.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = pemusnahan.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = pemusnahan.nama_spv', 'left');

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
    		$this->db->where('pemusnahan.deleted_at IS NOT NULL', null, false);
    		$this->db->where('pemusnahan.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM pemusnahan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pemusnahan.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('pemusnahan');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM pemusnahan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pemusnahan.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('pemusnahan_active pemusnahan');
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
    		$this->db->order_by('modified_at', 'DESC');
    	}

    	if ((int) $length !== -1) {
    		$this->db->limit((int) $length, (int) $start);
    	}

    	return $this->db->get()->result();
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	$bb = new DateTime($val->best_before);
    	$best_before = $bb->format('d-m-Y');

    	$action = '<a href="' . base_url('pemusnahan/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($best_before),
    		html_escape($val->analisa),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	$bb = new DateTime($val->best_before);
    	$best_before = $bb->format('d-m-Y');

    	$uuid    = $val->uuid;
    	$spv_st  = (string) $val->status_spv;
    	$tgl_spv  = !empty($val->tgl_update_spv) ? date('d-m-Y H:i', strtotime($val->tgl_update_spv)) : '-';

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

    	$status = $spv;

    	$audit = is_mode_audit();
		// Kolom Action
    	$action = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('pemusnahan/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('pemusnahan/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('pemusnahan/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
    	}

    	if (can_access('can access verify button')) {
    		if (in_array($spv_st, ['0', ''], true)) {
    			$action .= '<button type="button" class="btn btn-success btn-sm btn-modal" data-type="form_spv" data-uuid="' . $uuid . '" title="Verifikasi"><i class="fas fa-clipboard-check"></i></button>';
    		}
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($best_before),
    		// html_escape($val->analisa),
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
    	$uuid    = $val->uuid;
    	$spv_st  = (string) $val->status_spv;
    	$tgl_spv  = !empty($val->tgl_update_spv) ? date('d-m-Y H:i', strtotime($val->tgl_update_spv)) : '-';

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

    	$html_status = $spv;

    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	$bb = new DateTime($val->best_before);
    	$best_before = $bb->format('d-m-Y');

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('pemusnahan/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ' ;
    	} else {
    		$action =
    		'<a href="' . base_url('pemusnahan/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($best_before),
    		html_escape($val->analisa),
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
    	->get('pemusnahan_active pemusnahan')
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

    	$this->db->insert('pemusnahan', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$data = [
    		'date' => $this->input->post('date'),
    		'nama_produk' => $this->input->post('nama_produk'),
    		'kode_produksi' => $this->input->post('kode_produksi'),
    		'best_before' => $this->input->post('best_before'),
    		'analisa' => $this->input->post('analisa'),
    		'keterangan' => $this->input->post('keterangan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('pemusnahan', $data);

    	return $this->db->affected_rows() > 0;
    }

}