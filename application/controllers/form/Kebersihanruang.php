<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Kebersihanruang extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->library('session');
		$this->load->model('auth_model');  
		$this->load->model('kebersihanruang_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('ruang_model');
		$this->load->model('Master_audit_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		} 
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run(
				$this->kebersihanruang_model,
				'format_datatable_row'
			);
		}

		$data = [
			'active_nav' => 'kebersihanruang',
			'ruang'      => $this->ruang_model->get_all()
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanruang/kebersihanruang', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->kebersihanruang_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {

			$insert = $this->kebersihanruang_model->insert();

			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Kebersihan Ruang berhasil disimpan');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Kebersihan Ruang gagal disimpan');
			}
			redirect('kebersihanruang');
		}

		$data = array(
			'ruang' => $this->ruang_model->get_all(),
			'active_nav' => 'kebersihanruang'
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanruang/kebersihanruang-tambah', $data);
		$this->load->view('partials/footer');
	}

	public function edit($uuid)
	{
		$kebersihanruang = $this->kebersihanruang_model->get_by_uuid($uuid);
		if (!$kebersihanruang) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $kebersihanruang->is_audit === 1;

    // Ambil aturan Master Audit untuk tabel kebersihan ruang
		$audit_rules = [];
		if ($mode_audit || $is_audit) {
			$audit_rules = $this->Master_audit_model->get_active_by_form('kebersihan_ruang');
		}

		$rules = $this->kebersihanruang_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $kebersihanruang->is_audit === 1) {
				$update = $this->kebersihanruang_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Kebersihan Ruang berhasil di Update';
				$error_msg = 'Data ' . $label . 'Kebersihan Ruang gagal di Update';
			} else {
				$update = $this->kebersihanruang_model->update($uuid);
				$success_msg = 'Data Kebersihan Ruang berhasil di Update';
				$error_msg = 'Data Kebersihan Ruang gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $kebersihanruang->is_audit === 1 && !is_mode_audit()) {
				redirect('kebersihanruang/audit');
			}

			redirect('kebersihanruang');
		}

		$data = [
			'kebersihanruang' => $kebersihanruang,
			'bagian_list' => $this->kebersihanruang_model->get_bagian_by_uuid($uuid),
			'audit_rules' => $audit_rules,
			'active_nav' => ($mode_audit || (int) $kebersihanruang->is_audit === 1) ? 'kebersihanruang' : 'kebersihanruang'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanruang/kebersihanruang-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->kebersihanruang_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('kebersihanruang/edit/' . $item->uuid);
			return;
		}

		$audit = $this->kebersihanruang_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('kebersihanruang/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->kebersihanruang_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('kebersihanruang');
			return;
		}

		redirect('kebersihanruang/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->kebersihanruang_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihanruang_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'kebersihanruang'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanruang/kebersihanruang-audit', $data);
		$this->load->view('partials/footer');
	}
	
	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('kebersihanruang');
		}
		$deleted = $this->kebersihanruang_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('kebersihanruang');
	}

	public function trash()
	{
		$this->kebersihanruang_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->kebersihanruang_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'kebersihanruang'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanruang/kebersihanruang-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->kebersihanruang_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('kebersihanruang/trash');
	}

	public function detail($uuid)
	{
		$kebersihanruang = $this->kebersihanruang_model->get_by_uuid($uuid);
		if (!$kebersihanruang) show_404();

		$data = ['kebersihanruang' => $kebersihanruang, 'active_nav' => 'kebersihanruang'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/kebersihanruang/kebersihanruang-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$kebersihanruang = $this->kebersihanruang_model->get_by_uuid($uuid);
		if (!$kebersihanruang) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $kebersihanruang->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->kebersihanruang_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kebersihanruang_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->kebersihanruang_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->kebersihanruang_model->approve_produksi($uuid)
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

		$jml = $this->kebersihanruang_model->approve_multi($tanggal);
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

		$jml = $this->kebersihanruang_model->verifikasi_multi($tanggal);
		return $jml > 0
		? $this->_json(true, $jml . ' data berhasil diverifikasi')
		: $this->_json(false, 'Tidak ada data yang bisa diverifikasi (pastikan sudah di-approve produksi)');
	}

	public function download_template()
	{
		if (!can_access('can access add button')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}

		$lokasi = array_values(array_filter((array) $this->input->get('lokasi'), 'strlen'));
		if (!$lokasi) {
			$this->session->set_flashdata('error_msg', 'Pilih lokasi dulu sebelum download template.');
			redirect('kebersihanruang');
		}

		$this->load->library('excel_import');
		$nama_file = count($lokasi) === 1
		? 'Template_Kebersihan_Ruang_' . preg_replace('/[^A-Za-z0-9]+/', '_', $lokasi[0]) . '.xlsx'
		: 'Template_Kebersihan_Ruang.xlsx';
		$this->excel_import->template($this->kebersihanruang_model->import_config($lokasi), $nama_file);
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
			redirect('kebersihanruang');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->kebersihanruang_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, shift, dan lokasi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('kebersihanruang');
	}

	public function summary()
	{
		$s = $this->kebersihanruang_model->get_summary($this->input->get('tanggal'));

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');
		$audit = $this->input->post('mode') === 'audit';

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(7);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$kebersihanruang_data = $this->kebersihanruang_model->get_by_date($tanggal, $audit);
		$kebersihanruang_data_verif = $this->kebersihanruang_model->get_last_verif_by_date($tanggal, $audit);

		if (!$kebersihanruang_data || !$kebersihanruang_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'kebersihanruang/audit' : 'kebersihanruang');
		}

		$data['kebersihanruang'] = $kebersihanruang_data_verif;
		$data['kebersihanruang']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['kebersihanruang']->username);
		$data['kebersihanruang']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['kebersihanruang']->nama_spv);
		$data['kebersihanruang']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['kebersihanruang']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/Pdf_kebersihan.php';

