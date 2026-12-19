<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Kekuatanmagnet extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('kekuatanmagnet_model'); 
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
			return $this->datatable_ssr->run($this->kekuatanmagnet_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'kekuatanmagnet'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kekuatanmagnet/kekuatanmagnet', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->kekuatanmagnet_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->kekuatanmagnet_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Kekuatan Magnet Trap berhasil di simpan');
				redirect('kekuatanmagnet');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Kekuatan Magnet Trap gagal di simpan');
				redirect('kekuatanmagnet');
			}
		}

		$data = array(
			'active_nav' => 'kekuatanmagnet');

		$this->load->view('partials/head', $data);
		$this->load->view('form/kekuatanmagnet/kekuatanmagnet-tambah');
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$kekuatanmagnet = $this->kekuatanmagnet_model->get_by_uuid($uuid);
		if (!$kekuatanmagnet) {
			show_404();
		}
		$rules = $this->kekuatanmagnet_model->rules();
		$this->form_validation->set_rules($rules);
		$mode_audit = $this->input->get('mode') === 'audit';

		if ($this->form_validation->run() == TRUE) {
			if ((int) $kekuatanmagnet->is_audit === 1) {
				$update = $this->kekuatanmagnet_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Kekuatan Magnet Trap berhasil di Update';
				$error_msg = 'Data ' . $label . 'Kekuatan Magnet Trap gagal di Update';
			} else {
				$update = $this->kekuatanmagnet_model->update($uuid);
				$success_msg = 'Data Kekuatan Magnet berhasil di Update';
				$error_msg = 'Data Kekuatan Magnet gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $kekuatanmagnet->is_audit === 1 && !is_mode_audit()) {
				redirect('kekuatanmagnet/audit');
			}

			redirect('kekuatanmagnet');
		}

		$data = [
			'kekuatanmagnet' => $kekuatanmagnet,
			'active_nav' => ($mode_audit || (int) $kekuatanmagnet->is_audit === 1) ? 'kekuatanmagnet' : 'kekuatanmagnet'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kekuatanmagnet/kekuatanmagnet-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->kekuatanmagnet_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('kekuatanmagnet/edit/' . $item->uuid);
			return;
		}

		$audit = $this->kekuatanmagnet_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('kekuatanmagnet/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->kekuatanmagnet_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('kekuatanmagnet');
			return;
		}

		redirect('kekuatanmagnet/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->kekuatanmagnet_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kekuatanmagnet_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'kekuatanmagnet'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kekuatanmagnet/kekuatanmagnet-audit', $data);
		$this->load->view('partials/footer');
	}
	
	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('kekuatanmagnet');
		}
		$deleted = $this->kekuatanmagnet_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('kekuatanmagnet');
	}

	public function trash()
	{
		$this->kekuatanmagnet_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kekuatanmagnet_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'kekuatanmagnet'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kekuatanmagnet/kekuatanmagnet-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->kekuatanmagnet_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('kekuatanmagnet/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$kekuatanmagnet = $this->kekuatanmagnet_model->get_by_uuid($uuid);
		if (!$kekuatanmagnet) show_404();

		$data = ['kekuatanmagnet' => $kekuatanmagnet, 'active_nav' => 'kekuatanmagnet'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kekuatanmagnet/kekuatanmagnet-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$kekuatanmagnet = $this->kekuatanmagnet_model->get_by_uuid($uuid);
		if (!$kekuatanmagnet) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $kekuatanmagnet->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->kekuatanmagnet_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kekuatanmagnet_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->kekuatanmagnet_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kekuatanmagnet_model->approve_produksi($uuid)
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

		$jml = $this->kekuatanmagnet_model->approve_multi($tanggal);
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

		$jml = $this->kekuatanmagnet_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->kekuatanmagnet_model->import_config(), 'Template_Kekuatan_Magnet.xlsx');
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
			redirect('kekuatanmagnet');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->kekuatanmagnet_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('kekuatanmagnet');
	}

	public function summary()
	{
		$s = $this->kekuatanmagnet_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	public function cetak()
	{
		$bulan = $this->input->get('bulan');
		$audit = $this->input->get('mode') === 'audit';

		log_message('debug', 'Bulan yang dipilih: ' . print_r($bulan, true));
		log_message('debug', 'Mode audit: ' . ($audit ? 'YES' : 'NO'));

		if (empty($bulan)) {
			show_error('Tidak ada bulan yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(22);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$bulanNum = date('m', strtotime($bulan));
		$tahunNum = date('Y', strtotime($bulan));

		$kekuatanmagnet_data = $this->kekuatanmagnet_model->get_by_bulan($bulanNum, $tahunNum, $audit);
		$kekuatanmagnet_data_verif = $this->kekuatanmagnet_model->get_last_verif_by_bulan($bulanNum, $tahunNum, $audit);

		if (!$kekuatanmagnet_data || !$kekuatanmagnet_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk bulan yang dipilih.'
			);
			redirect($audit && !is_mode_audit() ? 'kekuatanmagnet/audit' : 'kekuatanmagnet');
		}

		$data['kekuatanmagnet'] = $kekuatanmagnet_data_verif;
		$data['kekuatanmagnet']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kekuatanmagnet']->username);
		$data['kekuatanmagnet']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kekuatanmagnet']->nama_spv);
		$data['kekuatanmagnet']->nama_lengkap_produksi = $data['kekuatanmagnet']->nama_produksi;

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

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['kekuatanmagnet']->date;
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$pdf->Write(8, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(4);

		$pdf->SetFont('times', '', 9);
		$pdf->Cell(30, 12, 'Hari/Tanggal', 1, 0, 'C');
		$pdf->Cell(51, 12, 'Nama Alat', 1, 0, 'C');
		$pdf->Cell(35, 12, 'Nilai Pengukuran (Gauss)', 1, 0, 'C');
		$pdf->Cell(40, 12, 'Keterangan', 1, 0, 'C');
		$pdf->Cell(38, 6, 'Paraf', 1, 1, 'C');
		$pdf->Cell(156, 12, '', 0, 0, 'L');
		$pdf->Cell(19, 6, 'QC', 1, 0, 'C');
		$pdf->Cell(19, 6, 'Prod', 1, 1, 'C');

		foreach ($kekuatanmagnet_data as $kekuatanmagnet) {
			$nama_alat = $kekuatanmagnet->nama_alat ?: '-';
			$nilai = $kekuatanmagnet->nilai ?: '-';
			$keterangan = !empty($kekuatanmagnet->keterangan) ? $kekuatanmagnet->keterangan : '-';
			$username = !empty($kekuatanmagnet->username) ? ($this->pegawai_model->get_nama_lengkap($kekuatanmagnet->username) ?: $kekuatanmagnet->username) : '-';
			$nama_produksi = !empty($kekuatanmagnet->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($kekuatanmagnet->nama_produksi) ?: $kekuatanmagnet->nama_produksi) : '-';

			$pdf->SetFont('times', '', 8);
			$lines = max(
				$pdf->getNumLines($formatted_date, 30),
				$pdf->getNumLines($nama_alat, 51),
				$pdf->getNumLines($nilai, 35),
				$pdf->getNumLines($keterangan, 40),
				$pdf->getNumLines($username, 19),
				$pdf->getNumLines($nama_produksi, 19)
			);
			$h = max(6, $lines * 4);

			$pdf->MultiCell(30, $h, $formatted_date, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(51, $h, $nama_alat, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(35, $h, $nilai, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(40, $h, $keterangan, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(19, $h, $username, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(19, $h, $nama_produksi, 1, 'C', false, 1, '', '', true, 0, false, true, $h, 'M');
		}

		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(195, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R'); 
		$pdf->SetY($pdf->GetY() + 2); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($kekuatanmagnet_data as $item) {
			if (!empty($item->catatan)) {
				$tgl_catatan = !empty($item->date) ? date('d-m', strtotime($item->date)) : '-';
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(10, 4, $tgl_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(50, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($kekuatanmagnet_data as $item) {
			if ($item->status_spv != '1') {
				$status_verifikasi = false;
				break;
			}
		}

		$pdf->SetFont('times', '', 8);
		$pdf->SetTextColor(0, 0, 0);

		if ($status_verifikasi) {
			$y_verifikasi = $y_after_keterangan;
			$pdf->SetXY(150, $y_verifikasi + 5);
			$pdf->Cell(49, 5, 'Disetujui Oleh,', 0, 0, 'C');
			$update_tanggal = (new DateTime($data['kekuatanmagnet']->tgl_update_spv))->format('d-m-Y | H:i');
			$qr_text = "Diverifikasi secara digital oleh,\n" . $data['kekuatanmagnet']->nama_lengkap_spv . "\nSPV QC New Seasoning\n" . $update_tanggal;
			$pdf->write2DBarcode($qr_text, 'QRCODE,L', 167, $y_verifikasi + 10, 15, 15, null, 'N');
			$pdf->SetXY(150, $y_verifikasi + 24);
			$pdf->Cell(49, 5, 'Supervisor QC', 0, 0, 'C');
		} else {
			$pdf->SetTextColor(255, 0, 0); 
			$pdf->SetFont('times', '', 8);
			$pdf->SetXY(100, $y_after_keterangan);
			$pdf->Cell(80, 5, 'Data Belum Diverifikasi', 0, 0, 'C');
		}

		$pdf->setPrintFooter(false);

		$currentDate = date('d-m-Y', strtotime($tanggal));
		$filename = "Pemeriksaan Magnet Trap_{$currentDate}.pdf";
		$pdf->Output($filename, 'I');
	}
}

