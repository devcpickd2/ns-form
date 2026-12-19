<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Kebersihankaryawan extends CI_Controller {

	public function __construct() 
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('kebersihankaryawan_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('Master_audit_model'); 
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihankaryawan_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'kebersihankaryawan'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihankaryawan/kebersihankaryawan', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->kebersihankaryawan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->kebersihankaryawan_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Kebersihan Karyawan berhasil di simpan');
				redirect('kebersihankaryawan');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Kebersihan Karyawan gagal di simpan');
				redirect('kebersihankaryawan');
			}
		}

		$data = array(
			'active_nav' => 'kebersihankaryawan');

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihankaryawan/kebersihankaryawan-tambah');
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$kebersihankaryawan = $this->kebersihankaryawan_model->get_by_uuid($uuid);
		if (!$kebersihankaryawan) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $kebersihankaryawan->is_audit === 1;

    // Ambil aturan Master Audit untuk Kebersihan Karyawan
		$audit_rules = [];
		if ($mode_audit || $is_audit) {
			$audit_rules = $this->Master_audit_model->get_active_by_form('kebersihan_karyawan');

			foreach ($audit_rules as $rule) {
				$field = $rule->field_name;
				if (property_exists($kebersihankaryawan, $field)) {
					$nilai_sekarang = $kebersihankaryawan->$field;
					$standar = $rule->standard_value;

					if ($nilai_sekarang === null || $nilai_sekarang === '' || $nilai_sekarang !== $standar) {
						$kebersihankaryawan->$field = $standar;
					}
				}
			}
		}

		$rules = $this->kebersihankaryawan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ($is_audit) {
				$update = $this->kebersihankaryawan_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Kebersihan Karyawan berhasil di Update';
				$error_msg = 'Data ' . $label . 'Kebersihan Karyawan gagal di Update';
			} else {
				$update = $this->kebersihankaryawan_model->update($uuid);
				$success_msg = 'Data Kebersihan Karyawan berhasil di Update';
				$error_msg = 'Data Kebersihan Karyawan gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $kebersihankaryawan->is_audit === 1 && !is_mode_audit()) {
				redirect('kebersihankaryawan/audit');
			}
			redirect('kebersihankaryawan');
		}

		$data = [
			'kebersihankaryawan' => $kebersihankaryawan,
			'audit_rules' => $audit_rules,
			'active_nav' => ($mode_audit || $is_audit) ? 'kebersihankaryawan' : 'kebersihankaryawan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihankaryawan/kebersihankaryawan-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->kebersihankaryawan_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('kebersihankaryawan/edit/' . $item->uuid);
			return;
		}

		$audit = $this->kebersihankaryawan_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('kebersihankaryawan/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->kebersihankaryawan_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('kebersihankaryawan');
			return;
		}

		redirect('kebersihankaryawan/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->kebersihankaryawan_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihankaryawan_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'kebersihankaryawan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihankaryawan/kebersihankaryawan-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('kebersihankaryawan');
		}
		$deleted = $this->kebersihankaryawan_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('kebersihankaryawan');
	}

	public function trash()
	{
		$this->kebersihankaryawan_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihankaryawan_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'kebersihankaryawan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihankaryawan/kebersihankaryawan-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->kebersihankaryawan_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('kebersihankaryawan/trash');
	}
	// batas fungsi delete
	
	public function detail($uuid)
	{
		$kebersihankaryawan = $this->kebersihankaryawan_model->get_by_uuid($uuid);
		if (!$kebersihankaryawan) show_404();

		$data = ['kebersihankaryawan' => $kebersihankaryawan, 'active_nav' => 'kebersihankaryawan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihankaryawan/kebersihankaryawan-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$kebersihankaryawan = $this->kebersihankaryawan_model->get_by_uuid($uuid);
		if (!$kebersihankaryawan) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $kebersihankaryawan->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->kebersihankaryawan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kebersihankaryawan_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->kebersihankaryawan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kebersihankaryawan_model->approve_produksi($uuid)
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

		$jml = $this->kebersihankaryawan_model->approve_multi($tanggal);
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

		$jml = $this->kebersihankaryawan_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->kebersihankaryawan_model->import_config(), 'Template_Kebersihan_Karyawan.xlsx');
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
			redirect('kebersihankaryawan');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->kebersihankaryawan_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, dan nama sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('kebersihankaryawan');
	}

	public function summary()
	{
		$s = $this->kebersihankaryawan_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(4);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$kebersihankaryawan_data = $this->kebersihankaryawan_model->get_by_date($tanggal, $audit);
		$kebersihankaryawan_data_verif = $this->kebersihankaryawan_model->get_last_verif_by_date($tanggal, $audit);

		if (!$kebersihankaryawan_data || !$kebersihankaryawan_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'kebersihankaryawan/audit' : 'kebersihankaryawan');
		}

		$data['kebersihankaryawan'] = $kebersihankaryawan_data_verif;
		$data['kebersihankaryawan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kebersihankaryawan']->username);
		$data['kebersihankaryawan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kebersihankaryawan']->nama_spv);
		$data['kebersihankaryawan']->nama_lengkap_produksi = $data['kebersihankaryawan']->nama_produksi;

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
		$pdf->Ln(4);

		setlocale(LC_TIME, 'IND');
		$tanggal = $data['kebersihankaryawan']->date;
		$datetime = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$kebersihankaryawan_shift = $this->kebersihankaryawan_model->get_by_date($tanggal);
		$shifts = [];

		foreach ($kebersihankaryawan_shift as $row) {
			if (!in_array($row->shift, $shifts)) {
				$shifts[] = $row->shift;
			}
		}

		$shift_text = 'Shift: ' . implode(', ', $shifts);

		$pdf->SetFont('times', '', 9);
		$pdf->SetX(10);
		$pdf->Write(0, 'Hari / Tanggal: ' . $formatted_date);
		$pdf->SetX($pdf->GetX() + 20);
		$pdf->Write(0, $shift_text);
		$pdf->Ln(5);

		$pdf->SetFont('times', '', 9);

		$pdf->Cell(10, 12, 'No.', 1, 0, 'C');
		$pdf->Cell(30, 12, 'Nama', 1, 0, 'C');
		$pdf->Cell(30, 12, 'Bagian', 1, 0, 'C');
		$pdf->Cell(80, 6, 'Kebersihan', 1, 0, 'C');
		$pdf->Cell(45, 12, 'Tindakan Koreksi', 1, 0, 'C');
		$pdf->Cell(10, 6, '', 0, 1, 'C');

		$pdf->Cell(70, 0, '', 0, 0, 'L');
		$pdf->Cell(10, 6, '1', 1, 0, 'C');
		$pdf->Cell(10, 6, '2', 1, 0, 'C');
		$pdf->Cell(10, 6, '3', 1, 0, 'C');
		$pdf->Cell(10, 6, '4', 1, 0, 'C');
		$pdf->Cell(10, 6, '5', 1, 0, 'C');
		$pdf->Cell(10, 6, '6', 1, 0, 'C');
		$pdf->Cell(10, 6, '7', 1, 0, 'C');
		$pdf->Cell(10, 6, '8', 1, 0, 'C');
		$pdf->Cell(10, 0, '', 0, 0, 'C');
		$pdf->Cell(10, 6, '', 0, 1, 'C');

		$no = 1;
		foreach ($kebersihankaryawan_data as $kebersihankaryawan) {
			$pdf->SetFont('times', '', 8);

			$nama = $kebersihankaryawan->nama ?: '-';
			$bagian = $kebersihankaryawan->bagian ?: '-';
			$tindakan = $kebersihankaryawan->tindakan ?: '-';

			$lines = max(
				$pdf->getNumLines($nama, 30),
				$pdf->getNumLines($bagian, 30),
				$pdf->getNumLines($tindakan, 45)
			);
			$h = max(6, $lines * 4);

			$pdf->Cell(10, $h, $no, 1, 0, 'C');
			$pdf->MultiCell(30, $h, $nama, 1, 'L', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(30, $h, $bagian, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');

			$pdf->SetFont('dejavusans', '', 10);
			$pdf->Cell(10, $h, ($kebersihankaryawan->seragam == 'ok') ? '✔' : (($kebersihankaryawan->seragam == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->apron == 'ok') ? '✔' : (($kebersihankaryawan->apron == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->tangan_kuku == 'ok') ? '✔' : (($kebersihankaryawan->tangan_kuku == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->kosmetik == 'ok') ? '✔' : (($kebersihankaryawan->kosmetik == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->perhiasan == 'ok') ? '✔' : (($kebersihankaryawan->perhiasan == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->masker == 'ok') ? '✔' : (($kebersihankaryawan->masker == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->topi_hairnet == 'ok') ? '✔' : (($kebersihankaryawan->topi_hairnet == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');
			$pdf->Cell(10, $h, ($kebersihankaryawan->sepatu == 'ok') ? '✔' : (($kebersihankaryawan->sepatu == 'tidak oke') ? '✘' : '−'), 1, 0, 'C');

			$pdf->SetFont('times', '', 8);
			$pdf->MultiCell(45, $h, $tindakan, 1, 'L', false, 1);

			$no++;
		}

		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(196, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 

		$nama_spv = $data['kebersihankaryawan']->nama_spv;
		$tanggal_update = $data['kebersihankaryawan']->tgl_update_spv;
		$update = new DateTime($tanggal_update); 
		$update_tanggal = $update->format('d-m-Y | H:i');

		$status_verifikasi = true;

		foreach ($kebersihankaryawan_data as $item) {
			if ($item->status_spv != '1') {
				$status_verifikasi = false;
				break; 
			}
		}

		$pdf->SetY($pdf->GetY() ); 
		$pdf->SetFont('times', '', 7);
		$pdf->Cell(10, 3, 'Keterangan : ', 0, 1, 'L'); 
		$pdf->Cell(30, 3, '1. Seragam', 0, 0, 'L');
		$pdf->Cell(30, 3, '4. Kosmetik', 0, 0, 'L'); 
		$pdf->Cell(40, 3, '7. Topi/Hairnet', 0, 0, 'L'); 
		$pdf->Cell(30, 3, 'V = OK', 0, 1, 'L'); 
		$pdf->Cell(30, 3, '2. Apron', 0, 0, 'L');
		$pdf->Cell(30, 3, '5. Perhiasan', 0, 0, 'L'); 
		$pdf->Cell(40, 3, '8. Sepatu Kerja', 0, 0, 'L');
		$pdf->Cell(30, 3, 'X = Tidak OK', 0, 1, 'L');  
		$pdf->Cell(30, 3, '3. Tangan dan Kuku', 0, 0, 'L');
		$pdf->Cell(70, 3, '6. Masker', 0, 0, 'L');
		$pdf->Cell(30, 3, ' -  = Tidak ada atau tidak digunakan', 0, 1, 'L');   
		$pdf->Ln();

		$this->load->model('pegawai_model');
		$data['kebersihankaryawan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kebersihankaryawan']->username);
		$data['kebersihankaryawan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kebersihankaryawan']->nama_spv);
		$data['kebersihankaryawan']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['kebersihankaryawan']->nama_produksi);

		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($kebersihankaryawan_data as $item) {
			if (!empty($item->catatan)) {
				$nama_catatan = !empty($item->username)
				? ($this->pegawai_model->get_nama_lengkap($item->username) ?: $item->username)
				: '-';
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(10, 4, $nama_catatan, 0, 0, 'L', false, '', 1, false, 'T', 'M');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(0, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}
		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($kebersihankaryawan_data as $item) {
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

		foreach ($kebersihankaryawan_data as $item) {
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

		if (!empty($data['kebersihankaryawan']->nama_lengkap_produksi) && !empty($data['kebersihankaryawan']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['kebersihankaryawan']->tgl_update_produksi ?? $data['kebersihankaryawan']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['kebersihankaryawan']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['kebersihankaryawan']->tgl_update_spv)
		? (new DateTime($data['kebersihankaryawan']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['kebersihankaryawan']->nama_lengkap_spv . "\n"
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
		$filename = "Kebersihan karyawan_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}
}

