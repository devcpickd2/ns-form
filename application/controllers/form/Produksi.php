<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class Produksi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('produksi_model');
		$this->load->model('produk_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->library('upload');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	} 

	public function index()
	{  
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->produksi_model, 'format_datatable_row');
		}

		$data = [
			'active_nav' => 'produksi',
			'produk'     => $this->produk_model->get_all()
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi', $data);
		$this->load->view('partials/footer'); 
	}

	public function tambah()
	{
		$rules = $this->produksi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->produksi_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Verifikasi Produksi berhasil di simpan');
				redirect('produksi');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Verifikasi Produksi gagal di simpan');
				redirect('produksi');
			}
		}

		$today = date('Y-m-d');
		$last_kode = $this->produksi_model->get_last_kode_by_date($today);

		$data = array(
			'active_nav' => 'produksi',
			'produk' => $this->produk_model->get_all(),
			'last_kode'  => $last_kode ? $last_kode->kode_produksi : ''
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi-tambah');
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$produksi = $this->produksi_model->get_by_uuid($uuid);
		if (!$produksi) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $produksi->is_audit === 1;
		$rules = $this->produksi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ($is_audit) {
				$file_lama = $produksi->labelisasi_karton;
				$file_name = $file_lama;

            // Upload labelisasi hanya untuk audit
				if (!empty($_FILES['labelisasi_karton']['name'])) {
					$config = [
						'upload_path'   => './uploads/packing/',
						'allowed_types' => 'jpg|jpeg|png|pdf',
						'overwrite'     => FALSE,
						'max_size'      => 2048,
						'encrypt_name'  => TRUE
					];

					$this->load->library('upload');
					$this->upload->initialize($config);

					if (!$this->upload->do_upload('labelisasi_karton')) {
						$this->session->set_flashdata(
							'error_msg',
							'Upload labelisasi gagal: ' . strip_tags($this->upload->display_errors())
						);
						redirect('produksi/edit/' . $uuid . '?mode=audit');
						return;
					}

					$upload = $this->upload->data();
					$file_name = $upload['file_name'];

                // Kompres gambar jika file berupa JPG/JPEG/PNG
					if (in_array(strtolower($upload['file_ext']), ['.jpg', '.jpeg', '.png'])) {
						$config_img = [
							'image_library'  => 'gd2',
							'source_image'   => './uploads/packing/' . $file_name,
							'maintain_ratio' => TRUE,
							'quality'        => '70%',
							'width'          => 800,
							'height'         => 800
						];

						$this->load->library('image_lib');
						$this->image_lib->initialize($config_img);
						$this->image_lib->resize();
						$this->image_lib->clear();
					}
				}

            // Update data produksi dan packing sekaligus
				$update = $this->produksi_model->update_audit($uuid, $file_name);

				if ($update) {
                // Hapus file lama hanya jika update berhasil dan ada file baru
					if (
						!empty($_FILES['labelisasi_karton']['name']) &&
						!empty($file_lama) &&
						$file_lama !== $file_name &&
						file_exists('./uploads/packing/' . $file_lama)
					) {
						unlink('./uploads/packing/' . $file_lama);
					}

					$this->session->set_flashdata(
						'success_msg',
						'Data Audit Verifikasi Proses Produksi dan Pengemasan berhasil diupdate'
					);
				} else {
                // Hapus file baru jika update database gagal
					if (
						!empty($_FILES['labelisasi_karton']['name']) &&
						!empty($file_name) &&
						$file_name !== $file_lama &&
						file_exists('./uploads/packing/' . $file_name)
					) {
						unlink('./uploads/packing/' . $file_name);
					}

					$this->session->set_flashdata(
						'error_msg',
						'Data Audit Verifikasi Proses Produksi dan Pengemasan gagal diupdate'
					);
				}

				redirect(is_mode_audit() ? 'produksi' : 'produksi/audit');
				return;
			}

        // Edit normal tetap menggunakan fungsi update lama
			$update = $this->produksi_model->update($uuid);

			if ($update) {
				$this->session->set_flashdata(
					'success_msg',
					'Data Verifikasi Proses Produksi berhasil diupdate'
				);
			} else {
				$this->session->set_flashdata(
					'error_msg',
					'Data Verifikasi Proses Produksi gagal diupdate'
				);
			}

			redirect('produksi');
			return;
		}

		$data = [
			'produksi' => $produksi,
			'produk' => $this->produk_model->get_all(),
			'active_nav' => ($mode_audit || $is_audit) ? 'produksi' : 'produksi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->produksi_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('produksi/edit/' . $item->uuid);
			return;
		}

		$audit = $this->produksi_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('produksi/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->produksi_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('produksi');
			return;
		}

		redirect('produksi/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->produksi_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->produksi_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'produksi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('produksi');
		}
		$deleted = $this->produksi_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('produksi');
	}

	public function trash()
	{
		$this->produksi_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->produksi_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'produksi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->produksi_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('produksi/trash');
	}
	// batas fungsi delete

	public function file_check($str)
	{
		if (!empty($_FILES['labelisasi_karton']['name'])) {
			$allowed_mime = ['image/jpeg', 'image/png', 'application/pdf'];
			$mime = mime_content_type($_FILES['labelisasi_karton']['tmp_name']);

			if (!in_array($mime, $allowed_mime)) {
				$this->form_validation->set_message('file_check', 'File harus berformat JPEG, PNG, atau PDF');
				return false;
			}
		}

		return true; 
	}

	public function packing($uuid)
	{
		$produksi = $this->produksi_model->get_by_uuid($uuid);
		$rules = $this->produksi_model->rules_packing();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {

			$config = array(
				'upload_path'   => "./uploads/packing/",
				'allowed_types' => "jpg|jpeg|png|pdf",
				'overwrite'     => FALSE,
				'max_size'      => 2048,
				'encrypt_name'  => TRUE
			);

			$this->load->library('upload');
			$this->upload->initialize($config);

        // Default pakai file lama
			$file_name = $produksi->labelisasi_karton;

        // Jika ada file baru diupload
			if (!empty($_FILES['labelisasi_karton']['name'])) {

				if (!$this->upload->do_upload('labelisasi_karton')) {

					$error = $this->upload->display_errors();
					$this->session->set_flashdata('error_msg', 'Upload gagal: ' . $error);
					redirect('produksi/packing/' . $uuid);

				} else {

					$data = $this->upload->data();
					$file_name = $data['file_name'];

                // 🔥 Kompres jika gambar
					if (in_array(strtolower($data['file_ext']), ['.jpg', '.jpeg', '.png'])) {

						$config_img = array(
							'image_library'  => 'gd2',
							'source_image'   => './uploads/packing/' . $file_name,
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

                // 🔥 Hapus file lama jika ada
					if (!empty($produksi->labelisasi_karton) && file_exists('./uploads/packing/' . $produksi->labelisasi_karton)) {
						unlink('./uploads/packing/' . $produksi->labelisasi_karton);
					}
				}
			}

        // Update database
			$update = $this->produksi_model->pack($uuid, $file_name);

			if ($update) {
				$this->session->set_flashdata('success_msg', 'Data Verifikasi Pengemasan Produk berhasil diupdate');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Verifikasi Pengemasan Produk gagal diupdate');
			}

			redirect('produksi');
		}

		$data = array(
			'produksi'   => $produksi,
			'active_nav' => 'produksi'
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi-packing', $data);
		$this->load->view('partials/footer');
	}

	public function detail($uuid)
	{
		$produksi = $this->produksi_model->get_by_uuid($uuid);
		if (!$produksi) show_404();

		$data = ['produksi' => $produksi, 'active_nav' => 'produksi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/produksi/produksi-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$produksi = $this->produksi_model->get_by_uuid($uuid);
		if (!$produksi) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $produksi->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->produksi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->produksi_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->produksi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->produksi_model->approve_produksi($uuid)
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

		$jml = $this->produksi_model->approve_multi($tanggal);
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

		$jml = $this->produksi_model->verifikasi_multi($tanggal);
		return $jml > 0
		? $this->_json(true, $jml . ' data berhasil diverifikasi')
		: $this->_json(false, 'Tidak ada data yang bisa diverifikasi (pastikan sudah di-approve produksi)');
	}

	public function download_template()
	{
		if (!can_access('can access import')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}

		$produk_uuid = $this->input->get('produk');
		$produk = $produk_uuid ? $this->db->get_where('produk', ['uuid' => $produk_uuid])->row() : null;
		if (!$produk) {
			$this->session->set_flashdata('error_msg', 'Pilih produk terlebih dahulu.');
			redirect('produksi');
		}

		$this->load->library('excel_import');
		$nama_file = preg_replace('/[^A-Za-z0-9 _-]/', '', $produk->nama_produk);
		$this->excel_import->template(
			$this->produksi_model->import_config($produk_uuid),
			'Template_Produksi_' . $nama_file . '.xlsx'
		);
	}

	public function import_excel()
	{
		if (!can_access('can access import')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}

		$f   = $_FILES['file'] ?? null;
		$ext = $f ? strtolower(pathinfo($f['name'], PATHINFO_EXTENSION)) : '';
		if (!$f || $f['error'] !== 0 || !in_array($ext, ['xlsx', 'xls']) || $f['size'] > 10 * 1024 * 1024) {
			$this->session->set_flashdata('error_msg', 'File harus .xlsx / .xls, maksimal 10MB.');
			redirect('produksi');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->produksi_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('produksi');
	}

	public function summary()
	{
		$s = $this->produksi_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	public function get_nama_produk_by_tanggal()
	{
		$tanggal = $this->input->post('tanggal');

		if (!$tanggal) {
			echo json_encode([]);
			return;
		}

		$this->load->model('produksi_model');
		$result = $this->produksi_model->get_produk_by_date($tanggal);

		log_message('debug', 'Tanggal: ' . $tanggal . ', Hasil: ' . json_encode($result));

		echo json_encode($result);
	}

	private function pdf_row($pdf, array $cells, $minH = 4, $lineH = 4)
	{
		$old = $pdf->getCellPaddings();
		$pdf->setCellPaddings(0.5, 0, 0.5, 0);

    // hanya cell yang boleh wrap (elemen ke-4 = true) yang menentukan tinggi
		$lines = 1;
		foreach ($cells as $c) {
			if (!empty($c[3])) {
				$lines = max($lines, $pdf->getNumLines((string)$c[1], $c[0] - 1));
			}
		}
		$h = max($minH, $lines * $lineH);

		if ($pdf->GetY() + $h > $pdf->getPageHeight() - 8) {
			$pdf->AddPage('L', 'LEGAL');
		}

		$x0 = $pdf->GetX();
		$y  = $pdf->GetY();
		$x  = $x0;

		foreach ($cells as $c) {
			$text  = (string)$c[1];
			$align = $c[2] ?? 'C';

			if (!empty($c[3]) && $lines > 1) {
				$pdf->MultiCell($c[0], $h, $text, 0, $align, false, 0, $x, $y, true, 0, false, true, $h, 'M');
				$pdf->Rect($x, $y, $c[0], $h);
			} else {
            // satu baris, teks menyusut otomatis kalau kepanjangan
				$pdf->SetXY($x, $y);
				$pdf->Cell($c[0], $h, $text, 1, 0, $align, false, '', 1, false, 'T', 'M');
			}
			$x += $c[0];
		}

		$pdf->setCellPaddings($old['L'], $old['T'], $old['R'], $old['B']);
		$pdf->SetXY($x0, $y + $h);
	}

	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');  
		$produk_uuid = $this->input->post('produk_uuid'); 
		$audit = $this->input->post('mode') === 'audit';

		if (empty($tanggal) || empty($produk_uuid)) {
			show_error('Tanggal dan Produk harus dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(8);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$produksi_data = $this->produksi_model->get_by_date_and_produk($tanggal, $produk_uuid, $audit); 
		$produksi_data_verif = $this->produksi_model->get_last_verif_by_date_and_produk($tanggal, $produk_uuid, $audit); 

		if (!$produksi_data || !$produksi_data_verif) {
			$this->session->set_flashdata('error_msg', 'Data tidak ditemukan untuk tanggal dan produk yang dipilih.');
			redirect($audit && !is_mode_audit() ? 'produksi/audit' : 'produksi');
		}

		$data['produksi_data'] = $produksi_data;
		$data['produksi'] = $produksi_data_verif;
		$data['produksi']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['produksi']->username);
		$data['produksi']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['produksi']->nama_spv);
		$data['produksi']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['produksi']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(17, 5, 5);
		$pdf->SetAutoPageBreak(false, 0);
		$pdf->SetFont('times', '', 9);

		$maxColumnsPerRow = 8;
		$chunked_produksi = array_chunk($produksi_data, $maxColumnsPerRow);
		$pageIndex = 0;

		foreach ($chunked_produksi as $chunkIndex => $chunk) {
			$pdf->AddPage('L', 'LEGAL');
			$pdf->SetFont('times', 'B', 15);

			$logo_path = FCPATH . 'assets/img/logo.jpg';
			if (file_exists($logo_path)) {
				$pdf->Image($logo_path, 17, 8, 32);
			}

			$pdf->Write(9, "\n");
			$pdf->MultiCell(0, 5, $form->nama_form , 0, 'C');
			$pdf->Ln(3);

			setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
			$tanggal = $data['produksi']->date;
			$date = new DateTime($tanggal);
			$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
			$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
			$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

			$pdf->SetFont('times', '', 9);
			$pdf->SetX(16);
			$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_date);
			$pdf->SetX($pdf->GetX() + 20);
			$pdf->Write(0, 'Shift: ' . $data['produksi']->shift);
			$pdf->Ln(5);

        // === ISI TABEL (sama persis dengan kode Anda sebelumnya) ===
			$emptyColumns = $maxColumnsPerRow - count($chunk);

        // Sebelumnya masih $item->nama_produk (UUID)
			$pdf->SetFont('times', '', 8);
			$cells = [[40, 'Nama Produk', 'L']];
			foreach ($chunk as $item) $cells[] = [35, $item->nama_produk_asli, 'C', true];
			for ($i = 0; $i < $emptyColumns; $i++) $cells[] = [35, '', 'C'];
			$this->pdf_row($pdf, $cells);

			$cells = [[40, 'Kode Produksi', 'L']];
			foreach ($chunk as $item) $cells[] = [35, $item->kode_produksi, 'C', true];
			for ($i = 0; $i < $emptyColumns; $i++) $cells[] = [35, '', 'C'];
			$this->pdf_row($pdf, $cells);

			$pdf->Cell(40, 4, 'Parameter', 1, 0, 'L');
			foreach ($chunk as $item) {
				$pdf->Cell(19, 4, 'Kode', 1, 0, 'C');
				$pdf->Cell(8, 4, 'Kg', 1, 0, 'C');
				$pdf->Cell(8, 4, 'Sens', 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(19, 4, '', 1, 0, 'C');
				$pdf->Cell(8, 4, '', 1, 0, 'C');
				$pdf->Cell(8, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$pdf->Cell(320, 4, 'BAHAN BAKU', 1, 0, 'L');
			$pdf->Ln();

			$premixColumns = [];
			foreach ($chunk as $item) {
				$premixData = json_decode($item->raw_mat, true);
				$premixColumns[] = is_array($premixData) ? $premixData : [];
			}

			$maxRows = max(array_map('count', $premixColumns));

			for ($row = 0; $row < $maxRows; $row++) {
				$namaBahan = '';
				foreach ($premixColumns as $col) {
					if (isset($col[$row]['nama'])) {
						$namaBahan = $col[$row]['nama'];
						break;
					}
				}

				$cells = [[40, $namaBahan, 'L', true]];
				for ($col = 0; $col < count($chunk); $col++) {
					$cells[] = [19, $premixColumns[$col][$row]['kode']  ?? '', 'C'];
					$cells[] = [8,  $premixColumns[$col][$row]['berat'] ?? '', 'C'];
					$cells[] = [8,  $premixColumns[$col][$row]['sens']  ?? '', 'C'];
				}
				for ($i = 0; $i < $emptyColumns; $i++) {
					$cells[] = [19, '', 'C'];
					$cells[] = [8,  '', 'C'];
					$cells[] = [8,  '', 'C'];
				}
				$this->pdf_row($pdf, $cells, 4, 4);
			}

			$pdf->Cell(40, 4, 'PREMIX', 1, 0, 'L');
			foreach ($chunk as $item) {
				$pdf->Cell(25, 4, 'Kode', 1, 0, 'C');
				$pdf->Cell(10, 4, 'Sens', 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(25, 4, '', 1, 0, 'C');
				$pdf->Cell(10, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$premixDataColumns = [];
			foreach ($chunk as $item) {
				$premixData = json_decode($item->premix, true);
				$premixDataColumns[] = is_array($premixData) ? $premixData : [];
			}

			$maxPremixRows = max(array_map('count', $premixDataColumns));

			for ($row = 0; $row < $maxPremixRows; $row++) {
				$namaPremix = '';
				foreach ($premixDataColumns as $col) {
					if (isset($col[$row]['nama'])) {
						$namaPremix = $col[$row]['nama'];
						break;
					}
				}

				$cells = [[40, $namaPremix, 'L']];
				for ($col = 0; $col < count($chunk); $col++) {
					$cells[] = [25, $premixDataColumns[$col][$row]['kode'] ?? '', 'C'];
					$cells[] = [10, $premixDataColumns[$col][$row]['sens'] ?? '', 'C'];
				}
				for ($i = 0; $i < $emptyColumns; $i++) {
					$cells[] = [25, '', 'C'];
					$cells[] = [10, '', 'C'];
				}
				$this->pdf_row($pdf, $cells);
			}

			$pdf->Cell(40, 4, 'Hasil Mixing', 1, 0, 'L');
			foreach ($chunk as $item) {
				$pdf->Cell(35, 4, $item->hasil_mixing, 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$pdf->Cell(40, 4, 'Waktu Mixing Premix', 1, 0, 'L');
			foreach ($chunk as $item) {
				if (!empty($item->waktu_mulai_mixing) && !empty($item->waktu_selesai_mixing)) {
					$mulai = strtotime($item->waktu_mulai_mixing);
					$selesai = strtotime($item->waktu_selesai_mixing);
					$total_menit = ($selesai - $mulai) / 60;
					$teks = date('H:i', $mulai) . ' - ' . date('H:i', $selesai) . ' (' . $total_menit . ' menit)';
				} else {
					$teks = '-';
				}
				$pdf->Cell(35, 4, $teks, 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$pdf->Cell(40, 4, 'Kadar Garam (%)', 1, 0, 'L');
			foreach ($chunk as $item) {
				$pdf->Cell(35, 4, $item->kadar_garam, 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$pdf->Cell(320, 4, 'SENSORI', 1, 0, 'L');
			$pdf->Ln();

			$sensori_fields = [
				'rasa' => 'Rasa',
				'aroma' => 'Aroma',
				'tekstur' => 'Tekstur',
				'warna' => 'Warna'
			];

			foreach ($sensori_fields as $field => $label) {
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(40, 4, $label, 1, 0, 'L');
				$pdf->SetFont('dejavusans', '', 7);
				foreach ($chunk as $item) {
					$pdf->Cell(35, 4, ($item->{'sens_' . $field} == 'oke') ? '✔' : '✘', 1, 0, 'C');
				}
				for ($i = 0; $i < $emptyColumns; $i++) {
					$pdf->Cell(35, 4, '', 1, 0, 'C');
				}
				$pdf->Ln();
			}
			$tanggal_packing = $data['produksi']->date_packing;

			$formatted_packing = '-';

			if (!empty($tanggal_packing) && $tanggal_packing != '0000-00-00') {
				$date_pack = new DateTime($tanggal_packing);

				$hari = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
				$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];

				$formatted_packing = $hari[(int)$date_pack->format('w')] . ', ' .
				$date_pack->format('d') . ' ' .
				$bulan[(int)$date_pack->format('n') - 1] . ' ' .
				$date_pack->format('Y');
			}
			$pdf->Ln(1);
			$pdf->SetFont('times', '', 9);
			$pdf->SetX(16);
			$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_packing);
			$pdf->SetX($pdf->GetX() + 20);
			$pdf->Write(0, 'Shift : ' . ($data['produksi']->shift_packing ?? '-'));
			$pdf->SetX($pdf->GetX() + 20);
			$pdf->Write(0, 'Pukul : ' . (!empty($data['produksi']->pukul_packing) ? date('H:i', strtotime($data['produksi']->pukul_packing)) : '-'));
			$pdf->Ln(4);

			$pdf->SetFont('times', '', 8);
			$pdf->Cell(40, 4, 'Kondisi Produk', 1, 0, 'L');

			foreach ($chunk as $item) {
				$val = '';
				if (!empty($item->kondisi_produk)) {
					$pdf->SetFont('dejavusans', '', 7);
					$val = (strtolower(trim($item->kondisi_produk)) === 'oke') ? '✔' : '✘';
				}
				$pdf->Cell(35, 4, $val, 1, 0, 'C');
			}
			$pdf->SetFont('times', '', 8);

			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$pdf->Cell(40, 4, 'Kondisi Seal', 1, 0, 'L');

			foreach ($chunk as $item) {
				$val = '';
				if (!empty($item->kondisi_seal)) {
					$pdf->SetFont('dejavusans', '', 7);
					$val = (strtolower(trim($item->kondisi_seal)) === 'oke') ? '✔' : '✘';
				}
				$pdf->Cell(35, 4, $val, 1, 0, 'C');
			}
			$pdf->SetFont('times', '', 8);
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();


			$first = reset($chunk); 
			$jenis_packing = $first ? $first->jenis_packing : '';

			$pdf->Cell(40, 4, 'Berat Kotor ' . $jenis_packing . ' (gr)', 1, 0, 'L');

			foreach ($chunk as $item) {
				$pdf->Cell(35, 4, $item->berat, 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();

			$pdf->Cell(40, 4, 'Berat Kotor Karton (gr)', 1, 0, 'L');
			foreach ($chunk as $item) {
				$pdf->Cell(35, 4, $item->berat_kotor_karton, 1, 0, 'C');
			}
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}
			$pdf->Ln();
			$cellWidth = 35;
			$cellHeight = 8; 
			$totalHeight = $cellHeight * 3;

			$x = $pdf->GetX();
			$y = $pdf->GetY();
			$pdf->Cell(40, $cellHeight, 'Kode Produksi', 1, 2, 'L');
			$pdf->Cell(40, $cellHeight, 'Expired Date', 1, 2, 'L');
			$pdf->Cell(40, $cellHeight, 'Labelisasi Karton', 1, 0, 'L');

			$pdf->SetXY($x + 40, $y); 
			foreach ($chunk as $item) {
				$pdf->Cell($cellWidth, $totalHeight, '', 1, 0, 'C');
				if (!empty($item->labelisasi_karton) && file_exists(FCPATH . 'uploads/packing/' . $item->labelisasi_karton)) {
					$imgPath = FCPATH . 'uploads/packing/' . $item->labelisasi_karton;
					$padding = 2;
					$imgWidth = $cellWidth - 2 * $padding;
					$imgHeight = $totalHeight - 2 * $padding;

					$pdf->Image($imgPath, $pdf->GetX() - $cellWidth + $padding, $y + $padding, $imgWidth, $imgHeight);
				}
			}

			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell($cellWidth, $totalHeight, '', 1, 0, 'C');
			}

			$pdf->Ln($totalHeight);

			$pdf->Cell(40, 4, 'Kondisi Seal Karton', 1, 0, 'L');

			foreach ($chunk as $item) {
				$val = '';
				if (!empty($item->kondisi_seal_karton)) {
					$pdf->SetFont('dejavusans', '', 7);
					$val = (strtolower(trim($item->kondisi_seal_karton)) === 'oke') ? '✔' : '✘';
				}
				$pdf->Cell(35, 4, $val, 1, 0, 'C');
			}

			$pdf->SetFont('times', '', 8);
			for ($i = 0; $i < $emptyColumns; $i++) {
				$pdf->Cell(35, 4, '', 1, 0, 'C');
			}

			$pdf->Ln();

			$pdf->SetFont('times', 'I', 7);
			$pdf->Cell(321, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R');

			$pageIndex++;
			$pdf->SetFont('times', '', 8);

			$lebar_kode = 25;
			$lebar_catatan = 200;

			$tinggiCatatan = 0;
			foreach ($chunk as $item) {
				if (!empty($item->catatan)) {
					$tinggiCatatan += max(4, $pdf->getNumLines(' - ' . $item->catatan, $lebar_catatan) * 4);
				}
			}
			$tinggiBlok = 2 + 5 + $tinggiCatatan + 15;

			if ($pdf->GetY() + $tinggiBlok > $pdf->getPageHeight() - 8) {
				$pdf->AddPage('L', 'LEGAL');
			}

			$pdf->SetFont('times', '', 8);
			$pdf->Cell(5, 5, 'Catatan : ', 0, 1, 'L');
			foreach ($chunk as $item) {
				if (!empty($item->catatan)) {
					$kode_catatan = !empty($item->kode_produksi) ? $item->kode_produksi : '-';
					$pdf->SetFont('times', '', 8);
					$h = max(4, $pdf->getNumLines(' - ' . $item->catatan, $lebar_catatan) * 4);
					$x = $pdf->GetX();
					$y = $pdf->GetY();
					$pdf->SetFont('times', 'I', 6);
					$pdf->MultiCell($lebar_kode, 4, $kode_catatan, 0, 'L', false, 0, $x, $y, true, 1, false, true, 4, 'M');
					$pdf->SetFont('times', '', 8);
					$pdf->MultiCell($lebar_catatan, 4, ' - ' . $item->catatan, 0, 'L', false, 0, $x + 15, $y, true, 0, false, true, 0, 'T');
					$pdf->SetXY($x, $y + $h);
				}
			}

			$y_after_keterangan = $pdf->GetY();
			$status_verifikasi = true;
			foreach ($chunk as $item) {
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

				foreach ($produksi_data as $item) {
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
				if ($data['produksi']->status_produksi == 1 && !empty($data['produksi']->nama_produksi)) {
					$produksi_tanggal = !empty($data['produksi']->tgl_update_prod)
					? (new DateTime($data['produksi']->tgl_update_prod))->format('d-m-Y | H:i')
					: '-';
					$qr_produksi_text = "Diketahui secara digital oleh,\n"
					. $data['produksi']->nama_lengkap_produksi . "\n"
					. "Foreman/Forelady Produksi\n"
					. $produksi_tanggal;
				}

				$spv_tanggal = !empty($data['produksi']->tgl_update)
				? (new DateTime($data['produksi']->tgl_update))->format('d-m-Y | H:i')
				: '-';

				$qr_spv_text = "Disetujui secara digital oleh,\n"
				. $data['produksi']->nama_lengkap_spv . "\n"
				. "Supervisor QC New Seasoning\n"
				. $spv_tanggal;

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

				$pdf->SetFont('times', '', 8);

				$pdf->SetXY($x1, $y_verifikasi + 5);
				$pdf->Cell($col_w, 5, 'Dibuat Oleh,', 0, 0, 'C');
				$pdf->SetXY($x2, $y_verifikasi + 5);
				$pdf->Cell($col_w, 5, 'Diketahui Oleh,', 0, 0, 'C');
				$pdf->SetXY($x3, $y_verifikasi + 5);
				$pdf->Cell($col_w, 5, 'Disetujui Oleh,', 0, 0, 'C');

				$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', $qr1, $y_verifikasi + 10, $qr_size, $qr_size, null, 'N');

				if ($qr_produksi_text) {
					$pdf->write2DBarcode($qr_produksi_text, 'QRCODE,L', $qr2, $y_verifikasi + 10, $qr_size, $qr_size, null, 'N');
				} else {
					$pdf->SetXY($x2, $y_verifikasi + 10);
					$pdf->Cell($col_w, 5, 'Belum Diverifikasi', 0, 0, 'C');
				}

				$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', $qr3, $y_verifikasi + 10, $qr_size, $qr_size, null, 'N');

				$pdf->SetXY($x1, $y_verifikasi + 24);
				$pdf->Cell($col_w, 5, 'QC Inspector', 0, 0, 'C');
				$pdf->SetXY($x2, $y_verifikasi + 24);
				$pdf->Cell($col_w, 5, 'Foreman/Forelady Produksi', 0, 0, 'C');
				$pdf->SetXY($x3, $y_verifikasi + 24);
				$pdf->Cell($col_w, 5, 'Supervisor QC', 0, 0, 'C');
			} else {
				$pdf->SetTextColor(255, 0, 0);
				$pdf->SetFont('times', '', 8);
				$margins = $pdf->getMargins();
				$pdf->SetXY($margins['left'], $y_after_keterangan);
				$pdf->Cell($pdf->getPageWidth() - $margins['left'] - $margins['right'], 5, 'Data Belum Diverifikasi', 0, 0, 'C');
				$pdf->SetTextColor(0, 0, 0);
			}

			$pdf->setPrintFooter(false);
			$pdf->SetTextColor(0, 0, 0);
		}

		$filename = "Verifikasi Proses Produksi_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}

	public function export_excel()
	{
		require_once(FCPATH . 'vendor/autoload.php');

		$tanggal = $this->input->post('tanggal');
		$nama_produk = $this->input->post('nama_produk');

		if (empty($tanggal) || empty($nama_produk)) {
			show_error('Tanggal dan Nama Produk harus dipilih', 404);
		}

		$this->load->model('produksi_model');
		$this->load->model('pegawai_model');

		$produksi_data = $this->produksi_model->get_by_date_and_produk($tanggal, $nama_produk, is_mode_audit());
		$produksi_data_verif = $this->produksi_model->get_last_verif_by_date_and_produk($tanggal, $nama_produk, is_mode_audit());

		if (!$produksi_data || !$produksi_data_verif) {
			$this->session->set_flashdata('error_msg', 'Data tidak ditemukan untuk tanggal dan produk yang dipilih.');
			redirect('produksi/verifikasi');
		}

		$qc = $this->pegawai_model->get_nama_lengkap($produksi_data_verif->username);
		$spv = $this->pegawai_model->get_nama_lengkap($produksi_data_verif->nama_spv);
		$produksi = $produksi_data_verif->nama_produksi;

		$spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();
		$sheet->setTitle('Verifikasi Produksi');

		$sheet->mergeCells('A1:J1');
		$sheet->setCellValue('A1', 'VERIFIKASI PROSES PRODUKSI');
		$sheet->getStyle('A1')->getFont()->setSize(14)->setBold(true);
		$sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$sheet->setCellValue('A3', 'Tanggal');
		$sheet->setCellValue('B3', date('d-m-Y', strtotime($produksi_data_verif->date)));
		$sheet->setCellValue('A4', 'Shift');
		$sheet->setCellValue('B4', $produksi_data_verif->shift);

		$row = 6;

		foreach ($produksi_data as $item) {
			$sheet->setCellValue("A{$row}", 'Nama Produk');
			$sheet->setCellValue("B{$row}", $item->nama_produk);
			$row++;
			$sheet->setCellValue("A{$row}", 'Kode Produksi');
			$sheet->setCellValue("B{$row}", $item->kode_produksi);
			$row++;

			$sheet->setCellValue("A{$row}", '=== Bahan Baku ===');
			$row++;
			$sheet->setCellValue("A{$row}", 'Nama');
			$sheet->setCellValue("B{$row}", 'Kode');
			$sheet->setCellValue("C{$row}", 'Berat (Kg)');
			$sheet->setCellValue("D{$row}", 'Sens');
			$row++;

			$bahan_baku = json_decode($item->raw_mat, true);
			if (is_array($bahan_baku)) {
				foreach ($bahan_baku as $bahan) {
					$sheet->setCellValue("A{$row}", $bahan['nama'] ?? '');
					$sheet->setCellValue("B{$row}", $bahan['kode'] ?? '');
					$sheet->setCellValue("C{$row}", $bahan['berat'] ?? '');
					$sheet->setCellValue("D{$row}", $bahan['sens'] ?? '');
					$row++;
				}
			}

			$row++;
			$sheet->setCellValue("A{$row}", '=== Premix ===');
			$row++;
			$sheet->setCellValue("A{$row}", 'Nama');
			$sheet->setCellValue("B{$row}", 'Kode');
			$sheet->setCellValue("C{$row}", 'Sens');
			$row++;

			$premix = json_decode($item->premix, true);
			if (is_array($premix)) {
				foreach ($premix as $p) {
					$sheet->setCellValue("A{$row}", $p['nama'] ?? '');
					$sheet->setCellValue("B{$row}", $p['kode'] ?? '');
					$sheet->setCellValue("C{$row}", $p['sens'] ?? '');
					$row++;
				}
			}

			$row++;
			$sheet->setCellValue("A{$row}", 'Hasil Mixing');
			$sheet->setCellValue("B{$row}", $item->hasil_mixing);
			$row++;
			$sheet->setCellValue("A{$row}", 'Waktu Mixing Premix');
			$sheet->setCellValue("B{$row}", $item->waktu_mulai_mixing . ' - ' . $item->waktu_selesai_mixing);
			$row++;

			$sheet->setCellValue("A{$row}", '=== Sensori ===');
			$row++;
			$sheet->setCellValue("A{$row}", 'Rasa');
			$sheet->setCellValueExplicit("B{$row}", $item->sens_rasa === 'oke' ? '✔' : '✘', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
			$row++;
			$sheet->setCellValue("A{$row}", 'Aroma');
			$sheet->setCellValueExplicit("B{$row}", $item->sens_aroma === 'oke' ? '✔' : '✘', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
			$row++;
			$sheet->setCellValue("A{$row}", 'Tekstur');
			$sheet->setCellValueExplicit("B{$row}", $item->sens_tekstur === 'oke' ? '✔' : '✘', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
			$row++;
			$sheet->setCellValue("A{$row}", 'Warna');
			$sheet->setCellValueExplicit("B{$row}", $item->sens_warna === 'oke' ? '✔' : '✘', \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
			$row++;

			if (!empty($item->catatan)) {
				$sheet->setCellValue("A{$row}", 'Catatan');
				$sheet->setCellValue("B{$row}", $item->catatan);
				$row++;
			}

			$row += 2;
		}

    // Tanda Tangan
		$sheet->setCellValue("B{$row}", 'Dibuat Oleh');
		$sheet->setCellValue("E{$row}", 'Diketahui Oleh');
		$sheet->setCellValue("H{$row}", 'Disetujui Oleh');
		$row += 3;
		$sheet->setCellValue("B{$row}", $qc ?: '-');
		$sheet->setCellValue("E{$row}", $produksi ?: '-');
		$sheet->setCellValue("H{$row}", $spv ?: '-');
		$row++;
		$sheet->setCellValue("B{$row}", 'QC Inspector');
		$sheet->setCellValue("E{$row}", 'Foreman Produksi');
		$sheet->setCellValue("H{$row}", 'Supervisor QC');

    // Border dan Wrap
		$sheet->getStyle("A6:J{$row}")->getBorders()->getAllBorders()->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);
		$sheet->getStyle("A6:J{$row}")->getAlignment()->setWrapText(true);

    // Output Excel
		$filename = 'Verifikasi_Produksi_' . date('Ymd_His') . '.xlsx';

		if (ob_get_length()) ob_end_clean();
		ob_start();

		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Disposition: attachment; filename=\"$filename\"");
		header('Cache-Control: max-age=0');

		$writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}


}

