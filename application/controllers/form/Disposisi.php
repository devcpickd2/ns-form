<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Disposisi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->model('auth_model'); 
		$this->load->model('disposisi_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){ 
			redirect('login');
		}
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->disposisi_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'disposisi'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/disposisi/disposisi', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->disposisi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) { 
			$insert = $this->disposisi_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Disposisi Produk dan Prosedur berhasil di simpan');
				redirect('disposisi');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Disposisi Produk dan Prosedur gagal di simpan');
				redirect('disposisi');
			}
		}

		$data = array(
			'active_nav' => 'disposisi');

		$this->load->view('partials/head', $data);
		$this->load->view('form/disposisi/disposisi-tambah');
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$disposisi = $this->disposisi_model->get_by_uuid($uuid);
		if (!$disposisi) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->disposisi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $disposisi->is_audit === 1) {
				$update = $this->disposisi_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Disposisi Produk berhasil di Update';
				$error_msg = 'Data ' . $label . 'Disposisi Produk gagal di Update';
			} else {
				$update = $this->disposisi_model->update($uuid);
				$success_msg = 'Data Disposisi Produk dan Prosedur berhasil di Update';
				$error_msg = 'Data Disposisi Produk dan Prosedur gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $disposisi->is_audit === 1 && !is_mode_audit()) {
				redirect('disposisi/audit');
			}
			redirect('disposisi');
		}

		$data = [
			'disposisi' => $disposisi,
			'active_nav' => ($mode_audit || (int) $disposisi->is_audit === 1) ? 'disposisi' : 'disposisi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/disposisi/disposisi-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->disposisi_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('disposisi/edit/' . $item->uuid);
			return;
		}

		$audit = $this->disposisi_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('disposisi/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->disposisi_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('disposisi');
			return;
		}

		redirect('disposisi/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->disposisi_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->disposisi_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'disposisi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/disposisi/disposisi-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('disposisi');
		}
		$deleted = $this->disposisi_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('disposisi');
	}

	public function trash()
	{
		$this->disposisi_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->disposisi_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'disposisi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/disposisi/disposisi-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->disposisi_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('disposisi/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$disposisi = $this->disposisi_model->get_by_uuid($uuid);
		if (!$disposisi) show_404();

		$data = ['disposisi' => $disposisi, 'active_nav' => 'disposisi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/disposisi/disposisi-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$disposisi = $this->disposisi_model->get_by_uuid($uuid);
		if (!$disposisi) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $disposisi->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->disposisi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->disposisi_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		return $this->disposisi_model->approve_produksi($uuid)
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

		$jml = $this->disposisi_model->approve_multi($tanggal);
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

		$jml = $this->disposisi_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->disposisi_model->import_config(), 'Template_Disposisi.xlsx');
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
			redirect('disposisi');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->disposisi_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal dan nomor sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('disposisi');
	}

	public function summary()
	{
		$s = $this->disposisi_model->get_summary($this->input->get('tanggal'));
		$this->output->set_content_type('application/json')->set_output(json_encode($s));
	}

	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');
		// mode audit
		$audit = $this->input->post('mode') === 'audit';

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(19);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$disposisi_data = $this->disposisi_model->get_by_date($tanggal, $audit);
		$disposisi_data_verif = $this->disposisi_model->get_last_verif_by_date($tanggal, $audit);

		if (!$disposisi_data || !$disposisi_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'disposisi/audit' : 'disposisi');
		}
		$data['disposisi'] = $disposisi_data_verif;
		$data['disposisi']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['disposisi']->username);
		$data['disposisi']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['disposisi']->nama_spv);
		// $data['disposisi']->nama_lengkap_produksi =  $this->pegawai_model->get_nama_lengkap($data['disposisi']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(10, 14, 10);
		$pdf->AddPage();

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['disposisi']->date;
		$date = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$labelWidth = 30;
		$colonWidth = 2;
		$valueWidth = 153;
		$totalWidth = $labelWidth + $colonWidth + $valueWidth;

		$startX = 15;
		$startY = $pdf->GetY(); 

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 16, 16, 40);
		} else {
			$pdf->Write(7, "Logo tidak ditemukan\n");
		}
		$pdf->Ln(5);
		$pdf->SetFont('times', 'B', 13);
		$pdf->Write(7, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);
		$pdf->SetFont('times', '', 10);
		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Nomor', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->nomor, 0, 'L');

		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Tanggal', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $formatted_date, 0, 'L');

		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Kepada', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->kepada, 0, 'L');
		$pdf->Ln(3);
		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Disposisi', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->disposisi, 0, 'L');
		$pdf->Ln(5);
		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Dasar Disposisi', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->dasar_disposisi, 0, 'L');
		$pdf->Ln(5);
		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Uraian Disposisi', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->uraian_disposisi, 0, 'L');
		$pdf->Ln(5);
		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'Catatan', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->catatan, 0, 'L');
		$pdf->Cell($colonWidth, 2, '', 0, 1, 'L');
		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(190, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 
		$endY = $pdf->GetY(); 
		$pdf->Rect($startX, $startY, $totalWidth, $endY - $startY);

		$pdf->SetFont('times', '', 10);
		$ccStartY = $pdf->GetY();
		$pdf->SetX($startX);
		$pdf->Cell($labelWidth, 5, 'CC', 0, 0, 'L');
		$pdf->Cell($colonWidth, 5, ':', 0, 0, 'L');
		$afterLabelX = $pdf->GetX();
		$afterLabelY = $pdf->GetY();
		$pdf->SetXY($afterLabelX, $afterLabelY);
		$pdf->MultiCell($valueWidth, 5, $data['disposisi']->cc, 0, 'L');
		$pdf->Cell($colonWidth, 2, '', 0, 1, 'L');
		$ccEndY = $pdf->GetY();
		$pdf->Rect($startX, $ccStartY, $totalWidth, $ccEndY - $ccStartY);

		$boxWidth = $totalWidth / 3;
		$boxHeight = 42; 
		$pdf->Rect($startX, $ccEndY, $totalWidth, $boxHeight);
		$pdf->Line($startX + $boxWidth, $ccEndY, $startX + $boxWidth, $ccEndY + $boxHeight);
		$pdf->Line($startX + 2 * $boxWidth, $ccEndY, $startX + 2 * $boxWidth, $ccEndY + $boxHeight);
		$pdf->SetFont('times', '', 10);

		$labelY    = $ccEndY + 2;  
		$lineY     = $labelY + 25; 
		$titleY    = $lineY + 5; 

		$pdf->SetXY($startX, $labelY);
		$pdf->Cell($boxWidth, 6, 'Dibuat Oleh :', 0, 0, 'C');
		$pdf->SetXY($startX, $lineY);
		$pdf->Cell($boxWidth, 6, '(_____________)', 0, 0, 'C');
		$pdf->SetXY($startX, $titleY);
		$pdf->Cell($boxWidth, 6, 'Spv. QC', 0, 0, 'C');
		$pdf->SetXY($startX + $boxWidth, $labelY);
		$pdf->Cell($boxWidth, 6, 'Mengetahui :', 0, 0, 'C');
		$pdf->SetXY($startX + $boxWidth, $lineY);
		$pdf->Cell($boxWidth / 2, 6, '(___________)', 0, 0, 'C');
		$pdf->Cell($boxWidth / 2, 6, '(___________)', 0, 0, 'C');
		$pdf->SetXY($startX + $boxWidth, $titleY);
		$pdf->Cell($boxWidth / 2, 6, 'Spv. Produksi', 0, 0, 'C');
		$pdf->Cell($boxWidth / 2, 6, 'Manager Produksi', 0, 0, 'C');
		$pdf->SetXY($startX + 2 * $boxWidth, $labelY);
		$pdf->Cell($boxWidth, 6, 'Diperiksa Oleh :', 0, 0, 'C');
		$pdf->SetXY($startX + 2 * $boxWidth, $lineY);
		$pdf->Cell($boxWidth, 6, '(_____________)', 0, 0, 'C');
		$pdf->SetXY($startX + 2 * $boxWidth, $titleY);
		$pdf->Cell($boxWidth, 6, 'Manager QC', 0, 0, 'C');

		$pdf->setPrintFooter(false);
		$filename = "Pemeriksaan disposisi Produk_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}
}

