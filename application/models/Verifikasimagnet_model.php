<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Verifikasimagnet_model extends CI_Model {
	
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
				'field' => 'nama_produk', 
				'label' => 'Product Name',
				'rules' => 'required'
			], 
			[ 
				'field' => 'kode_produksi',
				'label' => 'Production Code',
				'rules' => 'required'
			], 
			[
				'field' => 'jumlah_temuan',
				'label' => 'Amount of Findings',
				'rules' => 'required'
			], 
			[
				'field' => 'keterangan',
				'label' => 'Notes'
				// 'rules' => 'required'
			],
			[
				'field' => 'catatan',
				'label' => 'Notes' 
				// 'rules' => 'required'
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
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$jumlah_temuan = $this->input->post('jumlah_temuan');
		$keterangan = $this->input->post('keterangan');
		$catatan = $this->input->post('catatan');
		$status_produksi = "1";
		$status_spv = "0";

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'jumlah_temuan' => $jumlah_temuan,
			'keterangan' => $keterangan,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('verifikasi_mt', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$jumlah_temuan = $this->input->post('jumlah_temuan');
		$keterangan = $this->input->post('keterangan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'jumlah_temuan' => $jumlah_temuan,
			'keterangan' => $keterangan,
			'catatan' => $catatan,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->where('uuid', $uuid)->update('verifikasi_mt', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('verifikasi_mt', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('verifikasi_mt', [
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
		->update('verifikasi_mt', [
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
		->update('verifikasi_mt', [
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
		->update('verifikasi_mt', [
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
			'table' => 'verifikasi_mt',

			'mapping' => [
				'Tanggal'       => 'date',
				'Shift'         => 'shift',
				'Nama Produk'   => 'nama_produk',
				'Kode Produksi' => 'kode_produksi',
				'Jumlah Temuan' => 'jumlah_temuan',
				'Keterangan'    => 'keterangan',
				'Catatan'       => 'catatan',
			],

			'rules' => [
				'date'          => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'         => 'required|in_list[1,2,3]',
				'nama_produk'   => 'required',
				'kode_produksi' => 'required',
				'jumlah_temuan' => 'required',
			],

			// dropdown di template
			'master' => [
				'shift' => ['1', '2', '3'],
			],

			// kolom tanggal: serial Excel / dd-mm-yyyy otomatis jadi yyyy-mm-dd
			'date' => ['date'],

			// Tanggal dan Shift boleh dikosongkan, ikut baris di atasnya
			'fill_down' => ['date', 'shift'],

			// true = sudah ada di database, baris dilewati
			// (sama seperti form tambah: kombinasi produk + kode produksi hanya boleh sekali)
			'exists' => function ($r) {
				return $this->db->from('verifikasi_mt')
				->where('plant', $r['plant'])
				->where('nama_produk', $r['nama_produk'])
				->where('kode_produksi', $r['kode_produksi'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, 'Nama Produk A', 'KODE-001', 0, 'OK', 'Contoh catatan (opsional)'],
				['', '', 'Nama Produk B', 'KODE-002', 2, 'Ada temuan logam kecil', ''],
				['12-12-2026', 2, 'Nama Produk A', 'KODE-003', 0, '', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Satu baris = satu data verifikasi (satu produk + satu kode produksi).',
				'2. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Shift: pilih dari dropdown (1, 2, atau 3).',
				'3. Tanggal dan Shift boleh dikosongkan pada baris di bawahnya, otomatis ikut baris di atasnya.',
				'4. Nama Produk, Kode Produksi, dan Jumlah Temuan wajib diisi. Jika tidak ada temuan, isi 0.',
				'5. Nama Produk dan Kode Produksi harus sama persis dengan data di sistem.',
				'6. Keterangan dan Catatan boleh dikosongkan.',
				'7. Kombinasi Nama Produk + Kode Produksi yang sudah ada di sistem akan dilewati.',
				'8. Isi data di sheet "Data Import". Sheet ini hanya contoh.',
				'9. Jangan mengubah atau menghapus header (baris pertama).',
			],

			// sama seperti insert()
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}
				$r['nama_produk']     = trim((string) ($r['nama_produk'] ?? ''));
				$r['kode_produksi']   = trim((string) ($r['kode_produksi'] ?? ''));
				$r['jumlah_temuan']   = isset($r['jumlah_temuan']) ? trim((string) $r['jumlah_temuan']) : '';
				$r['keterangan']      = (string) ($r['keterangan'] ?? '');
				$r['catatan']         = (string) ($r['catatan'] ?? '');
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
		apply_audit_filter('verifikasi_mt_active', 'verifikasi_mt');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('verifikasi_mt_active verifikasi_mt')->row();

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
		$data = $this->db->get('verifikasi_mt_active verifikasi_mt')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('verifikasi_mt_active verifikasi_mt', array('uuid' => $uuid))->row();
		return $data;
	}

	// public function get_by_uuid_verifikasimagnet($uuid_array)
	// {
	// 	if (empty($uuid_array)) {
	// 		return false; 
	// 	}
	// 	log_message('debug', 'Array UUID yang diterima: ' . print_r($uuid_array, true));

	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$query = $this->db->get('verifikasi_mt_active verifikasi_mt');

	// 	log_message('debug', 'Query yang dijalankan: ' . $this->db->last_query());

	// 	if ($query->num_rows() > 0) {
	// 		return $query->result(); 
	// 	}	
	// 	return false;  
	// }

	// public function get_by_uuid_verifikasimagnet_verif($uuid_array)
	// {
	// 	$this->db->select('nama_spv, tgl_update_spv, username, date, nama_produksi, status_produksi, tgl_update_produksi');
	// 	$this->db->where_in('uuid', $uuid_array);
	// 	$this->db->order_by('tgl_update_spv', 'DESC');   
	// 	$this->db->limit(1);  
	// 	$query = $this->db->get('verifikasi_mt_active verifikasi_mt');

	// 	$data_verifikasimagnet = $query->row();  
	// 	return $data_verifikasimagnet; 
	// }

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('verifikasi_mt', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('verifikasi_mt', ['deleted_at' => null]);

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
    			(SELECT 1 FROM verifikasi_mt_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = verifikasi_mt.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('verifikasi_mt_active verifikasi_mt');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, username, date, nama_produksi, status_produksi, tgl_update_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM verifikasi_mt_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = verifikasi_mt.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('verifikasi_mt_active verifikasi_mt');
    	return $query->row();
    }

    private $column_order = [null, 'date', 'shift', 'nama_produk', 'kode_produksi', 'jumlah_temuan', 'status_spv', null];
    private $column_search = ['date', 'shift', 'nama_produk', 'kode_produksi', 'jumlah_temuan', 'status_spv'];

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

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'verifikasi_mt' : 'verifikasi_mt_active verifikasi_mt');
    	$this->db->select('verifikasi_mt.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = verifikasi_mt.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = verifikasi_mt.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = verifikasi_mt.nama_produksi', 'left');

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
    		$this->db->where('verifikasi_mt.deleted_at IS NOT NULL', null, false);
    		$this->db->where('verifikasi_mt.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM verifikasi_mt_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = verifikasi_mt.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('verifikasi_mt');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM verifikasi_mt_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = verifikasi_mt.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('verifikasi_mt_active verifikasi_mt');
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

    public function format_trash_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	$action = '<a href="' . base_url('verifikasimagnet/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->shift),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($val->jumlah_temuan),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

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
    		$action .= '<a href="' . base_url('verifikasimagnet/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('verifikasimagnet/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('verifikasimagnet/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($val->jumlah_temuan),
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

		// halaman audit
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

    	$tanggal = !empty($val->date) ? (new DateTime($val->date))->format('d-m-Y') : '-';
    	$action = '';

    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('verifikasimagnet/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('verifikasimagnet/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->shift),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($val->jumlah_temuan),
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
    	->get('verifikasi_mt_active verifikasi_mt')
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

    	$this->db->insert('verifikasi_mt', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$data = [
    		'date' => $this->input->post('date'),
    		'shift' => $this->input->post('shift'),
    		'nama_produk' => $this->input->post('nama_produk'),
    		'kode_produksi' => $this->input->post('kode_produksi'),
    		'jumlah_temuan' => $this->input->post('jumlah_temuan'),
    		'keterangan' => $this->input->post('keterangan'),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('verifikasi_mt', $data);

    	return $this->db->affected_rows() > 0;
    }

}