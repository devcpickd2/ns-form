<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Verifikasimagnet extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('verifikasimagnet_model');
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
			return $this->datatable_ssr->run($this->verifikasimagnet_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'verifikasimagnet'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/verifikasimagnet/verifikasimagnet', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{ 
		$rules = $this->verifikasimagnet_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->verifikasimagnet_model->insert();

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Verifikasi Magnet Trap berhasil di simpan');
				redirect('verifikasimagnet');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Verifikasi Magnet Trap gagal di simpan');
				redirect('verifikasimagnet');
			}
		}

		$data_produk = [];
		// Produk + kode dari produksi (mixing), hanya 2 kolom, distinct
		$produksi = $this->db->select('produk.nama_produk AS nama_produk, mixing.kode_produksi')
		->distinct()
		->from('mixing_active mixing')
		->join('produk', 'produk.uuid = mixing.nama_produk')
		->where('mixing.is_audit', 0)
		->where('mixing.kode_produksi IS NOT NULL', null, false)
		->get()
		->result();

		$data_produk = [];
		foreach ($produksi as $p) {
			if (!empty($p->nama_produk) && !empty($p->kode_produksi)) {
				$data_produk[$p->nama_produk][] = $p->kode_produksi;
			}
		}

// Kode lada
		$lada = $this->db->select('kode_produksi')
		->distinct()
		->where('is_audit', 0)
		->where('kode_produksi IS NOT NULL', null, false)
		->get('lada_active lada') 
		->result();

		$data_lada = [];
		foreach ($lada as $l) {
			if (!empty($l->kode_produksi)) {
				$data_lada[] = $l->kode_produksi;
			}
		}

