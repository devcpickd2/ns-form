<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Lada extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('lada_model');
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
			return $this->datatable_ssr->run($this->lada_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'lada'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/lada/lada', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$this->load->library('form_validation');

		$rules = $this->lada_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->lada_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Giling Lada berhasil disimpan');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Giling Lada gagal disimpan');
			}
			redirect('lada');
		}

		$data = array(
			'active_nav' => 'lada'
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/lada/lada-tambah');
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$lada = $this->lada_model->get_by_uuid($uuid);
		if (!$lada) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->lada_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $lada->is_audit === 1) {
				$update = $this->lada_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemeriksaan Giling Lada berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemeriksaan Giling Lada gagal di Update';
			} else {
				$update = $this->lada_model->update($uuid);
				$success_msg = 'Data Pemeriksaan Giling Lada berhasil di Update';
				$error_msg = 'Data Pemeriksaan Giling Lada gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $lada->is_audit === 1 && !is_mode_audit()) {
				redirect('lada/audit');			}

				redirect('lada');
			}

			$data = [
				'lada' => $lada,
				'active_nav' => ($mode_audit || (int) $lada->is_audit === 1) ? 'lada' : 'lada'
			];

			$this->load->view('partials/head', $data);
			$this->load->view('form/lada/lada-edit', $data);
			$this->load->view('partials/footer');
		}

	// copy data real saat button edit di klik
		public function copy_to_audit($uuid)
		{
			if (!can_access('can access audit page')) {
				show_error('Anda tidak memiliki akses ke fitur ini.', 403);
				return;
			}

			$item = $this->lada_model->get_by_uuid($uuid);
			if (!$item) {
				show_404();
			}

			if ((int) $item->is_audit === 1) {
				redirect('lada/edit/' . $item->uuid);
				return;
			}

			$audit = $this->lada_model->get_audit_version($item->uuid);
			if ($audit) {
				redirect('lada/edit/' . $audit->uuid);
				return;
			}

			$clone = $this->lada_model->copy_to_audit($uuid);
			if (!$clone) {
				$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

				redirect('lada');
				return;
			}

			redirect('lada/edit/' . $clone->uuid);
		}

	// halaman edit audit
		public function audit()
		{
			if (!can_access('can access audit page')) {
				show_error('Anda tidak memiliki akses ke halaman ini.', 403);
				return;
			}

			$this->lada_model->set_audit_mode(true);

			if ($this->input->method() === 'post') {
				return $this->datatable_ssr->run($this->lada_model, 'format_audit_datatable_row');
			}

			$data = [
				'active_nav' => 'lada'
			];

			$this->load->view('partials/head', $data);
			$this->load->view('form/lada/lada-audit', $data);
			$this->load->view('partials/footer');
		}

	// fungsi delete
		public function delete($uuid)
		{
			if (!$uuid) {
				$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
				redirect('lada');
			}
			$deleted = $this->lada_model->delete_by_uuid($uuid);
			if ($deleted) {
				$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
			} else {
				$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
			}
			redirect('lada');
		}

		public function trash()
		{
			$this->lada_model->set_trash_mode(true);

			if ($this->input->method() === 'post') {
				return $this->datatable_ssr->run($this->lada_model, 'format_trash_row');
			}

			$data = ['active_nav' => 'lada'];
			$this->load->view('partials/head', $data);
			$this->load->view('form/lada/lada-trash', $data);
			$this->load->view('partials/footer');
		}

		public function restore($uuid)
		{
			if ($this->lada_model->restore($uuid)) {
				$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
			} else {
				$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
			}
			redirect('lada/trash');
		}
	// batas fungsi delete

		public function detail($uuid)
		{
			$lada = $this->lada_model->get_by_uuid($uuid);
			if (!$lada) show_404();

			$data = ['lada' => $lada, 'active_nav' => 'lada'];
			$this->load->view('partials/head', $data);
			$this->load->view('form/lada/lada-detail', $data);
			$this->load->view('partials/footer');
		}

		public function status($uuid)
		{
			if (!can_access('can access verify button')) {
				return $this->_json(false, 'Tidak punya akses');
			}

			$lada = $this->lada_model->get_by_uuid($uuid);
			if (!$lada) {
				return $this->_json(false, 'Data tidak ditemukan');
			}
			if ((string) $lada->status_produksi !== '1') {
				return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
			}

			$status  = $this->input->post('status_spv');
			$catatan = trim((string) $this->input->post('catatan_spv'));

			if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
			if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

			$uuid = uuid_audit($this->lada_model, $uuid);
			if (!$uuid) {
				return $this->_json(false, 'Gagal membuat salinan audit');
			}

			return $this->lada_model->verifikasi_update($uuid)
			? $this->_json(true)
			: $this->_json(false, 'Data sudah diverifikasi');
		}

		public function approve($uuid)
		{
			if (!can_access('can access approve button')) {
				return $this->_json(false, 'Tidak punya akses');
			}

			$uuid = uuid_audit($this->lada_model, $uuid);
			if (!$uuid) {
				return $this->_json(false, 'Gagal membuat salinan audit');
			}

			return $this->lada_model->approve_produksi($uuid)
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

			$jml = $this->lada_model->approve_multi($tanggal);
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

			$jml = $this->lada_model->verifikasi_multi($tanggal);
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
			$this->excel_import->template($this->lada_model->import_config(), 'Template_Giling_Lada.xlsx');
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
				redirect('lada');
			}

			$this->load->library('excel_import');
			$res = $this->excel_import->import($f['tmp_name'], $this->lada_model->import_config());

			$info = [];
			if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
			if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, jam, dan kode produksi sudah ada";
			if ($info) {
				$this->session->set_flashdata('success_msg', implode(', ', $info));
			}

			if (!empty($res['errors'])) {
				$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
			}

			redirect('lada');
		}

		public function summary()
		{
			$s = $this->lada_model->get_summary($this->input->get('tanggal'));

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

			$form = $this->data_form_model->get_by_id(9);
			if (!$form) {
				show_error('Data tidak ditemukan');
			}

			$lada_data = $this->lada_model->get_by_date($tanggal, $audit);
			$lada_data_verif = $this->lada_model->get_last_verif_by_date($tanggal, $audit);

			if (!$lada_data || !$lada_data_verif) {
				$this->session->set_flashdata(
					'error_msg',
					'Data tidak ditemukan untuk tanggal yang dipilih.'
				);

				redirect($audit && !is_mode_audit() ? 'lada/audit' : 'lada');
			}

			$data['lada'] = $lada_data_verif;
			$data['lada']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['lada']->username);
			$data['lada']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['lada']->nama_spv);
			$data['lada']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['lada']->nama_produksi);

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
			$pdf->MultiCell(0, 5, $form->nama_form , 0, 'C');
			$pdf->Ln(4);

			$tanggal = $data['lada']->date;
			$datetime = new DateTime($tanggal);
			$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
			$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
			$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

			$shifts = [];
			foreach ($lada_data as $row) {
				if (!in_array($row->shift, $shifts)) {
					$shifts[] = $row->shift;
				}
			}

			$pdf->SetFont('times', '', 9);
			$pdf->SetX(10);
			$pdf->Write(0, 'Hari / Tanggal: ' . $formatted_date);
			$pdf->SetX($pdf->GetX() + 20);
			$pdf->Write(0, 'Shift: ' . implode(', ', $shifts));
			$pdf->Ln(5);

			$pdf->SetFont('times', '', 9);
			$pdf->Cell(10, 10, 'Pukul', 1, 0, 'C');
			$pdf->Cell(30, 10, 'Kode Produksi', 1, 0, 'C');
			$pdf->Cell(28, 5, 'lada Produk', 1, 0, 'C');
			$pdf->Cell(30, 10, 'Hasil Giling', 1, 0, 'C');
			$pdf->Cell(30, 5, 'Kadar Air', 1, 0, 'C');
			$pdf->Cell(35 ,10, 'Keterangan', 1, 0, 'C');
			$pdf->Cell(30, 5, 'Paraf', 1, 1, 'C');
			$pdf->Cell(40, 5, '', 0, 0, 'L');
			$pdf->Cell(28, 5, 'STD Min 35°C', 1, 0, 'C');
			$pdf->Cell(30, 5, '', 0, 0, 'C');
			$pdf->Cell(30, 5, 'STD 9 - 12 %', 1, 0, 'C');
			$pdf->Cell(35, 0, '', 0, 0, 'C');
			$pdf->Cell(15, 5, 'QC', 1, 0, 'C');
			$pdf->Cell(15, 5, 'Prod', 1, 1, 'C');

			$pdf->SetFont('times', '', 8);
			foreach ($lada_data as $lada) {
				$created_time = (new DateTime($lada->pukul))->format('H:i');
				$username = !empty($lada->username) ? ($this->pegawai_model->get_nama_lengkap($lada->username) ?: $lada->username) : '-';
				$nama_produksi = !empty($lada->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($lada->nama_produksi) ?: $lada->nama_produksi) : '-';

				$cols = [
					$created_time,
					$lada->kode_produksi ?: '-',
					$lada->suhu_produk ?: '-',
					$lada->hasil_giling ?: '-',
					$lada->kadar_air ?: '-',
					$lada->keterangan ?: '-',
					$username ?: '-',
					$nama_produksi ?: '-'
				];

				$widths = [10, 30, 28, 30, 30, 35, 15, 15];
				$aligns = ['C', 'L', 'C', 'C', 'C', 'C', 'C', 'C'];

				$maxLines = 1;
				foreach ($cols as $i => $text) {
					$maxLines = max($maxLines, $pdf->getNumLines($text, $widths[$i]));
				}

				$rowHeight = max(6, $maxLines * 4);
				$x = $pdf->GetX();
				$y = $pdf->GetY();
				$posX = $x;

				foreach ($cols as $i => $text) {
					$pdf->MultiCell($widths[$i], $rowHeight, $text, 1, $aligns[$i], false, 0, $posX, $y, true, 0, false, true, $rowHeight, 'M');
					$posX += $widths[$i];
				}

				$pdf->SetXY($x, $y + $rowHeight);
			}

			$pdf->SetFont('times', 'I', 7);
			$pdf->Cell(194, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R'); 
			$pdf->SetY($pdf->GetY()); 
			$pdf->SetFont('times', '', 8);
			$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
			foreach ($lada_data as $item) {
				if (!empty($item->catatan)) {
					$jam_catatan = !empty($item->pukul) ? date('H:i', strtotime($item->pukul)) : '-';
					$pdf->SetFont('times', 'I', 6);
					$pdf->Cell(8, 4, $jam_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');
					$pdf->SetFont('times', '', 8);
					$pdf->Cell(0, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
				}
			}

			$y_after_keterangan = $pdf->GetY() + 2;
			$status_verifikasi = true;
			foreach ($lada_data as $item) {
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

			foreach ($lada_data as $item) {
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

			if (!empty($data['lada']->nama_lengkap_produksi) && !empty($data['lada']->tgl_update_produksi)) {
				$prod_tanggal = (new DateTime($data['lada']->tgl_update_produksi ?? $data['lada']->tgl_update_produksi))
				->format('d-m-Y | H:i');

				$qr_produksi_text = "Diketahui secara digital oleh,\n"
				. $data['lada']->nama_lengkap_produksi . "\n"
				. "Foreman/Forelady Produksi\n"
				. $prod_tanggal;
			}

			$spv_tanggal = !empty($data['lada']->tgl_update_spv)
			? (new DateTime($data['lada']->tgl_update_spv))->format('d-m-Y | H:i')
			: '-';

			$qr_spv_text = "Disetujui secara digital oleh,\n"
			. $data['lada']->nama_lengkap_spv . "\n"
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
			$filename = "Pemeriksaan Giling Lada_{$formatted_date2}.pdf";
			$pdf->Output($filename, 'I');
		}

	}

