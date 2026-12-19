<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Traceability extends CI_Controller
{
	protected $explores = [
		4 => [
			'controller'  => 'kebersihankaryawan',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		15 => [
			'controller'  => 'kebersihanperalatan',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date']
		],
		5 => [
			'controller'  => 'kondisikerja',
			'method'      => 'cetak',  
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		7 => [
			'controller'  => 'kebersihanruang',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		8 => [
			'controller'  => 'produksi',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'produk_uuid' => 'produk_uuid']
		],
		9 => [
			'controller'  => 'lada',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		10 => [
			'controller'  => 'pengemasan',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		11 => [
			'controller'  => 'metal',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		14 => [
			'controller'  => 'suhu',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		20 => [
			'controller'  => 'releasepacking',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		23 => [
			'controller'  => 'pengayakan',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		13 => [
			'controller'  => 'kontaminasi',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		],
		21 => [
			'controller'  => 'verifikasimagnet',
			'method'      => 'cetak',
			'method_http' => 'post',
			'params'      => ['tanggal' => 'date', 'id' => 'id']
		]
	];

	// Jika jumlah kode produksi unik LEBIH DARI angka ini -> pagination (1 kode per halaman)
	protected $kode_threshold = 1;

	public $is_audit = 0;
	protected $base = 'traceability';

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Traceability_model');

		// MODE AUDIT: halaman biasa langsung menampilkan data audit
		if (is_mode_audit()) {
			$this->is_audit = 1;
		}

		$this->Traceability_model->is_audit = $this->is_audit;
	}

	public function index()
	{
		$this->render_index([]);
	}

	public function search()
	{
		$nama_produk = trim((string) $this->input->get('nama_produk', TRUE));
		$kode_produksi = trim((string) $this->input->get('kode_produksi', TRUE));
		$tanggal = trim((string) $this->input->get('tanggal', TRUE));

		if ($nama_produk === '' && $kode_produksi === '' && $tanggal === '') {
			redirect($this->base);
			return;
		}

		if ($nama_produk !== '' && $kode_produksi === '') {
			$this->render_index([
				'nama_produk'   => $nama_produk,
				'kode_produksi' => '',
				'tanggal'       => $tanggal,
				'error_message' => 'Kode Produksi wajib diisi apabila pencarian menggunakan Nama Produk.'
			]);
			return;
		}

		$this->render_index([
			'nama_produk'   => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'tanggal'       => $tanggal,
			'search_mode'   => TRUE
		]);
	}
	
	private function render_index(array $overrides)
	{
		$data = array_merge([
			'results'       => [],
			'nama_produk'   => '',
			'kode_produksi' => '',
			'tanggal'       => '',
			'error_message' => '',
			'search_mode'   => FALSE,
			'active_nav'    => 'traceability',
			'base'          => $this->base,
			'is_audit'      => $this->is_audit
		], $overrides);

		$this->load->view('partials/head', $data);
		$this->load->view('traceability/index', $data);
		$this->load->view('partials/footer');
	}

	public function ajax_list()
	{
		$draw = (int) $this->input->post('draw');
		$start = (int) $this->input->post('start');
		$length = (int) $this->input->post('length');

		$nama_produk = trim((string) $this->input->post('nama_produk', TRUE));
		$kode_produksi = trim((string) $this->input->post('kode_produksi', TRUE));
		$tanggal = trim((string) $this->input->post('tanggal', TRUE));
		$this->Traceability_model->tanggal = $tanggal;

		$search_data = $this->input->post('search');
		$search = '';

		if (is_array($search_data) && isset($search_data['value'])) {
			$search = trim($search_data['value']);
		}

		$is_lada = $nama_produk !== '' && stripos($nama_produk, 'lada') !== false;

	// =========================================================
	// TOTAL DATA
	// =========================================================

		$records_total = $this->Traceability_model->count_traceability(
			$nama_produk,
			$kode_produksi,
			'',
			$is_lada
		);

	// =========================================================
	// TOTAL DATA SETELAH SEARCH
	// =========================================================

		$records_filtered = $this->Traceability_model->count_traceability(
			$nama_produk,
			$kode_produksi,
			$search,
			$is_lada
		);

	// =========================================================
	// AMBIL DATA SESUAI HALAMAN
	// =========================================================

		$groups = $this->Traceability_model->get_traceability_page(
			$nama_produk,
			$kode_produksi,
			$search,
			$start,
			$length,
			$is_lada
		);

		$results = [];

		foreach ($groups as $group) {

			if ($is_lada) {
				$rows = $this->Traceability_model->search_lada(
					$group['kode_produksi'],
					TRUE
				);
			} else {
				$rows = $this->Traceability_model->search_mixing(
					$nama_produk,
					$group['kode_produksi'],
					TRUE,
					$group['produk_uuid']
				);
			}

			if (empty($rows)) {
				continue;
			}

			$this->attach_form_info(
				$rows,
				$is_lada ? 9 : 8
			);

			$this->attach_related_data(
				$rows,
				$is_lada
			);

			foreach ($rows as $row) {
				$results[] = $row;
			}
		}

	// =========================================================
	// FORMAT DATA DATATABLES
	// =========================================================

		$data = [];

		foreach ($results as $result) {

			$data[] = [
				'card' => $this->load->view(
					'traceability/card',
					[
						'result' => $result,
						'is_lada' => $is_lada,
						'base'    => $this->base,
						'nama_produk'   => $nama_produk,
						'kode_produksi' => $kode_produksi,
						'tanggal'       => $tanggal
					],
					TRUE
				)
			];
		}

		echo json_encode([
			'draw'            => $draw,
			'recordsTotal'    => $records_total,
			'recordsFiltered' => $records_filtered,
			'data'             => $data
		]);
	}
	
	// =====================================================================
	// Data terkait diambil lewat query BATCH (1 query per tabel).
	// =====================================================================

	private function attach_related_data(array &$results, $is_lada)
	{
		$key_fields = $is_lada ? ['kode_produksi'] : ['nama_produk', 'kode_produksi'];

		$this->attach_pengayakan($results, $is_lada);
		$this->attach_simple_related($results, $key_fields);
		$this->attach_metal($results, $key_fields);
		$this->attach_kebersihan_ruang($results);
		$this->attach_kondisi_kerja($results);
		$this->attach_kebersihan_karyawan($results);
		$this->attach_kebersihan_peralatan($results);

		// Form Suhu hanya ditampilkan untuk pencarian non-Lada
		if (!$is_lada) {
			$this->attach_suhu($results);
		}
	}

	private function attach_form_info(array &$results, $form_id)
	{
		$form = $this->Traceability_model->get_form($form_id);
		$explore = $this->explores[$form_id] ?? null;
		if (!$form || !$explore) {
			return;
		}

		$nomor_dokumen = $form->nomor_dokumen;
		if (!empty($form->nomor_revisi)) {
			$nomor_dokumen .= '/' . $form->nomor_revisi;
		}
		foreach ($results as &$result) {
			$result['form_id'] = $form->id;
			$result['no_dokumen'] = $nomor_dokumen;
			$result['nama_dokumen'] = $form->nama_form;
			$result['explore_controller'] = $explore['controller'];
			$result['explore_method'] = $explore['method'];
			$result['explore_method_http'] = $explore['method_http'];
			$result['explore_params'] = $explore['params'];
		}
		unset($result);
	}

	private function attach_pengayakan(array &$results, $is_lada)
	{
		$pengayakan_explore = $this->explores[23];

		if ($is_lada) {
			$rows = $this->Traceability_model->get_pengayakan_batch_by_kode(
				array_column($results, 'kode_produksi')
			);
			foreach ($results as &$result) {
				$kode_norm = strtolower(preg_replace('/\s+/', '', $result['kode_produksi'] ?? ''));
				$result['pengayakan'] = array_values(array_filter($rows, function ($row) use ($kode_norm) {
					if ($kode_norm === '') {
						return false;
					}
					$row_norm = strtolower(preg_replace('/\s+/', '', $row['kode_produksi'] ?? ''));
					return strpos($row_norm, $kode_norm) !== false;
				}));
			}
			unset($result);
		} else {
			$pairs = [];
			foreach ($results as $result) {
				foreach (($result['raw_mat'] ?? []) as $item) {
					if (is_array($item)) {
						$pairs[] = ['nama' => $item['nama'] ?? '', 'kode' => $item['kode'] ?? ''];
					}
				}
			}
			$rows = $this->Traceability_model->get_pengayakan_batch_by_pairs($pairs);

			foreach ($results as &$result) {
				$wanted = [];
				foreach (($result['raw_mat'] ?? []) as $item) {
					if (!is_array($item)) {
						continue;
					}
					$nama = strtolower(preg_replace('/\s+/', '', trim((string) ($item['nama'] ?? ''))));
					$kode = strtolower(preg_replace('/\s+/', '', trim((string) ($item['kode'] ?? ''))));
					if ($nama !== '' && $kode !== '') {
						$wanted[$nama . '|' . $kode] = true;
					}
				}

				$matched = [];
				$seen_id = [];
				foreach ($rows as $row) {
					$id = $row['id'] ?? null;
					if ($id === null || isset($seen_id[$id])) {
						continue;
					}
					$row_nama = strtolower(preg_replace('/\s+/', '', trim((string) ($row['nama_barang'] ?? ''))));
					$row_kode = strtolower(preg_replace('/\s+/', '', trim((string) ($row['kode_produksi'] ?? ''))));
					if (isset($wanted[$row_nama . '|' . $row_kode])) {
						$seen_id[$id] = true;
						$matched[] = $row;
					}
				}
				$result['pengayakan'] = $matched;
			}
			unset($result);
		}

		foreach ($results as &$result) {
			foreach ($result['pengayakan'] as &$pengayakan) {
				$pengayakan['explore_controller'] = $pengayakan_explore['controller'];
				$pengayakan['explore_method'] = $pengayakan_explore['method'];
				$pengayakan['explore_method_http'] = $pengayakan_explore['method_http'];
				$pengayakan['explore_params'] = $pengayakan_explore['params'];
			}
			unset($pengayakan);
		}
		unset($result);
	}

	private function attach_simple_related(array &$results, array $key_fields)
	{
		$kode_list = array_column($results, 'kode_produksi');

		$pengemasan  = $this->group_rows($this->Traceability_model->get_pengemasan_batch($kode_list), $key_fields);
		$verifikasi  = $this->group_rows($this->Traceability_model->get_verifikasi_mt_batch($kode_list), $key_fields);
		$kontaminasi = $this->group_rows($this->Traceability_model->get_kontaminasi_batch($kode_list), $key_fields);
		$release     = $this->group_rows($this->Traceability_model->get_release_packing_batch($kode_list), $key_fields);

		foreach ($results as &$result) {
			$mk = $this->row_key($result, $key_fields);
			$result['pengemasan']      = $pengemasan[$mk] ?? [];
			$result['verifikasi_mt']   = $verifikasi[$mk] ?? [];
			$result['kontaminasi']     = $kontaminasi[$mk] ?? [];
			$result['release_packing'] = $release[$mk] ?? [];
		}
		unset($result);
	}

	private function attach_metal(array &$results, array $key_fields)
	{
		$rows = $this->Traceability_model->get_metal_batch(array_column($results, 'kode_produksi'));
		$grouped = $this->group_rows($rows, $key_fields);

		foreach ($results as &$result) {
			$mk = $this->row_key($result, $key_fields);
			$result['metal'] = array_map([$this, 'normalize_metal_row'], $grouped[$mk] ?? []);
		}
		unset($result);
	}

	private function normalize_metal_row(array $row)
	{
		return [
			'id'            => $row['id'] ?? '',
			'date_metal'    => $row['date_metal'] ?? '',
			'shift'         => $row['shift'] ?? '',
			'time'          => $row['time'] ?? '',
			'nama_produk'   => $row['nama_produk'] ?? '',
			'kode_produksi' => $row['kode_produksi'] ?? '',
			'no_program'    => $row['no_program'] ?? '',

			'std_fe'        => $row['std_fe'] ?? '',
			'std_nonfe'     => $row['std_nonfe'] ?? '',
			'std_sus316'    => $row['std_sus316'] ?? '',

			'fe_d'          => $row['fe_d'] ?? '',
			'nonfe_d'       => $row['nonfe_d'] ?? '',
			'sus_d'         => $row['sus_d'] ?? '',

			'fe_t'          => $row['fe_t'] ?? '',
			'nonfe_t'       => $row['nonfe_t'] ?? '',
			'sus_t'         => $row['sus_t'] ?? '',

			'fe_b'          => $row['fe_b'] ?? '',
			'nonfe_b'       => $row['nonfe_b'] ?? '',
			'sus_b'         => $row['sus_b'] ?? ''
		];
	}

	private function attach_suhu(array &$results)
	{
		$suhu_explore = $this->explores[14] ?? null;
		$start = trim((string) $this->input->get('tanggal_mulai', true));
		$end   = trim((string) $this->input->get('tanggal_akhir', true));

		if ($start !== '' && $end !== '') {
			$range_rows = $this->Traceability_model->get_suhu_by_date_range($start, $end);
			foreach ($results as &$result) {
				$result['suhu_start_date'] = $start;
				$result['suhu_end_date'] = $end;
				$result['suhu'] = $this->with_suhu_explore($range_rows, $suhu_explore);
			}
			unset($result);
			return;
		}

		$dates = array_values(array_unique(array_filter(array_column($results, 'date'))));
		$rows = $this->Traceability_model->get_suhu_by_dates($dates);

		$by_date = [];
		foreach ($rows as $row) {
			$by_date[$row['date_key']][] = $row;
		}

		foreach ($results as &$result) {
			$date_key = !empty($result['date']) ? date('Y-m-d', strtotime($result['date'])) : '';
			$result['suhu_start_date'] = $result['date'] ?? '';
			$result['suhu_end_date'] = $result['date'] ?? '';
			$result['suhu'] = $this->with_suhu_explore($by_date[$date_key] ?? [], $suhu_explore);
		}
		unset($result);
	}

	private function with_suhu_explore(array $rows, $suhu_explore)
	{
		if (!$suhu_explore) {
			return $rows;
		}
		foreach ($rows as &$row) {
			$row['explore_controller'] = $suhu_explore['controller'];
			$row['explore_method'] = $suhu_explore['method'];
			$row['explore_method_http'] = $suhu_explore['method_http'];
			$row['explore_params'] = $suhu_explore['params'];
		}
		unset($row);
		return $rows;
	}

	private function attach_kebersihan_ruang(array &$results)
	{
		$explore = $this->explores[7] ?? null;
		$dates = array_values(array_unique(array_filter(array_column($results, 'date'))));
		$rows = $this->Traceability_model->get_kebersihan_ruang_by_dates($dates);

		$by_date = [];
		foreach ($rows as $row) {
			$by_date[$row['date'] ?? ''][] = $row;
		}

		foreach ($results as &$result) {
			$grouped = [];
			$explore_data = null;
			foreach (($by_date[$result['date'] ?? ''] ?? []) as $row) {
				$shift = $row['shift'] ?? '-';
				if (!isset($grouped[$shift])) {
					$grouped[$shift] = ['date' => $row['date'] ?? '', 'shift' => $shift, 'locations' => []];
				}
				$row['detail'] = !empty($row['detail']) ? json_decode($row['detail'], true) : [];

				if ($explore_data === null && $explore) {
					$explore_data = [
						'controller'  => $explore['controller'],
						'method'      => $explore['method'],
						'method_http' => $explore['method_http'],
						'params'      => $explore['params'],
						'date'        => $row['date'] ?? '',
						'id'          => $row['id'] ?? ''
					];
				}
				$grouped[$shift]['locations'][] = $row;
			}
			$result['kebersihan_ruang'] = array_values($grouped);
			$result['kebersihan_ruang_explore'] = $explore_data;
		}
		unset($result);
	}

	private function attach_kondisi_kerja(array &$results)
	{
		$explore = $this->explores[5] ?? null;
		$dates = array_values(array_unique(array_filter(array_column($results, 'date'))));
		$rows = $this->Traceability_model->get_kondisi_kerja_by_dates($dates);

		$by_date = [];
		foreach ($rows as $row) {
			$by_date[$row['date'] ?? ''][] = $row;
		}

		foreach ($results as &$result) {
			$data = [];
			$explore_data = null;
			foreach (($by_date[$result['date'] ?? ''] ?? []) as $row) {
				if ($explore_data === null && $explore) {
					$explore_data = [
						'controller'  => $explore['controller'],
						'method'      => $explore['method'],
						'method_http' => $explore['method_http'],
						'params'      => $explore['params'],
						'date'        => $row['date'] ?? '',
						'id'          => $row['id'] ?? ''
					];
				}
				$data[] = [
					'id'     => $row['id'] ?? '',
					'date'   => $row['date'] ?? '',
					'shift'  => $row['shift'] ?? '',
					'area'   => $row['area'] ?? '',
					'waktu'  => $row['waktu'] ?? '',
					'higiene' => [
						'kondisi'  => $row['kondisi_higiene'] ?? '',
						'problem'  => $row['problem_higiene'] ?? '',
						'tindakan' => $row['tindakan_higiene'] ?? ''
					],
					'kebersihan' => [
						'kondisi'  => $row['kondisi_kebersihan'] ?? '',
						'problem'  => $row['problem_kebersihan'] ?? '',
						'tindakan' => $row['tindakan_kebersihan'] ?? ''
					]
				];
			}
			$result['kondisi_kerja'] = $data;
			$result['kondisi_kerja_explore'] = $explore_data;
		}
		unset($result);
	}

	private function attach_kebersihan_karyawan(array &$results)
	{
		$dates = array_values(array_unique(array_filter(array_column($results, 'date'))));
		$rows = $this->Traceability_model->get_kebersihan_karyawan_by_dates($dates);

		$by_date = [];
		foreach ($rows as $row) {
			$by_date[$row['date'] ?? ''][] = $row;
		}

		foreach ($results as &$result) {
			$result['kebersihan_karyawan'] = $by_date[$result['date'] ?? ''] ?? [];
		}
		unset($result);
	}

	private function attach_kebersihan_peralatan(array &$results)
	{
		$dates = array_values(array_unique(array_filter(array_column($results, 'date'))));

		$rows = $this->Traceability_model->get_kebersihan_peralatan_by_dates($dates);

		$by_date_shift = [];
		foreach ($rows as $row) {
			$key = ($row['date'] ?? '') . '|' . trim((string) ($row['shift'] ?? ''));
			$by_date_shift[$key][] = $row;
		}

		foreach ($results as &$result) {
			$key = ($result['date'] ?? '') . '|' . trim((string) ($result['shift'] ?? ''));
			$result['kebersihan_peralatan'] = $by_date_shift[$key] ?? [];
		}
		unset($result);
	}

	// =====================================================================
	// Helper pengelompokan generik
	// =====================================================================

	private function group_rows(array $rows, array $key_fields)
	{
		$grouped = [];
		foreach ($rows as $row) {
			$grouped[$this->row_key($row, $key_fields)][] = $row;
		}
		return $grouped;
	}

	private function row_key(array $row, array $key_fields)
	{
		$parts = [];
		foreach ($key_fields as $field) {
			$parts[] = $row[$field] ?? '';
		}
		return implode('|', $parts);
	}
}
