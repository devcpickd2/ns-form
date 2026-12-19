<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Traceability_model extends CI_Model
{
	public $is_audit = 0;
	public $tanggal = '';

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_form($id)
	{
		return $this->db
		->where('id', $id)
		->get('form')
		->row(); 
	}

	// =====================================================================
	// MIXING
	// =====================================================================

	public function count_traceability($nama_produk = '', $kode_produksi = '', $search = '', $is_lada = false) 
	{
		if ($is_lada) {
			$this->db->select("COUNT(DISTINCT REPLACE(LOWER(lada.kode_produksi), ' ', '')) AS total", FALSE);
			$this->db->from('lada_active lada');
			$this->filter_audit('lada_active', 'lada');
			$this->filter_kode('lada.kode_produksi', $kode_produksi, false);
			$this->filter_tanggal('lada.date');
			if ($search !== '') {
				$this->db->group_start();
				$this->add_loose_like('lada.kode_produksi', $search);
				$this->db->group_end();
			}

			$row = $this->db->get()->row();
			return (int) ($row->total ?? 0);
		}

		$this->db->select("COUNT(*) AS total", FALSE);
		$this->db->from('mixing_active mixing');
		$this->db->join('produk', 'produk.uuid = mixing.nama_produk', 'left');
		$this->filter_audit('mixing_active', 'mixing');
		$this->filter_kode('mixing.kode_produksi', $kode_produksi, false);
		$this->filter_tanggal('mixing.date');

		if ($nama_produk !== '') {
			$this->add_loose_like('produk.nama_produk', $nama_produk);
		}

		if ($search !== '') {
			$this->db->group_start();
			$this->add_loose_like('produk.nama_produk', $search);
			$this->db->or_where("REPLACE(LOWER(mixing.kode_produksi), ' ', '') LIKE", '%' . strtolower(preg_replace('/\s+/', '', $search)) . '%');
			$this->db->group_end();
		}

		$this->db->group_by('mixing.nama_produk');
		$this->db->group_by("REPLACE(LOWER(mixing.kode_produksi), ' ', '')", FALSE);
		$query = $this->db->get();

		return $query ? $query->num_rows() : 0;
	}

	public function get_traceability_page($nama_produk = '', $kode_produksi = '', $search = '', $start = 0, $length = 10, $is_lada = false) 
	{
		$start = max(0, (int) $start);
		$length = (int) $length;

		if ($length <= 0) {
			$length = 10;
		}

		if ($is_lada) {
			$this->db->select("'' AS produk_uuid, 'Lada' AS nama_produk, MIN(lada.kode_produksi) AS kode_produksi", FALSE);
			$this->db->from('lada_active lada');
			$this->filter_audit('lada_active', 'lada');
			$this->filter_kode('lada.kode_produksi', $kode_produksi, false);
			$this->filter_tanggal('lada.date');

			if ($search !== '') {
				$this->add_loose_like('lada.kode_produksi', $search);
			}

			$this->db->group_by("REPLACE(LOWER(lada.kode_produksi), ' ', '')", FALSE);
			$this->db->order_by('MAX(lada.date) DESC, MAX(lada.id) DESC', '', FALSE);
			$this->db->limit($length, $start);
			$query = $this->db->get();
			return $query ? $query->result_array() : [];
		}

		$this->db->select("mixing.nama_produk AS produk_uuid, MIN(produk.nama_produk) AS nama_produk, MIN(mixing.kode_produksi) AS kode_produksi", FALSE);
		$this->db->from('mixing_active mixing');
		$this->filter_audit('mixing_active', 'mixing');
		$this->filter_kode('mixing.kode_produksi', $kode_produksi, false);
		$this->filter_tanggal('mixing.date');
		$this->db->join('produk', 'produk.uuid = mixing.nama_produk', 'left');

		if ($nama_produk !== '') {
			$this->add_loose_like('produk.nama_produk', $nama_produk);
		}

		if ($search !== '') {
			$this->db->group_start();
			$this->add_loose_like('produk.nama_produk', $search);
			$this->db->or_where("REPLACE(LOWER(mixing.kode_produksi), ' ', '') LIKE", '%' . strtolower(preg_replace('/\s+/', '', $search)) . '%');
			$this->db->group_end();
		}

		$this->db->group_by('mixing.nama_produk');
		$this->db->group_by("REPLACE(LOWER(mixing.kode_produksi), ' ', '')", FALSE);
		$this->db->order_by('MAX(mixing.date) DESC, MAX(mixing.id) DESC', '', FALSE);
		$this->db->limit($length, $start);
		$query = $this->db->get();

		return $query ? $query->result_array() : [];
	}

	protected function mixing_filters($nama_produk, $kode_produksi, $exact = false, $produk_uuid = '')
	{
		$this->db->from('mixing_active mixing');
		$this->filter_audit('mixing_active', 'mixing');
		$this->db->join('produk', 'produk.uuid = mixing.nama_produk', 'left');
		$this->db->join('plant', 'plant.uuid = mixing.plant', 'left');
		$this->filter_kode('mixing.kode_produksi', $kode_produksi, $exact);
		$this->filter_tanggal('mixing.date');

		if ($produk_uuid !== '') {
			// halaman pagination: produk sudah dipastikan lewat UUID
			$this->db->where('mixing.nama_produk', $produk_uuid);
		} elseif ($nama_produk !== '' && $kode_produksi !== '') {
			$this->add_loose_like('produk.nama_produk', $nama_produk);
		}
	}

	// Daftar kombinasi UNIK (produk + kode produksi), yang terbaru di urutan pertama.
	// Kode sama tapi produk beda = entri terpisah (halaman terpisah).
	public function list_kode_mixing($nama_produk = '', $kode_produksi = '')
	{
		if (!$this->db->table_exists('mixing_active')) {
			return [];
		}

		$this->db->select('mixing.nama_produk AS produk_uuid, MIN(produk.nama_produk) AS nama_produk, MIN(mixing.kode_produksi) AS kode_produksi', FALSE);
		$this->mixing_filters($nama_produk, $kode_produksi, false);
		$this->db->group_by('mixing.nama_produk');
		$this->db->group_by("REPLACE(LOWER(mixing.kode_produksi), ' ', '')", FALSE);
		$this->db->order_by('MAX(mixing.date) DESC, MAX(mixing.id) DESC', '', FALSE);

		$query = $this->db->get();
		return $query ? $query->result_array() : [];
	}

	// Semua baris mixing untuk 1 kode (atau pencarian longgar jika $exact = false)
	public function search_mixing($nama_produk = '', $kode_produksi = '', $exact = false, $produk_uuid = '')
	{
		if (!$this->db->table_exists('mixing_active')) {
			log_message('error', 'Traceability: tabel "mixing" tidak ditemukan.');
			return [];
		}

		// mixing.nama_produk & mixing.plant adalah UUID -> wajib JOIN
		$this->db->select('mixing.*, produk.nama_produk AS nama_produk_display, plant.plant AS plant_display');
		$this->mixing_filters($nama_produk, $kode_produksi, $exact, $produk_uuid);

		$this->db->order_by('mixing.date', 'DESC');
		$this->db->order_by('mixing.id', 'DESC');
		$query = $this->db->get();

		if (!$query) {
			$error = $this->db->error();
			log_message('error', 'TRACEABILITY DB ERROR: ' . ($error['message'] ?? 'Unknown error'));
			return [];
		}

		$results = [];
		foreach ($query->result_array() as $row) {
			$results[] = [
				'id' => $row['id'] ?? '',
				'uuid' => $row['uuid'] ?? '',
				'username' => $row['username'] ?? '',
				'plant' => $row['plant_display'] ?? ($row['plant'] ?? ''),
				'date' => $row['date'] ?? '',
				'produk_uuid' => $row['nama_produk'] ?? '',
				'shift' => $row['shift'] ?? '',
				'nama_produk' => $row['nama_produk_display'] ?? ($row['nama_produk'] ?? ''),
				'kode_produksi' => $row['kode_produksi'] ?? '',
				'raw_mat' => $this->decode_json($row['raw_mat'] ?? ''),
				'premix' => $this->decode_json($row['premix'] ?? ''),
				'hasil_mixing' => $row['hasil_mixing'] ?? '',
				'waktu_mulai_mixing' => $row['waktu_mulai_mixing'] ?? '',
				'waktu_selesai_mixing' => $row['waktu_selesai_mixing'] ?? '',
			];
		}
		return $results;
	}

	// LADA
	public function list_kode_lada($kode_produksi = '')
	{
		if (!$this->db->table_exists('lada_active')) {
			return [];
		}

		$this->db->select("'' AS produk_uuid, 'Lada' AS nama_produk, MIN(lada.kode_produksi) AS kode_produksi", FALSE);
		$this->db->from('lada_active lada');
		$this->filter_audit('lada_active', 'lada');
		$this->filter_kode('lada.kode_produksi', $kode_produksi, false);
		$this->filter_tanggal('lada.date');
		$this->db->group_by("REPLACE(LOWER(lada.kode_produksi), ' ', '')", FALSE);
		$this->db->order_by('MAX(lada.date) DESC, MAX(lada.id) DESC', '', FALSE);

		$query = $this->db->get();
		return $query ? $query->result_array() : [];
	}

	public function search_lada($kode_produksi = '', $exact = false)
	{
		if (!$this->db->table_exists('lada_active')) {
			log_message('error', 'TRACEABILITY: tabel "lada" tidak ditemukan.');
			return [];
		}

		$this->db->select('*');
		$this->db->from('lada_active lada');
		$this->filter_audit('lada_active', 'lada');
		$this->filter_kode('lada.kode_produksi', $kode_produksi, $exact);
		$this->filter_tanggal('lada.date');
		$this->db->order_by('lada.date', 'DESC');
		$this->db->order_by('lada.id', 'DESC');

		$query = $this->db->get();
		if (!$query) {
			$error = $this->db->error();
			log_message('error', 'TRACEABILITY LADA DB ERROR: ' . ($error['message'] ?? 'Unknown error'));
			return [];
		}

		$results = [];
		foreach ($query->result_array() as $row) {
			$results[] = [
				'id'            => $row['id'] ?? '',
				'uuid'          => $row['uuid'] ?? '',
				'username'      => $row['username'] ?? '',
				'plant'         => $row['plant'] ?? '',
				'date'          => $row['date'] ?? '',
				'shift'         => $row['shift'] ?? '',
				'pukul'         => $row['pukul'] ?? '',
				'nama_produk'   => $row['nama_produk'] ?? 'Lada',
				'kode_produksi' => $row['kode_produksi'] ?? '',
				'suhu_produk'   => $row['suhu_produk'] ?? '',
				'hasil_giling'  => $row['hasil_giling'] ?? '',
				'kadar_air'     => $row['kadar_air'] ?? '',
				'keterangan'    => $row['keterangan'] ?? '',
				'is_lada'       => true
			];
		}
		return $results;
	}

	// PENGAYAKAN
	// Dipakai untuk pencarian Lada: 1 query untuk SEMUA kode_produksi unik
	public function get_pengayakan_batch_by_kode(array $kode_list)
	{
		$kode_list = $this->unique_strings($kode_list);
		if (empty($kode_list) || !$this->db->table_exists('pengayakan_active')) {
			return [];
		}

		$this->db->select('id, date, shift, nama_barang, kode_produksi, expired_date, jumlah_barang, kba_screenmess, kba_kerikil, kba_benang');
		$this->db->from('pengayakan_active pengayakan');
		$this->filter_audit('pengayakan_active', 'pengayakan');

		foreach ($kode_list as $i => $kode) {
			$normalized = strtolower(preg_replace('/\s+/', '', $kode));
			$condition = "REPLACE(LOWER(kode_produksi), ' ', '') LIKE " . $this->db->escape('%' . $normalized . '%');
			$group = $i === 0 ? 'group_start' : 'or_group_start';
			$this->db->$group();
			$this->db->where($condition, NULL, FALSE);
			$this->db->group_end();
		}

		$this->db->order_by('date', 'DESC');
		$this->db->order_by('id', 'DESC');

		$query = $this->db->get();
		return $query ? $query->result_array() : [];
	}

	// Dipakai untuk pencarian Mixing (berdasarkan raw_mat): 1 query untuk
	// SEMUA pasangan (nama, kode) unik
	public function get_pengayakan_batch_by_pairs(array $pairs)
	{
		$unique = [];
		foreach ($pairs as $pair) {
			$nama = trim((string) ($pair['nama'] ?? ''));
			$kode = trim((string) ($pair['kode'] ?? ''));
			if ($nama === '' || $kode === '') {
				continue;
			}
			$key = strtolower($nama) . '|' . strtolower($kode);
			$unique[$key] = [
				'nama' => strtolower(preg_replace('/\s+/', '', $nama)),
				'kode' => strtolower(preg_replace('/\s+/', '', $kode)),
			];
		}
		$unique = array_values($unique);

		if (empty($unique) || !$this->db->table_exists('pengayakan_active')) {
			return [];
		}

		$this->db->select('id, date, shift, nama_barang, kode_produksi, expired_date, jumlah_barang, kba_screenmess, kba_kerikil, kba_benang');
		$this->db->from('pengayakan_active pengayakan');
		$this->filter_audit('pengayakan_active', 'pengayakan');

		foreach ($unique as $i => $pair) {
			$group = $i === 0 ? 'group_start' : 'or_group_start';
			$this->db->$group();
			$this->db->where("REPLACE(LOWER(TRIM(nama_barang)), ' ', '') =", $pair['nama']);
			$this->db->where("REPLACE(LOWER(TRIM(kode_produksi)), ' ', '') =", $pair['kode']);
			$this->db->group_end();
		}

		$this->db->order_by('date', 'DESC');
		$this->db->order_by('id', 'DESC');

		$query = $this->db->get();
		return $query ? $query->result_array() : [];
	}

	// =====================================================================
	// TABEL YANG DIFILTER BERDASARKAN kode_produksi
	// =====================================================================

	public function get_pengemasan_batch(array $kode_list)
	{
		return $this->fetch_by_kode_in('pengemasan_active pengemasan', $kode_list, ['date' => 'ASC', 'shift' => 'ASC', 'waktu' => 'ASC']);
	}

	public function get_metal_batch(array $kode_list)
	{
		return $this->fetch_by_kode_in('metal_active metal', $kode_list, ['date_metal' => 'ASC', 'shift' => 'ASC', 'time' => 'ASC']);
	}

	public function get_verifikasi_mt_batch(array $kode_list)
	{
		return $this->fetch_by_kode_in('verifikasi_mt_active verifikasi_mt', $kode_list, ['date' => 'ASC', 'shift' => 'ASC']);
	}

	public function get_kontaminasi_batch(array $kode_list)
	{
		return $this->fetch_by_kode_in('kontaminasi_active kontaminasi', $kode_list, ['date' => 'ASC', 'shift' => 'ASC', 'time' => 'ASC']);
	}

	public function get_release_packing_batch(array $kode_list)
	{
		return $this->fetch_by_kode_in('release_packing_active release_packing', $kode_list, ['date' => 'ASC']);
	}

	protected function fetch_by_kode_in($table, array $kode_list, array $order = [])
	{
		$kode_list = $this->unique_strings($kode_list);
		$table_name = strtok($table, ' ');
		$alias = trim(substr($table, strlen($table_name)));

		if (empty($kode_list) || !$this->db->table_exists($table_name)) {
			return [];
		}

		$this->filter_audit($table_name, $alias);
		$this->db->where_in($alias . '.kode_produksi', $kode_list);

		foreach ($order as $col => $dir) {
			$this->db->order_by($alias . '.' . $col, $dir);
		}

		return $this->db->get($table)->result_array();
	}

	// SUHU
	public function get_suhu_by_dates(array $dates)
	{
		$dates = $this->unique_strings(array_map(function ($d) {
			return $d ? date('Y-m-d', strtotime($d)) : '';
		}, $dates));

		if (empty($dates) || !$this->db->table_exists('suhu_active')) {
			return [];
		}

		$escaped = array_map(function ($d) { return $this->db->escape($d); }, $dates);
		$this->db->where('DATE(date) IN (' . implode(',', $escaped) . ')', NULL, FALSE);
		$this->filter_audit('suhu_active', 'suhu');
		$this->db->order_by('date', 'ASC');
		$this->db->order_by('shift', 'ASC');
		$this->db->order_by('pukul', 'ASC');
		$this->db->order_by('id', 'ASC');

		$query = $this->db->get('suhu_active suhu');
		if (!$query) {
			return [];
		}

		$results = [];
		foreach ($query->result_array() as $row) {
			$lokasi = $this->decode_json($row['lokasi'] ?? '');
			$date_key = !empty($row['date']) ? date('Y-m-d', strtotime($row['date'])) : '';
			foreach ($lokasi as $item) {
				if (!is_array($item)) {
					continue;
				}
				$results[] = [
					'id'       => $row['id'] ?? '',
					'date'     => $row['date'] ?? '',
					'date_key' => $date_key,
					'shift'    => $row['shift'] ?? '',
					'pukul'    => $row['pukul'] ?? '',
					'area'     => $item['nama'] ?? '',
					'suhu'     => $item['suhu'] ?? '',
					'rh'       => $item['rh'] ?? ''
				];
			}
		}
		return $results;
	}

	public function get_suhu_by_date_range($start_date = '', $end_date = '')
	{
		if ($start_date === '' || $end_date === '' || !$this->db->table_exists('suhu_active')) {
			return [];
		}

		$start_date = date('Y-m-d', strtotime($start_date));
		$end_date   = date('Y-m-d', strtotime($end_date));

		$this->db->where('DATE(date) >=', $start_date);
		$this->db->where('DATE(date) <=', $end_date);
		$this->filter_audit('suhu_active', 'suhu');
		$this->db->order_by('date', 'ASC');
		$this->db->order_by('shift', 'ASC');
		$this->db->order_by('pukul', 'ASC');
		$this->db->order_by('id', 'ASC');

		$query = $this->db->get('suhu_active suhu');
		if (!$query) {
			return [];
		}

		$results = [];
		foreach ($query->result_array() as $row) {
			$lokasi = $this->decode_json($row['lokasi'] ?? '');
			foreach ($lokasi as $item) {
				if (!is_array($item)) {
					continue;
				}
				$results[] = [
					'id'    => $row['id'] ?? '',
					'date'  => $row['date'] ?? '',
					'shift' => $row['shift'] ?? '',
					'pukul' => $row['pukul'] ?? '',
					'area'  => $item['nama'] ?? '',
					'suhu'  => $item['suhu'] ?? '',
					'rh'    => $item['rh'] ?? ''
				];
			}
		}
		return $results;
	}

	// =====================================================================
	// TABEL YANG DIFILTER BERDASARKAN date (+ shift)
	// =====================================================================

	public function get_kebersihan_ruang_by_dates(array $dates)
	{
		$dates = $this->unique_strings($dates);
		if (empty($dates) || !$this->db->table_exists('kebersihan_ruang_active')) {
			return [];
		}
		$this->filter_audit('kebersihan_ruang_active', 'kebersihan_ruang');
		return $this->db
		->select('id, date, shift, lokasi, detail')
		->from('kebersihan_ruang_active kebersihan_ruang')
		->where_in('date', $dates)
		->order_by('shift', 'ASC')
		->order_by('id', 'ASC')
		->get()
		->result_array();
	}

	public function get_kondisi_kerja_by_dates(array $dates)
	{
		$dates = $this->unique_strings($dates);
		if (empty($dates) || !$this->db->table_exists('kondisi_kerja_active')) {
			return [];
		}
		$this->filter_audit('kondisi_kerja_active', 'kondisi_kerja');
		return $this->db
		->where_in('date', $dates)
		->order_by('shift', 'ASC')
		->order_by('waktu', 'ASC')
		->get('kondisi_kerja_active kondisi_kerja')
		->result_array();
	}

	public function get_kebersihan_karyawan_by_dates(array $dates)
	{
		$dates = $this->unique_strings($dates);
		if (empty($dates) || !$this->db->table_exists('kebersihan_karyawan_active')) {
			return [];
		}
		$this->filter_audit('kebersihan_karyawan_active', 'kebersihan_karyawan');
		return $this->db
		->where_in('date', $dates)
		->order_by('shift', 'ASC')
		->order_by('nama', 'ASC')
		->get('kebersihan_karyawan_active kebersihan_karyawan')
		->result_array();
	}

	public function get_kebersihan_peralatan_by_dates(array $dates)
	{
		$dates = $this->unique_strings($dates);

		if (empty($dates) || !$this->db->table_exists('kebersihan_peralatan_active')) {
			return [];
		}

		$this->db->where_in('date', $dates);
		$this->filter_audit('kebersihan_peralatan_active', 'kebersihan_peralatan');
		$this->db->order_by('date', 'ASC');
		$this->db->order_by('shift', 'ASC');
		$this->db->order_by('id', 'ASC');

		$query = $this->db->get('kebersihan_peralatan_active kebersihan_peralatan');

		return $query ? $query->result_array() : [];
	}

	// =====================================================================
	// HELPER
	// =====================================================================
	
	// Normal: hanya is_audit = 0.
	// Audit : salinan audit + data asli yang belum punya salinan (dihubungkan lewat source_uuid).
	protected function filter_audit($table, $alias)
	{
		if (!$this->is_audit) {
			$this->db->where("{$alias}.is_audit", 0);
			return;
		}
		$this->db->where(
			"({$alias}.is_audit = 1 OR ({$alias}.is_audit = 0 AND NOT EXISTS (
			SELECT 1 FROM {$table} a2
			WHERE a2.is_audit = 1 AND a2.source_uuid = {$alias}.uuid)))",
			NULL,
			FALSE
		);
	}

	protected function unique_strings(array $values)
	{
		return array_values(array_unique(array_filter($values, function ($v) {
			return $v !== null && $v !== '';
		})));
	}

	protected function unique_pairs(array $pairs)
	{
		$seen = [];
		$out = [];
		foreach ($pairs as $pair) {
			$date = $pair['date'] ?? '';
			$shift = $pair['shift'] ?? '';
			if ($date === '') {
				continue;
			}
			$key = $date . '|' . $shift;
			if (isset($seen[$key])) {
				continue;
			}
			$seen[$key] = true;
			$out[] = ['date' => $date, 'shift' => $shift];
		}
		return $out;
	}

	// Cari kata yang hampir sama
	protected function add_loose_like($column, $value)
	{
		$normalized = strtolower(preg_replace('/\s+/', '', $value));
		$condition = "REPLACE(LOWER({$column}), ' ', '') LIKE " . $this->db->escape('%' . $normalized . '%');
		$this->db->where($condition, NULL, FALSE);
	}

	protected function normalize_kode($value)
	{
		return strtolower(preg_replace('/\s+/', '', (string) $value));
	}

	// $exact = true -> cocok persis (dinormalisasi), false -> LIKE longgar
	protected function filter_kode($column, $kode, $exact = false)
	{
		if ($kode === '') {
			return;
		}
		if ($exact) {
			$this->db->where(
				"REPLACE(LOWER({$column}), ' ', '') = " . $this->db->escape($this->normalize_kode($kode)),
				NULL,
				FALSE
			);
		} else {
			$this->add_loose_like($column, $kode);
		}
	}

	protected function filter_tanggal($column)
	{
		if ($this->tanggal === '' || !strtotime($this->tanggal)) {
			return;
		}
		$ymd = date('Y-m-d', strtotime($this->tanggal));
		$this->db->where(
			"COALESCE(DATE({$column}), STR_TO_DATE({$column}, '%d-%m-%Y')) = " . $this->db->escape($ymd),
			NULL,
			FALSE
		);
	}

	protected function decode_json($value)
	{
		if ($value === null || $value === '') {
			return [];
		}
		if (is_array($value)) {
			return $value;
		}
		$decoded = json_decode($value, true);
		if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
			return [];
		}
		return $decoded;
	}
}	