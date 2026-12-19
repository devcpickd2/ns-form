<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Kontaminasi_model extends CI_Model {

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
				'field' => 'time',
				'label' => 'Time',
				'rules' => 'required'
			], 
			[
				'field' => 'jenis_kontaminasi', 
				'label' => 'Type of Contamination'
			],
			[
				'field' => 'bukti',
				'label' => 'Evidence',
				'rules' => 'callback_file_check'
			],
			[
				'field' => 'nama_produk',
				'label' => 'Name of Code'
			],
			[
				'field' => 'kode_produksi',
				'label' => 'Product Code'
			],
			[
				'field' => 'tahapan',
				'label' => 'Step'
			],
			[
				'field' => 'jumlah_temuan',
				'label' => 'Amount of Contamination'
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

	public function insert($file_name)
	{
		$uuid = Uuid::uuid4()->toString();
		$username = $this->session->userdata('username');
		$plant = $this->session->userdata('plant');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$time = $this->input->post('time');
		$jenis_kontaminasi = $this->input->post('jenis_kontaminasi');
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$jumlah_temuan = $this->input->post('jumlah_temuan');
		$tahapan = $this->input->post('tahapan');
		$keterangan = $this->input->post('keterangan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'time' => $time,
			'jenis_kontaminasi' => $jenis_kontaminasi,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'jumlah_temuan' => $jumlah_temuan,
			'tahapan' => $tahapan,
			'keterangan' => $keterangan,
			'catatan' => $catatan,
			'bukti' => $file_name,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		return ($this->db->insert('kontaminasi', $data)) ? true : false; 
	}

	public function update($uuid, $file_name)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$time = $this->input->post('time');
		$jenis_kontaminasi = $this->input->post('jenis_kontaminasi');
		$nama_produk = $this->input->post('nama_produk');
		$kode_produksi = $this->input->post('kode_produksi');
		$jumlah_temuan = $this->input->post('jumlah_temuan');
		$tahapan = $this->input->post('tahapan');
		$keterangan = $this->input->post('keterangan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'time' => $time,
			'jenis_kontaminasi' => $jenis_kontaminasi,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'jumlah_temuan' => $jumlah_temuan,
			'tahapan' => $tahapan,
			'keterangan' => $keterangan,
			'catatan' => $catatan, 
			'bukti' => $file_name,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->where('uuid', $uuid)->update('kontaminasi', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('kontaminasi', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('kontaminasi', [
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
		->update('kontaminasi', [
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
		->update('kontaminasi', [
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
		->update('kontaminasi', [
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

	// nama produk dari master produk (sama seperti dropdown di form)
		$nama_produk = [];
		foreach ($this->produk_model->get_all() as $p) {
			if (trim((string) $p->nama_produk) !== '') $nama_produk[] = $p->nama_produk;
		}
		$nama_produk = array_values(array_unique($nama_produk));

		return [
			'table' => 'kontaminasi',

			'mapping' => [
				'Tanggal'           => 'date',
				'Shift'             => 'shift',
				'Pukul'             => 'time',
				'Nama Produk'       => 'nama_produk',
				'Kode Produksi'     => 'kode_produksi',
				'Jenis Kontaminasi' => 'jenis_kontaminasi',
				'Jumlah Temuan'     => 'jumlah_temuan',
				'Bukti'             => 'bukti',
				'Tahapan'           => 'tahapan',
				'Keterangan'        => 'keterangan',
				'Catatan'           => 'catatan',
			],

			'rules' => [
				'date'          => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'         => 'required|in_list[1,2,3]',
				'time'          => 'required|regex_match[/^\d{2}:\d{2}$/]',
				'jumlah_temuan' => 'is_natural',
			],

			'master' => [
				'shift'       => ['1', '2', '3'],
				'nama_produk' => $nama_produk,
			],

			'date' => ['date'],
			'time' => ['time'],

		// gambar yang ditempel di kolom Bukti disimpan ke uploads/ (resize 800px, jpg)
			'image' => ['field' => 'bukti', 'dir' => FCPATH . 'uploads/'],

		// Tanggal dan Shift cukup diisi di baris pertama
			'fill_down' => ['date', 'shift'],

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('kontaminasi')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where("TIME_FORMAT(`time`, '%H:%i') =", $r['time'])
				->where('jenis_kontaminasi', $r['jenis_kontaminasi'])
				->where('kode_produksi', $r['kode_produksi'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, '08:00', $nama_produk[0] ?? 'Lada Putih Bubuk 100 g', 'LPB-1112-01', 'Rambut', 1, '', 'Pengemasan', '', ''],
				['', '', '10:30', $nama_produk[1] ?? ($nama_produk[0] ?? 'Merica Bubuk 50 g'), 'MRB-1112-02', 'Plastik', 2, '', 'Pengayakan', 'Ditemukan di ayakan', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal dan Shift cukup diisi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
				'4. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Pukul: jam:menit 24 jam, contoh 08:00.',
				'5. Shift dan Nama Produk: pilih dari dropdown.',
				'6. Bukti (opsional): tempel foto di kolom Bukti pada baris yang sama. Gunakan Insert > Pictures > Place Over Cells, bukan Place in Cell. Hanya gambar, PDF tidak bisa diimport.',
				'7. Jumlah Temuan: angka bulat. Kode Produksi, Jenis Kontaminasi, Tahapan, Keterangan, dan Catatan boleh dikosongkan.',
				'8. Satu baris = satu temuan.',
				'9. Jangan mengubah atau menghapus header (baris pertama).',
			],

		// sama seperti insert()
			'transform' => function ($r) use ($username, $plant) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}
				if (isset($r['kode_produksi'])) {
					$r['kode_produksi'] = (string) $r['kode_produksi'];
				}
				foreach (['nama_produk', 'kode_produksi', 'jenis_kontaminasi', 'tahapan', 'keterangan', 'catatan'] as $f) {
					if (!isset($r[$f])) $r[$f] = '';
				}
				if (!isset($r['jumlah_temuan'])) $r['jumlah_temuan'] = 0;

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
		apply_audit_filter('kontaminasi_active', 'kontaminasi');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('kontaminasi_active kontaminasi')->row();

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
		$data = $this->db->get('kontaminasi_active kontaminasi')->result();
		return $data;
	}

	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('kontaminasi_active kontaminasi', array('uuid' => $uuid))->row();
		return $data;
	}

	public function get_temuan_per_hari($bulan = null, $tahun = null)
	{
		$bulan = $bulan ?: (int) date('n');
		$tahun = $tahun ?: (int) date('Y');
		$this->db->select("
			DATE(date) as tanggal,
			SUM(jumlah_temuan) as jumlah_temuan,
			GROUP_CONCAT(DISTINCT nama_produk SEPARATOR ', ') as nama_produk,
			GROUP_CONCAT(DISTINCT jenis_kontaminasi SEPARATOR ', ') as jenis_kontaminasi
			");
		$this->db->from("kontaminasi_active kontaminasi");
		apply_audit_filter('kontaminasi_active', 'kontaminasi');
		$this->db->where('MONTH(date)', $bulan);
		$this->db->where('YEAR(date)', $tahun);
		$this->db->group_by("DATE(date)");
		$this->db->order_by("DATE(date)", "ASC");

		return $this->db->get()->result_array();
	}


	public function get_latest_temuan_bulan_ini() {
		$this->db->select('jenis_kontaminasi, nama_produk, kode_produksi, jumlah_temuan');
		$this->db->from('kontaminasi_active kontaminasi');
		apply_audit_filter('kontaminasi_active', 'kontaminasi');
		$this->db->where('date >=', date('Y-m-01'));
		$this->db->where('date <=', date('Y-m-t'));
		$this->db->order_by('date', 'DESC');
		$this->db->limit(10);

		return $this->db->get()->result_array();
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('kontaminasi', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('kontaminasi', ['deleted_at' => null]);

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
    			(SELECT 1 FROM kontaminasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kontaminasi.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}
    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('kontaminasi_active kontaminasi');

    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());

    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, date, username, shift, nama_produksi, tgl_update_produksi, status_produksi');
    	$this->db->where('DATE(date)', $tanggal);
    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kontaminasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kontaminasi.uuid)))", NULL, FALSE);
    	}
    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('kontaminasi_active kontaminasi');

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

    private $column_order = [null, 'date', 'jenis_kontaminasi', null, 'kode_produksi', 'status_spv', null];
    private $column_search = ['date', 'jenis_kontaminasi', 'nama_produk', 'kode_produksi', 'status_spv'];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'kontaminasi' : 'kontaminasi_active kontaminasi');
    	$this->db->select('kontaminasi.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = kontaminasi.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = kontaminasi.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = kontaminasi.nama_produksi', 'left');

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
    		$this->db->where('kontaminasi.deleted_at IS NOT NULL', null, false);
    		$this->db->where('kontaminasi.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kontaminasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kontaminasi.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('kontaminasi');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kontaminasi_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kontaminasi.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('kontaminasi_active kontaminasi');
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

    	if (!empty($val->bukti)) {
    		$url_bukti = base_url('uploads/' . $val->bukti);
    		$ext       = strtolower(pathinfo($val->bukti, PATHINFO_EXTENSION));

    		if ($ext === 'pdf') {
    			$isi_thumb = '<i class="fas fa-file-pdf"></i>';
    		} else {
    			$isi_thumb = '<img src="' . $url_bukti . '" alt="Bukti Temuan" loading="lazy">';
    		}

    		$bukti = '<a href="' . $url_bukti . '" target="_blank" class="thumb-file" title="Lihat bukti">' . $isi_thumb . '</a>';
    	} else {
    		$bukti = '<span class="split-empty">-</span>';
    	}

    	$jenis = trim((string) $val->jenis_kontaminasi) !== ''
    	? '<span class="nilai-pill is-out" style="white-space:normal;"><i class="fas fa-exclamation-triangle mr-1"></i>' . html_escape($val->jenis_kontaminasi) . '</span>'
    	: '<span class="split-empty">-</span>';

    	$action = '<a href="' . base_url('kontaminasi/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		$jenis,
    		$bukti,
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	if (!empty($val->bukti)) {
    		$url_bukti = base_url('uploads/' . $val->bukti);
    		$ext       = strtolower(pathinfo($val->bukti, PATHINFO_EXTENSION));

    		if ($ext === 'pdf') {
    			$isi_thumb = '<i class="fas fa-file-pdf"></i>';
    		} else {
    			$isi_thumb = '<img src="' . $url_bukti . '" alt="Bukti Temuan" loading="lazy">';
    		}

    		$bukti = '<a href="' . $url_bukti . '" target="_blank" class="thumb-file" title="Lihat bukti">' . $isi_thumb . '</a>';
    	} else {
    		$bukti = '<span class="split-empty">-</span>';
    	}

    	$jenis = trim((string) $val->jenis_kontaminasi) !== ''
    	? '<span class="nilai-pill is-out pill-wrap"><i class="fas fa-exclamation-triangle mr-1"></i>' . html_escape($val->jenis_kontaminasi) . '</span>' : '<span class="split-empty">-</span>';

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
    	$action = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('kontaminasi/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('kontaminasi/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('kontaminasi/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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
    		$jenis,
    		$bukti,
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		html_escape($nama_input),
    		$status,
    		$action
    	];
    }

    public function format_audit_datatable_row($val, $no, $options = [])
    {
    	if (!empty($val->bukti)) {
    		$url_bukti = base_url('uploads/' . $val->bukti);
    		$ext       = strtolower(pathinfo($val->bukti, PATHINFO_EXTENSION));

    		if ($ext === 'pdf') {
    			$isi_thumb = '<i class="fas fa-file-pdf"></i>';
    		} else {
    			$isi_thumb = '<img src="' . $url_bukti . '" alt="Bukti Temuan" loading="lazy">';
    		}

    		$bukti = '<a href="' . $url_bukti . '" target="_blank" class="thumb-file" title="Lihat bukti">' . $isi_thumb . '</a>';
    	} else {
    		$bukti = '<span class="split-empty">-</span>';
    	}

    	$jenis = trim((string) $val->jenis_kontaminasi) !== ''
    	? '<span class="nilai-pill is-out" style="white-space:normal;"><i class="fas fa-exclamation-triangle mr-1"></i>' . html_escape($val->jenis_kontaminasi) . '</span>'
    	: '<span class="split-empty">-</span>';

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

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('kontaminasi/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('kontaminasi/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		html_escape($tanggal),
    		$jenis,
    		$bukti,
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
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
    	->get('kontaminasi_active kontaminasi')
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
    	$this->db->insert('kontaminasi', $data);
    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid, $file_name)
    {
    	$data = [
    		'date' => $this->input->post('date'),
    		'shift' => $this->input->post('shift'),
    		'time' => $this->input->post('time'),
    		'jenis_kontaminasi' => $this->input->post('jenis_kontaminasi'),
    		'nama_produk' => $this->input->post('nama_produk'),
    		'kode_produksi' => $this->input->post('kode_produksi'),
    		'jumlah_temuan' => $this->input->post('jumlah_temuan'),
    		'tahapan' => $this->input->post('tahapan'),
    		'keterangan' => $this->input->post('keterangan'),
    		'catatan' => $this->input->post('catatan'),
    		'bukti' => $file_name,
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('kontaminasi', $data);

    	return $this->db->affected_rows() > 0;
    }


}