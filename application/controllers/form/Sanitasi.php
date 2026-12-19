<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Sanitasi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('sanitasi_model');
		$this->load->model('data_form_model');
		$this->load->model('pegawai_model'); 
		$this->load->model('Master_audit_model');
		$this->load->library('datatable_ssr');
		$this->load->library('upload');
		if(!$this->auth_model->current_user()){
			redirect('login');
		} 
	}

	public function index()
	{
		if ($this->input->method() === 'post') {

			return $this->datatable_ssr->run($this->sanitasi_model, 'format_datatable_row');
		}

		$data = [
			'active_nav' => 'sanitasi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/sanitasi/sanitasi', $data);
		$this->load->view('partials/footer');
	}

	public function file_check($str)
	{
		if (!empty($_FILES['hand_basin']['name'])) {
			$allowed_mime = ['image/jpeg', 'image/png', 'application/pdf'];
			$mime = mime_content_type($_FILES['hand_basin']['tmp_name']);

			if (!in_array($mime, $allowed_mime)) {
				$this->form_validation->set_message('file_check', 'File harus berformat JPEG, PNG, atau PDF');
				return false;
			}
		}

		return true; 
	}

	public function tambah()
	{
		$rules = $this->sanitasi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {

			$config = array(
				'upload_path'   => "./uploads/",
				'allowed_types' => "jpg|jpeg|png|pdf",
				'overwrite'     => TRUE,
				'max_size'      => 2048, 
				'encrypt_name'  => TRUE
			);

			$this->load->library('upload');
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('hand_basin')) {

				$error = $this->upload->display_errors();
				$this->session->set_flashdata('error_msg', 'Upload gagal: ' . $error);
				redirect('sanitasi/tambah');

			} else {

				$data = $this->upload->data();
				$file_name = $data['file_name'];

            // 🔥 Kompres jika gambar 
				if (in_array(strtolower($data['file_ext']), ['.jpg', '.jpeg', '.png'])) {

					$config_img = array(
						'image_library'  => 'gd2',
						'source_image'   => './uploads/' . $file_name,
						'maintain_ratio' => TRUE,
						'quality'        => '70%',
						'width'          => 800,
						'height'         => 800
					);

					$this->load->library('image_lib');
					$this->image_lib->initialize($config_img);

					if (!$this->image_lib->resize()) {
						echo $this->image_lib->display_errors();
					}

					$this->image_lib->clear();
				}

				$insert = $this->sanitasi_model->insert($file_name);

				if ($insert) {
					$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Sanitasi berhasil disimpan');
				} else {
					$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Sanitasi gagal disimpan');
				}

				redirect('sanitasi');
			}
		}

		$data = array(
			// 'sanitasi'   => $this->sanitasi_model->get_all(),
			'active_nav' => 'sanitasi'
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/sanitasi/sanitasi-tambah');
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$sanitasi = $this->sanitasi_model->get_by_uuid($uuid);
		if (!$sanitasi) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $sanitasi->is_audit === 1;

    // Ambil standar Master Audit khusus mode audit
		$audit_rules = [];
		$standar_handbasin = null;

		if ($mode_audit || $is_audit) {
			$audit_rules = $this->Master_audit_model->get_active_by_form('sanitasi');

			foreach ($audit_rules as $rule) {
				if ($rule->field_name === 'std_handbasin') {
					$standar_handbasin = $rule->standard_value;
					break;
				}
			}
		}

		$rules = $this->sanitasi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$file_name = $sanitasi->hand_basin;

			if (!empty($_FILES['hand_basin']['name'])) {
				$config = [
					'upload_path'   => './uploads/',
					'allowed_types' => 'jpg|jpeg|png|pdf',
					'overwrite'     => FALSE,
					'max_size'      => 2048,
					'encrypt_name'  => TRUE
				];

				$this->load->library('upload');
				$this->upload->initialize($config);

				if (!$this->upload->do_upload('hand_basin')) {
					$error = $this->upload->display_errors();
					$this->session->set_flashdata('error_msg', 'Upload gagal: ' . $error);
					redirect('sanitasi/edit/' . $uuid . ($mode_audit ? '?mode=audit' : ''));
					return;
				}

				$upload_data = $this->upload->data();
				$file_name = $upload_data['file_name'];

            // Kompres gambar
				if (in_array(strtolower($upload_data['file_ext']), ['.jpg', '.jpeg', '.png'])) {
					$config_img = [
						'image_library'  => 'gd2',
						'source_image'   => './uploads/' . $file_name,
						'maintain_ratio' => TRUE,
						'quality'        => '70%',
						'width'          => 800,
						'height'         => 800
					];

					$this->load->library('image_lib');
					$this->image_lib->initialize($config_img);

					if (!$this->image_lib->resize()) {
						log_message('error', 'Kompresi gambar gagal: ' . $this->image_lib->display_errors());
					}

					$this->image_lib->clear();
				}
			}

			if ($is_audit) {
				$update = $this->sanitasi_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemeriksaan Sanitasi berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemeriksaan Sanitasi gagal di Update';
			} else {
				$update = $this->sanitasi_model->update($uuid, $file_name);
				$success_msg = 'Data Pemeriksaan Sanitasi berhasil diupdate';
				$error_msg = 'Data Pemeriksaan Sanitasi gagal diupdate';
			}

			if ($update) {
				if (
					!empty($_FILES['hand_basin']['name']) &&
					!empty($sanitasi->hand_basin) &&
					$sanitasi->hand_basin !== $file_name &&
					file_exists('./uploads/' . $sanitasi->hand_basin)
				) {
					unlink('./uploads/' . $sanitasi->hand_basin);
				}

				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $sanitasi->is_audit === 1 && !is_mode_audit()) {
				redirect('sanitasi/audit');
			}
			redirect('sanitasi');
		}

		$data = [
			'sanitasi' => $sanitasi,
			'audit_rules' => $audit_rules,
			'mode_audit' => $mode_audit,
			'active_nav' => ($mode_audit || $is_audit) ? 'sanitasi' : 'sanitasi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/sanitasi/sanitasi-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$item = $this->sanitasi_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('sanitasi/edit/' . $item->uuid);
			return;
		}

		$audit = $this->sanitasi_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('sanitasi/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->sanitasi_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('sanitasi');
			return;
		}

		redirect('sanitasi/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}
		
		$this->sanitasi_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->sanitasi_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'sanitasi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/sanitasi/sanitasi-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('sanitasi');
		}
		$deleted = $this->sanitasi_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('sanitasi');
	}

	public function trash()
	{
		$this->sanitasi_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->sanitasi_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'sanitasi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/sanitasi/sanitasi-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->sanitasi_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('sanitasi/trash');
	}
	// batas fungsi delete
	
	public function detail($uuid)
	{
		$sanitasi = $this->sanitasi_model->get_by_uuid($uuid);
		if (!$sanitasi) show_404();

		$data = ['sanitasi' => $sanitasi, 'active_nav' => 'sanitasi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/sanitasi/sanitasi-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$sanitasi = $this->sanitasi_model->get_by_uuid($uuid);
		if (!$sanitasi) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $sanitasi->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->sanitasi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->sanitasi_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->sanitasi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->sanitasi_model->approve_produksi($uuid)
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

		$jml = $this->sanitasi_model->approve_multi($tanggal);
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

		$jml = $this->sanitasi_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->sanitasi_model->import_config(), 'Template_Sanitasi.xlsx');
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
			redirect('sanitasi');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->sanitasi_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal dan jam sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('sanitasi');
	}

	public function summary()
	{
		$s = $this->sanitasi_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(6);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$sanitasi_data = $this->sanitasi_model->get_by_date($tanggal, $audit);
		$sanitasi_data_verif = $this->sanitasi_model->get_last_verif_by_date($tanggal, $audit);

		if (!$sanitasi_data || !$sanitasi_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'sanitasi/audit' : 'sanitasi');
		}

		$data['sanitasi'] = $sanitasi_data_verif;
		$data['sanitasi']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['sanitasi']->username);
		$data['sanitasi']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['sanitasi']->nama_spv);
		$data['sanitasi']->nama_lengkap_produksi =  $this->pegawai_model->get_nama_lengkap($data['sanitasi']->nama_produksi);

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
		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$pdf->Write(7, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(4);

		$tanggal = $data['sanitasi']->date;
		$datetime = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$sanitasi_shift = $this->sanitasi_model->get_by_date($tanggal, $audit);
		$shifts = [];

		foreach ($sanitasi_shift as $row) {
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
		$pdf->Cell(15, 10, 'Pukul', 1, 0, 'C');
		$pdf->Cell(80, 5, 'AREA HAND BASIN', 1, 0, 'C');
		$pdf->Cell(60 ,10, 'Keterangan', 1, 0, 'C');
		$pdf->Cell(38, 5, 'Paraf', 1, 1, 'C');
		$pdf->Cell(15, 5, '', 0, 0, 'L');
		$pdf->Cell(40, 5, 'Standar (50 ppm)', 1, 0, 'C');
		$pdf->Cell(40, 5, 'Aktual', 1, 0, 'C');
		$pdf->Cell(60, 0, '', 0, 0, 'C');
		$pdf->Cell(19, 5, 'QC', 1, 0, 'C');
		$pdf->Cell(19, 5, 'Prod', 1, 1, 'C');

		foreach ($sanitasi_data as $sanitasi) {
			$time = $sanitasi->waktu;
			$created_time = (new DateTime($time))->format('H:i');
			$username = !empty($sanitasi->username) ? ($this->pegawai_model->get_nama_lengkap($sanitasi->username) ?: $sanitasi->username) : '-';
			$nama_produksi = !empty($sanitasi->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($sanitasi->nama_produksi) ?: $sanitasi->nama_produksi) : '-';
			$keterangan = $sanitasi->keterangan ?? '-';
			$std_symbol = ($sanitasi->std_handbasin == 'Sesuai') ? '✔' : '✘';

			// Tentukan tinggi baris berdasarkan teks terpanjang
			$pdf->SetFont('times', '', 8);
			$line_keterangan = $pdf->getNumLines($keterangan, 60);
			$line_username = $pdf->getNumLines($username, 19);
			$line_produksi = $pdf->getNumLines($nama_produksi, 19);
			$row_h = max(10, $line_keterangan * 5, $line_username * 5, $line_produksi * 5);

			$x_start = $pdf->GetX();
			$y_start = $pdf->GetY();

			// Waktu
			$pdf->Cell(15, $row_h, $created_time, 1, 0, 'C');

			// Status
			$pdf->SetFont('dejavusans', '', 9);
			$pdf->Cell(40, $row_h, $std_symbol, 1, 0, 'C');
			$pdf->SetFont('times', '', 8);

			// Gambar
			$x = $pdf->GetX();
			$y = $pdf->GetY();

			if (!empty($sanitasi->hand_basin) && file_exists(FCPATH . 'uploads/' . $sanitasi->hand_basin)) {
				$pdf->Cell(40, $row_h, '', 1, 0, 'C');

				$img_path = FCPATH . 'uploads/' . $sanitasi->hand_basin;
				list($img_width, $img_height) = getimagesize($img_path);

				// Maksimal gambar, tetap di dalam border
				$max_w = 36;
				$max_h = $row_h - 2;
				$scale = min($max_w / $img_width, $max_h / $img_height);

				$new_w = $img_width * $scale;
				$new_h = $img_height * $scale;

				// Center gambar di dalam cell
				$img_x = $x + (40 - $new_w) / 2;
				$img_y = $y + ($row_h - $new_h) / 2;

				$pdf->Image($img_path, $img_x, $img_y, $new_w, $new_h);
			} else {
				$pdf->Cell(40, $row_h, '-', 1, 0, 'C');
			}

			$pdf->MultiCell(60, $row_h, $keterangan, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(19, $row_h, $username, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(19, $row_h, $nama_produksi, 1, 'C', false, 1, '', '', true, 0, false, true, $row_h, 'M');
		}

		$pdf->SetFont('times', 'I', 8);
		$pdf->Cell(194, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R');
		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($sanitasi_data as $item) {
			if (!empty($item->catatan)) {
				$jam_catatan = !empty($item->waktu) ? date('H:i', strtotime($item->waktu)) : '-';
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(10, 4, $jam_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(100, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($sanitasi_data as $item) {
			if ($item->status_spv != '1') {
				$status_verifikasi = false;
				break;
			}
		}

		$pdf->SetFont('times', '', 8);
		$pdf->SetTextColor(0, 0, 0);

		if ($status_verifikasi) {
			$y_verifikasi = $y_after_keterangan;
			$qr_size = 15;
			$qc_data = [];

			foreach ($sanitasi_data as $item) {
				if (!empty($item->username) && !empty($item->created_at)) {
					$nama_qc = $this->pegawai_model->get_nama_lengkap($item->username);
					$tanggal_qc = (new DateTime($item->created_at))->format('d-m-Y | H:i');

					if (!empty($nama_qc)) {
						$qc_data[] = '- ' . $nama_qc . ' - ' . $tanggal_qc;
					}
				}
			}

			$qc_data = array_unique($qc_data);
			$qr_qc_text = "Dibuat secara digital oleh,\n\n"
			. implode("\n", $qc_data) . "\n\n"
			. "QC Inspector";
			
			$qr_produksi_text = null;
			if ($data['sanitasi']->status_produksi == 1 && !empty($data['sanitasi']->nama_produksi)) {
				$produksi_tanggal = !empty($data['sanitasi']->tgl_update_produksi)
				? (new DateTime($data['sanitasi']->tgl_update_produksi))->format('d-m-Y | H:i')
				: '-';
				$qr_produksi_text = "Diketahui secara digital oleh,\n"
				. $data['sanitasi']->nama_lengkap_produksi . "\n"
				. "Foreman/Forelady Produksi\n"
				. $produksi_tanggal;
			}
			$spv_tanggal = !empty($data['sanitasi']->tgl_update_spv)
			? (new DateTime($data['sanitasi']->tgl_update_spv))->format('d-m-Y | H:i')
			: '-';
			$qr_spv_text = "Disetujui secara digital oleh,\n"
			. $data['sanitasi']->nama_lengkap_spv . "\n"
			. "Supervisor QC New Seasoning\n"
			. $spv_tanggal;
			$pdf->SetXY(25, $y_verifikasi + 5);
			$pdf->Cell(35, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY(90, $y_verifikasi + 5);
			$pdf->Cell(35, 5, 'Diketahui Oleh,', 0, 0, 'C');
			$pdf->SetXY(150, $y_verifikasi + 5);
			$pdf->Cell(49, 5, 'Disetujui Oleh,', 0, 0, 'C');
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', 35, $y_verifikasi + 10, $qr_size, $qr_size, null, 'N');
			if ($qr_produksi_text) {
				$pdf->write2DBarcode($qr_produksi_text, 'QRCODE,L', 100, $y_verifikasi + 10, $qr_size, $qr_size, null, 'N');
			} else {
				$pdf->SetXY(90, $y_verifikasi + 10);
				$pdf->Cell(35, 5, 'Belum Diverifikasi', 0, 0, 'C');
			}
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', 167, $y_verifikasi + 10, $qr_size, $qr_size, null, 'N');
			$pdf->SetFont('times', '', 8);
			$pdf->SetXY(25, $y_verifikasi + 24);
			$pdf->Cell(35, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY(90, $y_verifikasi + 24);
			$pdf->Cell(35, 5, 'Foreman/Forelady Produksi', 0, 0, 'C');
			$pdf->SetXY(150, $y_verifikasi + 24);
			$pdf->Cell(49, 5, 'Supervisor QC', 0, 0, 'C');
		} else {
			$pdf->SetTextColor(255, 0, 0);
			$pdf->SetFont('times', '', 8);
			$pdf->SetXY(100, $y_after_keterangan);
			$pdf->Cell(80, 5, 'Data Belum Diverifikasi', 0, 0, 'C');
			$pdf->SetTextColor(0, 0, 0);
		}

		$pdf->setPrintFooter(false);
		$filename = "Pemeriksaan Sanitasi_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}

}

