<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Retain extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('retain_model');
		$this->load->model('plant_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('produk_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	}

	public function index() 
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->retain_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'retain'];
		
		$this->load->view('partials/head', $data);
		$this->load->view('form/retain/retain', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->retain_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->retain_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Retain Sample Report berhasil di simpan');
				redirect('retain');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Retain Sample Report gagal di simpan');
				redirect('retain');
			}
		}

		$data = array(
			'active_nav' => 'retain', 
			'produk' => $this->produk_model->get_all(),
			'plant' => $this->plant_model->get_all(),
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/retain/retain-tambah');
		$this->load->view('partials/footer');
	}

		// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$retain = $this->retain_model->get_by_uuid($uuid);
		if (!$retain) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->retain_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $retain->is_audit === 1) {
				$update = $this->retain_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Retain Sample Report berhasil di Update';
				$error_msg = 'Data ' . $label . 'Retain Sample Report gagal di Update';
			} else {
				$update = $this->retain_model->update($uuid);
				$success_msg = 'Data Retain Sample berhasil di Update';
				$error_msg = 'Data Retain Sample gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $retain->is_audit === 1 && !is_mode_audit()) {
				redirect('retain/audit');
			}

			redirect('retain');
		}

		$data = [
			'retain' => $retain,
			'plant' => $this->plant_model->get_all(),
			'produk' => $this->produk_model->get_all(),
			'active_nav' => ($mode_audit || (int) $retain->is_audit === 1) ? 'retain' : 'retain'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/retain/retain-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->retain_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('retain/edit/' . $item->uuid);
			return;
		}

		$audit = $this->retain_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('retain/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->retain_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('retain');
			return;
		}

		redirect('retain/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->retain_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->retain_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'retain'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/retain/retain-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('retain');
		}
		$deleted = $this->retain_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('retain');
	}

	public function trash()
	{
		$this->retain_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->retain_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'retain'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/retain/retain-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->retain_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('retain/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$retain = $this->retain_model->get_retain_with_plant($uuid);
		if (!$retain) show_404();

		$data = ['retain' => $retain, 'active_nav' => 'retain'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/retain/retain-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$retain = $this->retain_model->get_by_uuid($uuid);

		if (!$retain) {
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
		$uuid = uuid_audit($this->retain_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		$berhasil = $this->retain_model->verifikasi_update(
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

		$jml = $this->retain_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->retain_model->import_config(), 'Template_Retain_Sample.xlsx');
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
			redirect('retain');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->retain_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, plant, deskripsi, dan kode produksi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('retain');
	}

	public function summary()
	{
		$s = $this->retain_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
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

		$form = $this->data_form_model->get_by_id(17);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$retain_data = $this->retain_model->get_by_date($tanggal, $audit);
		$retain_data_verif = $this->retain_model->get_last_verif_by_date($tanggal, $audit);

		if (!$retain_data || !$retain_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'retain/audit' : 'retain');
		}

		$data['retain'] = $retain_data_verif;
		$data['retain']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['retain']->username);
		$data['retain']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['retain']->nama_spv);
		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(10, 10, 10);
		$pdf->AddPage();
		$pdf->SetFont('times', 'B', 12);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 10, 10, 35);
		} else {
			$pdf->Write(7, "Logo tidak ditemukan\n");
		}

		$pdf->Write(8, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);


		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['retain']->date;
		$datetime = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$pdf->SetFont('times', '', 9);
		$pdf->SetX(10);

		$label_width = 35; 
		$value_width = 80;

		$pdf->Cell($label_width, 5, 'Plant', 0, 0); 
		$pdf->Cell(2, 5, ':', 0, 0); 
		$pdf->Cell($value_width, 5, $data['retain']->nama_plant, 0, 1);

		$pdf->Cell($label_width, 5, 'Sample Type', 0, 0); 
		$pdf->Cell(2, 5, ':', 0, 0); 
		$pdf->Cell($value_width, 5, $data['retain']->sample_type, 0, 1);

		$pdf->Cell($label_width, 5, 'Collection Date', 0, 0); 
		$pdf->Cell(2, 5, ':', 0, 0); 
		$pdf->Cell($value_width, 5, $formatted_date, 0, 1);

		$pdf->Cell($label_width, 5, 'Sample Storage', 0, 0); 
		$pdf->Cell(2, 5, ':', 0, 0); 
		$pdf->Cell($value_width, 5, $data['retain']->sample_storage, 0, 1);
		$pdf->Ln(2); 
		$pdf->SetFont('times', '', 10);
		$pdf->Cell(12, 10, 'No', 1, 0, 'C');
		$pdf->Cell(40, 10, 'Description', 1, 0, 'C');
		$pdf->Cell(50, 10, 'Production Code', 1, 0, 'C');
		$pdf->Cell(30, 10, 'Best Before', 1, 0, 'C');
		$pdf->Cell(30, 10, 'Quantity (gr)', 1, 0, 'C');
		$pdf->Cell(30, 10, 'Remarks', 1, 1, 'C');

		$no = 1;
		foreach ($retain_data as $retain) {
			$bb = $retain->best_before;
			$date = new DateTime($bb);
			$formatted_date = $date->format('d - m - Y');

			$cols = [
				$no,
				$retain->deskripsi ?: '-',
				$retain->kode_produksi ?: '-',
				$formatted_date,
				$retain->quantity ?: '-',
				$retain->remark ?: '-'
			];

			$widths = [12, 40, 50, 30, 30, 30];
			$maxLines = 1;

			foreach ($cols as $i => $text) {
				$maxLines = max($maxLines, $pdf->getNumLines($text, $widths[$i]));
			}

			$rowHeight = max(6, $maxLines * 4);
			$x = $pdf->GetX();
			$y = $pdf->GetY();
			$posX = $x;

			$pdf->SetFont('times', '', 9);

			foreach ($cols as $i => $text) {
				$pdf->MultiCell($widths[$i], $rowHeight, $text, 1, 'C', false, 0, $posX, $y, true, 0, false, true, $rowHeight, 'M');
				$posX += $widths[$i];
			}

			$pdf->SetXY($x, $y + $rowHeight);
			$no++;
		}

		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(193, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 
		$pdf->SetY($pdf->GetY() + 2); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($retain_data as $item) {
			if (!empty($item->catatan)) {
				$pdf->Cell(13, 0, '', 0, 0, 'L'); 
				$pdf->Cell(13, 0, ' - ' . $item->catatan, 0, 1, 'L');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($retain_data as $item) {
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

		foreach ($retain_data as $item) {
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

		$spv_tanggal = !empty($data['retain_data']->tgl_update_spv)
		? (new DateTime($data['retain']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['retain']->nama_lengkap_spv . "\n"
		. "Supervisor QC New Seasoning\n"
		. $spv_tanggal;

		if ($status_verifikasi) {
			$pdf->SetFont('times', '', 8);
			$pdf->SetXY(20, $y_ttd);
			$pdf->Cell(45, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY(85, $y_ttd);
			$pdf->Cell(175, 5, 'Disetujui Oleh,', 0, 1, 'C');
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', 35,$y_ttd + 5, $qr_size, $qr_size, null, 'N');
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', 165, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			$pdf->SetXY(20, $y_ttd + 20);
			$pdf->Cell(45, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY(85, $y_ttd + 20);
			$pdf->Cell(175, 5, 'Supervisor QC', 0, 1, 'C');
		} else {
			$pdf->SetFont('times', '', 8);
			$pdf->SetTextColor(255, 0, 0);
			$pdf->SetXY(80, $y_ttd);
			$pdf->Cell(80, 6, 'Data Belum Diverifikasi', 0, 1, 'C');
			$pdf->SetTextColor(0, 0, 0);
		}


		$pdf->setPrintFooter(false);
		$filename = "Retain Sample_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}
}

