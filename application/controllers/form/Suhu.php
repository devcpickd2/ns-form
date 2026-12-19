<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require_once(APPPATH . '../vendor/autoload.php'); 
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Suhu extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('suhu_model'); 
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('Master_audit_model'); 
		$this->load->helper(['url', 'form']);
		$this->load->library('datatable_ssr');
		$this->load->library(['session']);
		if(!$this->auth_model->current_user()){
			redirect('login'); 
		}
	} 

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->suhu_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'suhu'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/suhu/suhu', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->suhu_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->suhu_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemeriksaan Suhu Ruang berhasil di simpan');
				redirect('suhu');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Pemeriksaan Suhu Ruang gagal di simpan');
				redirect('suhu');
			}
		}

		$data = array(
			'active_nav' => 'suhu');

		$this->load->view('partials/head', $data);
		$this->load->view('form/suhu/suhu-tambah');
		$this->load->view('partials/footer');
	}

	// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$suhu = $this->suhu_model->get_by_uuid($uuid);
		if (!$suhu) {
			show_404();
		}

		$mode_audit = $this->input->get('mode') === 'audit';
		$is_audit = (int) $suhu->is_audit === 1;

    // Ambil aturan Master Audit untuk tabel suhu
		$audit_rules = [];
		if (($mode_audit || $is_audit) && !is_mode_audit()) {
			$audit_rules = $this->Master_audit_model->get_active_by_form('suhu');
		}

		$rules = $this->suhu_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ($is_audit) {
				$update = $this->suhu_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemeriksaan Suhu berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemeriksaan Suhu gagal di Update';
			} else {
				$update = $this->suhu_model->update($uuid);
				$success_msg = 'Data Pemeriksaan Suhu berhasil di Update';
				$error_msg = 'Data Pemeriksaan Suhu gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ($is_audit && !is_mode_audit()) {
				redirect('suhu/audit');
			}
			redirect('suhu');
		}

		$data = [
			'suhu' => $suhu,
			'audit_rules' => $audit_rules,
			'active_nav' => ($mode_audit || $is_audit) ? 'suhu' : 'suhu'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/suhu/suhu-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$item = $this->suhu_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('suhu/edit/' . $item->uuid);
			return;
		}

		$audit = $this->suhu_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('suhu/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->suhu_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('suhu');
			return;
		}

		redirect('suhu/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->suhu_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->suhu_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'suhu'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/suhu/suhu-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('suhu');
		}
		$deleted = $this->suhu_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('suhu');
	}

	public function trash()
	{
		$this->suhu_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->suhu_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'suhu'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/suhu/suhu-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid) 
	{
		if ($this->suhu_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('suhu/trash');
	}
	// batas fungsi delete

	public function detail($uuid)
	{
		$suhu = $this->suhu_model->get_by_uuid($uuid);
		if (!$suhu) show_404();

		$data = ['suhu' => $suhu, 'active_nav' => 'suhu'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/suhu/suhu-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$suhu = $this->suhu_model->get_by_uuid($uuid);
		if (!$suhu) {
			return $this->_json(false, 'Data tidak ditemukan');
		}
		if ((string) $suhu->status_produksi !== '1') {
			return $this->_json(false, 'Produksi belum approve, tidak bisa diverifikasi');
		}

		$status  = $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) return $this->_json(false, 'Status tidak valid');
		if ($status === '2' && $catatan === '')   return $this->_json(false, 'Catatan revisi wajib diisi');

		$uuid = uuid_audit($this->suhu_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->suhu_model->verifikasi_update($uuid)
		? $this->_json(true)
		: $this->_json(false, 'Data sudah diverifikasi');
	}

	public function approve($uuid)
	{
		if (!can_access('can access approve button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$uuid = uuid_audit($this->suhu_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		return $this->suhu_model->approve_produksi($uuid)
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
		$shift   = $this->input->post('shift');
		if (empty($tanggal) || empty($shift)) {
			return $this->_json(false, 'Pilih tanggal dan shift dulu');
		}

		$jml = $this->suhu_model->approve_multi($tanggal, $shift);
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
		$shift   = $this->input->post('shift');
		if (empty($tanggal) || empty($shift)) {
			return $this->_json(false, 'Pilih tanggal dan shift dulu');
		}

		$jml = $this->suhu_model->verifikasi_multi($tanggal, $shift);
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
		$this->excel_import->template($this->suhu_model->import_config(), 'Template_Suhu.xlsx');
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
			redirect('suhu');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->suhu_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal dan jam sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('suhu');
	}

	public function summary()
	{
		$s = $this->suhu_model->get_summary(
			$this->input->get('tanggal'),
			$this->input->get('shift')
		);

		$this->output
		->set_content_type('application/json')
		->set_output(json_encode($s));
	}

	// print PDF
	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');
		// mode audit
		$audit = $this->input->post('mode') === 'audit';

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(14);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$suhu_data = $this->suhu_model->get_by_date($tanggal, $audit);
		$suhu_data_verif = $this->suhu_model->get_by_date_verif($tanggal, $audit);
		$data['suhu'] = $suhu_data_verif;

		if (!$suhu_data || !$suhu_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'suhu/audit' : 'suhu');
		}

		$data['suhu']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['suhu']->username);
		$data['suhu']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['suhu']->nama_spv);
		$data['suhu']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['suhu']->nama_produksi);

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

		$tanggal = $data['suhu']->date;
		$datetime = new DateTime($tanggal);

		$hari = [
			'Sunday'    => 'Minggu',
			'Monday'    => 'Senin',
			'Tuesday'   => 'Selasa',
			'Wednesday' => 'Rabu',
			'Thursday'  => 'Kamis',
			'Friday'    => 'Jumat',
			'Saturday'  => 'Sabtu'
		];

		$bulan = [
			1  => 'Januari',
			2  => 'Februari',
			3  => 'Maret',
			4  => 'April',
			5  => 'Mei',
			6  => 'Juni',
			7  => 'Juli',
			8  => 'Agustus',
			9  => 'September',
			10 => 'Oktober',
			11 => 'November',
			12 => 'Desember'
		];

		$formatted_date = $hari[$datetime->format('l')] . ', ' . $datetime->format('d') . ' ' . $bulan[(int)$datetime->format('n')] . ' ' . $datetime->format('Y');
		$formatted_date2 = $datetime->format('d') . ' ' . $bulan[(int)$datetime->format('n')] . ' ' . $datetime->format('Y');

		$suhu_shift = $this->suhu_model->get_by_date($tanggal, $audit);
		$shifts = [];

		foreach ($suhu_shift as $row) {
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

		$lokasi_unik = [];
		foreach ($suhu_data as $item) {
			$lokasi_arr = json_decode($item->lokasi, true);
			if (is_array($lokasi_arr)) {
				foreach ($lokasi_arr as $lok) {
					$lokasi_unik[] = $lok['nama'];
				}
			}
		}
		$lokasi_unik = array_unique($lokasi_unik);

		$standar_per_lokasi = [
			'Ruang Produksi' => ['suhu' => '20-30', 'rh' => '40-70'],
			'Area Packing' => ['suhu' => '20-30', 'rh' => '40-70'],
			'Gudang Finish Good' => ['suhu' => '28-36', 'rh' => '40-80'],
		];

		$col_suhu = 16;
		$col_ket = 33; 
		$col_paraf = 25;
		$col_pukul = 15;

		$pdf->SetFont('times', '', 9);
		$baris_tinggi = 4;

		$pdf->Cell($col_pukul, $baris_tinggi * 2, 'Pukul', 1, 0, 'C');
		foreach ($lokasi_unik as $lokasi) {
			$pdf->Cell($col_suhu * 2, $baris_tinggi, $lokasi, 1, 0, 'C');
		}
		$pdf->Cell($col_ket, $baris_tinggi * 3, 'Keterangan', 1, 0, 'C');
		$pdf->Cell($col_paraf * 2, $baris_tinggi, 'PARAF', 1, 0, 'C');
		$pdf->Ln();

		$pdf->Cell($col_pukul, $baris_tinggi, '', 0, 0);
		foreach ($lokasi_unik as $lokasi) {
			$pdf->Cell($col_suhu, $baris_tinggi, 'Suhu °C', 1, 0, 'C');
			$pdf->Cell($col_suhu, $baris_tinggi, 'RH %', 1, 0, 'C');
		}
		$pdf->Cell($col_ket, $baris_tinggi, '', 0, 0);
		$pdf->Cell($col_paraf, $baris_tinggi *2, 'QC', 1, 0, 'C');
		$pdf->Cell($col_paraf, $baris_tinggi *2, 'PROD.', 1, 0, 'C');
		$pdf->Cell($col_paraf, $baris_tinggi, '', 0, 1, 'C');

		$pdf->Cell($col_pukul, $baris_tinggi, 'STD', 1, 0, 'C');
		foreach ($lokasi_unik as $lokasi) {
			$suhu_std = isset($standar_per_lokasi[$lokasi]) ? $standar_per_lokasi[$lokasi]['suhu'] : '-';
			$rh_std   = isset($standar_per_lokasi[$lokasi]) ? $standar_per_lokasi[$lokasi]['rh']   : '-';

			$pdf->Cell($col_suhu, $baris_tinggi, $suhu_std, 1, 0, 'C');
			$pdf->Cell($col_suhu, $baris_tinggi, $rh_std, 1, 0, 'C');
		}
		$pdf->Cell($col_ket, $baris_tinggi, '', 0, 0);
		$pdf->Cell($col_paraf, $baris_tinggi, '', 0, 0);
		$pdf->Cell($col_paraf, $baris_tinggi, '', 0, 1);

		$grouped = [];
		foreach ($suhu_data as $item) {
			$jam = (new DateTime($item->pukul))->format('H:i');
			$lokasi_arr = json_decode($item->lokasi, true);

			if (!is_array($lokasi_arr)) continue;
			foreach ($lokasi_arr as $lok) {
				$nama = $lok['nama'];
				$grouped[$jam][$nama] = [
					'suhu' => $lok['suhu'],
					'rh'   => $lok['rh'],
					'keterangan' => $item->keterangan ?? '',
				];
			}
		}

		$pdf->SetFont('times', '', 8);
		foreach ($grouped as $jam => $lokasi_data) {
			$keterangan_parts = [];
			foreach ($lokasi_unik as $lokasi) {
				if (!empty($lokasi_data[$lokasi]['keterangan'])) $keterangan_parts[] = $lokasi_data[$lokasi]['keterangan'];
			}
			$keterangan = !empty($keterangan_parts) ? implode(', ', array_unique($keterangan_parts)) : '-';
			$username = '-';
			$nama_produksi = '-';
			foreach ($suhu_data as $item) {
				$item_jam = date('H:i', strtotime($item->pukul));
				if ($item_jam == $jam) {
					$username = !empty($item->username) ? ($this->pegawai_model->get_nama_lengkap($item->username) ?: $item->username) : '-';
					$nama_produksi = !empty($item->nama_produksi) ? ($this->pegawai_model->get_nama_lengkap($item->nama_produksi) ?: $item->nama_produksi) : '-';
					break;
				}
			}
			$tinggi_ket = $pdf->getStringHeight($col_ket, $keterangan);
			$tinggi_user = $pdf->getStringHeight($col_paraf, $username);
			$tinggi_prod = $pdf->getStringHeight($col_paraf, $nama_produksi);
			$tinggi_baris = max($baris_tinggi, $tinggi_ket, $tinggi_user, $tinggi_prod);
			$x = $pdf->GetX();
			$y = $pdf->GetY();

			$pdf->MultiCell($col_pukul, $tinggi_baris, $jam, 1, 'C', false, 0, $x, $y, true, 0, false, true, $tinggi_baris, 'M');
			$x += $col_pukul;

			foreach ($lokasi_unik as $lokasi) {
				$suhu = isset($lokasi_data[$lokasi]['suhu']) ? $lokasi_data[$lokasi]['suhu'] : '-';
				$rh = isset($lokasi_data[$lokasi]['rh']) ? $lokasi_data[$lokasi]['rh'] : '-';
				$pdf->MultiCell($col_suhu, $tinggi_baris, $suhu, 1, 'C', false, 0, $x, $y, true, 0, false, true, $tinggi_baris, 'M');
				$x += $col_suhu;
				$pdf->MultiCell($col_suhu, $tinggi_baris, $rh, 1, 'C', false, 0, $x, $y, true, 0, false, true, $tinggi_baris, 'M');
				$x += $col_suhu;
			}

			$pdf->MultiCell($col_ket, $tinggi_baris, $keterangan, 1, 'L', false, 0, $x, $y, true, 0, false, true, $tinggi_baris, 'M');
			$x += $col_ket;
			$pdf->MultiCell($col_paraf, $tinggi_baris, $username, 1, 'C', false, 0, $x, $y, true, 0, false, true, $tinggi_baris, 'M');
			$x += $col_paraf;
			$pdf->MultiCell($col_paraf, $tinggi_baris, $nama_produksi, 1, 'C', false, 0, $x, $y, true, 0, false, true, $tinggi_baris, 'M');
			$pdf->SetY($y + $tinggi_baris);
		}

		$pdf->SetFont('times', 'I', 7);
		// nomor dokumen
		$pdf->Cell(195, 4, $form->nomor_dokumen . '/' . $form->nomor_revisi, 0, 1, 'R');
		$pdf->SetY($pdf->GetY()); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($suhu_data as $item) {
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
		foreach ($suhu_data as $item) {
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

		foreach ($suhu_data as $item) {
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

		$qc_nama_text = !empty($qc_nama_lengkap) ? implode(', ', array_unique($qc_nama_lengkap)) : '-';
		$qc_tanggal = $qc_created_at ? (new DateTime($qc_created_at))->format('d-m-Y | H:i') : '-';
		$qr_qc_text = "Dibuat secara digital oleh,\n" . $qc_nama_text . "\n" . "QC Inspector\n" . $qc_tanggal;
		$qr_produksi_text = null;

		if (!empty($data['suhu']->nama_lengkap_produksi) && !empty($data['suhu']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['suhu']->tgl_update_produksi ?? $data['suhu']->tgl_update_produksi))->format('d-m-Y | H:i');
			$qr_produksi_text = "Diketahui secara digital oleh,\n" . $data['suhu']->nama_lengkap_produksi . "\n" . "Foreman/Forelady Produksi\n" . $prod_tanggal;
		}

		$spv_tanggal = !empty($data['suhu']->tgl_update_spv) ? (new DateTime($data['suhu']->tgl_update_spv))->format('d-m-Y | H:i') : '-';
		$qr_spv_text = "Disetujui secara digital oleh,\n" . $data['suhu']->nama_lengkap_spv . "\n" . "Supervisor QC New Seasoning\n" . $spv_tanggal;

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
		$filename = "Suhu Ruang_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');
	}

	public function export_excel()
	{
		require_once(APPPATH . 'libraries/phpqrcode.php');
		$tanggal = $this->input->post('tanggal') ?: $this->input->get('tanggal');
		$audit = $this->input->post('mode') === 'audit';
		if (!$tanggal) {
			show_error('Tanggal tidak boleh kosong');
		}

		// data form
		$form = $this->data_form_model->get_by_id(14);
		if (!$form) {
			show_error('Data form tidak ditemukan');
		}

		$suhu_data = $this->suhu_model->get_by_date($tanggal, $audit);
		if (!$suhu_data) {
			show_error('Data tidak ditemukan');
		}

		$data['suhu'] = $suhu_data[0];
		$data['suhu']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['suhu']->username ?? '');
		$data['suhu']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['suhu']->nama_produksi ?? '');
		$data['suhu']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['suhu']->nama_spv ?? '');

		$spreadsheet = new Spreadsheet();
		$sheet = $spreadsheet->getActiveSheet();

		// Logo
		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$logo = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
			$logo->setName('Logo');
			$logo->setDescription('Logo');
			$logo->setPath($logo_path);
			$logo->setCoordinates('A1');
			$logo->setHeight(20);
			$logo->setOffsetX(5);
			$logo->setOffsetY(5);
			$logo->setWorksheet($sheet);
		}

		// Ambil tanggal
		$tanggal = $this->input->post('tanggal') ?: $this->input->get('tanggal');

		// Konversi hari ke Bahasa Indonesia
		$nama_hari = [
			'Sunday' => 'Minggu',
			'Monday' => 'Senin',
			'Tuesday' => 'Selasa',
			'Wednesday' => 'Rabu',
			'Thursday' => 'Kamis',
			'Friday' => 'Jumat',
			'Saturday' => 'Sabtu'
		];

		$hariInggris = date('l', strtotime($tanggal));
		$hariIndonesia = $nama_hari[$hariInggris] ?? $hariInggris;

		// Judul
		$sheet->mergeCells('C1:I1');
		$sheet->setCellValue('C1', $form->nama_form);
		$sheet->getStyle('C1')->getFont()->setBold(true)->setSize(14);
		$sheet->getStyle('C1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
		$sheet->setCellValue('A3', 'Hari/Tanggal : ' . $hariIndonesia . ', ' . date('d-m-Y', strtotime($tanggal)));
		$sheet->mergeCells('A3:E3');
		$sheet->setCellValue('F3', 'Shift : ' . $data['suhu']->shift);
		$sheet->mergeCells('F3:G3');

		// Header tabel
		$sheet->mergeCells('A4:A5')->setCellValue('A4', 'Pukul');
		$sheet->mergeCells('B4:C4')->setCellValue('B4', 'Ruang Produksi');
		$sheet->mergeCells('D4:E4')->setCellValue('D4', 'Area Packing');
		$sheet->mergeCells('F4:G4')->setCellValue('F4', 'Gudang Finish Good');
		$sheet->mergeCells('H4:K6')->setCellValue('H4', 'Keterangan');
		$sheet->mergeCells('L4:M5')->setCellValue('L4', 'PARAF');
		$sheet->setCellValue('B5', 'Suhu °C');
		$sheet->setCellValue('C5', 'RH %');
		$sheet->setCellValue('D5', 'Suhu °C');
		$sheet->setCellValue('E5', 'RH %');
		$sheet->setCellValue('F5', 'Suhu °C');
		$sheet->setCellValue('G5', 'RH %');
		$sheet->setCellValue('L6', 'QC');
		$sheet->setCellValue('M6', 'PROD.');

		// Baris STD
		$row = 6;
		$sheet->setCellValue("A{$row}", 'STD');
		$sheet->setCellValue("B{$row}", '20-30');
		$sheet->setCellValue("C{$row}", '40-70');
		$sheet->setCellValue("D{$row}", '20-30');
		$sheet->setCellValue("E{$row}", '40-70');
		$sheet->setCellValue("F{$row}", '28-36');
		$sheet->setCellValue("G{$row}", '40-80');

		$grouped = [];
		foreach ($suhu_data as $item) {
			$jam = date('H:i', strtotime($item->pukul));
			if (!isset($grouped[$jam])) {
				$grouped[$jam] = [];
			}
			$grouped[$jam][] = $item;
		}

		foreach ($grouped as $jam => $items) {
			$row++;
			$suhu_rp = null;
			$suhu_pck = null;
			$suhu_fg = null;

			foreach ($items as $item) {
				$lokasi_arr = json_decode($item->lokasi, true);
				if (!is_array($lokasi_arr)) continue;

				foreach ($lokasi_arr as $lok) {
					$nama_lokasi = strtolower($lok['nama'] ?? '');

					if (!$suhu_rp && preg_match('/produksi/', $nama_lokasi)) {
						$suhu_rp = (object)[
							'suhu' => $lok['suhu'] ?? '',
							'rh'   => $lok['rh'] ?? '',
							'keterangan' => $item->keterangan ?? '',
							'username' => $item->username ?? '',
							'nama_produksi' => $item->nama_produksi ?? ''
						];
					}

					if (!$suhu_pck && preg_match('/packing/', $nama_lokasi)) {
						$suhu_pck = (object)[
							'suhu' => $lok['suhu'] ?? '',
							'rh'   => $lok['rh'] ?? '',
							'keterangan' => $item->keterangan ?? '',
							'username' => $item->username ?? '',
							'nama_produksi' => $item->nama_produksi ?? ''
						];
					}

					if (!$suhu_fg && preg_match('/(finish|fg|gudang)/', $nama_lokasi)) {
						$suhu_fg = (object)[
							'suhu' => $lok['suhu'] ?? '',
							'rh'   => $lok['rh'] ?? '',
							'keterangan' => $item->keterangan ?? '',
							'username' => $item->username ?? '',
							'nama_produksi' => $item->nama_produksi ?? ''
						];
					}
				}
			}

			$sheet->setCellValue("A{$row}", $jam);
			$sheet->setCellValue("B{$row}", $suhu_rp->suhu ?? '');
			$sheet->setCellValue("C{$row}", $suhu_rp->rh ?? '');
			$sheet->setCellValue("D{$row}", $suhu_pck->suhu ?? '');
			$sheet->setCellValue("E{$row}", $suhu_pck->rh ?? '');
			$sheet->setCellValue("F{$row}", $suhu_fg->suhu ?? '');
			$sheet->setCellValue("G{$row}", $suhu_fg->rh ?? '');

    		// Gabungkan keterangan
			$keterangan_rp = ($suhu_rp && !empty($suhu_rp->keterangan)) ? "Produksi: {$suhu_rp->keterangan}" : '';
			$keterangan_pck = ($suhu_pck && !empty($suhu_pck->keterangan)) ? "Packing: {$suhu_pck->keterangan}" : '';
			$keterangan_fg = ($suhu_fg && !empty($suhu_fg->keterangan)) ? "FG: {$suhu_fg->keterangan}" : '';
			$keterangan_full = trim(
				$keterangan_rp .
				($keterangan_rp && $keterangan_pck ? "\n" : '') .
				$keterangan_pck .
				(($keterangan_rp || $keterangan_pck) && $keterangan_fg ? "\n" : '') .
				$keterangan_fg
			);

			$sheet->mergeCells("H{$row}:K{$row}");
			$sheet->setCellValue("H{$row}", $keterangan_full);

			$sheet->getStyle("H{$row}")->getAlignment()->setHorizontal(
				\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_LEFT
			);
			$sheet->getStyle("H{$row}")->getAlignment()->setVertical(
				\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_TOP
			);
			$sheet->getStyle("H{$row}")->getAlignment()->setWrapText(true);

			$lineCount = substr_count($keterangan_full, "\n") + 1;
			$defaultHeight = 15;
			$sheet->getRowDimension($row)->setRowHeight($lineCount * $defaultHeight);

    		// Paraf dari QC dan Produksi
			$sumber = $suhu_rp ?: $suhu_pck ?: $suhu_fg;

			$nama_qc = $this->pegawai_model->get_nama_lengkap($sumber->username ?? '');
			$nama_prod = $this->pegawai_model->get_nama_lengkap($sumber->nama_produksi ?? '');

			$sheet->setCellValue("L{$row}", $nama_qc ?: '-');
			$sheet->setCellValue("M{$row}", $nama_prod ?: '-');
		}

		// Border dan alignment
		$sheet->getStyle("A4:M{$row}")->applyFromArray([
			'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
			'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER]
		]);
		$sheet->getStyle("H6:K{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

		// Nomor form di bawah tabel
		$row += 1;
		$sheet->setCellValue("M{$row}", $form->nomor_dokumen . '/' . $form->nomor_revisi);
		$sheet->getStyle("M{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
		$sheet->getStyle("M{$row}")->getFont()->setItalic(true)->setSize(9);

		// TTD dan QR Code
		$row += 3;
		$startRowTTD = $row;

		$sheet->setCellValue("B{$row}", "Dibuat Oleh");
		$sheet->setCellValue("E{$row}", "Diketahui Oleh");
		$sheet->setCellValue("I{$row}", "Disetujui Oleh");

		$row += 4;
		$sheet->setCellValue("B{$row}", $data['suhu']->nama_lengkap_qc ?: '-');
		$sheet->setCellValue("B" . ($row + 1), "QC Inspector");
		$sheet->setCellValue("E{$row}", '');
		$sheet->setCellValue("E" . ($row + 1), "Foreman/Forelady Produksi");
		$sheet->setCellValue("I{$row}", '');
		$sheet->setCellValue("I" . ($row + 1), "Supervisor QC");

		// QR QC
		$qrPathSPV = FCPATH . 'assets/qr_spv.png';
		$qrTextSPV = "Diverifikasi secara digital oleh:\n" . ($data['suhu']->nama_lengkap_spv ?: '-') . "\nSupervisor QC New Seasoning\nTanggal: " . ($data['suhu']->tgl_update_spv ?? '-');
		QRcode::png($qrTextSPV, $qrPathSPV, QR_ECLEVEL_H, 4);
		$drawingSPV = new Drawing();
		$drawingSPV->setPath($qrPathSPV);
		$drawingSPV->setCoordinates("E" . ($startRowTTD + 1));
		$drawingSPV->setHeight(80);
		$drawingSPV->setWorksheet($sheet);

		$qrPathProd = FCPATH . 'assets/qr_produksi.png';
		$qrTextProd = "Diverifikasi secara digital oleh:\n" . ($data['suhu']->nama_lengkap_produksi ?: '-') . "\nForeman/Forelady Produksi\nTanggal: " . ($data['suhu']->tgl_update_produksi ?? '-');
		QRcode::png($qrTextProd, $qrPathProd, QR_ECLEVEL_H, 4);
		$drawingProd = new Drawing();
		$drawingProd->setPath($qrPathProd);
		$drawingProd->setCoordinates("I" . ($startRowTTD + 1));
		$drawingProd->setHeight(80);
		$drawingProd->setWorksheet($sheet);

		// Export
		$filename = 'Suhu_Ruang_' . date('d-m-Y', strtotime($tanggal)) . '.xlsx';
		ob_end_clean();
		header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
		header("Content-Disposition: attachment; filename=\"$filename\"");
		header('Cache-Control: max-age=0');
		$writer = new Xlsx($spreadsheet);
		$writer->save('php://output');
		exit;
	}

}