// ---- Tanggal & shift (dihitung dulu, dipakai oleh Header) ----
		$tanggal = $data['kebersihanruang']->date;
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date  = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = $formatted_date;

		$kebersihanruang_shift = $this->kebersihanruang_model->get_by_date($tanggal, $audit);
		$shifts = [];
		foreach ($kebersihanruang_shift as $row) {
			if (!in_array($row->shift, $shifts)) {
				$shifts[] = $row->shift;
			}
		}
		$shift_text = 'Shift: ' . implode(', ', $shifts);

		$pdf = new Pdf_kebersihan(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);

		$pdf->header_title   = $form->nama_form;
		$pdf->header_logo    = FCPATH . 'assets/img/logo.jpg';
		$pdf->header_tanggal = $formatted_date;
		$pdf->header_shift   = $shift_text;
		$pdf->setPrintHeader(true);
		$pdf->setPrintFooter(false);

// Margin atas dinaikkan ke 36 karena header sekarang ada 1 baris tambahan
		$pdf->SetMargins(10, 34, 10);
		$pdf->SetHeaderMargin(10);
		$pdf->SetAutoPageBreak(true, 15);
		$pdf->AddPage();

	// ---- Helper: header tabel (diulang tiap halaman) ----
		$draw_table_header = function () use ($pdf) {
			$pdf->SetFont('times', '', 10);
			$pdf->SetTextColor(0, 0, 0);
			$pdf->Cell(55, 10, 'Lokasi', 1, 0, 'C');
			$pdf->Cell(30, 5, 'Kondisi', 1, 0, 'C');
			$pdf->Cell(55, 10, 'Problem', 1, 0, 'C');
			$pdf->Cell(55, 10, 'Tindakan Koreksi', 1, 0, 'C');
			$pdf->Cell(10, 5, '', 0, 1, 'C');
			$pdf->Cell(55, 10, '', 0, 0, 'L');
			$pdf->Cell(15, 5, 'Bersih', 1, 0, 'C');
			$pdf->Cell(15, 5, 'Kotor', 1, 0, 'C');
			$pdf->Cell(90, 5, '', 0, 1, 'C');
		};

	// ---- Helper: baris lokasi ----
		$draw_lokasi = function ($no, $lokasi) use ($pdf) {
			$pdf->SetFont('times', '', 9);
			$pdf->Cell(5, 5, $no, 1, 0, 'L');
			$pdf->Cell(190, 5, $lokasi, 1, 1, 'L');
		};

	// ---- Helper: pindah halaman baru + ulang header tabel ----
		$new_page_with_header = function () use ($pdf, $draw_table_header) {
		$pdf->AddPage(); // Header() logo + judul otomatis tergambar
		$margins = $pdf->getMargins();
		$pdf->SetY($margins['top']);
		$draw_table_header();
	};

	// Batas Y paling bawah yang boleh dipakai konten
	$limit_y = $pdf->getPageHeight() - $pdf->getBreakMargin();

	// Header tabel halaman pertama
	$draw_table_header();

	$no = 1;
	foreach ($kebersihanruang_data as $kebersihanruang) {
		// Jangan biarkan baris lokasi sendirian di dasar halaman
		if ($pdf->GetY() + 15 > $limit_y) {
			$new_page_with_header();
		}

		$draw_lokasi($no, $kebersihanruang->lokasi);

		$detail_data = json_decode($kebersihanruang->detail);

		if ($detail_data && is_array($detail_data)) {
			foreach ($detail_data as $detail) {
				$bagian = isset($detail->bagian) ? $detail->bagian : '-';
				$kondisi_raw = isset($detail->kondisi) ? strtolower(trim((string) $detail->kondisi)) : '';
				$kondisi1 = '-';
				$kondisi2 = '-';

				$kode_list = array_filter(array_map('trim', explode(',', $kondisi_raw)), 'strlen');
				$kode_angka = array_values(array_intersect($kode_list, ['1', '2', '3', '4', '5', '6']));
				sort($kode_angka);

				if (empty($kode_angka) && (empty($kode_list) || in_array('bersih', $kode_list, true) || in_array('0', $kode_list, true))) {
					if (!empty($kode_list)) {
						$kondisi1 = '✔';
					}
				} elseif (!empty($kode_angka)) {
					$kondisi2 = implode(', ', $kode_angka);
				}

				$problem  = isset($detail->problem) ? $detail->problem : '-';
				$tindakan = isset($detail->tindakan) ? $detail->tindakan : '-';

				$pdf->SetFont('times', '', 8);
				$lines = max(
					$pdf->getNumLines($bagian, 55),
					$pdf->getNumLines($problem, 55),
					$pdf->getNumLines($tindakan, 55)
				);
				$h = max(4, $lines * 4);

				// Kalau baris tidak muat, pindah halaman SEBELUM digambar
				if ($pdf->GetY() + $h > $limit_y) {
					$new_page_with_header();
					$draw_lokasi($no, $kebersihanruang->lokasi . ' (lanjutan)');
				}

				$pdf->SetFont('times', '', 8);
				$pdf->MultiCell(55, $h, $bagian, 1, 'L', false, 0, '', '', true, 0, false, true, $h, 'M');
				$pdf->SetFont('dejavusans', '', 8);
				$pdf->Cell(15, $h, $kondisi1, 1, 0, 'C');
				$pdf->SetFont('times', '', 8);
				$pdf->Cell(15, $h, $kondisi2, 1, 0, 'C');
				$pdf->MultiCell(55, $h, $problem, 1, 'L', false, 0, '', '', true, 0, false, true, $h, 'M');
				$pdf->MultiCell(55, $h, $tindakan, 1, 'L', false, 1, '', '', true, 0, false, true, $h, 'M');
			}
		}
		$no++;
	}

	// ---- Blok akhir (nomor dokumen, keterangan, tanda tangan) harus utuh di satu halaman ----
	$tinggi_blok_akhir = 85;
	if ($pdf->GetY() + $tinggi_blok_akhir > $limit_y) {
		$pdf->AddPage();
		$margins = $pdf->getMargins();
		$pdf->SetY($margins['top']);
	}

	$pdf->SetFont('times', 'I', 7);
	$pdf->Cell(196, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R');

	$pdf->SetFont('times', '', 7);
	$pdf->SetY($pdf->GetY() + 3);
	$pdf->SetFont('dejavusans', '', 5);
	$kiri  = "1 Berdebu\n2 Basah, ada genangan air\n3 Sisa produksi (remah-remah roti, tepung, sisa adonan)\n4 Noda (karat, cat, tinta)\n5 Pertumbuhan mikroorganisme (jamur, bau busuk, biofilm)\n6 Kontak / kontaminasi material non halal\n7 Higiene karyawan tidak sesuai GMP";
	$kanan = "✓ : Ok, sesuai SSOP, bersih, bebas najis / material non halal\n✗ : Tidak Ok, tidak sesuai SSOP\n-  : Tidak ada atau tidak digunakan";
	$posY = $pdf->GetY();
	$pdf->SetXY(10, $posY);
	$pdf->MultiCell(90, 4, $kiri, 0, 'L');
	$pdf->SetXY(105, $posY);
	$pdf->MultiCell(90, 4, $kanan, 0, 'L');

	$status_verifikasi = true;
	foreach ($kebersihanruang_data as $item) {
		if ($item->status_spv != '1') {
			$status_verifikasi = false;
			break;
		}
	}

	$pdf->SetFont('times', '', 8);
	$pdf->SetTextColor(0, 0, 0);

	$y_ttd   = $pdf->GetY() + 10;
	$qr_size = 15;

	$qc_usernames  = [];
	$qc_created_at = null;

	foreach ($kebersihanruang_data as $item) {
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

	if (!empty($data['kebersihanruang']->nama_lengkap_produksi) && !empty($data['kebersihanruang']->tgl_update_produksi)) {
		$prod_tanggal = (new DateTime($data['kebersihanruang']->tgl_update_produksi))->format('d-m-Y | H:i');

		$qr_produksi_text = "Diketahui secara digital oleh,\n"
		. $data['kebersihanruang']->nama_lengkap_produksi . "\n"
		. "Foreman/Forelady Produksi\n"
		. $prod_tanggal;
	}

	$spv_tanggal = !empty($data['kebersihanruang']->tgl_update_spv)
	? (new DateTime($data['kebersihanruang']->tgl_update_spv))->format('d-m-Y | H:i')
	: '-';

	$qr_spv_text = "Disetujui secara digital oleh,\n"
	. $data['kebersihanruang']->nama_lengkap_spv . "\n"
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
		$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', 35, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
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

	$filename = "Kebersihan Ruang_{$formatted_date2}.pdf";
	$pdf->Output($filename, 'I');
}
}

