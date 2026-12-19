<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Timbangan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('timbangan_model');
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
			return $this->datatable_ssr->run($this->timbangan_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'timbangan'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/timbangan/timbangan', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{

		$rules = $this->timbangan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->timbangan_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Timbangan berhasil di simpan');
				redirect('timbangan');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Timbangan gagal di simpan');
				redirect('timbangan');
			}
		}

		$data = array(
			'active_nav' => 'timbangan');

		$this->load->view('partials/head', $data);
		$this->load->view('form/timbangan/timbangan-tambah');
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$timbangan = $this->timbangan_model->get_by_uuid($uuid);
		if (!$timbangan) {
			show_404();
		}
		$rules = $this->timbangan_model->rules();
		$this->form_validation->set_rules($rules);
		$mode_audit = $this->input->get('mode') === 'audit';

		if ($this->form_validation->run() == TRUE) {
			if ((int) $timbangan->is_audit === 1) {
				$update = $this->timbangan_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Peneraan Timbangan berhasil di Update';
				$error_msg = 'Data ' . $label . 'Peneraan Timbangan gagal di Update';
			} else {
				$update = $this->timbangan_model->update($uuid);
				$success_msg = 'Data Peneraan Timbangan berhasil di Update';
				$error_msg = 'Data Peneraan Timbangan gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $timbangan->is_audit === 1 && !is_mode_audit()) {
				redirect('timbangan/audit');
			}

			redirect('timbangan');
		}

		$data = [
			'timbangan' => $timbangan,
			'active_nav' => ($mode_audit || (int) $timbangan->is_audit === 1) ? 'timbangan' : 'timbangan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/timbangan/timbangan-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->timbangan_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('timbangan/edit/' . $item->uuid);
			return;
		}

		$audit = $this->timbangan_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('timbangan/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->timbangan_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('timbangan');
			return;
		}

		redirect('timbangan/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->timbangan_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->timbangan_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'timbangan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/timbangan/timbangan-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('timbangan');
		}
		$deleted = $this->timbangan_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('timbangan');
	}

	public function trash()
	{
		$this->timbangan_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->timbangan_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'timbangan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/timbangan/timbangan-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->timbangan_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('timbangan/trash');
	}
	// batas fungsi delete
	
	public function detail($uuid)
	{
		$timbangan = $this->timbangan_model->get_by_uuid($uuid);
		if (!$timbangan) show_404();

		$data = ['timbangan' => $timbangan, 'active_nav' => 'timbangan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/timbangan/timbangan-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$timbangan = $this->timbangan_model->get_by_uuid($uuid);
		if (!$timbangan) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $timbangan->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->timbangan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->timbangan_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->timbangan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->timbangan_model->approve_produksi($uuid)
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

		$jml = $this->timbangan_model->approve_multi($tanggal);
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

		$jml = $this->timbangan_model->verifikasi_multi($tanggal);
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
		$this->excel_import->template($this->timbangan_model->import_config(), 'Template_Timbangan.xlsx');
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
			redirect('timbangan');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->timbangan_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, dan kode timbangan sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('timbangan');
	}

	public function summary()
	{
		$s = $this->timbangan_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(12);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$timbangan_data = $this->timbangan_model->get_by_date($tanggal, $audit);
		$timbangan_data_verif = $this->timbangan_model->get_last_verif_by_date($tanggal, $audit);

		if (!$timbangan_data || !$timbangan_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'timbangan/audit' : 'timbangan');
		}

		$data['timbangan'] = $timbangan_data_verif;
		$data['timbangan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['timbangan']->username);
		$data['timbangan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['timbangan']->nama_spv);
		$data['timbangan']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['timbangan']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(17, 16, 15); 
		$pdf->AddPage('L', 'LEGAL');
		$pdf->SetFont('times', 'B', 15);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 17, 14, 45);
		} else {
			$pdf->Write(7, "Logo tidak ditemukan\n");
		}

		$pdf->Write(9, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$date = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$shifts = [];
		foreach ($timbangan_data as $row) {
			if (!in_array($row->shift, $shifts)) {
				$shifts[] = $row->shift;
			}
		}

		$pdf->SetFont('times', '', 10);
		$pdf->SetX(16);
		$pdf->Write(0, 'Tanggal : ' . $formatted_date);
		$pdf->SetX($pdf->GetX() + 10);
		$pdf->Write(0, 'Shift : ' . implode(', ', $shifts));
		$pdf->Ln(5);
		$pdf->SetFont('times', '', 10);

		$pdf->Cell(10, 15, 'No.', 1, 0, 'C');
		$pdf->Cell(60, 15, 'Jenis dan Kode Timbangan', 1, 0, 'C');
		$pdf->Cell(25, 15, 'Kapasitas (kg)', 1, 0, 'C');
		$pdf->Cell(25, 15, 'Lokasi', 1, 0, 'C');
		$pdf->Cell(25, 15, 'Standar', 1, 0, 'C');
		$pdf->Cell(140, 5, 'Hasil Pemeriksaan', 1, 0, 'C');
		$pdf->Cell(38, 15, 'Keterangan', 1, 0, 'C');
		$pdf->Cell(10, 5, '', 0, 1, 'C');

		$pdf->Cell(145, 15, '', 0, 0, 'C');
		$pdf->SetFont('times', '', 9);
		$pdf->Cell(20, 5, 'Check-1', 1, 0, 'C');
		$pdf->Cell(20, 5, 'Check-2', 1, 0, 'C');
		$pdf->Cell(20, 5, 'Check-3', 1, 0, 'C');
		$pdf->Cell(20, 5, 'Check-4', 1, 0, 'C');
		$pdf->Cell(20, 5, 'Check-5', 1, 0, 'C');
		$pdf->Cell(20, 5, 'Check-6', 1, 0, 'C');
		$pdf->Cell(20, 5, 'Check-7', 1, 0, 'C');
		$pdf->Cell(10, 5, '', 0, 1, 'C');

		$pdf->Cell(120, 15, '', 0, 0, 'C');
		$pdf->SetFont('times', '', 10);
		$pdf->Cell(25, 1, 'Berat (g)', 0, 0, 'C');
		$pdf->SetFont('times', '', 9);
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Pukul', 1, 0, 'C');
		$pdf->Cell(10, 5, 'Hasil', 1, 0, 'C');
		$pdf->Cell(38, 0, '', 0, 0, 'C');
		$pdf->Cell(10, 5, '', 0, 1, 'C');

		$no = 1;
		foreach ($timbangan_data as $timbangan) {
			$pdf->SetFont('times', '', 10);
			$model_kode = $timbangan->model . " / " . $timbangan->kode_timbangan;
			$kapasitas = $timbangan->kapasitas ?: '-';
			$lokasi = $timbangan->lokasi ?: '-';
			$peneraan_standar = $timbangan->peneraan_standar ?: '-';
			$keterangan = !empty($timbangan->keterangan) ? $timbangan->keterangan : '-';
			$hasil_array = json_decode($timbangan->peneraan_hasil, true);
			if (!is_array($hasil_array)) {
				$hasil_array = [];
			}

			$lines = max(
				$pdf->getNumLines($model_kode, 60),
				$pdf->getNumLines($kapasitas, 25),
				$pdf->getNumLines($lokasi, 25),
				$pdf->getNumLines($peneraan_standar, 25),
				$pdf->getNumLines($keterangan, 38)
			);

			for ($i = 0; $i < 7; $i++) {
				$pukul = isset($hasil_array[$i]['pukul']) ? $hasil_array[$i]['pukul'] : '';
				$hasil = isset($hasil_array[$i]['hasil']) ? $hasil_array[$i]['hasil'] : '';
				$lines = max($lines, $pdf->getNumLines($pukul, 10), $pdf->getNumLines($hasil, 10));
			}

			$h = max(8, $lines * 4);

			$pdf->Cell(10, $h, $no, 1, 0, 'C');
			$pdf->MultiCell(60, $h, $model_kode, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(25, $h, $kapasitas, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(25, $h, $lokasi, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			$pdf->MultiCell(25, $h, $peneraan_standar, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');

			$pdf->SetFont('times', '', 8);
			for ($i = 0; $i < 7; $i++) {
				$pukul = isset($hasil_array[$i]['pukul']) ? $hasil_array[$i]['pukul'] : '';
				$hasil = isset($hasil_array[$i]['hasil']) ? $hasil_array[$i]['hasil'] : '';

				$pdf->MultiCell(10, $h, $pukul, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
				$pdf->MultiCell(10, $h, $hasil, 1, 'C', false, 0, '', '', true, 0, false, true, $h, 'M');
			}

			$pdf->MultiCell(38, $h, $keterangan, 1, 'C', false, 1, '', '', true, 0, false, true, $h, 'M');
			$no++;
		}

		$pdf->SetFont('times', 'I', 8);
		$pdf->Cell(324, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 
		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 9);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($timbangan_data as $item) {
			if (!empty($item->catatan)) {
				$shift_catatan = !empty($item->shift) ? 'Shift ' . $item->shift : '-';
				$pdf->SetFont('times', 'I', 6);
				$pdf->Cell(8, 4, $shift_catatan, 0, 0, 'L', false, '', 0, false, 'T', 'M');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(0, 4, ' - ' . $item->catatan, 0, 1, 'L', false, '', 0, false, 'T', 'M');
			}
		}
		
		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($timbangan_data as $item) {
			if ($item->status_spv != '1') {
				$status_verifikasi = false;
				break;
			}
		}

		$pdf->SetFont('times', '', 9);
		$pdf->SetTextColor(0, 0, 0);

		$y_ttd   = $pdf->GetY() + 6;
		$qr_size = 15;

		$qc_usernames  = [];
		$qc_created_at = null;

		foreach ($timbangan_data as $item) {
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

		if (!empty($data['timbangan']->nama_lengkap_produksi) && !empty($data['timbangan']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['timbangan']->tgl_update_produksi ?? $data['timbangan']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['timbangan']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['timbangan']->tgl_update_spv)
		? (new DateTime($data['timbangan']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['timbangan']->nama_lengkap_spv . "\n"
		. "Supervisor QC New Seasoning\n"
		. $spv_tanggal;

		if ($status_verifikasi) {
			$pdf->SetFont('times', '', 9);

    // Lebar area ttd = lebar tabel. Ganti kalau tabelnya tidak selebar halaman.
			$lebar_area = $pdf->getPageWidth() - $pdf->getMargins()['left'] - $pdf->getMargins()['right'];
			$x_awal     = $pdf->getMargins()['left'];
			$col_w      = $lebar_area / 3;

			$x1 = $x_awal;
			$x2 = $x_awal + $col_w;
			$x3 = $x_awal + ($col_w * 2);

    // posisi QR = tengah kolom - setengah ukuran QR
			$qr1 = $x1 + ($col_w - $qr_size) / 2;
			$qr2 = $x2 + ($col_w - $qr_size) / 2;
			$qr3 = $x3 + ($col_w - $qr_size) / 2;

    // judul
			$pdf->SetXY($x1, $y_ttd);
			$pdf->Cell($col_w, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd);
			$pdf->Cell($col_w, 5, 'Diketahui Oleh,', 0, 0, 'C');
			$pdf->SetXY($x3, $y_ttd);
			$pdf->Cell($col_w, 5, 'Disetujui Oleh,', 0, 1, 'C');

    // QR
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', $qr1, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			if ($qr_produksi_text) {
				$pdf->write2DBarcode($qr_produksi_text, 'QRCODE,L', $qr2, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			}
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', $qr3, $y_ttd + 5, $qr_size, $qr_size, null, 'N');

    // jabatan
			$pdf->SetXY($x1, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'Foreman/Forelady Produksi', 0, 0, 'C');
			$pdf->SetXY($x3, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'Supervisor QC', 0, 1, 'C');
		} else {
			$pdf->SetFont('times', '', 9);
			$pdf->SetTextColor(255, 0, 0);
			$pdf->SetXY(10, $y_ttd);
			$pdf->Cell($pdf->getPageWidth() - 20, 6, 'Data Belum Diverifikasi', 0, 1, 'C');
			$pdf->SetTextColor(0, 0, 0);
		}

		$pdf->setPrintFooter(false);
		$filename = "Pemeriksaan Timbangan_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');

	}
}

