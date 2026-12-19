<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Kondisikerja extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('kondisikerja_model');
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
			return $this->datatable_ssr->run($this->kondisikerja_model, 'format_datatable_row');
		}

		$data = [
			'active_nav' => 'kondisikerja'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kondisikerja/kondisikerja', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->kondisikerja_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->kondisikerja_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Kondisi Kerja Selama Produksi berhasil di simpan');
				redirect('kondisikerja');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Kondisi Kerja Selama Produksi gagal di simpan');
				redirect('kondisikerja');
			}
		}

		$data = array(
			'active_nav' => 'kondisikerja');

		$this->load->view('partials/head', $data);
		$this->load->view('form/kondisikerja/kondisikerja-tambah');
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$kondisikerja = $this->kondisikerja_model->get_by_uuid($uuid);
		if (!$kondisikerja) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $kondisikerja->is_audit === 1;

    // Ambil aturan Master Audit untuk tabel kondisi kerja
		$audit_rules = [];
		if ($mode_audit || $is_audit) {
			$audit_rules = $this->Master_audit_model->get_active_by_form('kondisi_kerja');
		}

		$rules = $this->kondisikerja_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ($is_audit) {
				$update = $this->kondisikerja_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Kondisi Kerja berhasil di Update';
				$error_msg = 'Data ' . $label . 'Kondisi Kerja gagal di Update';
			} else {
				$update = $this->kondisikerja_model->update($uuid);
				$success_msg = 'Data Kondisi Kerja Selama Produksi berhasil di Update';
				$error_msg = 'Data Kondisi Kerja Selama Produksi gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $kondisikerja->is_audit === 1 && !is_mode_audit()) {
				redirect('kondisikerja/audit');
			}
			redirect('kondisikerja');
		}

		$data = [
			'kondisikerja' => $kondisikerja,
			'audit_rules' => $audit_rules,
			'active_nav' => ($mode_audit || $is_audit) ? 'kondisikerja' : 'kondisikerja'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kondisikerja/kondisikerja-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$item = $this->kondisikerja_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('kondisikerja/edit/' . $item->uuid);
			return;
		}

		$audit = $this->kondisikerja_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('kondisikerja/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->kondisikerja_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('kondisikerja');
			return;
		}

		redirect('kondisikerja/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->kondisikerja_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kondisikerja_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'kondisikerja'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kondisikerja/kondisikerja-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('kondisikerja');
		}
		$deleted = $this->kondisikerja_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('kondisikerja');
	}

	public function trash()
	{
		$this->kondisikerja_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kondisikerja_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'kondisikerja'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kondisikerja/kondisikerja-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->kondisikerja_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('kondisikerja/trash');
	}
	// batas fungsi delete
	
	public function detail($uuid)
	{
		$kondisikerja = $this->kondisikerja_model->get_by_uuid($uuid);
		if (!$kondisikerja) show_404();

		$data = ['kondisikerja' => $kondisikerja, 'active_nav' => 'kondisikerja'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kondisikerja/kondisikerja-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$kondisikerja = $this->kondisikerja_model->get_by_uuid($uuid);
		if (!$kondisikerja) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $kondisikerja->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->kondisikerja_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kondisikerja_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->kondisikerja_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kondisikerja_model->approve_produksi($uuid)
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

		$jml = $this->kondisikerja_model->approve_multi($tanggal);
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

		$jml = $this->kondisikerja_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->kondisikerja_model->import_config(), 'Template_Kondisi_Kerja.xlsx');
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
			redirect('kondisikerja');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->kondisikerja_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, jam, dan area sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('kondisikerja');
	}

	public function summary()
	{
		$s = $this->kondisikerja_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(5);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$kondisikerja_data = $this->kondisikerja_model->get_by_date($tanggal, $audit);
		$kondisikerja_data_verif = $this->kondisikerja_model->get_last_verif_by_date($tanggal, $audit);

		if (!$kondisikerja_data || !$kondisikerja_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'kondisikerja/audit' : 'kondisikerja');
		}

		$data['kondisikerja'] = $kondisikerja_data_verif;

		$this->load->model('pegawai_model');
		$data['kondisikerja']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kondisikerja']->username);
		$data['kondisikerja']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kondisikerja']->nama_spv);
		$data['kondisikerja']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['kondisikerja']->nama_produksi);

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
		$pdf->MultiCell(0, 5, $form->nama_form ?? '-', 0, 'C');
		$pdf->Ln(5);

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['kondisikerja']->date;
		$date = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$kondisi_shift = $this->kondisikerja_model->get_by_date($tanggal);
		$shifts = [];

		foreach ($kondisi_shift as $row) {
			if (!in_array($row->shift, $shifts)) {
				$shifts[] = $row->shift;
			}
		}

		$shift_text = 'Shift: ' . implode(', ', $shifts);

		$pdf->SetFont('times', '', 9);
		$pdf->SetX(10);
		$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_date);
		$pdf->SetX($pdf->GetX() + 20);
		$pdf->Write(0, $shift_text);
		$pdf->SetX($pdf->GetX() + 20);
		$pdf->Write(0, 'Area: ' . $data['kondisikerja']->area);
		$pdf->Ln(5);

		$pdf->SetFont('times', '', 10);

		$pdf->Cell(10, 12, 'Pukul', 1, 0, 'C');
		$pdf->Cell(35, 12, 'ITEM', 1, 0, 'C');
		$pdf->Cell(25,6, 'Kondisi', 1, 0, 'C');
		$pdf->Cell(50,12, 'Problem', 1, 0, 'C');
		$pdf->Cell(45,12, 'Tindakan Koreksi', 1, 0, 'C');
		$pdf->Cell(28,6, 'Paraf', 1, 0, 'C');
		$pdf->Cell(10,6, '', 0, 1, 'C');

		$pdf->Cell(45, 5, '', 0, 0, 'L');
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(12, 6, 'OK', 1, 0, 'C');
		$pdf->Cell(13, 6, 'Tidak Ok', 1, 0, 'C');
		$pdf->Cell(95, 5, '', 0, 0, 'C');
		$pdf->Cell(14,6, 'QC', 1, 0, 'C');
		$pdf->Cell(14,6, 'Prod', 1, 0, 'C');
		$pdf->Cell(10, 6, '', 0, 1, 'C');

		foreach ($kondisikerja_data as $kondisikerja) {
			$time = new DateTime($kondisikerja->waktu);
			$created_time = $time->format('H:i');
			$username = !empty($kondisikerja->username) ? ($this->pegawai_model->get_nama_lengkap($kondisikerja->username) ?: $kondisikerja->username) : '-';
			$nama_produksi = !empty($kondisikerja->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($kondisikerja->nama_produksi) ?: $kondisikerja->nama_produksi) : '-';

			$ok_values = ['✓', '-'];
			$not_ok_values = ['x', 'X', '1', '2', '3', '4', '5', '6', '7'];

			$kondisi_higiene = trim($kondisikerja->kondisi_higiene ?? '');
			$higiene_ok = in_array($kondisi_higiene, $ok_values) ? $kondisi_higiene : '';
			$higiene_not_ok = in_array($kondisi_higiene, $not_ok_values) ? $kondisi_higiene : '';

			$kondisi_kebersihan = trim($kondisikerja->kondisi_kebersihan ?? '');
			$kebersihan_ok = in_array($kondisi_kebersihan, $ok_values) ? $kondisi_kebersihan : '';
			$kebersihan_not_ok = in_array($kondisi_kebersihan, $not_ok_values) ? $kondisi_kebersihan : '';

			$problem_higiene = $kondisikerja->problem_higiene ?: '-';
			$tindakan_higiene = $kondisikerja->tindakan_higiene ?: '-';
			$problem_kebersihan = $kondisikerja->problem_kebersihan ?: '-';
			$tindakan_kebersihan = $kondisikerja->tindakan_kebersihan ?: '-';

			$pdf->SetFont('times', '', 8);

			$line_higiene = max(
				$pdf->getNumLines($problem_higiene, 50),
				$pdf->getNumLines($tindakan_higiene, 45)
			);

			$line_kebersihan = max(
				$pdf->getNumLines($problem_kebersihan, 50),
				$pdf->getNumLines($tindakan_kebersihan, 45)
			);

			$h1 = max(5, $line_higiene * 4);
			$h2 = max(5, $line_kebersihan * 4);
			$total_h = $h1 + $h2;

			// Kolom waktu
			$x = $pdf->GetX();
			$y = $pdf->GetY();
			$pdf->Cell(10, $total_h, $created_time, 1, 0, 'C');

			// Higiene Karyawan
			$pdf->Cell(35, $h1, 'Higiene Karyawan', 1, 0, 'L');

			$pdf->SetFont('dejavusans', '', 9);
			$pdf->Cell(12, $h1, $higiene_ok, 1, 0, 'C');
			$pdf->SetFont('times', '', 8);
			$pdf->Cell(13, $h1, $higiene_not_ok, 1, 0, 'C');

			$x_problem = $pdf->GetX();
			$y_problem = $pdf->GetY();
			$pdf->MultiCell(50, $h1, $problem_higiene, 1, 'L', false, 0);

			$x_tindakan = $pdf->GetX();
			$y_tindakan = $pdf->GetY();
			$pdf->MultiCell(45, $h1, $tindakan_higiene, 1, 'L', false, 0);

			$pdf->MultiCell(14, $total_h, $username ?? '-', 1, 'C', false, 0, '', '', true, 0, false, true, $total_h, 'M');
			$pdf->MultiCell(14, $total_h, $nama_produksi ?? '-', 1, 'C', false, 0, '', '', true, 0, false, true, $total_h, 'M');
			$pdf->Cell(10, $h1, '', 0, 1);

			// Kebersihan Area
			$pdf->Cell(10, $h2, '', 0, 0);
			$pdf->Cell(35, $h2, 'Kebersihan Area', 1, 0, 'L');

			$pdf->SetFont('dejavusans', '', 8);
			$pdf->Cell(12, $h2, $kebersihan_ok, 1, 0, 'C');
			$pdf->SetFont('times', '', 8);
			$pdf->Cell(13, $h2, $kebersihan_not_ok, 1, 0, 'C');

			$pdf->MultiCell(50, $h2, $problem_kebersihan, 1, 'L', false, 0);
			$pdf->MultiCell(45, $h2, $tindakan_kebersihan, 1, 'L', false, 0);

			$pdf->Cell(10, $h2, '', 0, 1);
		}

		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(193, 5, $form->nomor_dokumen . "/" . $form->nomor_revisi, 0, 1, 'R'); 

		$nama_spv = $data['kondisikerja']->nama_spv;
		$tanggal_update = $data['kondisikerja']->tgl_update_spv; 
		$update = new DateTime($tanggal_update); 
		$update_tanggal = $update->format('d-m-Y | H:i');

		$status_verifikasi = true;

		foreach ($kondisikerja_data as $item) {
			if ($item->status_spv != '1') {
				$status_verifikasi = false;
				break; 
			}
		}

		$pdf->SetY($pdf->GetY() + 3);
		$pdf->SetFont('dejavusans', '', 5);
		$kiri = "1 Berdebu\n2 Basah, ada genangan air\n3 Sisa produksi (remah-remah roti, tepung, sisa adonan)\n4 Noda (karat, cat, tinta)\n5 Pertumbuhan mikroorganisme (jamur, bau busuk, biofilm)\n6 Kontak / kontaminasi material non halal\n7 Higiene karyawan tidak sesuai GMP";
		$kanan = "✓ : Ok, sesuai SSOP, bersih, bebas najis / material non halal\n✗ : Tidak Ok, tidak sesuai SSOP\n- : Tidak ada atau tidak digunakan";
		$posY = $pdf->GetY();
		$pdf->SetXY(10, $posY);
		$pdf->MultiCell(90, 4, $kiri, 0, 'L');
		$pdf->SetXY(105, $posY); 
		$pdf->MultiCell(90, 4, $kanan, 0, 'L'); 

		$pdf->SetY($pdf->GetY() + 10); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($kondisikerja_data as $item) {
			if (!empty($item->catatan)) {
				$jam_catatan = !empty($item->waktu) ? date('H:i', strtotime($item->waktu)) : '-';
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(13, 4, $jam_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(13, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($kondisikerja_data as $item) {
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

		foreach ($kondisikerja_data as $item) {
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

		if (!empty($data['kondisikerja']->nama_lengkap_produksi) && !empty($data['kondisikerja']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['kondisikerja']->tgl_update_produksi ?? $data['kondisikerja']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['kondisikerja']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['kondisikerja']->tgl_update_spv)
		? (new DateTime($data['kondisikerja']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['kondisikerja']->nama_lengkap_spv . "\n"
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
		$filename = "Kondisi Kerja_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}
}

