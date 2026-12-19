<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Ketidaksesuaian_model extends CI_Model {
	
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
				'field' => 'waktu', 
				'label' => 'Time',
				'rules' => 'required'
			],
			[
				'field' => 'nama_produk',
				'label' => 'Name of Product',
				'rules' => 'required'
			],			[
				'field' => 'ketidaksesuaian',
				'label' => 'Nonconformity',
				'rules' => 'required'
			],
			[
				'field' => 'penyebab',
				'label' => 'Causes',
				// 'rules' => 'required'
			],
			[
				'field' => 'tindakan',
				'label' => 'Corrective Action',
				// 'rules' => 'required'
			],
			[
				'field' => 'verifikasi',
				'label' => 'Verification',
				// 'rules' => 'required'
			],
			[
				'field' => 'catatan',
				'label' => 'Notes',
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
		$waktu = $this->input->post('waktu');
		$nama_produk = $this->input->post('nama_produk');
		$ketidaksesuaian = $this->input->post('ketidaksesuaian');
		$penyebab = $this->input->post('penyebab');
		$tindakan = $this->input->post('tindakan');
		$verifikasi = $this->input->post('verifikasi'); 
		$catatan = $this->input->post('catatan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'waktu' => $waktu,
			'nama_produk' => $nama_produk,
			'ketidaksesuaian' => $ketidaksesuaian,
			'penyebab' => $penyebab,
			'tindakan' => $tindakan,
			'verifikasi' => $verifikasi,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('ketidaksesuaian', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$waktu = $this->input->post('waktu');
		$nama_produk = $this->input->post('nama_produk');
		$ketidaksesuaian = $this->input->post('ketidaksesuaian');
		$penyebab = $this->input->post('penyebab');
		$tindakan = $this->input->post('tindakan');
		$verifikasi = $this->input->post('verifikasi');
		$catatan = $this->input->post('catatan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'waktu' => $waktu,
			'nama_produk' => $nama_produk,
			'ketidaksesuaian' => $ketidaksesuaian,
			'penyebab' => $penyebab,
			'tindakan' => $tindakan,
			'verifikasi' => $verifikasi,
			'catatan' => $catatan,

			'modified_at' => date("Y-m-d H:i:s") 
		);

		$this->db->where('uuid', $uuid)->update('ketidaksesuaian', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('ketidaksesuaian', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('ketidaksesuaian', [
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
		->update('ketidaksesuaian', [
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
		->update('ketidaksesuaian', [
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
		->update('ketidaksesuaian', [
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

		// nama produk dari master (sama seperti dropdown di form tambah)
		$this->load->model('produk_model');
		$produk_list = [];
		foreach ($this->produk_model->get_all() as $p) {
			if (!empty($p->nama_produk)) $produk_list[] = $p->nama_produk;
		}

		return [
			'table' => 'ketidaksesuaian',

			'mapping' => [
				'Tanggal'                => 'date',
				'Shift'                  => 'shift',
				'Jam'                    => 'waktu',
				'Nama Produk'            => 'nama_produk',
				'Uraian Ketidaksesuaian' => 'ketidaksesuaian',
				'Analisis Penyebab'      => 'penyebab',
				'Tindakan / Disposisi'   => 'tindakan',
				'Verifikasi'             => 'verifikasi',
				'Catatan'                => 'catatan',
			],

			'rules' => [
				'date'            => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'           => 'required|in_list[1,2,3]',
				'waktu'           => 'required',
				'nama_produk'     => 'required',
				'ketidaksesuaian' => 'required',
			],

			// dropdown di template
			'master' => [
				'shift'       => ['1', '2', '3'],
				'nama_produk' => $produk_list,
			],

			// tanggal: serial Excel / dd-mm-yyyy -> yyyy-mm-dd
			'date' => ['date'],
			// jam: serial Excel -> HH:MM
			'time' => ['waktu'],

			// Tanggal dan Shift boleh kosong, ikut baris di atasnya
			'fill_down' => ['date', 'shift'],

			// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('ketidaksesuaian')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where('waktu', $r['waktu'])
				->where('nama_produk', $r['nama_produk'])
				->where('ketidaksesuaian', $r['ketidaksesuaian'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, '08:30', $produk_list[0] ?? 'Nama Produk', 'Warna tidak sesuai standar', 'Bahan baku berbeda lot', 'Produk di-hold dan diperiksa ulang', 'Sudah sesuai setelah pengecekan', 'Contoh catatan (opsional)'],
				['', '', '14:15', $produk_list[0] ?? 'Nama Produk', 'Berat kurang', '', '', '', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Satu baris = satu data ketidaksesuaian.',
				'2. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Shift: pilih dari dropdown (1, 2, atau 3).',
				'3. Tanggal dan Shift boleh dikosongkan pada baris di bawahnya, otomatis ikut baris di atasnya.',
				'4. Jam diisi format jam, contoh 08:30.',
				'5. Nama Produk: pilih dari dropdown (sesuai master produk).',
				'6. Tanggal, Shift, Jam, Nama Produk, dan Uraian Ketidaksesuaian wajib diisi.',
				'7. Analisis Penyebab, Tindakan / Disposisi, Verifikasi, dan Catatan boleh dikosongkan.',
				'8. Data dengan tanggal, shift, jam, produk, dan uraian yang sama dengan data di sistem akan dilewati.',
				'9. Isi data di sheet "Data Import". Sheet ini hanya contoh.',
				'10. Jangan mengubah atau menghapus header (baris pertama).',
			],

			// sama seperti insert()
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}
				foreach (['nama_produk', 'ketidaksesuaian', 'penyebab', 'tindakan', 'verifikasi', 'catatan'] as $f) {
					$r[$f] = trim((string) ($r[$f] ?? ''));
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
		apply_audit_filter('ketidaksesuaian_active', 'ketidaksesuaian');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('ketidaksesuaian_active ketidaksesuaian')->row();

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
		$data = $this->db->get('ketidaksesuaian_active ketidaksesuaian')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('ketidaksesuaian_active ketidaksesuaian', array('uuid' => $uuid))->row();
		return $data;
	}

	// public function get_distribusi($start, $end)
	// {
	// 	return $this->db
	// 	->select('ketidaksesuaian AS nama, COUNT(*) AS jumlah')
	// 	->from('ketidaksesuaian')
	// 	->where('deleted_at IS NULL', null, false)  
	// 	->where('is_audit', 0)                   
	// 	->where('DATE(date) >=', $start)
	// 	->where('DATE(date) <=', $end)
	// 	->group_by('ketidaksesuaian')
	// 	->order_by('jumlah', 'DESC')
	// 	->get()->result_array();
	// }

	public function get_distribusi($start, $end)
	{
		// apply filter audit
		apply_audit_filter('ketidaksesuaian_active', 'k');

		return $this->db
		->select('k.ketidaksesuaian AS nama, COUNT(*) AS jumlah')  
		->from('ketidaksesuaian_active k')               
		->where('date >=', $start)                
		->where('date <=', $end)
		->group_by('k.ketidaksesuaian')
		->order_by('jumlah', 'DESC')
		->get()->result_array();
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('ketidaksesuaian', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('ketidaksesuaian', ['deleted_at' => null]);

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
    			(SELECT 1 FROM ketidaksesuaian_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = ketidaksesuaian.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('ketidaksesuaian_active ketidaksesuaian');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, username, nama_produksi, tgl_update_produksi, status_produksi, shift');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM ketidaksesuaian_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = ketidaksesuaian.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('ketidaksesuaian_active ketidaksesuaian');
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

    private $column_order = [null, 'date', 'waktu', 'shift', 'nama_produk', 'ketidaksesuaian', 'penyebab', 'status_spv', null];
    private $column_search = ['date', 'waktu', 'shift', 'nama_produk', 'ketidaksesuaian', 'penyebab', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'ketidaksesuaian' : 'ketidaksesuaian_active ketidaksesuaian');
    	$this->db->select('ketidaksesuaian.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = ketidaksesuaian.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = ketidaksesuaian.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = ketidaksesuaian.nama_produksi', 'left');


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
    		$this->db->where('ketidaksesuaian.deleted_at IS NOT NULL', null, false);
    		$this->db->where('ketidaksesuaian.is_audit', 0);
    	// filter mode audit
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM ketidaksesuaian_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = ketidaksesuaian.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('ketidaksesuaian');
    	// filter mode audit
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM ketidaksesuaian_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = ketidaksesuaian.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('ketidaksesuaian_active ketidaksesuaian');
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
    		$this->db->order_by('waktu', 'DESC');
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

    	$pukul = !empty($val->waktu) ? date('H:i', strtotime($val->waktu)) : '-';

    	$action = '<a href="' . base_url('ketidaksesuaian/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div class="text-center">' . html_escape($tanggal) . '<br><small class="text-muted">' . html_escape($pukul . ' / Shift ' . $val->shift) . '</small></div>',
    		html_escape($val->nama_produk),
    		html_escape($val->ketidaksesuaian),
    		html_escape($val->penyebab),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	$pukul = !empty($val->waktu) ? date('H:i', strtotime($val->waktu)) : '-';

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
    		$action .= '<a href="' . base_url('ketidaksesuaian/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('ketidaksesuaian/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('ketidaksesuaian/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		'<div class="text-center">' . html_escape($tanggal) . '<br><small class="text-muted">' . html_escape($pukul . ' / Shift ' . $val->shift) . '</small></div>',
    		html_escape($val->nama_produk),
    		// html_escape($val->ketidaksesuaian),
    		// html_escape($val->penyebab),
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
    	$pukul = !empty($val->waktu) ? date('H:i', strtotime($val->waktu)) : '-';

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('ketidaksesuaian/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('ketidaksesuaian/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return  [
    		$no,
    		'<div class="text-center">' . html_escape($tanggal) . '<br><small class="text-muted">' . html_escape($pukul . ' / Shift ' . $val->shift) . '</small></div>',
    		html_escape($val->nama_produk),
    		html_escape($val->ketidaksesuaian),
    		html_escape($val->penyebab),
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
    	->get('ketidaksesuaian_active ketidaksesuaian')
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

    	$this->db->insert('ketidaksesuaian', $data);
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
    		'waktu' => $this->input->post('waktu'),
    		'nama_produk' => $this->input->post('nama_produk'),
    		'ketidaksesuaian' => $this->input->post('ketidaksesuaian'),
    		'penyebab' => $this->input->post('penyebab'),
    		'tindakan' => $this->input->post('tindakan'),
    		'verifikasi' => $this->input->post('verifikasi'),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('ketidaksesuaian', $data);

    	return $this->db->affected_rows() > 0;
    }

}