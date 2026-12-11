<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Metal_model extends CI_Model {
	
	public function rules()
	{
		return[
			[
				'field' => 'date_metal',
				'label' => 'Date',
				'rules' => 'required'
			],
			[
				'field' => 'shift',
				'label' => 'Shift',
				'rules' => 'required'
			], 
			[  
				'field' => 'time', 
				'label' => 'Time',
				'rules' => 'required'
			], 
			[
				'field' => 'nama_produk',
				'label' => 'Produk Name',
				'rules' => 'required'
			],
			[
				'field' => 'kode_produksi',
				'label' => 'Product Code',
				'rules' => 'required'
			],
			[
				'field' => 'no_program',
				'label' => 'Program Number',
				'rules' => 'required'
			],
			[
				'field' => 'std_fe',
				'label' => 'STD Fe',
				'rules' => 'required'
			],
			[ 
				'field' => 'std_nonfe',
				'label' => 'STD Non Fe',
				'rules' => 'required'
			],
			[
				'field' => 'std_sus316',
				'label' => 'STD SUS 316',
				'rules' => 'required'
			],
			[
				'field' => 'fe_d',
				'label' => 'First'
			],
			[
				'field' => 'nonfe_d',
				'label' => 'First'
			],
			[
				'field' => 'sus_d',
				'label' => 'Last'
			],
			[
				'field' => 'fe_t',
				'label' => 'First'
			],
			[
				'field' => 'nonfe_t',
				'label' => 'First'
			],
			[
				'field' => 'sus_t',
				'label' => 'Last'
			],
			[
				'field' => 'fe_b',
				'label' => 'First'
			],
			[
				'field' => 'nonfe_b',
				'label' => 'First'
			],
			[
				'field' => 'sus_b',
				'label' => 'Last'
			],
			[
				'field' => 'keterangan',
				'label' => 'Notes'
			],
			[
				'field' => 'catatan_metal',
				'label' => 'Notes'
			]
		];
	}

	public function insert()
	{
		$uuid = Uuid::uuid4()->toString();
		$username = $this->session->userdata('username');
		$plant = $this->session->userdata('plant');
		$date_metal = $this->input->post('date_metal');
		$shift = $this->input->post('shift');
		$time = $this->input->post('time');
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$no_program = $this->input->post('no_program');
		$std_fe = $this->input->post('std_fe');
		$std_nonfe = $this->input->post('std_nonfe');
		$std_sus316 = $this->input->post('std_sus316');
		$fe_d = $this->input->post('fe_d');
		$nonfe_d = $this->input->post('nonfe_d');
		$sus_d = $this->input->post('sus_d');
		$fe_t = $this->input->post('fe_t');
		$nonfe_t = $this->input->post('nonfe_t');
		$sus_t = $this->input->post('sus_t');
		$fe_b = $this->input->post('fe_b');
		$nonfe_b = $this->input->post('nonfe_b');
		$sus_b = $this->input->post('sus_b');
		$keterangan = $this->input->post('keterangan');
		$catatan_metal = $this->input->post('catatan_metal');

		$data = array(
			'uuid' => $uuid,
			'username_1' => $username,
			'plant' => $plant,
			'date_metal' => $date_metal,
			'shift' => $shift,
			'time' => $time,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'no_program' => $no_program,
			'std_fe' => $std_fe,
			'std_nonfe' => $std_nonfe,
			'std_sus316' => $std_sus316,
			'fe_d' => $fe_d,
			'nonfe_d' => $nonfe_d,
			'sus_d' => $sus_d,
			'fe_t' => $fe_t,
			'nonfe_t' => $nonfe_t,
			'sus_t' => $sus_t,
			'fe_b' => $fe_b,
			'nonfe_b' => $nonfe_b,
			'sus_b' => $sus_b,
			'keterangan' => $keterangan,
			'catatan_metal' => $catatan_metal,
			'status_produksi_false' => '0',
			'status_spv_false' => '0',
			'status_produksi' => '0',
			'nama_produksi_metal'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('metal', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username= $this->session->userdata('username');
		$date_metal = $this->input->post('date_metal');
		$shift = $this->input->post('shift');
		$time = $this->input->post('time');
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$no_program = $this->input->post('no_program');
		$std_fe = $this->input->post('std_fe');
		$std_nonfe = $this->input->post('std_nonfe');
		$std_sus316 = $this->input->post('std_sus316');
		$fe_d = $this->input->post('fe_d');
		$nonfe_d = $this->input->post('nonfe_d');
		$sus_d = $this->input->post('sus_d');
		$fe_t = $this->input->post('fe_t');
		$nonfe_t = $this->input->post('nonfe_t');
		$sus_t = $this->input->post('sus_t');
		$fe_b = $this->input->post('fe_b');
		$nonfe_b = $this->input->post('nonfe_b');
		$sus_b = $this->input->post('sus_b');
		$keterangan = $this->input->post('keterangan');
		$catatan_metal = $this->input->post('catatan_metal');

		$data = array(
			'username_1' => $username,
			'date_metal' => $date_metal,
			'shift' => $shift,
			'time' => $time,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'no_program' => $no_program,
			'std_fe' => $std_fe,
			'std_nonfe' => $std_nonfe,
			'std_sus316' => $std_sus316,
			'fe_d' => $fe_d,
			'nonfe_d' => $nonfe_d,
			'sus_d' => $sus_d,
			'fe_t' => $fe_t,
			'nonfe_t' => $nonfe_t,
			'sus_t' => $sus_t,
			'fe_b' => $fe_b,
			'nonfe_b' => $nonfe_b,
			'sus_b' => $sus_b,
			'keterangan' => $keterangan,
			'catatan_metal' => $catatan_metal,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->where('uuid', $uuid)->update('metal', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('metal', ['status_spv' => '0', 'catatan_spv' => '']); 
		return $ok;

	}

	public function verifikasi_update($uuid)
	{
		$this->db->where('uuid', $uuid)
		->where('status_produksi', '1')
		->where_in('status_spv', ['0', ''])
		->update('metal', [
			'nama_spv_metal'       => $this->session->userdata('username'),
			'status_spv'     	   => $this->input->post('status_spv'),
			'catatan_spv'    	   => trim((string) $this->input->post('catatan_spv')),
			'tgl_update_spv_metal' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_produksi($uuid)
	{
		$this->db->where('uuid', $uuid)
		->where_in('status_produksi', ['0', ''])
		->update('metal', [
			'status_produksi'     		=> '1',
			'nama_produksi_metal'       => $this->session->userdata('username'),
			'tgl_update_produksi_metal'	=> date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_multi($tanggal)
	{
		$this->db->where('DATE(date_metal)', $tanggal)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where_in('status_produksi', ['0', ''])
		->update('metal', [
			'status_produksi'     => '1',
			'nama_produksi_metal'       => $this->session->userdata('username'),
			'tgl_update_produksi_metal'	  => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function verifikasi_multi($tanggal)
	{
		$this->db->where('DATE(date_metal)', $tanggal)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where('status_produksi', '1')
		->where_in('status_spv', ['0', ''])
		->update('metal', [
			'nama_spv_metal'       => $this->session->userdata('username'),
			'status_spv'     => '1',
			'catatan_spv'    => '',
			'tgl_update_spv_metal'	 => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function get_summary($tanggal = null)
	{
		$this->db->select("COUNT(*) AS total, SUM(status_produksi = '1') AS approved, SUM(status_spv = '1') AS verified", false);
		$this->db->where('is_audit', 0);

		if (!empty($tanggal)) {
			$this->db->where('DATE(date_metal)', $tanggal);
		}

		$r = $this->db->get('metal_active metal')->row();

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
		$data = $this->db->get('metal_active metal')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('metal_active metal', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('metal', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('metal', ['deleted_at' => null]);

    	return $this->db->affected_rows() > 0;
    }

    public function get_by_date($tanggal, $audit = false) 
    {
    	if (empty($tanggal)) {
    		return false;
    	}
    	$this->db->where('DATE(date_metal)', $tanggal);
    	if ($audit) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM metal_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = metal.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}
    	$this->db->order_by('date_metal', 'ASC');
    	$query = $this->db->get('metal_active metal');

    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());

    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv_metal, tgl_update_spv_metal, date_metal, shift, username_1, username_2, std_fe,std_nonfe,std_sus316, nama_produksi_metal, status_spv, status_produksi, nama_produksi_metal, tgl_update_produksi_metal');
    	$this->db->where('DATE(date_metal)', $tanggal);
    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM metal_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = metal.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv_metal', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('metal_active metal');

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

    private $column_order = [null, 'date_metal', 'time', 'nama_produk', 'kode_produksi', null, null, null, 'status_spv', null];
    private $column_search = ['date_metal', 'time', 'nama_produk', 'kode_produksi', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'metal' : 'metal_active metal');
    	$this->db->select('metal.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = metal.username_1', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = metal.nama_spv_metal', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = metal.nama_produksi_metal', 'left');

    	if (!empty($tanggal)) {
    		$this->db->where('DATE(date_metal)', $tanggal);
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
    		$this->db->where('metal.deleted_at IS NOT NULL', null, false);
    		$this->db->where('metal.is_audit', 0);
    	} elseif ($this->audit_mode) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM metal_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = metal.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('metal');
    	} elseif ($this->audit_mode) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM metal_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = metal.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('metal_active metal');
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
    		$this->db->where('DATE(date_metal)', $tanggal);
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
    		$this->db->order_by('date_metal', 'DESC');
    		$this->db->order_by('time', 'DESC');
    		$this->db->order_by('modified_at', 'DESC');
    	}
    	if ((int) $length !== -1) {
    		$this->db->limit((int) $length, (int) $start);
    	}
    	return $this->db->get()->result();
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date_metal);
    	$tanggal = $datetime->format('d-m-Y');

    	$timing = new DateTime($val->time);
    	$pukul = $timing->format('H:i');

    	$logam = function ($prefix) use ($val) {
    		$posisi = ['d' => 'Depan', 't' => 'Tengah', 'b' => 'Belakang'];
    		$ok = true;
    		$tooltip = [];
    		foreach ($posisi as $kode => $nama) {
    			$terdeteksi = ($val->{$prefix . '_' . $kode} === 'terdeteksi');
    			$ok = $ok && $terdeteksi;
    			$tooltip[] = $nama . ': ' . ($terdeteksi ? 'Terdeteksi' : 'Tidak terdeteksi');
    		}
    		return '<span class="simbol-badge ' . ($ok ? 'is-ok' : 'is-out') . '" title="' . html_escape(implode(' | ', $tooltip)) . '">'
    		. '<i class="fas fa-' . ($ok ? 'check' : 'times') . '"></i></span>';
    	};

    	$fe    = $logam('fe');     
    	$nonfe = $logam('nonfe');  
    	$sus   = $logam('sus');    

    	$action = '<a href="' . base_url('metal/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($pukul),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		$fe,
    		$nonfe,
    		$sus,
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date_metal);
    	$tanggal = $datetime->format('d-m-Y');

    	$timing = new DateTime($val->time);
    	$pukul = $timing->format('H:i');

    	$logam = function ($prefix) use ($val) {
    		$posisi = ['d' => 'Depan', 't' => 'Tengah', 'b' => 'Belakang'];
    		$ok = true;
    		$tooltip = [];
    		foreach ($posisi as $kode => $nama) {
    			$terdeteksi = ($val->{$prefix . '_' . $kode} === 'terdeteksi');
    			$ok = $ok && $terdeteksi;
    			$tooltip[] = $nama . ': ' . ($terdeteksi ? 'Terdeteksi' : 'Tidak terdeteksi');
    		}
    		return '<span class="simbol-badge ' . ($ok ? 'is-ok' : 'is-out') . '" title="' . html_escape(implode(' | ', $tooltip)) . '">'
    		. '<i class="fas fa-' . ($ok ? 'check' : 'times') . '"></i></span>';
    	};

    	$fe    = $logam('fe');     
    	$nonfe = $logam('nonfe');  
    	$sus   = $logam('sus');    

    	$uuid    = $val->uuid;
    	$spv_st  = (string) $val->status_spv;
    	$prod_ok = ((string) $val->status_produksi === '1');

    	$tgl_spv  = !empty($val->tgl_update_spv_metal) ? date('d-m-Y H:i', strtotime($val->tgl_update_spv_metal)) : '-';
    	$tgl_prod = !empty($val->tgl_update_produksi_metal) ? date('d-m-Y H:i', strtotime($val->tgl_update_produksi_metal)) : '-';

    	// kolom status (data detail dibawa lewat data-*)
    	if ($spv_st === '1' || $spv_st === '2') {
    		$cls = $spv_st === '1' ? 'badge-success' : 'badge-danger';
    		$lbl = $spv_st === '1' ? 'Diverifikasi' : 'Revisi';
    		$spv = '<a href="#" class="badge ' . $cls . ' btn-modal" data-type="detail_spv"'
    		. ' data-uuid="' . $uuid . '"'
    		. ' data-status="' . $lbl . '"'
    		. ' data-nama="' . html_escape($val->nama_spv_lengkap ?? $val->nama_spv_metal ?? '') . '"'
    		. ' data-tgl="' . $tgl_spv . '"'
    		. ' data-catatan="' . html_escape($val->catatan_spv ?? '') . '">SPV: ' . $lbl . '</a>';
    	} else {
    		$spv = '<span class="badge badge-secondary">SPV: Belum Diverifikasi</span>';
    	}

    	$prod = $prod_ok
    	? '<a href="#" class="badge badge-success btn-modal" data-type="detail_produksi"'
    	. ' data-uuid="' . $uuid . '"'
    	. ' data-status="Disetujui"'
    	. ' data-nama="' . html_escape($val->nama_produksi_lengkap ?? $val->nama_produksi_metal ?? '') . '"'
    	. ' data-tgl="' . $tgl_prod . '">Produksi: Disetujui</a>'
    	: '<span class="badge badge-secondary">Produksi: Belum Disetujui</span>';

    	$status = $prod . '<br>' . $spv;

		// Kolom Action
    	$action = '';
    	if (can_access('can access edit button') && (string)$spv_st !== '1') {
    		$action .= '<a href="' . base_url('metal/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('metal/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('metal/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		html_escape($pukul),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		$fe,
    		$nonfe,
    		$sus,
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

    	$tgl_spv  = !empty($val->tgl_update_spv_metal) ? date('d-m-Y H:i', strtotime($val->tgl_update_spv_metal)) : '-';
    	$tgl_prod = !empty($val->tgl_update_produksi_metal) ? date('d-m-Y H:i', strtotime($val->tgl_update_produksi_metal)) : '-';

    	if ($spv_st === '1' || $spv_st === '2') {
    		$cls = $spv_st === '1' ? 'badge-success' : 'badge-danger';
    		$lbl = $spv_st === '1' ? 'Diverifikasi' : 'Revisi';
    		$spv = '<a href="#" class="badge ' . $cls . ' btn-modal" data-type="detail_spv"'
    		. ' data-uuid="' . $uuid . '"'
    		. ' data-status="' . $lbl . '"'
    		. ' data-nama="' . html_escape($val->nama_spv_lengkap ?? $val->nama_spv_metal ?? '') . '"'
    		. ' data-tgl="' . $tgl_spv . '"'
    		. ' data-catatan="' . html_escape($val->catatan_spv ?? '') . '">SPV: ' . $lbl . '</a>';
    	} else {
    		$spv = '<span class="badge badge-secondary">SPV: Belum Diverifikasi</span>';
    	}

    	$prod = $prod_ok
    	? '<a href="#" class="badge badge-success btn-modal" data-type="detail_produksi"'
    	. ' data-uuid="' . $uuid . '"'
    	. ' data-status="Disetujui"'
    	. ' data-nama="' . html_escape($val->nama_produksi_lengkap ?? $val->nama_produksi_metal ?? '') . '"'
    	. ' data-tgl="' . $tgl_prod . '">Produksi: Disetujui</a>'
    	: '<span class="badge badge-secondary">Produksi: Belum Disetujui</span>';

    	$html_status = $prod . '<br>' . $spv;

    	$logam = function ($prefix) use ($val) {
    		$posisi = ['d' => 'Depan', 't' => 'Tengah', 'b' => 'Belakang'];
    		$ok = true;
    		$tooltip = [];
    		foreach ($posisi as $kode => $nama) {
    			$terdeteksi = ($val->{$prefix . '_' . $kode} === 'terdeteksi');
    			$ok = $ok && $terdeteksi;
    			$tooltip[] = $nama . ': ' . ($terdeteksi ? 'Terdeteksi' : 'Tidak terdeteksi');
    		}
    		return '<span class="simbol-badge ' . ($ok ? 'is-ok' : 'is-out') . '" title="' . html_escape(implode(' | ', $tooltip)) . '">'
    		. '<i class="fas fa-' . ($ok ? 'check' : 'times') . '"></i></span>';
    	};

    	$fe    = $logam('fe');     
    	$nonfe = $logam('nonfe');  
    	$sus   = $logam('sus');    

    	$datetime = new DateTime($val->date_metal);
    	$tanggal = $datetime->format('d-m-Y');
    	$timing = new DateTime($val->time);
    	$pukul = $timing->format('H:i');

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('metal/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('metal/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($pukul),
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		$fe,
    		$nonfe,
    		$sus,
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
    	->get('metal_active metal')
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

    	$this->db->insert('metal', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid)
    {
    	$data = [
    		'date_metal' => $this->input->post('date_metal'),
    		'shift' => $this->input->post('shift'),
    		'time' => $this->input->post('time'),
    		'nama_produk' => $this->input->post('nama_produk'),
    		'kode_produksi' => $this->input->post('kode_produksi'),
    		'no_program' => $this->input->post('no_program'),
    		'std_fe' => $this->input->post('std_fe'),
    		'std_nonfe' => $this->input->post('std_nonfe'),
    		'std_sus316' => $this->input->post('std_sus316'),
    		'fe_d' => $this->input->post('fe_d') ? 'terdeteksi' : null,
    		'nonfe_d' => $this->input->post('nonfe_d') ? 'terdeteksi' : null,
    		'sus_d' => $this->input->post('sus_d') ? 'terdeteksi' : null,
    		'fe_t' => $this->input->post('fe_t') ? 'terdeteksi' : null,
    		'nonfe_t' => $this->input->post('nonfe_t') ? 'terdeteksi' : null,
    		'sus_t' => $this->input->post('sus_t') ? 'terdeteksi' : null,
    		'fe_b' => $this->input->post('fe_b') ? 'terdeteksi' : null,
    		'nonfe_b' => $this->input->post('nonfe_b') ? 'terdeteksi' : null,
    		'sus_b' => $this->input->post('sus_b') ? 'terdeteksi' : null,
    		'keterangan' => $this->input->post('keterangan'),
    		'catatan_metal' => $this->input->post('catatan_metal')
    	];

    	$this->db->where('uuid', $uuid);
    	$this->db->where('is_audit', 1);
    	$this->db->update('metal', $data);

    	return $this->db->affected_rows() > 0;
    }

}