// Kombinasi yang sudah terpakai di verifikasi magnet
		$terpakai = $this->db->select('nama_produk, kode_produksi')
		->distinct()
		->where('is_audit', 0)
		->get('verifikasi_mt_active verifikasi_mt')
		->result();

		$data = array(
			'active_nav'       => 'verifikasimagnet',
			'data_produk'      => $data_produk,
			'data_lada'        => $data_lada,
			'verifikasimagnet' => $terpakai
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/verifikasimagnet/verifikasimagnet-tambah', $data);
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$verifikasimagnet = $this->verifikasimagnet_model->get_by_uuid($uuid);
		if (!$verifikasimagnet) {
			show_404();
		}
		$rules = $this->verifikasimagnet_model->rules();
		$this->form_validation->set_rules($rules);
		$mode_audit = $this->input->get('mode') === 'audit';

		if ($this->form_validation->run() == TRUE) {
			if ((int) $verifikasimagnet->is_audit === 1) {
				$update = $this->verifikasimagnet_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Verifikasi Magnet Trap berhasil di Update';
				$error_msg = 'Data ' . $label . 'Verifikasi Magnet Trap gagal di Update';
			} else {
				$update = $this->verifikasimagnet_model->update($uuid);
				$success_msg = 'Data Verifikasi Magnet berhasil di Update';
				$error_msg = 'Data Verifikasi Magnet gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $verifikasimagnet->is_audit === 1 && !is_mode_audit()) {
				redirect('verifikasimagnet/audit');
			}

			redirect('verifikasimagnet');
		}

		$data = [
			'verifikasimagnet' => $verifikasimagnet,
			'active_nav' => ($mode_audit || (int) $verifikasimagnet->is_audit === 1) ? 'verifikasimagnet' : 'verifikasimagnet'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/verifikasimagnet/verifikasimagnet-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->verifikasimagnet_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('verifikasimagnet/edit/' . $item->uuid);
			return;
		}

		$audit = $this->verifikasimagnet_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('verifikasimagnet/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->verifikasimagnet_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('verifikasimagnet');
			return;
		}

		redirect('verifikasimagnet/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->verifikasimagnet_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->verifikasimagnet_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'verifikasimagnet'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/verifikasimagnet/verifikasimagnet-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('verifikasimagnet');
		}
		$deleted = $this->verifikasimagnet_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('verifikasimagnet');
	}

	public function trash()
	{
		$this->verifikasimagnet_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->verifikasimagnet_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'verifikasimagnet'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/verifikasimagnet/verifikasimagnet-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->verifikasimagnet_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('verifikasimagnet/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$verifikasimagnet = $this->verifikasimagnet_model->get_by_uuid($uuid);
		if (!$verifikasimagnet) show_404();

		$data = ['verifikasimagnet' => $verifikasimagnet, 'active_nav' => 'verifikasimagnet'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/verifikasimagnet/verifikasimagnet-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$verifikasimagnet = $this->verifikasimagnet_model->get_by_uuid($uuid);
		if (!$verifikasimagnet) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $verifikasimagnet->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->verifikasimagnet_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->verifikasimagnet_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->verifikasimagnet_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->verifikasimagnet_model->approve_produksi($uuid)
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

		$jml = $this->verifikasimagnet_model->approve_multi($tanggal);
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

		$jml = $this->verifikasimagnet_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->verifikasimagnet_model->import_config(), 'Template_Verifikasi_Magnet.xlsx');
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
			redirect('verifikasimagnet');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->verifikasimagnet_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena kombinasi produk dan kode produksi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('verifikasimagnet');
	}

	public function summary()
	{
		$s = $this->verifikasimagnet_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(21);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$verifikasimagnet_data = $this->verifikasimagnet_model->get_by_date($tanggal, $audit);
		$verifikasimagnet_data_verif = $this->verifikasimagnet_model->get_last_verif_by_date($tanggal, $audit);

		if (!$verifikasimagnet_data || !$verifikasimagnet_data_verif) {
			$this->session->set_flashdata('error_msg', 'Data tidak ditemukan untuk tanggal yang dipilih.');
			redirect($audit && !is_mode_audit() ? 'verifikasimagnet/audit' : 'verifikasimagnet');
		}

		$data['verifikasimagnet'] = $verifikasimagnet_data_verif;
		$data['verifikasimagnet']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['verifikasimagnet']->username);
		$data['verifikasimagnet']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['verifikasimagnet']->nama_spv);
		$data['verifikasimagnet']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['verifikasimagnet']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';
		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(10, 9.5, 10);
		$pdf->AddPage();
		$pdf->SetFont('times', 'B', 12);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 10, 10, 30);
		} else {
			$pdf->Write(7, "Logo tidak ditemukan\n");
		}

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['verifikasimagnet']->date;
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$pdf->Write(7, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(4);

		$pdf->SetFont('times', '', 9);
		$pdf->Cell(32, 12, 'Tanggal', 1, 0, 'C');
		$pdf->Cell(10, 12, 'Shift', 1, 0, 'C');
		$pdf->Cell(30, 12, 'Nama Produk', 1, 0, 'C');
		$pdf->Cell(35, 12, 'Kode Produksi', 1, 0, 'C');
		$pdf->Cell(15, 12, 'Jumlah', 1, 0, 'C');
		$pdf->Cell(38, 12, 'Keterangan', 1, 0, 'C');
		$pdf->Cell(36, 6, 'Paraf', 1, 1, 'C');

		$pdf->Cell(107, 12, '', 0, 0, 'C');
		$pdf->Cell(15, 6, 'Temuan', 0, 0, 'C');
		$pdf->Cell(38, 12, '', 0, 0, 'L');
		$pdf->Cell(18, 6, 'QC', 1, 0, 'C');
		$pdf->Cell(18, 6, 'Prod', 1, 1, 'C');

		$pdf->SetFont('times', '', 8);

		foreach ($verifikasimagnet_data as $verifikasimagnet) {
			$keterangan = !empty($verifikasimagnet->keterangan) ? $verifikasimagnet->keterangan : '-';
			$username = !empty($verifikasimagnet->username) ? ($this->pegawai_model->get_nama_lengkap($verifikasimagnet->username) ?: $verifikasimagnet->username) : '-';
			$nama_produksi = !empty($verifikasimagnet->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($verifikasimagnet->nama_produksi) ?: $verifikasimagnet->nama_produksi) : '-';

			$row_h = max(
				6,
				$pdf->getNumLines($verifikasimagnet->nama_produk, 30) * 4,
				$pdf->getNumLines($verifikasimagnet->kode_produksi, 35) * 4,
				$pdf->getNumLines($keterangan, 38) * 4,
				$pdf->getNumLines($verifikasimagnet->username, 18) * 4,
				$pdf->getNumLines($verifikasimagnet->nama_produksi, 18) * 4
			);

			$pdf->MultiCell(32, $row_h, $formatted_date, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(10, $row_h, $verifikasimagnet->shift, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(30, $row_h, $verifikasimagnet->nama_produk, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(35, $row_h, $verifikasimagnet->kode_produksi, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(15, $row_h, $verifikasimagnet->jumlah_temuan, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(38, $row_h, $keterangan, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(18, $row_h, $username, 1, 'C', false, 0, '', '', true, 0, false, true, $row_h, 'M');
			$pdf->MultiCell(18, $row_h, $nama_produksi, 1, 'C', false, 1, '', '', true, 0, false, true, $row_h, 'M');
		}

		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(197, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R'); 

		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($verifikasimagnet_data as $item) {
			if (!empty($item->catatan)) {
				$tgl_catatan = !empty($item->date) ? date('d-m', strtotime($item->date)) : '-';
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(8, 4, $tgl_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(0, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($verifikasimagnet_data as $item) {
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

		foreach ($verifikasimagnet_data as $item) {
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

		if (!empty($data['verifikasimagnet']->nama_lengkap_produksi) && !empty($data['verifikasimagnet']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['verifikasimagnet']->tgl_update_produksi ?? $data['verifikasimagnet']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['verifikasimagnet']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['verifikasimagnet']->tgl_update_spv)
		? (new DateTime($data['verifikasimagnet']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['verifikasimagnet']->nama_lengkap_spv . "\n"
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

		$currentDate = date('d-m-Y', strtotime($tanggal));
		$filename = "Verifikasi Magnet Trap_{$currentDate}.pdf";
		$pdf->Output($filename, 'I');
	}
}

