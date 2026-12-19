<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Metal extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('metal_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('pengemasan_model');
		$this->load->model('produksi_model');
		$this->load->model('lada_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		} 
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->metal_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'metal'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/metal/metal', $data); 
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->metal_model->rules();
		$this->form_validation->set_rules($rules); 

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->metal_model->insert();

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Metal Detector berhasil di simpan');
				redirect('metal');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Metal Detector gagal di simpan');
				redirect('metal');
			}
		}

		$data_produk = [];

// Dari pengemasan (2 kolom, distinct)
		$pengemasan = $this->db->select('COALESCE(produk.nama_produk, pengemasan.nama_produk) AS nama_produk, pengemasan.kode_produksi', false)
		->distinct()
		->from('pengemasan_active pengemasan')
		->join('produk', 'produk.uuid = pengemasan.nama_produk', 'left')
		->where('pengemasan.is_audit', 0)
		->where('pengemasan.kode_produksi IS NOT NULL', null, false)
		->get()
		->result();
		foreach ($pengemasan as $p) {
			if (!empty($p->nama_produk) && !empty($p->kode_produksi)) {
				$data_produk[$p->nama_produk][] = $p->kode_produksi;
			}
		}

// Dari produksi (mixing)
		$produksi = $this->db->select('produk.nama_produk AS nama_produk, mixing.kode_produksi')
		->distinct()
		->from('mixing_active mixing')
		->join('produk', 'produk.uuid = mixing.nama_produk')
		->where('mixing.is_audit', 0)
		->where('mixing.kode_produksi IS NOT NULL', null, false)
		->get()
		->result();

		foreach ($produksi as $p) {
			if (!empty($p->nama_produk) && !empty($p->kode_produksi)) {
				$data_produk[$p->nama_produk][] = $p->kode_produksi;
			}
		}

// Dari lada
		$lada = $this->db->select('kode_produksi')
		->distinct()
		->where('is_audit', 0)
		->where('kode_produksi IS NOT NULL', null, false)
		->get('lada_active lada')
		->result();

		$data_lada = [];
		foreach ($lada as $l) {
			if (!empty($l->kode_produksi)) {
				$data_lada[] = $l->kode_produksi;
			}
		}

