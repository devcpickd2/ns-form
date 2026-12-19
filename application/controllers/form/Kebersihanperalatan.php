<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Kebersihanperalatan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('kebersihanperalatan_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('peralatan_model');
		$this->load->model('Master_audit_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihanperalatan_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'kebersihanperalatan'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanperalatan/kebersihanperalatan', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->kebersihanperalatan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->kebersihanperalatan_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Kebersihan Peralatan berhasil disimpan');
				redirect('kebersihanperalatan');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Kebersihan Peralatan gagal disimpan');
				redirect('kebersihanperalatan');
			}
		}

		$data = array(
			'active_nav' => 'kebersihanperalatan',
			'alat_list' => $this->peralatan_model->get_all()
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanperalatan/kebersihanperalatan-tambah', $data);
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$kebersihanperalatan = $this->kebersihanperalatan_model->get_by_uuid($uuid);
		if (!$kebersihanperalatan) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $kebersihanperalatan->is_audit === 1;
		$audit_rules = [];

		if ($mode_audit || $is_audit) {
			$audit_rules = $this->Master_audit_model->get_active_by_form('kebersihan_peralatan');

			$standar_kondisi = '';
			foreach ($audit_rules as $rule) {
				if ($rule->field_name === 'kondisi') {
					$standar_kondisi = $rule->standard_value;
					break;
				}
			}

			if ($standar_kondisi !== '') {
				$peralatan = json_decode($kebersihanperalatan->peralatan);

				if (is_array($peralatan)) {
					foreach ($peralatan as $item) {
						if (!isset($item->kondisi) || $item->kondisi === '' || $item->kondisi !== $standar_kondisi) {
							$item->kondisi = $standar_kondisi;
						}
					}

					$kebersihanperalatan->peralatan = json_encode($peralatan);
				}
			}
		}

		$rules = $this->kebersihanperalatan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ($is_audit) {
				$update = $this->kebersihanperalatan_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Kebersihan Peralatan berhasil di Update';
				$error_msg = 'Data ' . $label . 'Kebersihan Peralatan gagal di Update';
			} else {
				$update = $this->kebersihanperalatan_model->update($uuid);
				$success_msg = 'Data Kebersihan Peralatan berhasil di Update';
				$error_msg = 'Data Kebersihan Peralatan gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $kebersihanperalatan->is_audit === 1 && !is_mode_audit()) {
				redirect('kebersihanperalatan/audit');
			}
			redirect('kebersihanperalatan');
		}

		$data = [
			'kebersihanperalatan' => $kebersihanperalatan,
			'audit_rules' => $audit_rules,
			'active_nav' => ($mode_audit || $is_audit) ? 'kebersihanperalatan' : 'kebersihanperalatan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanperalatan/kebersihanperalatan-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->kebersihanperalatan_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('kebersihanperalatan/edit/' . $item->uuid);
			return;
		}

		$audit = $this->kebersihanperalatan_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('kebersihanperalatan/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->kebersihanperalatan_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('kebersihanperalatan');
			return;
		}

		redirect('kebersihanperalatan/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->kebersihanperalatan_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihanperalatan_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'kebersihanperalatan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanperalatan/kebersihanperalatan-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('kebersihanperalatan');
		}
		$deleted = $this->kebersihanperalatan_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('kebersihanperalatan');
	}

	public function trash()
	{
		$this->kebersihanperalatan_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihanperalatan_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'kebersihanperalatan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanperalatan/kebersihanperalatan-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->kebersihanperalatan_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('kebersihanperalatan/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$kebersihanperalatan = $this->kebersihanperalatan_model->get_by_uuid($uuid);
		if (!$kebersihanperalatan) show_404();

		$data = ['kebersihanperalatan' => $kebersihanperalatan, 'active_nav' => 'kebersihanperalatan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanperalatan/kebersihanperalatan-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$kebersihanperalatan = $this->kebersihanperalatan_model->get_by_uuid($uuid);
		if (!$kebersihanperalatan) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $kebersihanperalatan->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->kebersihanperalatan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kebersihanperalatan_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->kebersihanperalatan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kebersihanperalatan_model->approve_produksi($uuid)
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

		$jml = $this->kebersihanperalatan_model->approve_multi($tanggal);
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

		$jml = $this->kebersihanperalatan_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->kebersihanperalatan_model->import_config(), 'Template_Kebersihan_Peralatan.xlsx');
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
			redirect('kebersihanperalatan');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->kebersihanperalatan_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal dan shift sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('kebersihanperalatan');
	}

	public function summary()
	{
		$s = $this->kebersihanperalatan_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');  
		$shift   = $this->input->post('shift'); 
		$audit = $this->input->post('mode') === 'audit';

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(24);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$kebersihanperalatan_data = $this->kebersihanperalatan_model->get_by_date($tanggal, $shift, $audit); 
		$kebersihanperalatan_data_verif = $this->kebersihanperalatan_model->get_last_verif_by_date($tanggal, $shift, $audit); 

		if (!$kebersihanperalatan_data || !$kebersihanperalatan_data_verif) {
			$this->session->set_flashdata('error_msg', 'Data tidak ditemukan untuk tanggal yang dipilih.');
			redirect($audit && !is_mode_audit() ? 'kebersihanperalatan/audit' : 'kebersihanperalatan');
		}

		$data['kebersihanperalatan'] = $kebersihanperalatan_data_verif;

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(10, 14, 10);
		$pdf->AddPage();
		$pdf->SetFont('times', 'B', 12);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 10, 10, 38);
		} else {
			$pdf->Write(7, "Logo tidak ditemukan\n");
		}

		$pdf->Write(7, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['kebersihanperalatan']->date;
		$date = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$pdf->SetFont('times', '', 10);
		$pdf->SetX(10);
		$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_date);
		$pdf->SetX($pdf->GetX() + 20);
		$pdf->Write(0, 'Shift: ' . $data['kebersihanperalatan']->shift);
		$pdf->Ln(5);

		$pdf->SetFont('times', '', 11);

		$pdf->Cell(15, 12, 'No.', 1, 0, 'C');
		$pdf->Cell(40, 12, 'Peralatan', 1, 0, 'C');
		$pdf->Cell(30, 6, 'Kondisi', 1, 0, 'C');
		$pdf->Cell(68, 12, 'Problem', 1, 0, 'C');
		$pdf->Cell(40, 12, 'Tindakan Koreksi', 1, 0, 'C');
		$pdf->Cell(10, 6, '', 0, 1, 'C');

		$pdf->Cell(55, 12, '', 0, 0, 'L');
		$pdf->Cell(15, 6, 'Bersih', 1, 0, 'C');
		$pdf->Cell(15, 6, 'Kotor', 1, 0, 'C');
		$pdf->Cell(108, 0, '', 0, 0, 'C');
		$pdf->Cell(10, 6, '', 0, 1, 'C');

		$no = 1;
		foreach ($kebersihanperalatan_data as $kebersihanperalatan) {
			$peralatan_detail = json_decode($kebersihanperalatan->peralatan);
			if (!empty($peralatan_detail)) {
				foreach ($peralatan_detail as $item) {
					$pdf->SetFont('times', '', 9);

					$nama = $item->nama ?: '-';
					$kondisi = $item->kondisi ?: '-';
					$problem = $item->problem ?: '-';
					$tindakan = $item->tindakan ?: '-';

					$lines = max(
						$pdf->getNumLines($nama, 40),
						$pdf->getNumLines($kondisi, 30),
						$pdf->getNumLines($problem, 68),
						$pdf->getNumLines($tindakan, 40)
					);
					$h = max(5, $lines * 4);

					$pdf->Cell(15, $h, $no, 1, 0, 'C');
					$pdf->MultiCell(40, $h, $nama, 1, 'L', false, 0, '', '', true, 0, false, true, $h, 'M');
					$pdf->MultiCell(30, $h, $kondisi, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
					$pdf->MultiCell(68, $h, $problem, 1, 'L', false, 0, '', '', true, 0, false, true, $h, 'M');
					$pdf->MultiCell(40, $h, $tindakan, 1, 'L', false, 1, '', '', true, 0, false, true, $h, 'M');

					$no++;
				}
			}
		}

		$data['kebersihanperalatan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kebersihanperalatan']->username);
		$data['kebersihanperalatan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kebersihanperalatan']->nama_spv);
		$data['kebersihanperalatan']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['kebersihanperalatan']->nama_produksi);

		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(194, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 

		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 7);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($kebersihanperalatan_data as $item) {
			if (!empty($item->catatan)) {
				$pdf->Cell(10, 0, '', 0, 0, 'L'); 
				$pdf->Cell(200, 0, ' - ' . $item->catatan, 0, 1, 'L');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($kebersihanperalatan_data as $item) {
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

		foreach ($kebersihanperalatan_data as $item) {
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

		if (!empty($data['kebersihanperalatan']->nama_lengkap_produksi) && !empty($data['kebersihanperalatan']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['kebersihanperalatan']->tgl_update_produksi ?? $data['kebersihanperalatan']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['kebersihanperalatan']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['kebersihanperalatan']->tgl_update_spv)
		? (new DateTime($data['kebersihanperalatan']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['kebersihanperalatan']->nama_lengkap_spv . "\n"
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
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', 35,$y_ttd + 5, $qr_size, $qr_size, null, 'N');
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

		$pdf->setPrintFooter(false);
		$filename = "Kebersihan Peralatan_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}
}

