<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Produksi_model extends CI_Model {
	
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
				'label' => 'Produk Name', 
				'rules' => 'required'
			], 
			[
				'field' => 'kode_produksi',
				'label' => 'Product Code',
				'rules' => 'required' 
			],	
			[
				'field' => 'hasil_mixing',
				'label' => 'Result of Mixed'
			],
			[
				'field' => 'waktu_mulai_mixing',
				'label' => 'Start of mixing'
			],
			[
				'field' => 'waktu_selesai_mixing',
				'label' => 'End of mixing'
			],
			[
				'field' => 'kadar_garam',
				'label' => 'Salinity'
			],
			[
				'field' => 'sens_rasa',
				'label' => 'Tasted Sensory'
			],
			[
				'field' => 'sens_aroma',
				'label' => 'Aroma Sensory'
			],
			[
				'field' => 'sens_tekstur',
				'label' => 'Texture Sensory'
			],
			[
				'field' => 'sens_warna',
				'label' => 'Color Sensory'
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
		$hasil_mixing = $this->input->post('hasil_mixing');
		$waktu_mulai_mixing = $this->input->post('waktu_mulai_mixing');
		$waktu_selesai_mixing = $this->input->post('waktu_selesai_mixing');
		$kadar_garam = $this->input->post('kadar_garam');
		$sens_rasa = $this->input->post('sens_rasa');
		$sens_aroma = $this->input->post('sens_aroma');
		$sens_tekstur = $this->input->post('sens_tekstur');
		$sens_warna = $this->input->post('sens_warna');
		$catatan = $this->input->post('catatan');

    // --- AMBIL DATA PREMIX ---
		$nama_premix = $this->input->post('premix_nama') ?? [];
		$kode_premix = $this->input->post('premix_kode') ?? [];
		$berat_premix = $this->input->post('premix_berat') ?? [];
		$sens_premix = $this->input->post('premix_sens') ?? [];

		$premix = [];
		foreach ($kode_premix as $i => $kode) {
			$premix[] = [
				'nama'  => $nama_premix[$i] ?? '',
				'kode'  => $kode,
				'berat' => $berat_premix[$i] ?? '-',
				'sens'  => $sens_premix[$i] ?? '-',
			];
		}

    // --- AMBIL DATA RAW MATERIAL ---
		$raw_nama  = $this->input->post('raw_nama') ?? [];
		$raw_kode  = $this->input->post('raw_kode') ?? [];
		$raw_berat = $this->input->post('raw_berat') ?? [];
		$raw_sens  = $this->input->post('raw_sens') ?? [];

		$raw_mat = [];
		foreach ($raw_kode as $i => $kode) {
			$raw_mat[] = [
				'nama'  => $raw_nama[$i]  ?? '',
				'kode'  => $kode,
				'berat' => $raw_berat[$i] ?? '-',
				'sens'  => $raw_sens[$i]  ?? '-',
			];
		}

		$data = [
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'date' => $date,
			'shift' => $shift,
			'nama_produk' => $nama_produk,
			'kode_produksi' => $kode_produksi,
			'hasil_mixing' => $hasil_mixing,
			'waktu_mulai_mixing' => $waktu_mulai_mixing,
			'waktu_selesai_mixing' => $waktu_selesai_mixing,
			'kadar_garam' => $kadar_garam,
			'premix' => json_encode($premix),
			'raw_mat' => json_encode($raw_mat),
			'sens_rasa' => $sens_rasa,
			'sens_aroma' => $sens_aroma,
			'sens_tekstur' => $sens_tekstur,
			'sens_warna' => $sens_warna,
			'catatan' => $catatan,
			'status_produksi' => '0',
			'nama_produksi'   => null,
			'status_spv'      => '0'
		];

		$this->db->insert('mixing', $data);
		return ($this->db->affected_rows() > 0) ? true : false;
	}

	public function update($uuid)
	{
		$data = [
			'date'                => $this->input->post('date'),
			'shift'               => $this->input->post('shift'),
			'nama_produk'         => $this->input->post('nama_produk'),
			'kode_produksi'       => $this->input->post('kode_produksi'),
			'hasil_mixing'        => $this->input->post('hasil_mixing'),
			'waktu_mulai_mixing'  => $this->input->post('waktu_mulai_mixing'),
			'waktu_selesai_mixing'=> $this->input->post('waktu_selesai_mixing'),
			'kadar_garam'		  => $this->input->post('kadar_garam'),
			'sens_rasa'           => $this->input->post('sens_rasa'),
			'sens_aroma'          => $this->input->post('sens_aroma'),
			'sens_tekstur'        => $this->input->post('sens_tekstur'),
			'sens_warna'          => $this->input->post('sens_warna'),
			'catatan'             => $this->input->post('catatan'),
			'modified_at'         => date("Y-m-d H:i:s"),
		];

		$premix = [];
		$premix_nama  = $this->input->post('premix_nama') ?? [];
		$premix_kode  = $this->input->post('premix_kode') ?? [];
		$premix_berat = $this->input->post('premix_berat') ?? [];
		$premix_sens  = $this->input->post('premix_sens') ?? [];

		foreach ($premix_kode as $i => $kode) {
			$premix[] = [
				'nama'  => $premix_nama[$i] ?? '',
				'kode'  => $kode,
				'berat' => $premix_berat[$i] ?? '',
				'sens'  => $premix_sens[$i] ?? '',
			];
		}
		$data['premix'] = json_encode($premix);

		$raw = [];
		$raw_nama  = $this->input->post('raw_nama') ?? [];
		$raw_kode  = $this->input->post('raw_kode') ?? [];
		$raw_berat = $this->input->post('raw_berat') ?? [];
		$raw_sens  = $this->input->post('raw_sens') ?? [];

		foreach ($raw_kode as $i => $kode) {
			$raw[] = [
				'nama'  => $raw_nama[$i] ?? '',
				'kode'  => $kode,
				'berat' => $raw_berat[$i] ?? '',
				'sens'  => $raw_sens[$i] ?? '',
			];
		}
		$data['raw_mat'] = json_encode($raw);

		$this->db->where('uuid', $uuid)->update('mixing', $data);
		$this->db->where('deleted_at IS NULL', null, false);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('mixing', ['status_spv' => '0', 'catatan_spv' => '']); 
		return $ok;
	}

	public function rules_packing()
	{
		return [
			[
				'field' => 'date_packing',
				'label' => 'Date',
				'rules' => 'required'
			], 
			[
				'field' => 'shift_packing',
				'label' => 'Packing Shift',
				'rules' => 'required'
			],
			[
				'field' => 'pukul_packing',
				'label' => 'Packing Time',
				'rules' => 'required'
			],
			[
				'field' => 'kondisi_produk', 
				'label' => 'Product Condition',
				'rules' => 'required'
			],
			[
				'field' => 'kondisi_seal', 
				'label' => 'Product Seal',
				'rules' => 'required'
			],
			[
				'field' => 'jenis_packing', 
				'label' => 'Packing Type',
				'rules' => 'required'
			],
			[
				'field' => 'berat', 
				'label' => 'Weight',
				'rules' => 'required'
			],
			[
				'field' => 'berat_kotor_karton', 
				'label' => 'Gross Weight',
				'rules' => 'required',
			],
			[
				'field' => 'labelisasi_karton', 
				'label' => 'Carton Labels',
				'rules' => 'callback_file_check'
			],
			[
				'field' => 'kondisi_seal_karton', 
				'label' => 'Carton Seal Condition'
			],
			[
				'field' => 'catatan', 
				'label' => 'Notes'
			]
		];
	}

	public function pack($uuid, $file_name)
	{
		$username = $this->session->userdata('username');
		$pukul = $this->input->post('pukul_packing');
		if (!empty($pukul)) {
			$pukul = date("H:i:s", strtotime($pukul)); 
		} else {
			$pukul = null;
		}

		$data = array(
			'username'            => $username,
			'date_packing'        => $this->input->post('date_packing'),
			'shift_packing'       => $this->input->post('shift_packing'),
			'pukul_packing'       => $pukul,
			'kondisi_produk'      => $this->input->post('kondisi_produk'),
			'kondisi_seal'        => $this->input->post('kondisi_seal'),
			'jenis_packing'       => $this->input->post('jenis_packing'),
			'berat'               => $this->input->post('berat'),
			'berat_kotor_karton'  => $this->input->post('berat_kotor_karton'),
			'labelisasi_karton'   => $file_name,
			'kondisi_seal_karton' => $this->input->post('kondisi_seal_karton'),
			'catatan'             => $this->input->post('catatan'),
			'modified_at'         => date("Y-m-d H:i:s")
		);

		$this->db->where('uuid', $uuid)->update('mixing', $data);
		$this->db->where('deleted_at IS NULL', null, false);
		$ok = $this->db->affected_rows() > 0;
		$this->db->where(['uuid' => $uuid, 'status_spv' => '2'])->update('mixing', ['status_spv' => '0', 'catatan_spv' => '']); 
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
		->update('mixing', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => $this->input->post('status_spv'),
			'catatan_spv'    => trim((string) $this->input->post('catatan_spv')),
			'tgl_update' 	 => date('Y-m-d H:i:s')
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
		->update('mixing', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_prod'  	  => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows() > 0;
	}

	public function approve_multi($tanggal)
	{
		$this->db->where('DATE(date)', $tanggal)
		->where('is_audit', 0)
		->where('deleted_at IS NULL', null, false)
		->where_in('status_produksi', ['0', ''])
		->update('mixing', [
			'status_produksi'     => '1',
			'nama_produksi'       => $this->session->userdata('username'),
			'tgl_update_prod' 	  => date('Y-m-d H:i:s')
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
		->update('mixing', [
			'nama_spv'       => $this->session->userdata('username'),
			'status_spv'     => '1',
			'catatan_spv'    => '',
			'tgl_update' => date('Y-m-d H:i:s')
		]);
		return $this->db->affected_rows();
	}

	public function import_config($produk_uuid = null)
	{
		$username = $this->session->userdata('username');
		$plant    = $this->session->userdata('plant');

		// produk yang dipilih saat unduh template (hanya untuk mengisi template)
		$produk = $produk_uuid ? $this->db->get_where('produk', ['uuid' => $produk_uuid])->row() : null;
		$spec   = $produk ? json_decode($produk->spesifikasi ?? '{}', true) : [];
		if (!is_array($spec)) $spec = [];
		$nama_produk_tpl = $produk ? $produk->nama_produk : '';

		// peta nama produk -> uuid (untuk membaca kolom Nama Produk saat import)
		$produk_map = [];
		foreach ($this->db->get('produk')->result() as $p) {
			$produk_map[strtolower(trim($p->nama_produk))] = $p->uuid;
		}

		// daftar bahan dari spesifikasi (sama seperti renderBahan di form tambah)
		$bahan = [];
		foreach (['Raw Material' => 'raw', 'Premix' => 'premix'] as $jenis => $key) {
			foreach (($spec[$key] ?? []) as $v) {
				$bahan[] = [$jenis, $v['nama'] ?? '', $v['kode'] ?? '', $v['berat'] ?? ''];
			}
		}

		$jenis_packing  = ['Per Pack', 'Per Renceng', 'Per Inner Box', 'Per Binded'];
		$kosong_packing = ['', '', '', '', '', '', '', '', '', '']; // 10 kolom packing

		//urutan kolom: Nama Produk, Tanggal, Shift, Kode Produksi, Jenis, Nama Bahan, Kode Bahan, Berat,
		//   Sensori Bahan, Hasil Mixing, Mulai, Selesai, Kadar Garam
		//   Rasa, Aroma, Warna, Tekstur, Catatan,
		//   Tgl Packing, Shift Packing, Pukul Packing, Kondisi Produk, Kondisi Seal, Jenis Kemasan,
		//   Berat Kemasan, Berat Kotor Karton, Kondisi Seal Karton, Labelisasi Karton
		$prefill = [];
		foreach ($bahan as $i => $b) {
			$prefill[] = array_merge(
				[$i === 0 ? $nama_produk_tpl : '', '', '', '', $b[0], $b[1], $b[2], $b[3], '', '', '', '', '', '', '', '', '', ''],
				$kosong_packing
			);
		}

		$example = [];
		foreach (array_slice($bahan, 0, 3) as $i => $b) {
			$first = $i === 0;
			$example[] = array_merge([
				$first ? $nama_produk_tpl : '',
				$first ? '11-12-2026' : '',
				$first ? 1 : '',
				$first ? 'KODE-001' : '',
				$b[0], $b[1], $b[2], $b[3],
				'Oke',
				$first ? 'Oke' : '',
				$first ? '08:00' : '',
				$first ? '08:20' : '',
				$first ? '3.5' : '', // Kadar Garam
				$first ? 'Oke' : '', $first ? 'Oke' : '', $first ? 'Oke' : '', $first ? 'Oke' : '',
				$first ? 'Contoh catatan (opsional)' : '',
			], $first
			? ['11-12-2026', 1, '10:00', 'Oke', 'Oke', 'Per Pack', 25.5, 6000, 'Oke', '(tempel gambar di sini)']
			: $kosong_packing);
		}

		return [
			'table' => 'mixing',

			'mapping' => [
				'Nama Produk'          => 'nama_produk',
				'Tanggal'              => 'date',
				'Shift'                => 'shift',
				'Kode Produksi'        => 'kode_produksi',
				'Jenis'                => 'jenis',
				'Nama Bahan'           => 'bahan_nama',
				'Kode Bahan'           => 'bahan_kode',
				'Berat (Kg)'           => 'bahan_berat',
				'Sensori Bahan'        => 'bahan_sens',
				'Hasil Mixing'         => 'hasil_mixing',
				'Waktu Mulai Mixing'   => 'waktu_mulai_mixing',
				'Waktu Selesai Mixing' => 'waktu_selesai_mixing',
				'Kadar Garam' 		   => 'kadar_garam',
				'Sensori Rasa'         => 'sens_rasa',
				'Sensori Aroma'        => 'sens_aroma',
				'Sensori Warna'        => 'sens_warna',
				'Sensori Tekstur'      => 'sens_tekstur',
				'Catatan'              => 'catatan',
				// packing (opsional)
				'Tanggal Packing'      => 'date_packing',
				'Shift Packing'        => 'shift_packing',
				'Pukul Packing'        => 'pukul_packing',
				'Kondisi Produk'       => 'kondisi_produk',
				'Kondisi Seal'         => 'kondisi_seal',
				'Jenis Kemasan'        => 'jenis_packing',
				'Berat Kemasan (g)'    => 'berat',
				'Berat Kotor Karton'   => 'berat_kotor_karton',
				'Kondisi Seal Karton'  => 'kondisi_seal_karton',
				'Labelisasi Karton'    => 'labelisasi_karton',
			],

			'rules' => [
				'date'          => 'required|regex_match[/^\d{4}-\d{2}-\d{2}$/]',
				'shift'         => 'required|in_list[1,2,3]',
				'nama_produk'   => 'required',
				'kode_produksi' => 'required',
			],

			// dropdown di template
			'master' => [
				'shift'               => ['1', '2', '3'],
				'bahan_sens'          => ['Oke', 'Tidak'],
				'hasil_mixing'        => ['Oke', 'Tidak Oke'],
				'sens_rasa'           => ['Oke', 'Tidak'],
				'sens_aroma'          => ['Oke', 'Tidak'],
				'sens_warna'          => ['Oke', 'Tidak'],
				'sens_tekstur'        => ['Oke', 'Tidak'],
				'shift_packing'       => ['1', '2', '3'],
				'kondisi_produk'      => ['Oke', 'Tidak Oke'],
				'kondisi_seal'        => ['Oke', 'Tidak Oke'],
				'jenis_packing'       => $jenis_packing,
				'kondisi_seal_karton' => ['Oke', 'Tidak Oke'],
			],

			'date'    => ['date', 'date_packing'],
			'time'    => ['waktu_mulai_mixing', 'waktu_selesai_mixing', 'pukul_packing'],
			'prefill' => $prefill,

			// baris lanjutan boleh kosong di kolom ini
			'fill_down' => ['nama_produk', 'date', 'shift', 'kode_produksi'],

			// 1 blok baris (produk + tanggal + shift + kode produksi sama) = 1 data produksi
			'group' => ['nama_produk', 'date', 'shift', 'kode_produksi'],

			// gambar labelisasi karton: ditempel di sel baris pertama blok
			'image' => [
				'field' => 'labelisasi_karton',
				'dir'   => FCPATH . 'uploads/packing/',
			],

			'combine' => function ($rows) use ($produk_map, $jenis_packing) {
				// nilai pertama yang terisi dalam blok
				$first = function ($f) use ($rows) {
					foreach ($rows as $x) {
						if (isset($x[$f]) && trim((string) $x[$f]) !== '') return trim((string) $x[$f]);
					}
					return '';
				};

				// produk: nama -> uuid
				$nama_asli   = (string) ($rows[0]['nama_produk'] ?? '');
				$uuid_produk = $produk_map[strtolower(trim($nama_asli))] ?? '';

				$raw    = [];
				$premix = [];
				foreach ($rows as $x) {
					$nama = trim((string) ($x['bahan_nama'] ?? ''));
					if ($nama === '') continue;

					$item = [
						'nama'  => $nama,
						'kode'  => trim((string) ($x['bahan_kode'] ?? '')),
						'berat' => trim((string) ($x['bahan_berat'] ?? '')),
						'sens'  => strtolower(trim((string) ($x['bahan_sens'] ?? ''))) === 'tidak' ? 'tidak' : 'oke',
					];
					if (strpos(strtolower(trim((string) ($x['jenis'] ?? ''))), 'premix') === 0) {
						$premix[] = $item;
					} else {
						$raw[] = $item;
					}
				}

				$hm   = strtolower($first('hasil_mixing'));
				$sens = function ($f) use ($first) {
					return strtolower($first($f)) === 'tidak' ? 'tidak' : 'oke';
				};

				$kadar_garam = $first('kadar_garam');

				if ($kadar_garam !== '' && !is_numeric($kadar_garam)) {
					return [
						'_error' => 'Kadar Garam harus berupa angka'
					];
				}

				$r = [
					'date'                 => $rows[0]['date'] ?? '',
					'shift'                => $rows[0]['shift'] ?? '',
					'kode_produksi'        => $rows[0]['kode_produksi'] ?? '',
					'nama_produk'          => $uuid_produk,
					'hasil_mixing'         => ($hm === 'tidak oke' || $hm === 'tidak') ? 'Tidak Oke' : 'Oke',
					'waktu_mulai_mixing'   => $first('waktu_mulai_mixing') ?: null,
					'waktu_selesai_mixing' => $first('waktu_selesai_mixing') ?: null,
					'kadar_garam' 		   => $kadar_garam !== '' ? $kadar_garam : null,
					'sens_rasa'            => $sens('sens_rasa'),
					'sens_aroma'           => $sens('sens_aroma'),
					'sens_warna'           => $sens('sens_warna'),
					'sens_tekstur'         => $sens('sens_tekstur'),
					'catatan'              => $first('catatan'),
					'raw_mat'              => json_encode($raw),
					'premix'               => json_encode($premix),
				];

				if ($uuid_produk === '') {
					$r['_error'] = $nama_asli === ''
					? 'Nama Produk kosong'
					: 'Produk "' . html_escape($nama_asli) . '" tidak ditemukan di master produk';
					return $r;
				}

				// ---- packing (opsional) ----
				$pk = [];
				foreach (['date_packing', 'shift_packing', 'pukul_packing', 'kondisi_produk', 'kondisi_seal',
					'jenis_packing', 'berat', 'berat_kotor_karton', 'kondisi_seal_karton'] as $f) {
					$pk[$f] = $first($f);
			}

			if (implode('', $pk) !== '') {
				$label = [
					'date_packing' => 'Tanggal Packing', 'shift_packing' => 'Shift Packing', 'pukul_packing' => 'Pukul Packing',
					'kondisi_produk' => 'Kondisi Produk', 'kondisi_seal' => 'Kondisi Seal', 'jenis_packing' => 'Jenis Kemasan',
					'berat' => 'Berat Kemasan', 'berat_kotor_karton' => 'Berat Kotor Karton',
				];
				$kurang = [];
				foreach ($label as $f => $l) {
					if ($pk[$f] === '') $kurang[] = $l;
				}
				if ($kurang) {
					$r['_error'] = 'Data packing belum lengkap, kolom kosong: ' . implode(', ', $kurang);
					return $r;
				}

				if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $pk['date_packing'])) {
					$r['_error'] = 'Tanggal Packing tidak valid (gunakan format 11-12-2026)';
					return $r;
				}
				if (!in_array($pk['shift_packing'], ['1', '2', '3'], false)) {
					$r['_error'] = 'Shift Packing harus 1, 2, atau 3';
					return $r;
				}

				$kondisi = function ($v) {
					$v = strtolower(trim($v));
					if ($v === 'oke') return 'Oke';
					if ($v === 'tidak oke' || $v === 'tidak') return 'Tidak Oke';
					return null;
				};
				foreach (['kondisi_produk', 'kondisi_seal'] as $f) {
					$val = $kondisi($pk[$f]);
					if ($val === null) {
						$r['_error'] = $label[$f] . ' harus Oke / Tidak Oke';
						return $r;
					}
					$pk[$f] = $val;
				}
				if ($pk['kondisi_seal_karton'] !== '') {
					$val = $kondisi($pk['kondisi_seal_karton']);
					if ($val === null) {
						$r['_error'] = 'Kondisi Seal Karton harus Oke / Tidak Oke';
						return $r;
					}
					$pk['kondisi_seal_karton'] = $val;
				}

				$jenis = null;
				foreach ($jenis_packing as $j) {
					if (strtolower($j) === strtolower($pk['jenis_packing'])) $jenis = $j;
				}
				if ($jenis === null) {
					$r['_error'] = 'Jenis Kemasan harus salah satu dari: ' . implode(', ', $jenis_packing);
					return $r;
				}
				$pk['jenis_packing'] = $jenis;

				if (!is_numeric($pk['berat']) || !is_numeric($pk['berat_kotor_karton'])) {
					$r['_error'] = 'Berat Kemasan dan Berat Kotor Karton harus berupa angka';
					return $r;
				}

				$pk['shift_packing'] = (string) (int) $pk['shift_packing'];
				$pk['pukul_packing'] = date('H:i:s', strtotime($pk['pukul_packing']));

				$r = array_merge($r, $pk);
			}

			return $r;
		},

			// true = sudah ada di database, baris dilewati
		'exists' => function ($r) {
			return $this->db->from('mixing')
			->where('plant', $r['plant'])
			->where('DATE(date)', $r['date'])
			->where('shift', $r['shift'])
			->where('nama_produk', $r['nama_produk'])
			->where('kode_produksi', $r['kode_produksi'])
			->where('is_audit', 0)
			->where('deleted_at IS NULL', null, false)
			->count_all_results() > 0;
		},

		'example' => $example,

		'notes' => [
			'CARA MENGISI:',
			'1. Kolom Nama Produk dan daftar Raw Material / Premix terisi otomatis dari spesifikasi produk. Jangan ubah kolom Nama Produk, Jenis, dan Nama Bahan.',
			'2. Isi Tanggal, Shift, dan Kode Produksi di baris pertama. Baris di bawahnya yang kosong otomatis ikut baris di atasnya.',
			'3. Tanggal: hari-bulan-tahun, contoh 11-12-2026. Shift: pilih dari dropdown (1, 2, atau 3).',
			'4. Kode Bahan dan Berat sudah terisi dari spesifikasi dan boleh diubah. Sensori Bahan: Oke / Tidak (kosong = Oke).',
			'5. Hasil Mixing, Waktu Mixing, Kadar Garam, Sensori Rasa/Aroma/Warna/Tekstur, dan Catatan cukup diisi di baris pertama. Waktu boleh kosong.',
			'6. Waktu mixing dan Pukul Packing diisi format jam, contoh 08:00.',
			'7. DATA PACKING (opsional): isi kolom Tanggal Packing sampai Labelisasi Karton di baris pertama blok. Jika dikosongkan semua, data tercatat "Belum Dikemas".',
			'8. Jika packing diisi, wajib lengkap: Tanggal, Shift, Pukul, Kondisi Produk, Kondisi Seal, Jenis Kemasan, Berat Kemasan, Berat Kotor Karton. Kondisi Seal Karton dan gambar boleh kosong.',
			'9. Labelisasi Karton: tempel gambar (Insert > Pictures > Place in Cell) di sel kolom Labelisasi Karton pada baris pertama blok. Hanya gambar, file PDF diunggah lewat tombol Packing.',
			'10. Kolom Catatan dipakai bersama untuk data produksi dan packing.',
			'11. Untuk kode produksi lain: salin seluruh blok bahan ke bawah, lalu isi Tanggal, Shift, dan Kode Produksi baru di baris pertama blok tersebut.',
			'12. Satu file boleh berisi beberapa produk: salin blok produk lain (unduh template produk itu) ke sheet Data Import.',
			'13. Data dengan tanggal, shift, produk, dan kode produksi yang sudah ada di sistem akan dilewati.',
			'14. Jangan mengubah atau menghapus header (baris pertama).',
		],

			// sama seperti insert()
		'transform' => function ($r) use ($username, $plant) {
			if (isset($r['shift']) && is_numeric($r['shift'])) {
				$r['shift'] = (string) (int) $r['shift'];
			}
			$r['kode_produksi']   = trim((string) ($r['kode_produksi'] ?? ''));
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
	apply_audit_filter('mixing_active', 'mixing');

	if (!empty($tanggal)) {
		$this->db->where('DATE(date)', $tanggal);
	}

	$r = $this->db->get('mixing_active mixing')->row();

	return [
		'total'    => (int) $r->total,
		'approved' => (int) $r->approved,
		'verified' => (int) $r->verified
	];
}

public function get_all()
{
	$this->db->select('mixing.*, produk.nama_produk'); 
	$this->db->from('mixing_active mixing');
	$this->db->where('mixing.is_audit', 0);
	$this->db->join('produk', 'produk.uuid = mixing.nama_produk', 'left');  
	$this->db->order_by('mixing.created_at', 'DESC');

	return $this->db->get()->result();
}

public function get_produksi()
{
	$this->db->where('mixing.is_audit', 0);
	$this->db->order_by('created_at', 'DESC');
	$data = $this->db->get('mixing_active mixing')->result();
	return $data;
}

public function get_by_uuid($uuid)
{
	$this->db->select('m.*, p.nama_produk as nama_produk_asli');
	$this->db->from('mixing_active m');
	$this->db->join('produk p', 'm.nama_produk = p.uuid', 'left');
	$this->db->where('m.uuid', $uuid);
	$data = $this->db->get()->row();

	if ($data) {
		$data->raw_mat = !empty($data->raw_mat) ? json_decode($data->raw_mat) : [];
		$data->premix  = !empty($data->premix) ? json_decode($data->premix) : [];
	}

	return $data;
}

public function get_latest_today() {
	$plant = $this->session->userdata('plant');
	$this->db->select('mixing.*, produk.nama_produk'); 
	$this->db->from('mixing_active mixing');
	apply_audit_filter('mixing_active', 'mixing');
	$this->db->join('produk', 'produk.uuid = mixing.nama_produk'); 
	$this->db->where('mixing.date', date('Y-m-d'));
	$this->db->where('mixing.plant', $plant);
	$this->db->order_by('mixing.created_at', 'DESC');
	$this->db->limit(1);

	return $this->db->get()->row_array();
} 

public function count_today_same_product()
{
	$plant = $this->session->userdata('plant');

	$this->db->select('nama_produk');
	$this->db->where('plant', $plant);
	apply_audit_filter('mixing_active', 'mixing');
	$this->db->order_by('created_at', 'DESC');
	$this->db->limit(1);

	$last_updated_product = $this->db->get('mixing_active mixing')->row_array();

	if (!$last_updated_product) {
		return 0;
	}

	$this->db->where('date', date('Y-m-d'));
	$this->db->where('nama_produk', $last_updated_product['nama_produk']);
	$this->db->where('plant', $plant);
	apply_audit_filter('mixing_active', 'mixing');

	return $this->db->count_all_results('mixing_active mixing');
}

public function get_data_by_plant()
{
	$this->db->select('mixing.*, produk.nama_produk'); 
	$this->db->from('mixing_active mixing');
	$this->db->where('mixing.is_audit', 0);
	$this->db->join('produk', 'produk.uuid = mixing.nama_produk', 'left'); 

	$plant = $this->session->userdata('plant');
	$type_user = $this->session->userdata('type_user');

	if (!in_array($type_user, [0, 1])) {
		$this->db->where('mixing.plant', $plant);
	}

	$this->db->order_by('mixing.created_at', 'DESC');

	return $this->db->get()->result();
}

public function get_last_kode_by_date($date)
{
	$this->db->select('kode_produksi');
	$this->db->from('mixing_active mixing');
	$this->db->where('mixing.is_audit', 0);
	$this->db->where('date', $date);
	$this->db->order_by('created_at', 'DESC');
	$this->db->limit(1);

	return $this->db->get()->row();
}

public function delete_by_uuid($uuid)
{
	$this->db->group_start()
	->where('uuid', $uuid)
        ->or_where('source_uuid', $uuid)   // sekalian salinan audit
        ->group_end()
        ->where('deleted_at IS NULL', null, false)
        ->update('mixing', ['deleted_at' => date('Y-m-d H:i:s')]);

        return $this->db->affected_rows() > 0;
    }

    public function restore($uuid)
    {
    	$this->db->group_start()
    	->where('uuid', $uuid)
    	->or_where('source_uuid', $uuid) // sekalian salinan audit
    	->group_end()
    	->where('deleted_at IS NOT NULL', null, false)
    	->update('mixing', ['deleted_at' => null]);

    	return $this->db->affected_rows() > 0;
    }
    public function get_by_date_and_produk($tanggal, $produk_uuid, $audit = false)
    {
    	if (empty($tanggal) || empty($produk_uuid)) return false;

    	$this->db->select('m.*, p.nama_produk AS nama_produk_asli');
    	$this->db->from('mixing_active m');
    	$this->db->join('produk p', 'm.nama_produk = p.uuid', 'left');
    	$this->db->where('DATE(m.date)', $tanggal);
    	$this->db->where('m.nama_produk', $produk_uuid);

    	if ($audit) {
    		$this->db->group_start();
    		$this->db->where('m.is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('m.is_audit', 0);
    		$this->db->where("
    			NOT EXISTS (
    			SELECT 1
    			FROM mixing_active audit
    			WHERE audit.is_audit = 1
    			AND audit.source_uuid = m.uuid
    			)
    			", NULL, FALSE);
    		$this->db->group_end();
    		$this->db->group_end();
    	} else {
    		$this->db->where('m.is_audit', 0);
    	}

    	$this->db->order_by('m.date', 'ASC');
    	$query = $this->db->get();
    	return $query->num_rows() > 0 ? $query->result() : false;
    }

    public function get_last_verif_by_date_and_produk($tanggal, $produk_uuid, $audit = false)
    {
    	if (empty($tanggal) || empty($produk_uuid)) return false;

    	$this->db->select('m.nama_spv, m.tgl_update, m.date, m.shift, m.nama_produk, m.catatan, m.status_spv, m.username, m.premix, m.nama_produksi, m.tgl_update_prod, m.status_produksi, m.date_packing, m.shift_packing, m.pukul_packing');
    	$this->db->from('mixing_active m');
    	$this->db->where('DATE(m.date)', $tanggal);
    	$this->db->where('m.nama_produk', $produk_uuid);

    	if ($audit) {
    		$this->db->where("
    			(m.is_audit = 1 OR (m.is_audit = 0 AND NOT EXISTS (SELECT 1 FROM mixing_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = m.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('m.is_audit', 0);
    	}

    	$this->db->order_by('m.tgl_update', 'DESC');
    	$this->db->limit(1);
    	$query = $this->db->get();

    	return $query->row();
    }

    public function get_produk_by_date($tanggal)
    {
    	$this->db->distinct();
    	$this->db->select('p.uuid, p.nama_produk');
    	$this->db->from('mixing_active m');
    	apply_audit_filter('mixing_active', 'm');
    	$this->db->join('produk p', 'm.nama_produk = p.uuid', 'left');
    	$this->db->where('DATE(m.date)', $tanggal);

    	return $this->db->get()->result();
    }

    private $column_order = [null, 'mixing.date', 'produk.nama_produk', 'mixing.kode_produksi', 'mixing.date_packing', null, null, null];
    private $column_search = ['mixing.date', 'mixing.shift', 'produk.nama_produk', 'mixing.kode_produksi', 'mixing.date_packing', 'mixing.pukul_packing', 'mixing.status_spv'];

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
    	$this->db->from($this->trash_mode ? 'mixing' : 'mixing_active mixing');
    	$this->db->select('mixing.*, produk.nama_produk AS nama_produk, pegawai.nama AS nama_input, pspv.nama AS nama_spv_lengkap, pprod.nama AS nama_produksi_lengkap');
    	$this->db->join('produk', 'produk.uuid = mixing.nama_produk', 'left');
    	$this->db->join('pegawai', 'pegawai.username = mixing.username', 'left');
    	$this->db->join('pegawai pspv', 'pspv.username = mixing.nama_spv', 'left');
    	$this->db->join('pegawai pprod', 'pprod.username = mixing.nama_produksi', 'left');

    	if (!empty($tanggal)) {
    		$this->db->where('DATE(mixing.date)', $tanggal);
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
    		$this->db->where('mixing.deleted_at IS NOT NULL', null, false);
    		$this->db->where('mixing.is_audit', 0);
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->group_start();
    		$this->db->where('is_audit', 1);
    		$this->db->or_group_start();
    		$this->db->where('is_audit', 0);
    		$this->db->where("NOT EXISTS 
    			(SELECT 1 FROM mixing_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = mixing.uuid)", NULL, FALSE);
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
    		return $this->db->count_all_results('mixing');
    	} elseif ($this->audit_mode || is_mode_audit()) {
    		$this->db->where("
    			(is_audit = 1 OR (is_audit = 0 AND NOT EXISTS (SELECT 1 FROM mixing_active audit WHERE audit.is_audit = 1 AND audit.source_uuid = mixing.uuid)))", NULL, FALSE);
    	} else {
    		$this->db->where('is_audit', 0);
    	}

    	return $this->db->count_all_results('mixing_active mixing');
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
    		$this->db->order_by('mixing.date', 'DESC');
    		$this->db->order_by('mixing.modified_at', 'DESC');
    		$this->db->order_by('mixing.created_at', 'DESC');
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

    	if (empty($val->date_packing) || $val->date_packing == '0000-00-00') {
    		$sudah_packing = false;
    		$packing = '<span class="nilai-pill is-out"><i class="fas fa-times-circle mr-1"></i>Belum Dikemas</span>';
    	} else {
    		$sudah_packing = true;
    		$tanggal_packing = date('d-m-Y', strtotime($val->date_packing));
    		$time = !empty($val->pukul_packing) ? date('H:i', strtotime($val->pukul_packing)) : '-';

    		$packing = '<span class="nilai-pill is-ok"><i class="fas fa-check-circle mr-1"></i>' . $tanggal_packing . ' / ' . $time . '</span>';
    	}

    	$action = '<a href="' . base_url('produksi/restore/' . $val->uuid) . '" class="btn btn-success btn-icon-split" '
    	. 'onclick="return confirm(\'Pulihkan data ini?\')"><span class="text">Restore</span></a>';
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		$packing,
    		html_escape($nama_input),
    		date('d-m-Y H:i', strtotime($val->deleted_at)),
    		$action
    	];
    }

    public function format_datatable_row($val, $no, $options = [])
    {
    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	if (empty($val->date_packing) || $val->date_packing == '0000-00-00') {
    		$sudah_packing = false;
    		$packing = '<span class="nilai-pill is-out"><i class="fas fa-times-circle mr-1"></i>Belum Dikemas</span>';
    	} else {
    		$sudah_packing = true;
    		$tanggal_packing = date('d-m-Y', strtotime($val->date_packing));
    		$time = !empty($val->pukul_packing) ? date('H:i', strtotime($val->pukul_packing)) : '-';

    		$packing = '<span class="nilai-pill is-ok"><i class="fas fa-check-circle mr-1"></i>' . $tanggal_packing . ' / ' . $time . '</span>';
    	}

    	$audit = is_mode_audit();
    	$packing_button = '';
    	if (!$audit) {
    		$packing_button = '<a href="' . base_url('produksi/packing/' . $val->uuid) . '" '
    		. 'class="btn btn-sm ' . ($sudah_packing ? 'btn-outline-success' : 'btn-success') . '" '
    		. 'title="' . ($sudah_packing ? 'Ubah data packing' : 'Isi data packing') . '">'
    		. '<i class="fas fa-box"></i> ' . ($sudah_packing ? 'Update' : 'Packing')
    		. '</a>';
    	}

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
    	$action = '';
    	if (can_access('can access edit button') && ($audit || $spv_st !== '1')) {
    		$action .= '<a href="' . base_url('produksi/edit/' . $uuid) . '" class="btn btn-warning btn-sm mr-1" title="Update"><i class="fas fa-edit"></i></a>';
    	}

    	if (can_access('can access delete button')) {
    		$action .= '<a href="' . base_url('produksi/delete/' . $uuid) . '" class="btn btn-danger btn-sm mr-1" title="Hapus" onclick="return confirm(\'Yakin ingin menghapus data ini?\')"><i class="fas fa-trash"></i></a>';
    	}

    	if (can_access('can access detail')) {
    		$action .= '<a href="' . base_url('produksi/detail/' . $uuid) . '" class="btn btn-info btn-sm btn-detail btn-sm mr-1" title="Detail"><i class="fas fa-eye"></i></a>';
    	}

    	if (can_access('can access approve button') && !$prod_ok) {
    		$action .= '<button type="button" class="btn btn-success btn-sm mr-1 btn-modal" data-type="form_produksi" data-uuid="' . $uuid . '" title="Setujui"><i class="fas fa-check"></i></button>';
    	}

    	if (can_access('can access verify button')) {
    		if (in_array($spv_st, ['0', ''], true)) {
    			if ($prod_ok) {
    				$action .= '<button type="button" class="btn btn-success btn-sm btn-modal" data-type="form_spv" data-uuid="' . $uuid . '" title="Verifikasi"><i class="fas fa-clipboard-check"></i></button>';
    			} else {
    				$action .= '<div class="action-status small text-info"><i class="fas fa-info-circle"></i> Menunggu Disetujui Produksi</div>';
    			}
    		}
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		$packing,
    		$packing_button,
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


    	$datetime = new DateTime($val->date);
    	$tanggal = $datetime->format('d-m-Y');

    	if (empty($val->date_packing) || $val->date_packing == '0000-00-00') {
    		$sudah_packing = false;
    		$packing = '<span class="nilai-pill is-out"><i class="fas fa-times-circle mr-1"></i>Belum Dikemas</span>';
    	} else {
    		$sudah_packing = true;
    		$tanggal_packing = date('d-m-Y', strtotime($val->date_packing));
    		$time = !empty($val->pukul_packing) ? date('H:i', strtotime($val->pukul_packing)) : '-';

    		$packing = '<span class="nilai-pill is-ok"><i class="fas fa-check-circle mr-1"></i>' . $tanggal_packing . ' / ' . $time . '</span>';
    	}

    	$action = '';
    	if ((int) $val->is_audit === 1) {
    		$action =
    		'<a href="' . base_url('produksi/edit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	} else {
    		$action =
    		'<a href="' . base_url('produksi/copy-to-audit/' . $val->uuid) . '" ' .
    		'class="btn btn-primary btn-icon-split" ' .
    		'data-toggle="tooltip" title="Edit Data Audit (auto-copy jika belum ada)">' .
    		'<span class="icon"><i class="fas fa-edit"></i></span>' .
    		'</a> ';
    	}
    	$nama_input = $val->nama_input ?? '-';
    	return [
    		$no,
    		'<div>' . date('d-m-Y', strtotime($tanggal)) . '</div><small class="text-muted">Shift ' . html_escape($val->shift) . '</small>',
    		html_escape($val->nama_produk),
    		html_escape($val->kode_produksi),
    		$packing,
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
    	->get('mixing_active mixing')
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
    	unset($data['id'], $data['nama_produk_asli']);
    // Pastikan data JSON disimpan sebagai string JSON.
    	$data['raw_mat'] = json_encode($item->raw_mat ?? []);
    	$data['premix'] = json_encode($item->premix ?? []);

    // Identitas baru untuk data audit.
    	$data['uuid'] = Uuid::uuid4()->toString();
    	$data['is_audit'] = 1;
    	$data['source_uuid'] = $item->uuid;

    	$this->db->insert('mixing', $data);

    	if ($this->db->affected_rows() <= 0) {
    		return false;
    	}

    	return $this->get_by_uuid($data['uuid']);
    }

    public function update_audit($uuid, $file_name = null)
    {
    // Pastikan hanya record audit yang diperbarui
    	$audit = $this->db->select('labelisasi_karton')
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->get('mixing')
    	->row();

    	if (!$audit) return false;

    	$pukul = $this->input->post('pukul_packing');
    	$pukul = !empty($pukul) ? date('H:i:s', strtotime($pukul)) : null;

    	$data = [
        // Data produksi
    		'date'                 => $this->input->post('date'),
    		'shift'                => $this->input->post('shift'),
    		'nama_produk'          => $this->input->post('nama_produk'),
    		'kode_produksi'        => $this->input->post('kode_produksi'),
    		'hasil_mixing'         => $this->input->post('hasil_mixing'),
    		'waktu_mulai_mixing'   => $this->input->post('waktu_mulai_mixing'),
    		'waktu_selesai_mixing' => $this->input->post('waktu_selesai_mixing'),
    		'kadar_garam'          => $this->input->post('kadar_garam'),
    		'sens_rasa'            => $this->input->post('sens_rasa'),
    		'sens_aroma'           => $this->input->post('sens_aroma'),
    		'sens_tekstur'         => $this->input->post('sens_tekstur'),
    		'sens_warna'           => $this->input->post('sens_warna'),
    		'catatan'              => $this->input->post('catatan'),

        // Data packing
    		'date_packing'         => $this->input->post('date_packing') ?: null,
    		'shift_packing'        => $this->input->post('shift_packing') ?: null,
    		'pukul_packing'        => $pukul,
    		'kondisi_produk'       => $this->input->post('kondisi_produk'),
    		'kondisi_seal'         => $this->input->post('kondisi_seal'),
    		'jenis_packing'        => $this->input->post('jenis_packing'),
    		'berat'                => $this->input->post('berat'),
    		'berat_kotor_karton'   => $this->input->post('berat_kotor_karton'),
    		'kondisi_seal_karton'  => $this->input->post('kondisi_seal_karton'),
    		'labelisasi_karton'    => $file_name ?: $audit->labelisasi_karton
    	];
    // Simpan Premix
    	$premix = [];
    	$premix_nama  = $this->input->post('premix_nama') ?? [];
    	$premix_kode  = $this->input->post('premix_kode') ?? [];
    	$premix_berat = $this->input->post('premix_berat') ?? [];
    	$premix_sens  = $this->input->post('premix_sens') ?? [];

    	foreach ($premix_kode as $i => $kode) {
    		$premix[] = [
    			'nama'  => $premix_nama[$i] ?? '',
    			'kode'  => $kode,
    			'berat' => $premix_berat[$i] ?? '',
    			'sens'  => $premix_sens[$i] ?? '',
    		];
    	}
    	$data['premix'] = json_encode($premix);

    // Simpan Raw Material
    	$raw = [];
    	$raw_nama  = $this->input->post('raw_nama') ?? [];
    	$raw_kode  = $this->input->post('raw_kode') ?? [];
    	$raw_berat = $this->input->post('raw_berat') ?? [];
    	$raw_sens  = $this->input->post('raw_sens') ?? [];

    	foreach ($raw_kode as $i => $kode) {
    		$raw[] = [
    			'nama'  => $raw_nama[$i] ?? '',
    			'kode'  => $kode,
    			'berat' => $raw_berat[$i] ?? '',
    			'sens'  => $raw_sens[$i] ?? '',
    		];
    	}
    	$data['raw_mat'] = json_encode($raw);

    	return $this->db
    	->where('uuid', $uuid)
    	->where('is_audit', 1)
    	->where('deleted_at IS NULL', null, false)
    	->update('mixing', $data);
    }
}