// Hilangkan kode duplikat antar sumber (pengemasan + produksi)
		foreach ($data_produk as $nama => $kode) {
			$data_produk[$nama] = array_values(array_unique($kode));
		}

		$data = array(
			'active_nav'  => 'metal',
			'data_produk' => $data_produk,
			'data_lada'   => $data_lada,
			'metal'       => $this->db->select('nama_produk, kode_produksi')
			->distinct()
			->where('is_audit', 0)
			->get('metal_active')
			->result()
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/metal/metal-tambah', $data);
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$metal = $this->metal_model->get_by_uuid($uuid);
		if (!$metal) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->metal_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $metal->is_audit === 1) {
				$update = $this->metal_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemeriksaan Metal Detector berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemeriksaan Metal Detector gagal di Update';
			} else {
				$update = $this->metal_model->update($uuid);
				$success_msg = 'Data Pemeriksaan Metal Detector berhasil di Update';
				$error_msg = 'Data Pemeriksaan Metal Detector gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $metal->is_audit === 1 && !is_mode_audit()) {
				redirect('metal/audit');
			}

			redirect('metal');
		}

		$data = [
			'metal' => $metal,
			'active_nav' => ($mode_audit || (int) $metal->is_audit === 1) ? 'metal' : 'metal'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/metal/metal-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->metal_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('metal/edit/' . $item->uuid);
			return;
		}

		$audit = $this->metal_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('metal/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->metal_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('metal');
			return;
		}

		redirect('metal/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->metal_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->metal_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'metal'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/metal/metal-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('metal');
		}
		$deleted = $this->metal_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('metal');
	}

	public function trash()
	{
		$this->metal_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->metal_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'metal'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/metal/metal-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->metal_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('metal/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$metal = $this->metal_model->get_by_uuid($uuid);
		if (!$metal) show_404();

		$data = ['metal' => $metal, 'active_nav' => 'metal'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/metal/metal-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$metal = $this->metal_model->get_by_uuid($uuid);
		if (!$metal) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $metal->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->metal_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->metal_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->metal_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->metal_model->approve_produksi($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah di-approve');
	}

	private function _json($status, $message = '')
	{
		$this->output
		->set_content_type('application/json')
		->set_output(json_encode([
			'status'  => $status,
			'message' => $message,
            'csrf'    => $this->security->get_csrf_hash()   // token baru kalau csrf_regenerate aktif
        ]));
	}

	public function approve_multi()
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$tanggal = $this->input->post('tanggal');
		if (empty($tanggal)) {
			return $this->_json(false, 'Pilih tanggal dulu');
		}

		$jml = $this->metal_model->approve_multi($tanggal);
		return $jml > 0
		? $this->_json(true, $jml . ' data berhasil di-approve')
		: $this->_json(false, 'Tidak ada data yang bisa di-approve');
	}

	public function verifikasi_multi()
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$tanggal = $this->input->post('tanggal');
		if (empty($tanggal)) {
			return $this->_json(false, 'Pilih tanggal dulu');
		}

		$jml = $this->metal_model->verifikasi_multi($tanggal);
		return $jml > 0
		? $this->_json(true, $jml . ' data berhasil diverifikasi')
		: $this->_json(false, 'Tidak ada data yang bisa diverifikasi (pastikan sudah di-approve produksi)');
	}

	public function download_template()
	{
		if (!can_access('can access add button')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}
		$this->load->library('excel_import');
		$this->excel_import->template($this->metal_model->import_config(), 'Template_Metal_Detector.xlsx');
	}

	public function import_excel()
	{
		if (!can_access('can access add button')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}

		$f   = $_FILES['file'] ?? null;
		$ext = $f ? strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) : '';
		if (!$f || $f['error'] !== 0 || !in_array($ext, ['xlsx', 'xls']) || $f['size'] > 10 * 1024 * 1024) {
			$this->session->set_flashdata('error_msg', 'File harus .xlsx / .xls, maksimal 10MB.');
			redirect('metal');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->metal_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, jam, produk, dan kode produksi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('metal');
	}

	public function summary()
	{
		$s = $this->metal_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');

		$audit = $this->input->post('mode') === 'audit';

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(11);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$metal_data = $this->metal_model->get_by_date($tanggal, $audit);
		$metal_data_verif = $this->metal_model->get_last_verif_by_date($tanggal, $audit);

		if (!$metal_data || !$metal_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'metal/audit' : 'metal');
		}

		$data['metal'] = $metal_data_verif;
		$data['metal']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['metal']->username_1);
		$data['metal']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['metal']->nama_spv_metal);
		$data['metal']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['metal']->nama_produksi_metal);

		require_once APPPATH . 'third_party/tcpdf/Pdf_metal.php';

	// ---- Tanggal (dihitung dulu, dipakai oleh Header) ----
		$tanggal = $data['metal']->date_metal;
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date  = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = $formatted_date;

		$pdf = new Pdf_metal(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);

		$pdf->header_title   = $form->nama_form;
		$pdf->header_logo    = FCPATH . 'assets/img/logo.jpg';
		$pdf->header_tanggal = $formatted_date;
		$pdf->header_shift   = 'Shift: ' . $data['metal']->shift;
		$pdf->setPrintHeader(true);
		$pdf->setPrintFooter(false);

		$pdf->SetMargins(10, 34, 10);
		$pdf->SetHeaderMargin(10);
		$pdf->SetAutoPageBreak(true, 15);
		$pdf->AddPage();

	// ---- Helper: header tabel (diulang tiap halaman) ----
		$draw_table_header = function () use ($pdf, $data) {
			$pdf->SetFont('times', '', 8);
			$pdf->SetTextColor(0, 0, 0);

			$pdf->Cell(14, 16, 'Pukul', 1, 0, 'C');
			$pdf->Cell(58, 16, 'Produk / Kode Produksi', 1, 0, 'C');
			$pdf->Cell(12, 16, 'No. ', 1, 0, 'C');
			$pdf->Cell(60, 4, 'STD. Spesimen', 1, 0, 'C');
			$pdf->Cell(20, 16, 'Keterangan', 1, 0, 'C');
			$pdf->Cell(30, 4, 'Paraf', 1, 1, 'C');

			$pdf->Cell(72, 4, '', 0, 0, 'L');
			$pdf->Cell(12, 12, 'Program', 0, 0, 'C');
			$pdf->Cell(20, 4, 'Fe (mm)', 1, 0, 'C');
			$pdf->Cell(20, 4, 'Non FE (mm)', 1, 0, 'C');
			$pdf->Cell(20, 4, 'SUS 304 (mm)', 1, 0, 'C');
			$pdf->Cell(20, 4, '', 0, 0, 'C');
			$pdf->Cell(15, 12, 'QC', 1, 0, 'C');
			$pdf->Cell(15, 12, 'Prod', 1, 0, 'C');
			$pdf->Cell(10, 4, '', 0, 1, 'C');

			$pdf->Cell(84, 4, '', 0, 0, 'L');
			$pdf->Cell(20, 4, $data['metal']->std_fe, 1, 0, 'C');
			$pdf->Cell(20, 4, $data['metal']->std_nonfe, 1, 0, 'C');
			$pdf->Cell(20, 4, $data['metal']->std_sus316, 1, 0, 'C');
			$pdf->Cell(50, 4, '', 0, 0, 'C');
			$pdf->Cell(16, 4, '', 0, 1, 'C');

			$pdf->Cell(84, 4, '', 0, 0, 'L');
			$pdf->Cell(6, 4, 'D', 1, 0, 'C');
			$pdf->Cell(7, 4, 'T', 1, 0, 'C');
			$pdf->Cell(7, 4, 'B', 1, 0, 'C');
			$pdf->Cell(6, 4, 'D', 1, 0, 'C');
			$pdf->Cell(7, 4, 'T', 1, 0, 'C');
			$pdf->Cell(7, 4, 'B', 1, 0, 'C');
			$pdf->Cell(6, 4, 'D', 1, 0, 'C');
			$pdf->Cell(7, 4, 'T', 1, 0, 'C');
			$pdf->Cell(7, 4, 'B', 1, 0, 'C');
			$pdf->Cell(50, 0, '', 0, 0, 'C');
			$pdf->Cell(16, 4, '', 0, 1, 'C');
		};

	// ---- Helper: pindah halaman + ulang header tabel ----
		$new_page_with_header = function () use ($pdf, $draw_table_header) {
		$pdf->AddPage(); // Header() (logo, judul, tanggal, shift) otomatis tergambar
		$margins = $pdf->getMargins();
		$pdf->SetY($margins['top']);
		$draw_table_header();
	};

	// Batas Y paling bawah yang boleh dipakai konten
	$limit_y = $pdf->getPageHeight() - $pdf->getBreakMargin();

	// Header tabel halaman pertama
	$draw_table_header();

	$widths = [14,58,12,6,7,7,6,7,7,6,7,7,20,15,15];
	$aligns = ['C','L','C','C','C','C','C','C','C','C','C','C','C','C','C'];

	$cek = function ($val) {
		if ($val === null || $val === '') return '-';
		return ($val == 'terdeteksi') ? '✔' : '✘';
	};

	foreach ($metal_data as $metal) {
		$formattedTime = date('H:i', strtotime($metal->time));
		$nama_produk = $metal->nama_produk . ' - ' . $metal->kode_produksi;
		$keterangan = !empty($metal->keterangan) ? $metal->keterangan : '-';
		$username_1 = !empty($metal->username_1) ? ($this->pegawai_model->get_nama_lengkap($metal->username_1) ?: $metal->username_1) : '-';
		$nama_produksi_metal = !empty($metal->nama_produksi_metal) ? ($this->pegawai_model->get_nama_lengkap($metal->nama_produksi_metal) ?: $metal->nama_produksi_metal) : '-';

		$cols = [
			$formattedTime,
			$nama_produk,
			$metal->no_program,
			$cek($metal->fe_d),
			$cek($metal->nonfe_d),
			$cek($metal->sus_d),
			$cek($metal->fe_t),
			$cek($metal->nonfe_t),
			$cek($metal->sus_t),
			$cek($metal->fe_b),
			$cek($metal->nonfe_b),
			$cek($metal->sus_b),
			$keterangan,
			$username_1 ?: '-',
			$nama_produksi_metal ?: '-'
		];

		// Hitung tinggi baris (font harus sama dengan saat menggambar)
		$maxLines = 1;
		foreach ($cols as $i => $text) {
			if ($i >= 3 && $i <= 11) $pdf->SetFont('dejavusans', '', 8);
			else $pdf->SetFont('times', '', 7);
			$maxLines = max($maxLines, $pdf->getNumLines($text, $widths[$i]));
		}
		$rowHeight = max(5, $maxLines * 4);

		// Kalau baris tidak muat, pindah halaman SEBELUM digambar
		if ($pdf->GetY() + $rowHeight > $limit_y) {
			$new_page_with_header();
		}

		$x = $pdf->GetX();
		$y = $pdf->GetY();
		$posX = $x;

		foreach ($cols as $i => $text) {
			if ($i >= 3 && $i <= 11) $pdf->SetFont('dejavusans', '', 8);
			else $pdf->SetFont('times', '', 7);

			$pdf->MultiCell($widths[$i], $rowHeight, $text, 1, $aligns[$i], false, 0, $posX, $y, true, 0, false, true, $rowHeight, 'M');
			$posX += $widths[$i];
		}

		$pdf->SetXY($x, $y + $rowHeight);
	}

	// ---- Blok akhir (no dokumen, keterangan, catatan, TTD) harus utuh di satu halaman ----
	$jumlah_catatan = 0;
	foreach ($metal_data as $item) {
		if (!empty($item->catatan)) $jumlah_catatan++;
	}
	$tinggi_blok_akhir = 65 + ($jumlah_catatan * 5); // perkiraan (mm)

	if ($pdf->GetY() + $tinggi_blok_akhir > $limit_y) {
		$pdf->AddPage();
		$margins = $pdf->getMargins();
		$pdf->SetY($margins['top']);
	}

	$pdf->SetTextColor(0, 0, 0);
	$pdf->SetFont('times', 'I', 7);
	$pdf->Cell(195, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R');

	$pdf->SetY($pdf->GetY());
	$pdf->SetFont('dejavusans', '', 5);

	$col2 = "✓ : Spesimen terdeteksi oleh metal detector\n✗ : Spesimen tidak terdeteksi oleh metal detector";
	$col3 = "D : Depan\nT : Tengah\nB : Belakang";
	$startX = $pdf->GetX();
	$startY = $pdf->GetY();
	$colWidth = 50;

	$pdf->SetXY($startX, $startY);
	$pdf->MultiCell($colWidth, 4, "2) Hasil Verifikasi\n" . $col2, 0, 'L', false);
	$pdf->SetXY($startX + 2 * $colWidth, $startY);
	$pdf->MultiCell($colWidth, 4, $col3, 0, 'L', false);

	$pdf->SetY($pdf->GetY() + 1);
	$pdf->SetFont('times', '', 8);
	$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
	foreach ($metal_data as $item) {
		if (!empty($item->catatan_metal)) {
			$kode_catatan = !empty($item->kode_produksi) ? $item->kode_produksi : '-';
			$jam_catatan  = !empty($item->time) ? date('H:i', strtotime($item->time)) : '-';
			$label_kiri   = $kode_catatan . ' | ' . $jam_catatan;

        // kode produksi + jam kecil di kiri
			$pdf->SetFont('times', 'I', 6);
			$pdf->Cell(20, 4, $label_kiri, 0, 0, 'L', false, '', 1, false, 'T', 'M');

        // isi catatan
			$pdf->SetFont('times', '', 8);
			$pdf->Cell(0, 4, ' - ' . $item->catatan_metal, 0, 1, 'L', false, '', 0, false, 'T', 'M');
		}
	}

	$status_verifikasi = true;
	foreach ($metal_data as $item) {
		if ($item->status_spv != '1') {
			$status_verifikasi = false;
			break;
		}
	}

	$pdf->SetFont('times', '', 8);
	$pdf->SetTextColor(0, 0, 0);

	$y_ttd   = $pdf->GetY() + 6;
	$qr_size = 15;

	$qc_usernames  = [];
	$qc_created_at = null;

	foreach ($metal_data as $item) {
		if (!empty($item->username_1)) {
			$qc_usernames[] = $item->username_1;
		}
		if (!$qc_created_at && !empty($item->created_at)) {
			$qc_created_at = $item->created_at;
		}
	}

	$qc_usernames = array_unique($qc_usernames);

	$qc_nama_lengkap = [];
	foreach ($qc_usernames as $username_1) {
		$nama = $this->pegawai_model->get_nama_lengkap($username_1);
		if (!empty($nama)) {
			$qc_nama_lengkap[] = $nama;
		}
	}

	$qc_nama_text = !empty($qc_nama_lengkap)
	? implode(', ', array_unique($qc_nama_lengkap))
	: '-';

	$qc_tanggal = $qc_created_at
	? (new DateTime($qc_created_at))->format('d-m-Y | H:i')
	: '-';

	$qr_qc_text = "Dibuat secara digital oleh,\n"
	. $qc_nama_text . "\n"
	. "QC Inspector\n"
	. $qc_tanggal;

	$qr_produksi_text = null;

	if (!empty($data['metal']->nama_lengkap_produksi) && !empty($data['metal']->tgl_update_produksi_metal)) {
		$prod_tanggal = (new DateTime($data['metal']->tgl_update_produksi_metal))->format('d-m-Y | H:i');

		$qr_produksi_text = "Diketahui secara digital oleh,\n"
		. $data['metal']->nama_lengkap_produksi . "\n"
		. "Foreman/Forelady Produksi\n"
		. $prod_tanggal;
	}

	$spv_tanggal = !empty($data['metal']->tgl_update_spv)
	? (new DateTime($data['metal']->tgl_update_spv))->format('d-m-Y | H:i')
	: '-';

	$qr_spv_text = "Disetujui secara digital oleh,\n"
	. $data['metal']->nama_lengkap_spv . "\n"
	. "Supervisor QC New Seasoning\n"
	. $spv_tanggal;

	if ($status_verifikasi) {
		$pdf->SetFont('times', '', 8);
		$pdf->SetXY(20, $y_ttd);
		$pdf->Cell(45, 5, 'Dibuat Oleh,', 0, 0, 'C');
		$pdf->SetXY(85, $y_ttd);
		$pdf->Cell(45, 5, 'Diketahui Oleh,', 0, 0, 'C');
		$pdf->SetXY(150, $y_ttd);
		$pdf->Cell(45, 5, 'Disetujui Oleh,', 0, 1, 'C');
		$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', 35, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
		if ($qr_produksi_text) {
			$pdf->write2DBarcode($qr_produksi_text, 'QRCODE,L', 100, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
		}
		$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', 165, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
		$pdf->SetXY(20, $y_ttd + 20);
		$pdf->Cell(45, 5, 'QC Inspector', 0, 0, 'C');
		$pdf->SetXY(85, $y_ttd + 20);
		$pdf->Cell(45, 5, 'Foreman/Forelady Produksi', 0, 0, 'C');
		$pdf->SetXY(150, $y_ttd + 20);
		$pdf->Cell(45, 5, 'Supervisor QC', 0, 1, 'C');
	} else {
		$pdf->SetFont('times', '', 8);
		$pdf->SetTextColor(255, 0, 0);
		$pdf->SetXY(80, $y_ttd);
		$pdf->Cell(80, 6, 'Data Belum Diverifikasi', 0, 1, 'C');
		$pdf->SetTextColor(0, 0, 0);
	}

	$filename = "Metal Detector_{$formatted_date2}.pdf";
	$pdf->Output($filename, 'I');
}
}

