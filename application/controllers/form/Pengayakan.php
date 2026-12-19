<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengayakan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('pengayakan_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('produksi_model');
		$this->load->model('lada_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login'); 
		}
	} 

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pengayakan_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'pengayakan'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengayakan/pengayakan', $data);
		$this->load->view('partials/footer');
	}

	private function _get_data_barang()
	{
		$nama_list = [];

	// 1. Dari data mixing (produksi): nama saja
		foreach ($this->produksi_model->get_all() as $p) {
		// nama bahan baku di raw material mixing
			$raw_mat = json_decode($p->raw_mat, true);
			if (is_array($raw_mat)) {
				foreach ($raw_mat as $raw) {
					if (!empty($raw['nama'])) {
						$nama_list[] = trim($raw['nama']);
					}
				}
			}

		// nama produk hasil mixing
			if (!empty($p->nama_produk)) {
				$nama_list[] = trim($p->nama_produk);
			}
		}

	// 2. Dari data lada: nama sendiri
		if (!empty($this->lada_model->get_all())) {
			$nama_list[] = 'Lada Putih Giling';
		}

		$nama_list = array_values(array_unique($nama_list));
		sort($nama_list, SORT_NATURAL | SORT_FLAG_CASE);

		return $nama_list;
	}

// Callback validasi: nama barang harus ada di daftar
	public function _cek_barang($nama)
	{
		if (!in_array($nama, $this->_get_data_barang(), TRUE)) {
			$this->form_validation->set_message('_cek_barang', 'Nama barang harus dipilih dari daftar.');
			return FALSE;
		}
		return TRUE;
	}

	public function tambah()
	{
		$rules = $this->pengayakan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->pengayakan_model->insert();

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pengayakan berhasil di simpan');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Pengayakan gagal di simpan');
			}
			redirect('pengayakan');
		}

		$data = array(
			'active_nav'  => 'pengayakan',
			'data_barang' => $this->_get_data_barang()
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengayakan/pengayakan-tambah', $data);
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$pengayakan = $this->pengayakan_model->get_by_uuid($uuid);
		if (!$pengayakan) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->pengayakan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $pengayakan->is_audit === 1) {
				$update = $this->pengayakan_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemeriksaan Pengayakan berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemeriksaan Pengayakan gagal di Update';
			} else {
				$update = $this->pengayakan_model->update($uuid);
				$success_msg = 'Data Pengayakan berhasil di Update';
				$error_msg = 'Data Pengayakan gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $pengayakan->is_audit === 1 && !is_mode_audit()) {
				redirect('pengayakan/audit');
			}

			redirect('pengayakan');
		}

		$data = [
			'pengayakan' => $pengayakan,
			'data_barang' => $this->_get_data_barang(),
			'active_nav' => ($mode_audit || (int) $pengayakan->is_audit === 1) ? 'pengayakan' : 'pengayakan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengayakan/pengayakan-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->pengayakan_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('pengayakan/edit/' . $item->uuid);
			return;
		}

		$audit = $this->pengayakan_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('pengayakan/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->pengayakan_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('pengayakan');
			return;
		}

		redirect('pengayakan/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->pengayakan_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pengayakan_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'pengayakan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pengayakan/pengayakan-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('pengayakan');
		}
		$deleted = $this->pengayakan_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('pengayakan');
	}

	public function trash()
	{
		$this->pengayakan_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pengayakan_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'pengayakan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/pengayakan/pengayakan-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->pengayakan_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('pengayakan/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$pengayakan = $this->pengayakan_model->get_by_uuid($uuid);
		if (!$pengayakan) show_404();

		$data = ['pengayakan' => $pengayakan, 'active_nav' => 'pengayakan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/pengayakan/pengayakan-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$pengayakan = $this->pengayakan_model->get_by_uuid($uuid);
		if (!$pengayakan) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $pengayakan->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->pengayakan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->pengayakan_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->pengayakan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->pengayakan_model->approve_produksi($uuid)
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

		$jml = $this->pengayakan_model->approve_multi($tanggal);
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

		$jml = $this->pengayakan_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->pengayakan_model->import_config($this->_get_data_barang()), 'Template_Pengayakan.xlsx');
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
			redirect('pengayakan');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->pengayakan_model->import_config($this->_get_data_barang()));

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, nama barang, dan kode produksi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('pengayakan');
	}

	public function summary()
	{
		$s = $this->pengayakan_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(23);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$pengayakan_data = $this->pengayakan_model->get_by_date($tanggal, $audit);
		$pengayakan_data_verif = $this->pengayakan_model->get_last_verif_by_date($tanggal, $audit);

		if (!$pengayakan_data || !$pengayakan_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'pengayakan/audit' : 'pengayakan');
		}

		$data['pengayakan'] = $pengayakan_data_verif;
		$data['pengayakan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['pengayakan']->username);
		$data['pengayakan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['pengayakan']->nama_spv);
		$data['pengayakan']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['pengayakan']->nama_produksi);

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

		$pdf->Write(9, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);

		$pdf->SetFont('times', '', 8);
		$pdf->Cell(15, 8, 'Tanggal', 1, 0, 'C');
		$pdf->Cell(8, 8, 'Shift', 1, 0, 'C');
		$pdf->Cell(24, 8, 'Nama Barang', 1, 0, 'C');
		$pdf->Cell(18, 8, 'Kode Produksi', 1, 0, 'C');
		$pdf->Cell(15, 8, 'Exp. Date', 1, 0, 'C');
		$pdf->Cell(16, 8, 'Jum.Barang', 1, 0, 'C');
		$pdf->Cell(34, 4, 'Kontaminasi Benda Asing', 1, 0, 'C');
		$pdf->Cell(24, 4, 'Paraf', 1, 0, 'C');
		$pdf->Cell(36, 8, 'Kondisi Screen Ayakan', 1, 0, 'C');
		$pdf->Cell(25, 4, '', 0, 1, 'C');

		$pdf->Cell(96, 0, '', 0, 0, 'L');
		$pdf->Cell(12, 4, 'Sc. Mess', 1, 0, 'C');   
		$pdf->Cell(11, 4, 'Kerikil', 1, 0, 'C');  
		$pdf->Cell(11, 4, 'Benang', 1, 0, 'C');    
		$pdf->Cell(12, 4, 'Produksi', 1, 0, 'C'); 
		$pdf->Cell(12, 4, 'QC', 1, 0, 'C');
		$pdf->Cell(36, 0, '', 0, 0, 'C');
		$pdf->Cell(25, 4, '', 0, 1, 'C');
		$pdf->SetFont('times', '', 7);
		
		foreach ($pengayakan_data as $pengayakan) {
			$created_date = (new DateTime($pengayakan->date))->format('d-m-Y');
			$ex_date = (new DateTime($pengayakan->expired_date))->format('d-m-Y');
			$nama_qc = $this->pegawai_model->get_nama_lengkap($pengayakan->username) ?: '-';
			$nama_prod = $this->pegawai_model->get_nama_lengkap($pengayakan->nama_produksi) ?: '-';

			$cols = [
				$created_date,
				$pengayakan->shift ?: '-',
				$pengayakan->nama_barang ?: '-',
				$pengayakan->kode_produksi ?: '-',
				$ex_date,
				$pengayakan->jumlah_barang ?: '-',
				$pengayakan->kba_screenmess ?: '-',
				$pengayakan->kba_kerikil ?: '-',
				$pengayakan->kba_benang ?: '-',
				$nama_prod,
				$nama_qc,
				$pengayakan->kondisi ?: '-'
			];

			$widths = [15, 8, 24, 18, 15, 16, 12, 11, 11, 12, 12, 36];
			$aligns = ['C', 'C', 'L', 'C', 'C', 'C', 'C', 'C', 'C', 'C', 'C', 'C'];

			$maxLines = 1;
			foreach ($cols as $i => $text) {
				$maxLines = max($maxLines, $pdf->getNumLines($text, $widths[$i]));
			}

			$rowHeight = max(5, $maxLines * 4);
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
		$pdf->Cell(191, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R'); 
		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($pengayakan_data as $item) {
			if (!empty($item->catatan)) {
				$pdf->Cell(5, 0, '', 0, 0, 'L'); 
				$pdf->Cell(13, 0, ' - ' . $item->catatan, 0, 1, 'L');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($pengayakan_data as $item) {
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

		foreach ($pengayakan_data as $item) {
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

		if (!empty($data['pengayakan']->nama_lengkap_produksi) && !empty($data['pengayakan']->tgl_update_prod)) {
			$prod_tanggal = (new DateTime($data['pengayakan']->tgl_update_prod ?? $data['pengayakan']->tgl_update_prod))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['pengayakan']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['pengayakan']->tgl_update)
		? (new DateTime($data['pengayakan']->tgl_update))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['pengayakan']->nama_lengkap_spv . "\n"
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
		$currentDate = date('d-m-Y');
		$filename = "Pengayakan_{$currentDate}.pdf";
		$pdf->Output($filename, 'I');
	}


}

