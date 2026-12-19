<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Pengemasan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('pengemasan_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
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
			return $this->datatable_ssr->run($this->pengemasan_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'pengemasan'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengemasan/pengemasan', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->pengemasan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->pengemasan_model->insert();

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Proses Pengemasan berhasil di simpan');
				redirect('pengemasan');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Proses Pengemasan gagal di simpan');
				redirect('pengemasan');
			}
		}

		$data_produk = [];

// Dari produksi (mixing): 2 kolom, distinct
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

		// Data dari server e-bc (10.71.3.27)
		$ebc = $this->load->database('ebc', TRUE);
		if ($ebc->conn_id) {
			$q = $ebc->query("
				SELECT
				JSON_UNQUOTE(JSON_EXTRACT(proses_produksi, '$.dough_mixing.nama_produk[1]'))   AS nama_produk,
				JSON_UNQUOTE(JSON_EXTRACT(proses_produksi, '$.dough_mixing.kode_produksi[1]')) AS kode_produksi
				FROM mixing
				WHERE plant = '651ac623-5e48-44cc-b2f6-5d622603f53c'
				AND (
					JSON_UNQUOTE(JSON_EXTRACT(proses_produksi, '$.dough_mixing.nama_produk[1]')) LIKE '%FIESTA%CRISPY%CRUMBS%MIX%'
					OR
					JSON_UNQUOTE(JSON_EXTRACT(proses_produksi, '$.dough_mixing.nama_produk[1]')) LIKE '%FIESTA%WHITE%CRISPY%CRUMBS%'
					)
				ORDER BY id DESC
				");

			if ($q) {
				foreach ($q->result() as $r) {
					if (!empty($r->nama_produk) && !empty($r->kode_produksi)) {
						if (empty($data_produk[$r->nama_produk]) || !in_array($r->kode_produksi, $data_produk[$r->nama_produk])) {
							$data_produk[$r->nama_produk][] = $r->kode_produksi;
						}
					}
				}
			}
			$ebc->close();
		}

// Kode lada
		$lada = $this->db->select('kode_produksi')
		->distinct()
		->where('is_audit', 0)
		->where('kode_produksi IS NOT NULL', null, false)
		->get('lada_active')
		->result();

		$data_lada = [];
		foreach ($lada as $l) {
			if (!empty($l->kode_produksi)) {
				$data_lada[] = $l->kode_produksi;
			}
		}

		$data = array(
			'active_nav'  => 'pengemasan',
			'data_produk' => $data_produk,
			'data_lada'   => $data_lada,
			'pengemasan'  => $this->db->select('nama_produk, kode_produksi')
			->distinct()
			->where('is_audit', 0)
			->get('pengemasan_active')
			->result()
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengemasan/pengemasan-tambah', $data);
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$pengemasan = $this->pengemasan_model->get_by_uuid($uuid);
		if (!$pengemasan) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->pengemasan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $pengemasan->is_audit === 1) {
				$update = $this->pengemasan_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemeriksaan Proses Pengemasan berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemeriksaan Proses Pengemasan gagal di Update';
			} else {
				$update = $this->pengemasan_model->update($uuid);
				$success_msg = 'Data Pemeriksaan Proses Pengemasan berhasil di Update';
				$error_msg = 'Data Pemeriksaan Proses Pengemasan gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $pengemasan->is_audit === 1 && !is_mode_audit()) {
				redirect('pengemasan/audit');
			}

			redirect('pengemasan');
		}

		$data = [
			'pengemasan' => $pengemasan,
			'active_nav' => ($mode_audit || (int) $pengemasan->is_audit === 1) ? 'pengemasan' : 'pengemasan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengemasan/pengemasan-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->pengemasan_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('pengemasan/edit/' . $item->uuid);
			return;
		}

		$audit = $this->pengemasan_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('pengemasan/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->pengemasan_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('pengemasan');
			return;
		}

		redirect('pengemasan/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->pengemasan_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pengemasan_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'pengemasan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengemasan/pengemasan-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('pengemasan');
		}
		$deleted = $this->pengemasan_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('pengemasan');
	}

	public function trash()
	{
		$this->pengemasan_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pengemasan_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'pengemasan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/pengemasan/pengemasan-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->pengemasan_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('pengemasan/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$pengemasan = $this->pengemasan_model->get_by_uuid($uuid);
		if (!$pengemasan) show_404();

		$data = ['pengemasan' => $pengemasan, 'active_nav' => 'pengemasan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/pengemasan/pengemasan-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$pengemasan = $this->pengemasan_model->get_by_uuid($uuid);
		if (!$pengemasan) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $pengemasan->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->pengemasan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->pengemasan_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->pengemasan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->pengemasan_model->approve_produksi($uuid)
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

		$jml = $this->pengemasan_model->approve_multi($tanggal);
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

		$jml = $this->pengemasan_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->pengemasan_model->import_config(), 'Template_Pengemasan.xlsx');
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
			redirect('pengemasan');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->pengemasan_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('pengemasan');
	}

	public function summary()
	{
		$s = $this->pengemasan_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(10);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$pengemasan_data = $this->pengemasan_model->get_by_date($tanggal, $audit);
		$pengemasan_data_verif = $this->pengemasan_model->get_last_verif_by_date($tanggal, $audit);

		if (!$pengemasan_data || !$pengemasan_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'pengemasan/audit' : 'pengemasan');
		}

		$data['pengemasan'] = $pengemasan_data_verif;
		$data['pengemasan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['pengemasan']->username);
		$data['pengemasan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['pengemasan']->nama_spv);
		$data['pengemasan']->nama_lengkap_produksi =  $this->pegawai_model->get_nama_lengkap($data['pengemasan']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false);
		$pdf->SetMargins(17, 16, 15);
		$pdf->SetAutoPageBreak(true, 20);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$logo_path = FCPATH . 'assets/img/logo.jpg';

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');

		$tanggal_pdf = $data['pengemasan']->date;
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

		$formatted_date = date('d', strtotime($tanggal_pdf)) . ' ' . $bulan[date('n', strtotime($tanggal_pdf)) - 1] . ' ' . date('Y', strtotime($tanggal_pdf));
		$formatted_date2 = $formatted_date;

		$shifts = [];
		foreach ($pengemasan_data as $row) {
			if (!in_array($row->shift, $shifts)) {
				$shifts[] = $row->shift;
			}
		}

		// Fungsi header yang akan diulang setiap halaman
		$header_tabel = function() use ($pdf, $form, $logo_path, $formatted_date, $shifts) {

			$pdf->SetFont('times', 'B', 15);

			if (file_exists($logo_path)) {
				$pdf->Image($logo_path, 17, 14, 38);
			}

			$pdf->SetY(27);
			$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
			$pdf->Ln(5);

			$pdf->SetFont('times', '', 10);
			$pdf->SetX(16);
			$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_date);
			$pdf->SetX($pdf->GetX() + 20);
			$pdf->Write(0, 'Shift: ' . implode(', ', $shifts));
			$pdf->Ln(5);

			$pdf->SetFont('times', 'B', 9);

			$pdf->Cell(10, 14, 'Pukul', 1, 0, 'C');
			$pdf->Cell(30, 14, 'Nama Produk', 1, 0, 'C');
			$pdf->Cell(45, 14, 'Kode Produksi / Expired Date', 1, 0, 'C');
			$pdf->Cell(20, 14, 'Kondisi', 1, 0, 'C');
			$pdf->Cell(24, 14, 'Kondisi Seal', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Berat Kotor per', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Berat Kotor per', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Berat Kotor per', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Berat Kotor per', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Berat Kotor per', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Labelisasi', 1, 0, 'C');
			$pdf->Cell(25, 14, 'Kondisi Seal', 1, 0, 'C');
			$pdf->Cell(20, 14, 'Keterangan', 1, 0, 'C');
			$pdf->Cell(10, 6, '', 0, 1, 'C');

			$pdf->Cell(10, 8, '', 0, 0, 'C');
			$pdf->Cell(30, 8, '', 0, 0, 'C');
			$pdf->Cell(45, 8, '', 0, 0, 'C');
			$pdf->Cell(20, 8, 'Produk', 0, 0, 'C');
			$pdf->Cell(24, 8, 'Kemasan', 0, 0, 'C');
			$pdf->Cell(25, 8, 'Pack (gram)', 0, 0, 'C');
			$pdf->Cell(25, 8, 'Renceng (gram)', 0, 0, 'C');
			$pdf->Cell(25, 8, 'Inner Box (gram)', 0, 0, 'C');
			$pdf->Cell(25, 8, 'Binded (gram)', 0, 0, 'C');
			$pdf->Cell(25, 8, 'Carton (gram)', 0, 0, 'C');
			$pdf->Cell(25, 8, '(Karton Box)', 0, 0, 'C');
			$pdf->Cell(25, 8, '(Karton Box)', 0, 0, 'C');
			$pdf->Cell(20, 8, '', 0, 1, 'C');
		};

// Halaman pertama
		$pdf->AddPage('L', 'LEGAL');
		$header_tabel();


		foreach ($pengemasan_data as $pengemasan) {
			$bb = $pengemasan->best_before;
			$best_before = new DateTime($bb);
			$bulan = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
			$formatted_bb = $best_before->format('d') . ' ' . $bulan[(int) $best_before->format('n') - 1] . ' ' . $best_before->format('Y');

			$pukul2 = new DateTime($pengemasan->waktu);
			$formatted_time = $pukul2->format('H:i');

			$cols = [
				$formatted_time,
				$pengemasan->nama_produk ?: '-',
				($pengemasan->kode_produksi ?: '-') . ' / ' . $formatted_bb,
				$pengemasan->kondisi_produk ?: '-',
				$pengemasan->kondisi_seal ?: '-',
				$pengemasan->berat_pack ?: '-',
				$pengemasan->berat_renceng ?: '-',
				$pengemasan->berat_inner ?: '-',
				$pengemasan->berat_binded ?: '-',
				$pengemasan->berat_carton ?: '-',
				$pengemasan->labelisasi ?: '-',
				$pengemasan->kondisi_karton ?: '-',
				!empty($pengemasan->keterangan) ? $pengemasan->keterangan : '-'
			];

    // Total lebar 277 mm untuk A4 landscape
			$widths = [10, 30, 45, 20, 24, 25, 25, 25, 25, 25, 25, 25, 20];
			$aligns = ['C','C','C','C','C','C','C','C','C','C','C','C','L'];

			$pdf->SetFont('times', '', 9);

			$maxLines = 1;
			foreach ($cols as $i => $text) {
				$text = (string) $text;
				$lines = $pdf->getNumLines($text, $widths[$i]);
				$maxLines = max($maxLines, $lines);
			}

    // Beri ruang cukup untuk setiap baris teks
			$lineHeight = 4.5;
			$rowHeight = max(8, $maxLines * $lineHeight);

			$x = $pdf->GetX();
			$y = $pdf->GetY();
			$posX = $x;

    // Pindah halaman sebelum baris melewati batas bawah
			if ($y + $rowHeight > $pdf->getPageHeight() - $pdf->getBreakMargin()) {
				$pdf->AddPage();
				$x = $pdf->GetX();
				$y = $pdf->GetY();
				$posX = $x;
			}

			foreach ($cols as $i => $text) {
				$pdf->MultiCell($widths[$i], $rowHeight, (string) $text, 1, $aligns[$i], false, 0, $posX, $y, true, 0, false, true, $rowHeight, 'M');
				$posX += $widths[$i];
			}

			$pdf->SetXY($x, $y + $rowHeight);
		}


		$pdf->SetFont('times', 'I', 8);
		$pdf->Cell(325, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R'); 

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($pengemasan_data as $item) {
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

		foreach ($pengemasan_data as $item) {
			if (!empty($item->username)) {
				$qc_usernames[] = $item->username;
			}

			if (!$qc_created_at && !empty($item->created_at)) {
				$qc_created_at = $item->created_at;
			}
		}

		$qc_usernames = array_unique($qc_usernames);

		$qc_nama_lengkap = [];
		foreach ($qc_usernames as $username) {
			$nama = $this->pegawai_model->get_nama_lengkap($username);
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

		if (!empty($data['pengemasan']->nama_lengkap_produksi) && !empty($data['pengemasan']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['pengemasan']->tgl_update_produksi ?? $data['pengemasan']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['pengemasan']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['pengemasan']->tgl_update_spv)
		? (new DateTime($data['pengemasan']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['pengemasan']->nama_lengkap_spv . "\n"
		. "Supervisor QC New Seasoning\n"
		. $spv_tanggal;

		if ($status_verifikasi) {
			$pdf->SetFont('times', '', 8);

    // 3 kolom sama lebar
			$margins    = $pdf->getMargins();
			$lebar_area = $pdf->getPageWidth() - $margins['left'] - $margins['right'];
			$col_w      = $lebar_area / 3;
			$x1 = $margins['left'];
			$x2 = $x1 + $col_w;
			$x3 = $x1 + ($col_w * 2);

			$qr1 = $x1 + ($col_w - $qr_size) / 2;
			$qr2 = $x2 + ($col_w - $qr_size) / 2;
			$qr3 = $x3 + ($col_w - $qr_size) / 2;

    // judul
			$pdf->SetXY($x1, $y_ttd);
			$pdf->Cell($col_w, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd);
			$pdf->Cell($col_w, 5, 'Diketahui Oleh,', 0, 0, 'C');
			$pdf->SetXY($x3, $y_ttd);
			$pdf->Cell($col_w, 5, 'Disetujui Oleh,', 0, 0, 'C');

    // QR
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', $qr1, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			if ($qr_produksi_text) {
				$pdf->write2DBarcode($qr_produksi_text, 'QRCODE,L', $qr2, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			}
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', $qr3, $y_ttd + 5, $qr_size, $qr_size, null, 'N');

    // jabatan
			$pdf->SetXY($x1, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'Foreman/Forelady Produksi', 0, 0, 'C');
			$pdf->SetXY($x3, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'Supervisor QC', 0, 1, 'C');
		} else {
			$pdf->SetFont('times', '', 8);
			$pdf->SetTextColor(255, 0, 0);
			$margins = $pdf->getMargins();
			$pdf->SetXY($margins['left'], $y_ttd);
			$pdf->Cell($pdf->getPageWidth() - $margins['left'] - $margins['right'], 6, 'Data Belum Diverifikasi', 0, 1, 'C');
			$pdf->SetTextColor(0, 0, 0);
		}
		
		$pdf->setPrintFooter(false);
		$filename = "Pemeriksaan Proses Pengemasan_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');

	}
}

