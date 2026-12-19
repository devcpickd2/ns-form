<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;


class Kebersihankaryawan_model extends CI_Model {
	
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
				'field' => 'nama',
				'label' => 'Name',
				'rules' => 'required'
			], 
			[
				'field' => 'bagian',
				'label' => 'Area',
				'rules' => 'required'
			],
			[
				'field' => 'seragam',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'apron',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'tangan_kuku',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'kosmetik',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'perhiasan',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'masker',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'topi_hairnet',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'sepatu',
				'label' => 'Part of Cleanliness'
			],
			[
				'field' => 'tindakan',
				'label' => 'Corrective Action'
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
		$nama = $this->input->post('nama');
		$bagian = $this->input->post('bagian');
		$seragam = $this->input->post('seragam');
		$apron = $this->input->post('apron');
		$tangan_kuku = $this->input->post('tangan_kuku');
		$kosmetik = $this->input->post('kosmetik');
		$perhiasan = $this->input->post('perhiasan');
		$masker = $this->input->post('masker');
		$topi_hairnet = $this->input->post('topi_hairnet');
		$sepatu = $this->input->post('sepatu');
		$tindakan = $this->input->post('tindakan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'nama' => $nama,
			'bagian' => $bagian,
			'seragam' => $seragam,
			'apron' => $apron,
			'tangan_kuku' => $tangan_kuku,
			'kosmetik' => $kosmetik,
			'perhiasan' => $perhiasan,
			'masker' => $masker,
			'topi_hairnet' => $topi_hairnet,
			'sepatu' => $sepatu,
			'tindakan' => $tindakan,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		);

		$this->db->insert('kebersihan_karyawan', $data);
		return($this->db->affected_rows() > 0) ? true :false;

	}

	public function update($uuid)
	{
		$username = $this->session->userdata('username');
		$date = $this->input->post('date');
		$shift = $this->input->post('shift');
		$nama = $this->input->post('nama');
		$bagian = $this->input->post('bagian');
		$seragam = $this->input->post('seragam');
		$apron = $this->input->post('apron');
		$tangan_kuku = $this->input->post('tangan_kuku');
		$kosmetik = $this->input->post('kosmetik');
		$perhiasan = $this->input->post('perhiasan');
		$masker = $this->input->post('masker');
		$topi_hairnet = $this->input->post('topi_hairnet');
		$sepatu = $this->input->post('sepatu');
		$tindakan = $this->input->post('tindakan');
		$catatan = $this->input->post('catatan');

		$data = array(
			'username' => $username,
			'date' => $date,
			'shift' => $shift,
			'nama' => $nama,
			'bagian' => $bagian,
			'seragam' => $seragam,
			'apron' => $apron,
			'tangan_kuku' => $tangan_kuku,
			'kosmetik' => $kosmetik,
			'perhiasan' => $perhiasan,
			'masker' => $masker,
			'topi_hairnet' => $topi_hairnet,
			'sepatu' => $sepatu,
			'tindakan' => $tindakan,
			'catatan' => $catatan,

			'modified_at' => date("Y-m-d H:i:s") 
		);

		$this->db->where('uuid', $uuid)->update('kebersihan_karyawan', $data);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('kebersihan_karyawan', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('kebersihan_karyawan', [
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
		->update('kebersihan_karyawan', [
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
		->update('kebersihan_karyawan', [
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
		->update('kebersihan_karyawan', [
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

	// nilai sama seperti di form
		$status = ['ok', 'tidak oke', 'tidak dipakai'];
		$kolom  = ['seragam', 'apron', 'tangan_kuku', 'kosmetik', 'perhiasan', 'masker', 'topi_hairnet', 'sepatu'];
		$in     = 'in_list[' . implode(',', $status) . ']';

		return [
			'table' => 'kebersihan_karyawan',

			'mapping' => [
				'Tanggal'          => 'date',
				'Shift'            => 'shift',
				'Nama'             => 'nama',
				'Bagian'           => 'bagian',
				'Seragam'          => 'seragam',
				'Apron'            => 'apron',
				'Tangan dan Kuku'  => 'tangan_kuku',
				'Kosmetik'         => 'kosmetik',
				'Perhiasan'        => 'perhiasan',
				'Masker'           => 'masker',
				'Topi/Hairnet'     => 'topi_hairnet',
				'Sepatu Kerja'     => 'sepatu',
				'Tindakan Koreksi' => 'tindakan',
				'Catatan'          => 'catatan',
			],

			'rules' => [
				'date'         => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'        => 'required|in_list[1,2,3]',
				'nama'         => 'required',
				'bagian'       => 'required',
				'seragam'      => $in,
				'apron'        => $in,
				'tangan_kuku'  => $in,
				'kosmetik'     => $in,
				'perhiasan'    => $in,
				'masker'       => $in,
				'topi_hairnet' => $in,
				'sepatu'       => $in,
			],

			'master' => [
				'shift'        => ['1', '2', '3'],
				'seragam'      => $status,
				'apron'        => $status,
				'tangan_kuku'  => $status,
				'kosmetik'     => $status,
				'perhiasan'    => $status,
				'masker'       => $status,
				'topi_hairnet' => $status,
				'sepatu'       => $status,
			],

			'date' => ['date'],

		// true = sudah ada di database, baris dilewati
			'exists' => function ($r) {
				return $this->db->from('kebersihan_karyawan')
				->where('plant', $r['plant'])
				->where('DATE(date)', $r['date'])
				->where('shift', $r['shift'])
				->where('nama', $r['nama'])
				->where('is_audit', 0)
				->where('deleted_at IS NULL', null, false)
				->count_all_results() > 0;
			},

			'example' => [
				['11-12-2026', 1, 'Budi Santoso', 'Produksi', 'ok', 'ok', 'ok', 'ok', 'tidak dipakai', 'ok', 'ok', 'ok', '', ''],
				['11-12-2026', 1, 'Siti Aminah', 'Packing', 'ok', 'tidak oke', 'ok', 'ok', 'ok', 'ok', 'ok', 'ok', 'Apron diganti', ''],
			],

			'notes' => [
				'CARA MENGISI:',
				'1. Isi data di sheet "Data Import" mulai baris ke-2. Sheet ini hanya contoh dan tidak ikut diimport.',
				'2. Kolom bertanda * wajib diisi.',
				'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026.',
				'4. Shift: pilih dari dropdown (1, 2, atau 3).',
				'5. Seragam sampai Sepatu Kerja: pilih dari dropdown (ok / tidak oke / tidak dipakai). Boleh dikosongkan.',
				'6. Satu baris = satu karyawan.',
				'7. Jangan mengubah atau menghapus header (baris pertama).',
			],

		// sama seperti insert()
			'transform' => function ($r) use ($username, $plant, $kolom) {
				if (isset($r['shift']) && is_numeric($r['shift'])) {
					$r['shift'] = (string) (int) $r['shift'];
				}

			// "OK" / "Tidak Oke" dari Excel disamakan dengan nilai di form
				foreach ($kolom as $f) {
					if (isset($r[$f])) $r[$f] = strtolower(trim((string) $r[$f]));
				}

				foreach (['tindakan', 'catatan'] as $f) {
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
		apply_audit_filter('kebersihan_karyawan_active', 'kebersihan_karyawan');

		if (!empty($tanggal)) {
			$this->db->where('DATE(date)', $tanggal);
		}

		$r = $this->db->get('kebersihan_karyawan_active kebersihan_karyawan')->row();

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
		return $this->db->get('kebersihan_karyawan_active kebersihan_karyawan')->result();
	}

	public function get_by_uuid($uuid)
	{
		return $this->db->get_where('kebersihan_karyawan_active kebersihan_karyawan', array('uuid' => $uuid))->row();
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->group_start()
		->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('kebersihan_karyawan', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('kebersihan_karyawan', ['deleted_at' => null]);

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
    			(SELECT 1 FROM kebersihan_karyawan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_karyawan.uuid)", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	$this->db->order_by('date', 'ASC');
    	$query = $this->db->get('kebersihan_karyawan_active kebersihan_karyawan');
    	log_message('debug', 'Query get_by_date: ' . $this->db->last_query());
    	if ($query->num_rows() > 0) {
    		return $query->result();
    	}

    	return false;
    }

    public function get_last_verif_by_date($tanggal, $audit = false)
    {
    	$this->db->select('nama_spv, tgl_update_spv, username, date, shift, nama_produksi, status_produksi, tgl_update_produksi');
    	$this->db->where('DATE(date)', $tanggal);

    	if ($audit) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kebersihan_karyawan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_karyawan.uuid)))", NULL, FALSE);
    	}

    	$this->db->order_by('tgl_update_spv', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get('kebersihan_karyawan_active kebersihan_karyawan');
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

    private $column_order = [null, 'date', null, null, null, null, null, null, null, null, null, null, null, 'status_spv', null];

    private $column_search = [
    	'nama',
    	'bagian',
    	'seragam',
    	'apron',
    	'tangan_kuku',
    	'kosmetik',
    	'perhiasan',
    	'masker',
    	'topi_hairnet',
    	'sepatu',
    	'tindakan',
    	'status_spv'
    ];

    private function _datatables_query($tanggal = null, $search = null)
    {
    	$this->db->from($this->trash_mode ? 'kebersihan_karyawan' : 'kebersihan_karyawan_active kebersihan_karyawan');

    	$this->db->select('kebersihan_karyawan.*, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('pegawai', 'pegawai.username = kebersihan_karyawan.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = kebersihan_karyawan.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = kebersihan_karyawan.nama_produksi', 'left');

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
    		$this->db->where('kebersihan_karyawan.deleted_at IS NOT NULL', null, false);
    		$this->db->where('kebersihan_karyawan.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM kebersihan_karyawan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_karyawan.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('kebersihan_karyawan');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM kebersihan_karyawan_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = kebersihan_karyawan.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('kebersihan_karyawan_active kebersihan_karyawan');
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

    	if ($order_idx !== null && isset($this->column_order[$order_idx]) && $this->column_order[$order_idx] !== null) {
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

    public function format_simbol($val)
    {
    	if ($val == 'ok') {
    		return '✔️';
    	}

    	if ($val == 'tidak oke') {
    		return '❌';
    	}

    	return '−';
    }

    public function format_trash_row($val, $no, $options = [])
    {
    	$tanggal = !empty($val->date) ? date('d-m-Y', strtotime($val->date)) : '-';

    	$action = '<a href="' . base_url('kebersihankaryawan/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';

    	$simbol = function ($nilai) {
    		$nilai = strtolower(trim((string) $nilai));
    		if ($nilai === 'ok') {
    			return '<span class="simbol-badge is-ok" title="Oke"><i class="fas fa-check"></i></span>';
    		}
    		if ($nilai === 'tidak oke') {
    			return '<span class="simbol-badge is-out" title="Tidak Oke"><i class="fas fa-times"></i></span>';
    		}
    		if ($nilai === 'tidak dipakai') {
    			return '<span class="simbol-badge is-na" title="Tidak Dipakai"><i class="fas fa-minus"></i></span>';
    		}
    		return '<span class="split-empty">-</span>';
    	};

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama),
    		html_escape($val->bagian),
    		$simbol($val->seragam),
    		$simbol($val->apron),
    		$simbol($val->tangan_kuku),
    		$simbol($val->kosmetik),
    		$simbol($val->perhiasan),
    		$simbol($val->masker),
    		$simbol($val->topi_hairnet),
    		$simbol($val->sepatu),
    		nl2br(html_escape(!empty($val->tindakan) ? $val->tindakan : '-')),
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

		// Kolom Action
    	$audit = is_mode_audit();
		// Kolom Action
    	$action = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('kebersihankaryawan/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('kebersihankaryawan/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('kebersihankaryawan/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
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

    	$simbol = function ($nilai) {
    		$nilai = strtolower(trim((string) $nilai));
    		if ($nilai === 'ok') {
    			return '<span class="simbol-badge is-ok" title="Oke"><i class="fas fa-check"></i></span>';
    		}
    		if ($nilai === 'tidak oke') {
    			return '<span class="simbol-badge is-out" title="Tidak Oke"><i class="fas fa-times"></i></span>';
    		}
    		if ($nilai === 'tidak dipakai') {
    			return '<span class="simbol-badge is-na" title="Tidak Dipakai"><i class="fas fa-minus"></i></span>';
    		}
    		return '<span class="split-empty">-</span>';
    	};

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no,
    		html_escape($tanggal),
    		html_escape($val->nama),
    		html_escape($val->bagian),
    		$simbol($val->seragam),
    		$simbol($val->apron),
    		$simbol($val->tangan_kuku),
    		$simbol($val->kosmetik),
    		$simbol($val->perhiasan),
    		$simbol($val->masker),
    		$simbol($val->topi_hairnet),
    		$simbol($val->sepatu),
    		nl2br(html_escape(!empty($val->tindakan) ? $val->tindakan : '-')),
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
    		'<a href="' . base_url('kebersihankaryawan/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('kebersihankaryawan/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ' ;
    	}

    	$simbol = function ($nilai) {
    		$nilai = strtolower(trim((string) $nilai));
    		if ($nilai === 'ok') {
    			return '<span class="simbol-badge is-ok" title="Oke"><i class="fas fa-check"></i></span>';
    		}
    		if ($nilai === 'tidak oke') {
    			return '<span class="simbol-badge is-out" title="Tidak Oke"><i class="fas fa-times"></i></span>';
    		}
    		if ($nilai === 'tidak dipakai') {
    			return '<span class="simbol-badge is-na" title="Tidak Dipakai"><i class="fas fa-minus"></i></span>';
    		}
    		return '<span class="split-empty">-</span>';
    	};

    	$nama_input = $val->nama_input ?? '-';

    	return [
    		$no, 
    		html_escape($tanggal),
    		html_escape($val->nama),
    		html_escape($val->bagian),
    		$simbol($val->seragam),
    		$simbol($val->apron),
    		$simbol($val->tangan_kuku),
    		$simbol($val->kosmetik),
    		$simbol($val->perhiasan),
    		$simbol($val->masker),
    		$simbol($val->topi_hairnet),
    		$simbol($val->sepatu),
    		nl2br(html_escape(!empty($val->tindakan) ? $val->tindakan : '-')),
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
    	->get('kebersihan_karyawan_active kebersihan_karyawan')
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

    	$data['tindakan'] = '';
    	$data['catatan'] = '';
		// Reset status untuk proses verifikasi audit.

    	$this->db->insert('kebersihan_karyawan', $data);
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
    		'nama' => $this->input->post('nama'),
    		'bagian' => $this->input->post('bagian'),
    		'seragam' => $this->input->post('seragam'),
    		'apron' => $this->input->post('apron'),
    		'tangan_kuku' => $this->input->post('tangan_kuku'),
    		'kosmetik' => $this->input->post('kosmetik'),
    		'perhiasan' => $this->input->post('perhiasan'),
    		'masker' => $this->input->post('masker'),
    		'topi_hairnet' => $this->input->post('topi_hairnet'),
    		'sepatu' => $this->input->post('sepatu'),
    		'tindakan' => $this->input->post('tindakan'),
    		'catatan' => $this->input->post('catatan')
    	];

    	$this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->update('kebersihan_karyawan', $data);

    	return $this->db->affected_rows() > 0;
    }

}