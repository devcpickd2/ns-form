<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontaminasi extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model');  
		$this->load->model('kontaminasi_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('produk_model');
		$this->load->library('datatable_ssr');
		$this->load->library('upload');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	}

	public function index() 
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kontaminasi_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'kontaminasi'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kontaminasi/kontaminasi', $data);
		$this->load->view('partials/footer');
	}

	public function file_check($str)
	{
		if (!empty($_FILES['bukti']['name'])) {
			$allowed_mime = ['image/jpeg', 'image/png', 'application/pdf'];
			$mime = mime_content_type($_FILES['bukti']['tmp_name']);

			if (!in_array($mime, $allowed_mime)) {
				$this->form_validation->set_message('file_check', 'File harus berformat JPEG, PNG, atau PDF');
				return false;
			}
		}

		return true; 
	}

	public function tambah()
	{
		$rules = $this->kontaminasi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {

			$config = array(
				'upload_path'   => "./uploads/",
				'allowed_types' => "jpg|png|jpeg|pdf",
				'overwrite'     => TRUE,
				'max_size'      => 2048, 
				'encrypt_name'  => TRUE
			);

			$this->load->library('upload', $config);
			$this->upload->initialize($config);

			if (!$this->upload->do_upload('bukti')) {

				$error = $this->upload->display_errors();
				$this->session->set_flashdata('error_msg', 'Upload gagal: ' . $error);
				redirect('kontaminasi/tambah');

			} else {

				$data = $this->upload->data();
				$file_name = $data['file_name'];

            // 🔥 Kompres jika file gambar
				if (in_array($data['file_ext'], ['.jpg', '.jpeg', '.png'])) {

					$config['image_library']  = 'gd2';
					$config['source_image']   = './uploads/' . $file_name; 
					$config['maintain_ratio'] = TRUE;
					$config['quality']        = '70%'; 
					$config['width']         = 800; 
					$config['height']        = 800; 

					$this->load->library('image_lib', $config);
					$this->image_lib->initialize($config);

					$this->image_lib->resize(); 
					$this->image_lib->clear();
				}

				$update = $this->kontaminasi_model->insert($file_name);

				if ($update) {
					$this->session->set_flashdata('success_msg', 'Data Kontaminasi berhasil disimpan');
				} else {
					$this->session->set_flashdata('error_msg', 'Data Kontaminasi gagal disimpan');
				}

				redirect('kontaminasi');
			}
		}

		$data = array(
			// 'kontaminasi' => $this->kontaminasi_model->get_all(),
			'produk' => $this->produk_model->get_all(),
			'active_nav'  => 'kontaminasi'
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/kontaminasi/kontaminasi-tambah');
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$kontaminasi = $this->kontaminasi_model->get_by_uuid($uuid);
		if (!$kontaminasi) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->kontaminasi_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$config = [
				'upload_path'   => './uploads/',
				'allowed_types' => 'jpg|png|jpeg|pdf',
				'overwrite'     => FALSE,
				'max_size'      => 2048,
				'encrypt_name'  => TRUE
			];

			$this->load->library('upload');
			$this->upload->initialize($config);

        // Default menggunakan file lama
			$file_name = $kontaminasi->bukti;

        // Jika ada file bukti baru
			if (!empty($_FILES['bukti']['name'])) {
				if (!$this->upload->do_upload('bukti')) {
					$error = $this->upload->display_errors();
					$this->session->set_flashdata('error_msg', 'Upload gagal: ' . $error);
					redirect('kontaminasi/edit/' . $uuid . ($mode_audit ? '?mode=audit' : ''));
					return;
				}

				$upload_data = $this->upload->data();
				$file_name = $upload_data['file_name'];

            // Resize gambar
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
						log_message('error', 'Resize gambar kontaminasi gagal: ' . $this->image_lib->display_errors());
					}

					$this->image_lib->clear();
				}

            // Hapus file lama jika ada
				if (!empty($kontaminasi->bukti) && (int) $kontaminasi->is_audit !== 1 && file_exists('./uploads/' . $kontaminasi->bukti)) {
					unlink('./uploads/' . $kontaminasi->bukti);
				}
			}

        // Update sesuai jenis data
			if ((int) $kontaminasi->is_audit === 1) {
				$update = $this->kontaminasi_model->update_audit($uuid, $file_name);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Kontaminasi Benda Asing berhasil di Update';
				$error_msg = 'Data ' . $label . 'Kontaminasi Benda Asing gagal di Update';
			} else {
				$update = $this->kontaminasi_model->update($uuid, $file_name);
				$success_msg = 'Data Kontaminasi Benda Asing berhasil di Update';
				$error_msg = 'Data Kontaminasi Benda Asing gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $kontaminasi->is_audit === 1 && !is_mode_audit()) {
				redirect('kontaminasi/audit');
			}
			redirect('kontaminasi');
		}

		$data = [
			'kontaminasi' => $kontaminasi,
			'produk' => $this->produk_model->get_all(),
			'active_nav' => ($mode_audit || (int) $kontaminasi->is_audit === 1) ? 'kontaminasi' : 'kontaminasi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kontaminasi/kontaminasi-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->kontaminasi_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('kontaminasi/edit/' . $item->uuid);
			return;
		}

		$audit = $this->kontaminasi_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('kontaminasi/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->kontaminasi_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('kontaminasi');
			return;
		}

		redirect('kontaminasi/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->kontaminasi_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kontaminasi_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'kontaminasi'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kontaminasi/kontaminasi-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('kontaminasi');
		}
		$deleted = $this->kontaminasi_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('kontaminasi');
	}

	public function trash()
	{
		$this->kontaminasi_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kontaminasi_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'kontaminasi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kontaminasi/kontaminasi-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->kontaminasi_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('kontaminasi/trash');
	}
	// batas fungsi delete
	public function detail($uuid)
	{
		$kontaminasi = $this->kontaminasi_model->get_by_uuid($uuid);
		if (!$kontaminasi) show_404();

		$data = ['kontaminasi' => $kontaminasi, 'active_nav' => 'kontaminasi'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kontaminasi/kontaminasi-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$kontaminasi = $this->kontaminasi_model->get_by_uuid($uuid);
		if (!$kontaminasi) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $kontaminasi->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->kontaminasi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kontaminasi_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->kontaminasi_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kontaminasi_model->approve_produksi($uuid)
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

		$jml = $this->kontaminasi_model->approve_multi($tanggal);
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

		$jml = $this->kontaminasi_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->kontaminasi_model->import_config(), 'Template_Kontaminasi.xlsx');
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
			redirect('kontaminasi');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->kontaminasi_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, jam, jenis kontaminasi, dan kode produksi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('kontaminasi');
	}

	public function summary()
	{
		$s = $this->kontaminasi_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	public function cetak()
	{
		ob_start();
		$tanggal = $this->input->post('tanggal');  
		$audit = $this->input->post('mode') === 'audit';

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(13);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$kontaminasi_data = $this->kontaminasi_model->get_by_date($tanggal, $audit);
		$kontaminasi_data_verif = $this->kontaminasi_model->get_last_verif_by_date($tanggal, $audit);

		if (!$kontaminasi_data || !$kontaminasi_data_verif) {
			$this->session->set_flashdata('error_msg', 'Data tidak ditemukan untuk tanggal yang dipilih.');
			redirect($audit && !is_mode_audit() ? 'kontaminasi/audit' : 'kontaminasi');
		}

		$data['kontaminasi'] = $kontaminasi_data_verif;
		$data['kontaminasi']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kontaminasi']->username);
		$data['kontaminasi']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kontaminasi']->nama_spv);
		$data['kontaminasi']->nama_lengkap_produksi =  $this->pegawai_model->get_nama_lengkap($data['kontaminasi']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(10, 9.5, 10);
		$pdf->AddPage();
		$pdf->SetFont('times', 'B', 12);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 10, 10, 35);
		}

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['kontaminasi']->date;
		$datetime = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$pdf->Write(9, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form , 0, 'C');
		$pdf->Ln(3);

		$pdf->SetFont('times', '', 9);
		$pdf->SetX(10);
		$pdf->Write(0, 'Tanggal: ' . $formatted_date);
		$pdf->SetX($pdf->GetX() + 20);
		$pdf->Write(0, 'Shift: ' . $data['kontaminasi']->shift);
		$pdf->Ln(5);

		$pdf->SetFont('times', '', 9); 
		$pdf->Cell(10, 10, 'Pukul', 1, 0, 'C');
		$pdf->Cell(30, 10, 'Jenis Kontaminasi', 1, 0, 'C');
		$pdf->Cell(30, 10, 'Bukti', 1, 0, 'C');
		$pdf->Cell(45, 10, 'Nama Produk / Kode Produksi', 1, 0, 'C');
		$pdf->Cell(30, 10, 'Tahapan', 1, 0, 'C');
		$pdf->Cell(26, 10, 'Keterangan', 1, 0, 'C');
		$pdf->Cell(24, 5, 'Paraf', 1, 1, 'C');

		$pdf->Cell(171, 5, '', 0, 0, 'L');
		$pdf->Cell(12, 5, 'QC', 1, 0, 'C');
		$pdf->Cell(12, 5, 'Prod', 1, 0, 'C');
		$pdf->Cell(10, 5, '', 0, 1, 'C');

		foreach ($kontaminasi_data as $kontaminasi) {
			$formattedTime = date('H:i', strtotime($kontaminasi->time));
			$jenis = $kontaminasi->jenis_kontaminasi ?: '-';
			$produk = $kontaminasi->nama_produk . ' / ' . $kontaminasi->kode_produksi;
			$tahapan = $kontaminasi->tahapan ?: '-';
			$keterangan = !empty($kontaminasi->keterangan) ? $kontaminasi->keterangan : '-';
			$username = !empty($kontaminasi->username) ? ($this->pegawai_model->get_nama_lengkap($kontaminasi->username) ?: $kontaminasi->username) : '-';
			$nama_produksi = !empty($kontaminasi->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($kontaminasi->nama_produksi) ?: $kontaminasi->nama_produksi) : '-';

			$widths = [10,30,30,45,30,26,12,12];
			$cols = [$formattedTime,$jenis,'',$produk,$tahapan,$keterangan,$username,$nama_produksi];
			$aligns = ['C','L','C','C','C','C','C','C'];

			$maxLines = max(
				$pdf->getNumLines($formattedTime, 10),
				$pdf->getNumLines($jenis, 30),
				$pdf->getNumLines($produk, 45),
				$pdf->getNumLines($tahapan, 30),
				$pdf->getNumLines($keterangan, 26),
				$pdf->getNumLines($username, 12),
				$pdf->getNumLines($nama_produksi, 12)
			);

			$rowHeight = max(20, $maxLines * 4);
			$startX = $pdf->GetX();
			$x = $startX;
			$y = $pdf->GetY();

			$pdf->MultiCell(10, $rowHeight, $formattedTime, 1, 'C', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$x += 10;

			$pdf->MultiCell(30, $rowHeight, $jenis, 1, 'L', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$x += 30;

			$colWidth = 30;
			$colHeight = $rowHeight;
			$maxWidthImage = 25;
			$maxHeightImage = $rowHeight - 5;
			$image_path = FCPATH . 'uploads/' . $kontaminasi->bukti;

			$pdf->Rect($x, $y, $colWidth, $colHeight);

			if (!empty($kontaminasi->bukti) && is_file($image_path)) {
				$ext = strtolower(pathinfo($image_path, PATHINFO_EXTENSION));

				if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
					$imageInfo = @getimagesize($image_path);

					if ($imageInfo !== false) {
						$width = $imageInfo[0];
						$height = $imageInfo[1];
						$aspectRatio = $width / $height;

						if ($width > $maxWidthImage || $height > $maxHeightImage) {
							if (($maxWidthImage / $aspectRatio) <= $maxHeightImage) {
								$newWidth = $maxWidthImage;
								$newHeight = $newWidth / $aspectRatio;
							} else {
								$newHeight = $maxHeightImage;
								$newWidth = $newHeight * $aspectRatio;
							}
						} else {
							$newWidth = $width;
							$newHeight = $height;
						}

						$xPos = $x + ($colWidth - $newWidth) / 2;
						$yPos = $y + ($colHeight - $newHeight) / 2;

						$pdf->Image(
							$image_path,
							$xPos,
							$yPos,
							$newWidth,
							$newHeight
						);
					} else {
						$pdf->MultiCell($colWidth, $colHeight, 'Gambar Tidak Valid', 0, 'C', false, 0, $x, $y, true, 0, false, true, $colHeight, 'M');
					}
				} else {
					$pdf->MultiCell($colWidth, $colHeight, 'Bukti PDF', 0, 'C', false, 0, $x, $y, true, 0, false, true, $colHeight, 'M');
				}
			} else {
				log_message('error', 'Bukti Kontaminasi tidak ditemukan: ' . $image_path);
				$pdf->MultiCell($colWidth, $colHeight, 'File Tidak Ada', 0, 'C', false, 0, $x, $y, true, 0, false, true, $colHeight, 'M');
			}

			$x += 30;
			$pdf->MultiCell(45, $rowHeight, $produk, 1, 'C', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$x += 45;
			$pdf->MultiCell(30, $rowHeight, $tahapan, 1, 'C', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$x += 30;
			$pdf->MultiCell(26, $rowHeight, $keterangan, 1, 'C', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$x += 26;
			$pdf->MultiCell(12, $rowHeight, $username, 1, 'C', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$x += 12;
			$pdf->MultiCell(12, $rowHeight, $nama_produksi, 1, 'C', false, 0, $x, $y, true, 0, false, true, $rowHeight, 'M');
			$pdf->SetXY($startX, $y + $rowHeight);
		}

		$pdf->SetFont('times', 'I', 7);
		$pdf->SetY($pdf->GetY() - 0.5);
		$pdf->Cell(196, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R');
		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($kontaminasi_data as $item) {
			if (!empty($item->catatan)) {
				$jam_catatan = !empty($item->time) ? date('H:i', strtotime($item->time)) : '-';

        // jam kecil di kiri
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(7, 4, $jam_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');

        // isi catatan
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(0, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 1;
		$status_verifikasi = true;
		foreach ($kontaminasi_data as $item) {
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

			foreach ($kontaminasi_data as $item) {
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
			if ($data['kontaminasi']->status_produksi == 1 && !empty($data['kontaminasi']->nama_produksi)) {
				$produksi_tanggal = !empty($data['kontaminasi']->tgl_update_produksi)
				? (new DateTime($data['kontaminasi']->tgl_update_produksi))->format('d-m-Y | H:i')
				: '-';
				$qr_produksi_text = "Diketahui secara digital oleh,\n"
				. $data['kontaminasi']->nama_lengkap_produksi . "\n"
				. "Foreman/Forelady Produksi\n"
				. $produksi_tanggal;
			}
			$spv_tanggal = !empty($data['kontaminasi']->tgl_update_spv)
			? (new DateTime($data['kontaminasi']->tgl_update_spv))->format('d-m-Y | H:i')
			: '-';
			$qr_spv_text = "Disetujui secara digital oleh,\n"
			. $data['kontaminasi']->nama_lengkap_spv . "\n"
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
		$filename = "Kontaminasi Benda Asing_{$formatted_date2}.pdf";
		if (ob_get_length()) ob_end_clean();
		$pdf->Output($filename, 'I');
	}

}

