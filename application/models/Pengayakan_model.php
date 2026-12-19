<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Pengayakan_model extends CI_Model {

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
				'field' => 'nama_barang',
				'label' => 'Produk Name',
				'rules' => 'required'
			],
			[
				'field' => 'kode_produksi',
				'label' => 'Product Code',
				'rules' => 'required'
			],
			[
				'field' => 'expired_date',
				'label' => 'Expired Date',
				'rules' => 'required'
			], 
			[
				'field' => 'jumlah_barang',
				'label' => 'Amount of Product', 
				'rules' => 'required'
			],
			[
				'field' => 'kba_screenmess',
				'label' => 'Screen Mess Contamination'
				// 'rules' => 'required'
			],
			[
				'field' => 'kba_kerikil',
				'label' => 'Gravel Contamination'
				// 'rules' => 'required'
			],
			[
				'field' => 'kba_benang',
				'label' => 'Thread Contamination'
				// 'rules' => 'required'
			],
			[
				'field' => 'kondisi',
				'label' => 'Screen Condition',
			],
			[
				'field' => 'catatan',
				'label' => 'Notes',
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
		$nama_barang = $this->input->post('nama_barang');
		$kode_produksi = $this->input->post('kode_produksi');
		$expired_date = $this->input->post('expired_date');
		$jumlah_barang = $this->input->post('jumlah_barang');
		$kba_screenmess = $this->input->post('kba_screenmess');
		$kba_kerikil = $this->input->post('kba_kerikil');
		$kba_benang = $this->input->post('kba_benang');
		$kondisi = $this->input->post('kondisi');
		$catatan = $this->input->post('catatan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'nama_barang' => $nama_barang,
			'kode_produksi' => $kode_produksi,
			'expired_date' => $expired_date,
			'jumlah_barang' => $jumlah_barang,
			'kba_screenmess' => $kba_screenmess,
			'kba_kerikil' => $kba_kerikil,
			'kba_benang' => $kba_benang,
			'kondisi' => $kondisi,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('pengayakan', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$nama_barang = $this->input->post('nama_barang');
		$kode_produksi = $this->input->post('kode_produksi');
		$expired_date = $this->input->post('expired_date');
		$jumlah_barang = $this->input->post('jumlah_barang');
		$kba_screenmess = $this->input->post('kba_screenmess');
		$kba_kerikil = $this->input->post('kba_kerikil');
		$kba_benang = $this->input->post('kba_benang');
		$kondisi = $this->input->post('kondisi');
		$catatan = $this->input->post('catatan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'nama_barang' => $nama_barang,
			'kode_produksi' => $kode_produksi,
			'expired_date' => $expired_date,
			'jumlah_barang' => $jumlah_barang,
			'kba_screenmess' => $kba_screenmess,
			'kba_kerikil' => $kba_kerikil,
			'kba_benang' => $kba_benang,
			'kondisi' => $kondisi,
			'catatan' => $catatan,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->where('uuid', $uuid)->update('pengayakan', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('pengayakan', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('pengayakan', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => $this->input->post('status_spv'),
			'catatan_spv'    => trim((string) $this->input->post('catatan_spv')),
			'tgl_update'	 => date('Y-m-d H:i:s')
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
		->update('pengayakan', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_prod'	  => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_multi($tanggal)
	{
		$this->db->where('DATE(date)', $tanggal)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where_in('status_produksi', ['0', ''])
		->update('pengayakan', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_prod'	  => date('Y-m-d H:i:s')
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
		->update('pengayakan', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => '1',
			'catatan_spv'    => '',
			'tgl_update'	 => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function import_config($barang = [])
	{
		$username = $this->session->userdata('username');
		$plant    = $this->session->userdata('plant');

		return [
			'table' => 'pengayakan',

			'mapping' => [
				'Tanggal'               => 'date',
				'Shift'                 => 'shift',
				'Nama Barang'           => 'nama_barang',
				'Kode Produksi'         => 'kode_produksi',
				'Expired Date'          => 'expired_date',
				'Jumlah Barang'         => 'jumlah_barang',
				'Kontaminasi Sc. Mess'  => 'kba_screenmess',
				'Kontaminasi Kerikil'   => 'kba_kerikil',
				'Kontaminasi Benang'    => 'kba_benang',
				'Kondisi Screen Ayakan' => 'kondisi',
				'Catatan'               => 'catatan',
			],

			'rules' => [
				'date'          => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'         => 'required|in_list[1,2,3]',
				'nama_barang'   => 'required',
				'kode_produksi' => 'required',
				'expired_date'  => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'jumlah_barang' => 'required',
			],

			'master' => [
				'shift'       => ['1', '2', '3'],
				'nama_barang' => $barang,
			],

			'date' => ['date', 'expired_date'],

		// Tanggal dan Shift cukup diisi di baris pertama
			'fill_down' => ['date', 'shift'],

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('pengayakan')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where('nama_barang', $r['nama_barang'])
				->where('kode_produksi', $r['kode_produksi'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, 'Lada Putih Giling', 'LPG-1112-01', '11-12-2027', 25, '', '', '', 'Baik', ''],
				['', '', 'Terigu', 'TRG-1112-02', '11-12-2027', 50, '', '', '', 'Baik', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal dan Shift cukup diisi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
				'4. Tanggal dan Expired Date: hari-bulan-tahun, contoh 11-12-2026.',
				'5. Shift dan Nama Barang: pilih dari dropdown.',
				'6. Kontaminasi dan Kondisi Screen Ayakan: isi sama seperti di form.',
				'7. Jangan mengubah atau menghapus header (baris pertama).',
			],

		// sama seperti insert()
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}
				if (isset($r['kode_produksi'])) {
					$r['kode_produksi'] = (string) $r['kode_produksi'];
				}

				foreach (['kba_screenmess', 'kba_kerikil', 'kba_benang', 'kondisi', 'catatan'] as $f) {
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
		apply_audit_filter('pengayakan_active', 'pengayakan');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('pengayakan_active pengayakan')->row();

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
		$data = $this->db->get('pengayakan_active pengayakan')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('pengayakan_active pengayakan', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('pengayakan', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('pengayakan', ['deleted_at' => null]);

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
    			(SELECT 1 FROM pengayakan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pengayakan.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('pengayakan_active pengayakan');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update, username, nama_produksi, tgl_update_prod, status_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM pengayakan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pengayakan.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('pengayakan_active pengayakan');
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

    private $column_order = [null, 'date', 'nama_barang', 'kode_produksi', 'expired_date', 'status_spv', null];
    private $column_search = ['date', 'nama_barang', 'kode_produksi', 'expired_date', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'pengayakan' : 'pengayakan_active pengayakan');
    	$this->db->select('pengayakan.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = pengayakan.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = pengayakan.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = pengayakan.nama_produksi', 'left');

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
    		$this->db->where('pengayakan.deleted_at IS NOT NULL', null, false);
    		$this->db->where('pengayakan.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM pengayakan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pengayakan.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('pengayakan');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM pengayakan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = pengayakan.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('pengayakan_active pengayakan');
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
    	$tanggal = !empty($val->date) ? (new DateTime($val->date))->format('d-m-Y') : '-';
    	$expired = !empty($val->expired_date) ? (new DateTime($val->expired_date))->format('d-m-Y') : '-';

    	$action = '<a href="' . base_url('pengayakan/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$kode = '<div style="white-space: normal; word-break: break-word; min-width: 200px; max-width: 250px;">' . html_escape($val->kode_produksi) . '</div>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama_barang),
    		$kode,
    		html_escape($expired),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? (new DateTime($val->date))->format('d-m-Y') : '-';
    	$expired = !empty($val->expired_date) ? (new DateTime($val->expired_date))->format('d-m-Y') : '-';

    	$uuid    = $val->uuid;
    	$spv_st  = (string) $val->status_spv;
    	$prod_ok = ((string) $val->status_produksi === '1');

    	$tgl_spv  = !empty($val->tgl_update) ? date('d-m-Y H:i', strtotime($val->tgl_update)) : '-';
    	$tgl_prod = !empty($val->tgl_update_prod) ? date('d-m-Y H:i', strtotime($val->tgl_update_prod)) : '-';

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
    		$action .= '<a href="' . base_url('pengayakan/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('pengayakan/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('pengayakan/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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

    	$kode = '<div style="white-space: normal; word-break: break-word; min-width: 200px; max-width: 250px;">' . html_escape($val->kode_produksi) . '</div>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama_barang),
    		$kode,
    		html_escape($expired),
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

    	$tgl_spv  = !empty($val->tgl_update) ? date('d-m-Y H:i', strtotime($val->tgl_update)) : '-';
    	$tgl_prod = !empty($val->tgl_update_prod) ? date('d-m-Y H:i', strtotime($val->tgl_update_prod)) : '-';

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
    	$expired = !empty($val->expired_date) ? (new DateTime($val->expired_date))->format('d-m-Y') : '-';

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('pengayakan/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('pengayakan/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}

    	$kode = '<div style="white-space: normal; word-break: break-word; min-width: 200px; max-width: 250px;">' . html_escape($val->kode_produksi) . '</div>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama_barang),
    		$kode,
    		html_escape($expired),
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
    	->get('pengayakan_active pengayakan')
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
    	$this->db->insert('pengayakan', $data);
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
    		'nama_barang' => $this->input->post('nama_barang'),
    		'kode_produksi' => $this->input->post('kode_produksi'),
    		'expired_date' => $this->input->post('expired_date'),
    		'jumlah_barang' => $this->input->post('jumlah_barang'),
    		'kba_screenmess' => $this->input->post('kba_screenmess'),
    		'kba_kerikil' => $this->input->post('kba_kerikil'),
    		'kba_benang' => $this->input->post('kba_benang'),
    		'kondisi' => $this->input->post('kondisi'),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('pengayakan', $data);

    	return $this->db->affected_rows() > 0;
    }

}