<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Releasepacking extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('releasepacking_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('metal_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		} 
	}

	public function index() 
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->releasepacking_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'releasepacking'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/releasepacking/releasepacking', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->releasepacking_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->releasepacking_model->insert();

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Release Packing berhasil di simpan');
				redirect('releasepacking');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Release Packing gagal di simpan');
				redirect('releasepacking');
			}
		}

		$metal = $this->db->select('nama_produk, kode_produksi')
		->distinct()
		->where('is_audit', 0)
		->where('nama_produk IS NOT NULL', null, false)
		->where('kode_produksi IS NOT NULL', null, false)
		->get('metal_active')
		->result();

		$data_produk = [];

		foreach ($metal as $m) {
			if (!empty($m->nama_produk) && !empty($m->kode_produksi)) {
				$data_produk[$m->nama_produk][] = $m->kode_produksi;
			}
		}

		foreach ($data_produk as $nama => $kode) {
			$data_produk[$nama] = array_values(array_unique($kode));
		}

		$data = array(
			'active_nav' => 'releasepacking',
			'data_produk' => $data_produk,
			'releasepacking' => $this->db->select('nama_produk, kode_produksi')
			->distinct()
			->where('is_audit', 0)
			->get('release_packing_active')
			->result()
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/releasepacking/releasepacking-tambah', $data);
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$releasepacking = $this->releasepacking_model->get_by_uuid($uuid);
		if (!$releasepacking) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->releasepacking_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $releasepacking->is_audit === 1) {
				$update = $this->releasepacking_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Data Releasae Packing berhasil di Update';
				$error_msg = 'Data ' . $label . 'Data Releasae Packing gagal di Update';
			} else {
				$update = $this->releasepacking_model->update($uuid);
				$success_msg = 'Data Release Packing berhasil di Update';
				$error_msg = 'Data Release Packing gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $releasepacking->is_audit === 1 && !is_mode_audit()) {
				redirect('releasepacking/audit');
			}

			redirect('releasepacking');
		}

		$data = [
			'releasepacking' => $releasepacking,
			'active_nav' => ($mode_audit || (int) $releasepacking->is_audit === 1) ? 'releasepacking' : 'releasepacking'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/releasepacking/releasepacking-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->releasepacking_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('releasepacking/edit/' . $item->uuid);
			return;
		}

		$audit = $this->releasepacking_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('releasepacking/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->releasepacking_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('releasepacking');
			return;
		}

		redirect('releasepacking/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->releasepacking_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->releasepacking_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'releasepacking'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/releasepacking/releasepacking-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('releasepacking');
		}
		$deleted = $this->releasepacking_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('releasepacking');
	}

	public function trash()
	{
		$this->releasepacking_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->releasepacking_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'releasepacking'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/releasepacking/releasepacking-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->releasepacking_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('releasepacking/trash');
	}
	// batas fungsi delete
	
	public function detail($uuid)
	{
		$releasepacking = $this->releasepacking_model->get_by_uuid($uuid);
		if (!$releasepacking) show_404();

		$data = ['releasepacking' => $releasepacking, 'active_nav' => 'releasepacking'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/releasepacking/releasepacking-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$releasepacking = $this->releasepacking_model->get_by_uuid($uuid);

		if (!$releasepacking) {
			return $this->_json(false, 'Data tidak ditemukan');
		}

		$status  = (string) $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) {
			return $this->_json(false, 'Status tidak valid');
		}

		if ($status === '2' && $catatan === '') {
			return $this->_json(false, 'Catatan revisi wajib diisi');
		}

		// MODE AUDIT: verifikasi dilakukan pada salinan audit
		$uuid = uuid_audit($this->releasepacking_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		$berhasil = $this->releasepacking_model->verifikasi_update(
			$uuid,
			$status,
			$catatan
		);

		if ($berhasil) {
			return $this->_json(true, 'Data berhasil diverifikasi');
		}

		return $this->_json(false, 'Verifikasi gagal. Data mungkin sudah diverifikasi atau tidak ditemukan.');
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

	public function verifikasi_multi()
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$tanggal = $this->input->post('tanggal');
		if (empty($tanggal)) {
			return $this->_json(false, 'Pilih tanggal dulu');
		}

		$jml = $this->releasepacking_model->verifikasi_multi($tanggal);
		return $jml > 0
		? $this->_json(true, $jml . ' data berhasil diverifikasi')
		: $this->_json(false, 'Tidak ada data yang bisa diverifikasi pada tanggal tersebut');
	}

	public function download_template()
	{
		if (!can_access('can access add button')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}
		$this->load->library('excel_import');
		$this->excel_import->template($this->releasepacking_model->import_config(), 'Template_Release_Packing.xlsx');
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
			redirect('releasepacking');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->releasepacking_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('releasepacking');
	}

	public function summary()
	{
		$s = $this->releasepacking_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(20);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$releasepacking_data = $this->releasepacking_model->get_by_date($tanggal, $audit);
		$releasepacking_data_verif = $this->releasepacking_model->get_last_verif_by_date($tanggal, $audit);

		if (!$releasepacking_data || !$releasepacking_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			edirect($audit && !is_mode_audit() ? 'releasepacking/audit' : 'releasepacking');
		}

		$data['releasepacking'] = $releasepacking_data_verif;
		$data['releasepacking']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['releasepacking']->username);
		$data['releasepacking']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['releasepacking']->nama_spv);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(17, 16, 15);
		$pdf->SetAutoPageBreak(true, 20);
		$pdf->setPrintHeader(false);
		$pdf->setPrintFooter(false);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

		$tanggal_pdf = $data['releasepacking']->date;
		$formatted_date = date('d', strtotime($tanggal_pdf)) . ' ' . $bulan[date('n', strtotime($tanggal_pdf)) - 1] . ' ' . date('Y', strtotime($tanggal_pdf));
		$formatted_date2 = $formatted_date;

		// Fungsi untuk mencetak judul dan header tabel setiap halaman
		$header_tabel = function() use ($pdf, $form, $logo_path, $formatted_date) {
			$pdf->SetFont('times', 'B', 15);

			if (file_exists($logo_path)) {
				$pdf->Image($logo_path, 17, 14, 45);
			}

			$pdf->SetY(27);
			$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
			$pdf->Ln(5);

			$pdf->SetFont('times', '', 10);
			$pdf->SetX(17);
			$pdf->Cell(0, 5, 'Hari / Tanggal : ' . $formatted_date, 0, 1, 'L');
			$pdf->Ln(2);

			$pdf->SetFont('times', 'B', 10);
			$pdf->Cell(10, 12, 'No.', 1, 0, 'C');
			$pdf->Cell(80, 12, 'Nama Produk', 1, 0, 'C');
			$pdf->Cell(60, 12, 'Kode Produksi', 1, 0, 'C');
			$pdf->Cell(40, 12, 'Best Before', 1, 0, 'C');
			$pdf->Cell(40, 12, 'Jumlah', 1, 0, 'C');
			$pdf->Cell(60, 12, 'Keterangan', 1, 0, 'C');
			$pdf->Cell(30, 12, 'QC', 1, 1, 'C');

			$pdf->SetFont('times', '', 10);
		};

		$pdf->AddPage('L', 'LEGAL');
		$header_tabel();

		$no = 1;
		foreach ($releasepacking_data as $releasepacking) {
			$bb = $releasepacking->best_before;
			$formatted_bb = !empty($bb)
			? date('d', strtotime($bb)) . ' ' . $bulan[date('n', strtotime($bb)) - 1] . ' ' . date('Y', strtotime($bb))
			: '-';
			$username = !empty($releasepacking->username) ? ($this->pegawai_model->get_nama_lengkap($releasepacking->username) ?: $releasepacking->username) : '-';

			$cols = [
				$no,
				$releasepacking->nama_produk ?: '-',
				$releasepacking->kode_produksi ?: '-',
				$formatted_bb,
				$releasepacking->jumlah ?: '-',
				!empty($releasepacking->keterangan) ? $releasepacking->keterangan : '-',
				$username ?: '-'
			];

			$widths = [10, 80, 60, 40, 40, 60, 30];
			$aligns = ['C', 'C', 'C', 'C', 'C', 'C', 'C'];

    // Hitung jumlah baris dengan lebar efektif (dikurangi padding kiri+kanan)
			$padding = $pdf->getCellPaddings();
			$padX = $padding['L'] + $padding['R'];

			$maxLines = 1;
			foreach ($cols as $i => $text) {
				$lines = $pdf->getNumLines((string)$text, $widths[$i] - $padX);
				$maxLines = max($maxLines, $lines);
			}

    // Tinggi baris asli dari font + padding atas/bawah
			$lineHeight = $pdf->getFontSize() * $pdf->getCellHeightRatio();
			$rowHeight  = max(8, ($maxLines * $lineHeight) + $padding['T'] + $padding['B']);

			if ($pdf->GetY() + $rowHeight > $pdf->getPageHeight() - 20) {
				$pdf->AddPage('L', 'LEGAL');
				$header_tabel();
			}

			$x = $pdf->GetX();
			$y = $pdf->GetY();
			$posX = $x;

			foreach ($cols as $i => $text) {
				$pdf->MultiCell($widths[$i], $rowHeight, (string)$text, 1, $aligns[$i], false, 0, $posX, $y, true, 0, false, true, $rowHeight, 'M');
				$posX += $widths[$i];
			}

			$pdf->SetXY($x, $y + $rowHeight);
			$no++;
		}

		$pdf->SetFont('times', 'I', 8);
		$pdf->Cell(321, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($releasepacking_data as $item) {
			if ($item->status_spv != '1') {
				$status_verifikasi = false;
				break;
			}
		}

		$pdf->SetFont('times', '', 8);
		$pdf->SetTextColor(0, 0, 0);
		$y_ttd   = $pdf->GetY() + 4;
		$qr_size = 15;

		$qc_usernames  = [];
		$qc_created_at = null;

		foreach ($releasepacking_data as $item) {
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

		$qc_nama_text = !empty($qc_nama_lengkap) ? implode(', ', array_unique($qc_nama_lengkap)) : '-';
		$qc_tanggal = $qc_created_at ? (new DateTime($qc_created_at))->format('d-m-Y | H:i') : '-';
		$qr_qc_text = "Dibuat secara digital oleh,\n" . $qc_nama_text . "\n" . "QC Inspector\n" . $qc_tanggal;
		$spv_tanggal = !empty($data['releasepacking']->tgl_update_spv) ? (new DateTime($data['releasepacking']->tgl_update_spv))->format('d-m-Y | H:i') : '-';
		$qr_spv_text = "Disetujui secara digital oleh,\n" . $data['releasepacking']->nama_lengkap_spv . "\n" . "Supervisor QC New Seasoning\n" . $spv_tanggal;
		
		if ($status_verifikasi) {
			$pdf->SetFont('times', '', 8);

    // 2 kolom sama lebar
			$margins    = $pdf->getMargins();
			$lebar_area = $pdf->getPageWidth() - $margins['left'] - $margins['right'];
			$col_w      = $lebar_area / 2;
			$x1 = $margins['left'];
			$x2 = $x1 + $col_w;

			$qr1 = $x1 + ($col_w - $qr_size) / 2;
			$qr2 = $x2 + ($col_w - $qr_size) / 2;

    // judul
			$pdf->SetXY($x1, $y_ttd);
			$pdf->Cell($col_w, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd);
			$pdf->Cell($col_w, 5, 'Disetujui Oleh,', 0, 0, 'C');

    // QR
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', $qr1, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', $qr2, $y_ttd + 5, $qr_size, $qr_size, null, 'N');

    // jabatan
			$pdf->SetXY($x1, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd + 20);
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
		$filename = "Data Release Packing_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');

	}
}

