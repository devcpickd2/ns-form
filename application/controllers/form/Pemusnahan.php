<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Pemusnahan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('pemusnahan_model');
		$this->load->model('pegawai_model');
		$this->load->model('data_form_model');
		$this->load->model('produk_model');
		$this->load->library('datatable_ssr');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	}

	public function index()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pemusnahan_model, 'format_datatable_row');
		}
		
		$data = ['active_nav' => 'pemusnahan'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pemusnahan/pemusnahan', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->pemusnahan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->pemusnahan_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Pemusnahan Produk berhasil di simpan');
				redirect('pemusnahan');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Pemusnahan Produk gagal di simpan');
				redirect('pemusnahan');
			}
		}

		$data = array(
			'produk' => $this->produk_model->get_all(),
			'active_nav' => 'pemusnahan');

		$this->load->view('partials/head', $data);
		$this->load->view('form/pemusnahan/pemusnahan-tambah');
		$this->load->view('partials/footer');
	}

		// edit audit dan user dilakukan di form yang sama
	public function edit($uuid)
	{
		$pemusnahan = $this->pemusnahan_model->get_by_uuid($uuid);
		if (!$pemusnahan) {
			show_404();
		}
		$mode_audit = $this->input->get('mode') === 'audit';
		$rules = $this->pemusnahan_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			if ((int) $pemusnahan->is_audit === 1) {
				$update = $this->pemusnahan_model->update_audit($uuid);
				$label = is_mode_audit() ? '' : 'Audit ';
				$success_msg = 'Data ' . $label . 'Pemusnahan Barang berhasil di Update';
				$error_msg = 'Data ' . $label . 'Pemusnahan Barang gagal di Update';
			} else {
				$update = $this->pemusnahan_model->update($uuid);
				$success_msg = 'Data Pemusnahan Barang/Produk berhasil di Update';
				$error_msg = 'Data Pemusnahan Barang/Produk gagal di Update';
			}

			if ($update) {
				$this->session->set_flashdata('success_msg', $success_msg);
			} else {
				$this->session->set_flashdata('error_msg', $error_msg);
			}

			if ((int) $pemusnahan->is_audit === 1 && !is_mode_audit()) {
				redirect('pemusnahan/audit');
			}

			redirect('pemusnahan');
		}

		$data = [
			'pemusnahan' => $pemusnahan,
			'produk' => $this->produk_model->get_all(),
			'active_nav' => ($mode_audit || (int) $pemusnahan->is_audit === 1) ? 'pemusnahan' : 'pemusnahan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pemusnahan/pemusnahan-edit', $data);
		$this->load->view('partials/footer');
	}

	// copy data real saat button edit di klik
	public function copy_to_audit($uuid)
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke fitur ini.', 403);
			return;
		}

		$item = $this->pemusnahan_model->get_by_uuid($uuid);
		if (!$item) {
			show_404();
		}

		if ((int) $item->is_audit === 1) {
			redirect('pemusnahan/edit/' . $item->uuid);
			return;
		}

		$audit = $this->pemusnahan_model->get_audit_version($item->uuid);
		if ($audit) {
			redirect('pemusnahan/edit/' . $audit->uuid);
			return;
		}

		$clone = $this->pemusnahan_model->copy_to_audit($uuid);
		if (!$clone) {
			$this->session->set_flashdata('error_msg', 'Gagal membuat salinan data audit.');

			redirect('pemusnahan');
			return;
		}

		redirect('pemusnahan/edit/' . $clone->uuid);
	}

	// halaman edit audit
	public function audit()
	{
		if (!can_access('can access audit page')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
			return;
		}

		$this->pemusnahan_model->set_audit_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pemusnahan_model, 'format_audit_datatable_row');
		}

		$data = [
			'active_nav' => 'pemusnahan'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/pemusnahan/pemusnahan-audit', $data);
		$this->load->view('partials/footer');
	}

	// fungsi delete
	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('pemusnahan');
		}
		$deleted = $this->pemusnahan_model->delete_by_uuid($uuid);
		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}
		redirect('pemusnahan');
	}

	public function trash()
	{
		$this->pemusnahan_model->set_trash_mode(true);

		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->pemusnahan_model, 'format_trash_row');
		}

		$data = ['active_nav' => 'pemusnahan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/pemusnahan/pemusnahan-trash', $data);
		$this->load->view('partials/footer');
	}

	public function restore($uuid)
	{
		if ($this->pemusnahan_model->restore($uuid)) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dipulihkan.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal memulihkan data.');
		}
		redirect('pemusnahan/trash');
	}
	// batas fungsi delete
	
	public function detail($uuid)
	{
		$pemusnahan = $this->pemusnahan_model->get_by_uuid($uuid);
		if (!$pemusnahan) show_404();

		$data = ['pemusnahan' => $pemusnahan, 'active_nav' => 'pemusnahan'];
		$this->load->view('partials/head', $data);
		$this->load->view('form/pemusnahan/pemusnahan-detail', $data);
		$this->load->view('partials/footer');
	}

	public function status($uuid)
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$pemusnahan = $this->pemusnahan_model->get_by_uuid($uuid);

		if (!$pemusnahan) {
			return $this->_json(false, 'Data tidak ditemukan');
		}

		$status  = (string) $this->input->post('status_spv');
		$catatan = trim((string) $this->input->post('catatan_spv'));

		if (!in_array($status, ['1', '2'], true)) {
			return $this->_json(false, 'Status tidak valid');
		}

		if ($status === '2' && $catatan === '') {
			return $this->_json(false, 'Catatan revisi wajib diisi');
		}

		// MODE AUDIT: verifikasi dilakukan pada salinan audit
		$uuid = uuid_audit($this->pemusnahan_model, $uuid);
		if (!$uuid) {
			return $this->_json(false, 'Gagal membuat salinan audit');
		}

		$berhasil = $this->pemusnahan_model->verifikasi_update($uuid, $status, $catatan);

		if ($berhasil) {
			return $this->_json(true, 'Data berhasil diverifikasi');
		}

		return $this->_json(false, 'Verifikasi gagal. Data mungkin sudah diverifikasi atau tidak ditemukan.');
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

	public function verifikasi_multi()
	{
		if (!can_access('can access verify button')) {
			return $this->_json(false, 'Tidak punya akses');
		}

		$tanggal = $this->input->post('tanggal');
		if (empty($tanggal)) {
			return $this->_json(false, 'Pilih tanggal dulu');
		}

		$jml = $this->pemusnahan_model->verifikasi_multi($tanggal);
		return $jml > 0
		? $this->_json(true, $jml . ' data berhasil diverifikasi')
		: $this->_json(false, 'Tidak ada data yang bisa diverifikasi pada tanggal tersebut');
	}

	public function download_template()
	{
		if (!can_access('can access add button')) {
			show_error('Anda tidak memiliki akses ke halaman ini.', 403);
		}
		$this->load->library('excel_import');
		$this->excel_import->template($this->pemusnahan_model->import_config(), 'Template_Pemusnahan.xlsx');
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
			redirect('pemusnahan');
		}

		$this->load->library('excel_import');
		$res = $this->excel_import->import($f['tmp_name'], $this->pemusnahan_model->import_config());

		$info = [];
		if ($res['success'] > 0) $info[] = "{$res['success']} data berhasil diimport";
		if (!empty($res['skipped'])) $info[] = "{$res['skipped']} data dilewati karena tanggal, produk, dan kode produksi sudah ada";
		if ($info) {
			$this->session->set_flashdata('success_msg', implode(', ', $info));
		}

		if (!empty($res['errors'])) {
			$this->session->set_flashdata('error_msg', implode('<br>', array_slice($res['errors'], 0, 10)));
		}

		redirect('pemusnahan');
	}

	public function summary()
	{
		$s = $this->pemusnahan_model->get_summary($this->input->get('tanggal'));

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

		$form = $this->data_form_model->get_by_id(16);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}

		$pemusnahan_data = $this->pemusnahan_model->get_by_date($tanggal, $audit);
		$pemusnahan_data_verif = $this->pemusnahan_model->get_last_verif_by_date($tanggal, $audit);

		if (!$pemusnahan_data || !$pemusnahan_data_verif) {
			$this->session->set_flashdata(
				'error_msg',
				'Data tidak ditemukan untuk tanggal yang dipilih.'
			);

			redirect($audit && !is_mode_audit() ? 'pemusnahan/audit' : 'pemusnahan');
		}
		$data['pemusnahan'] = $pemusnahan_data_verif;
		$data['pemusnahan']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['pemusnahan']->username);
		$data['pemusnahan']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['pemusnahan']->nama_spv);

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

		$pdf->Write(10, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);

		$tanggal = $data['pemusnahan']->date;
		$date = new DateTime($tanggal);

		$hari = array(
			'Sunday'    => 'Minggu',
			'Monday'    => 'Senin',
			'Tuesday'   => 'Selasa',
			'Wednesday' => 'Rabu',
			'Thursday'  => 'Kamis',
			'Friday'    => 'Jumat',
			'Saturday'  => 'Sabtu'
		);

		$bulan = array(
			'January'   => 'Januari',
			'February'  => 'Februari',
			'March'     => 'Maret',
			'April'     => 'April',
			'May'       => 'Mei',
			'June'      => 'Juni',
			'July'      => 'Juli',
			'August'    => 'Agustus',
			'September' => 'September',
			'October'   => 'Oktober',
			'November'  => 'November',
			'December'  => 'Desember'
		);

		$formatted_date = $hari[$date->format('l')] . ', ' . $date->format('d') . ' ' . $bulan[$date->format('F')] . ' ' . $date->format('Y');
		$formatted_date2 = $date->format('d') . ' ' . $bulan[$date->format('F')] . ' ' . $date->format('Y');

		$pdf->SetFont('times', '', 10);
		$pdf->SetX(17);
		$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_date);
		$pdf->Ln(5);

		$pdf->SetFont('times', '', 11);

		$pdf->Cell(15, 10, 'No.', 1, 0, 'C');
		$pdf->Cell(60, 10, 'Nama Produk', 1, 0, 'C');
		$pdf->Cell(60, 10, 'Kode Produksi', 1, 0, 'C');
		$pdf->Cell(50, 10, 'Best Before', 1, 0, 'C');
		$pdf->Cell(90, 10, 'Analisa', 1, 0, 'C');
		$pdf->Cell(40, 10, 'Keterangan', 1, 1, 'C');	

		$no = 1;

		foreach ($pemusnahan_data as $pemusnahan) {
			$bb = $pemusnahan->best_before;
			$best_before = new DateTime($bb);
			$formatted_bb = $best_before->format('d') . ' ' . $bulan[$best_before->format('F')] . ' ' . $best_before->format('Y');
			$keterangan = !empty($pemusnahan->keterangan) ? $pemusnahan->keterangan : '-';

			$pdf->SetFont('times', '', 10);

			$lineHeight = 5;
			$maxLines = max(
				$pdf->getNumLines($pemusnahan->nama_produk, 60),
				$pdf->getNumLines($pemusnahan->kode_produksi, 60),
				$pdf->getNumLines($formatted_bb, 50),
				$pdf->getNumLines($pemusnahan->analisa, 90),
				$pdf->getNumLines($keterangan, 40),
				1
			);

			$rowHeight = $maxLines * $lineHeight;
			$y = $pdf->GetY();

			if ($y + $rowHeight > $pdf->getPageHeight() - 20) {
				$pdf->AddPage('L', 'LEGAL');
				$pdf->SetFont('times', '', 11);
				$pdf->Cell(15, 10, 'No.', 1, 0, 'C');
				$pdf->Cell(60, 10, 'Nama Produk', 1, 0, 'C');
				$pdf->Cell(60, 10, 'Kode Produksi', 1, 0, 'C');
				$pdf->Cell(50, 10, 'Best Before', 1, 0, 'C');
				$pdf->Cell(90, 10, 'Analisa', 1, 0, 'C');
				$pdf->Cell(40, 10, 'Keterangan', 1, 1, 'C');
				$pdf->SetFont('times', '', 10);
				$y = $pdf->GetY();
			}

			$pdf->SetXY(17, $y);
			$pdf->MultiCell(15, $rowHeight, $no, 1, 'C', false, 0, '', '', true, 0, false, true, $rowHeight, 'M');

			$pdf->SetXY(32, $y);
			$pdf->MultiCell(60, $rowHeight, $pemusnahan->nama_produk, 1, 'C', false, 0, '', '', true, 0, false, true, $rowHeight, 'M');

			$pdf->SetXY(92, $y);
			$pdf->MultiCell(60, $rowHeight, $pemusnahan->kode_produksi, 1, 'C', false, 0, '', '', true, 0, false, true, $rowHeight, 'M');

			$pdf->SetXY(152, $y);
			$pdf->MultiCell(50, $rowHeight, $formatted_bb, 1, 'C', false, 0, '', '', true, 0, false, true, $rowHeight, 'M');

			$pdf->SetXY(202, $y);
			$pdf->MultiCell(90, $rowHeight, $pemusnahan->analisa, 1, 'C', false, 0, '', '', true, 0, false, true, $rowHeight, 'M');

			$pdf->SetXY(292, $y);
			$pdf->MultiCell(40, $rowHeight, $keterangan, 1, 'C', false, 0, '', '', true, 0, false, true, $rowHeight, 'M');

			$pdf->SetY($y + $rowHeight);
			$no++;
		}


		$pdf->SetFont('times', 'I', 8);
		$pdf->Cell(315, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($pemusnahan_data as $item) {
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

		foreach ($pemusnahan_data as $item) {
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

		$spv_tanggal = !empty($data['pemusnahan']->tgl_update_spv)
		? (new DateTime($data['pemusnahan']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['pemusnahan']->nama_lengkap_spv . "\n"
		. "Supervisor QC New Seasoning\n"
		. $spv_tanggal;

		if ($status_verifikasi) {
			$pdf->SetFont('times', '', 8);

    // 2 kolom sama lebar
			$margins    = $pdf->getMargins();
			$lebar_area = $pdf->getPageWidth() - $margins['left'] - $margins['right'];
			$col_w      = $lebar_area / 2;
			$x1 = $margins['left'];
			$x2 = $x1 + $col_w;

			$qr1 = $x1 + ($col_w - $qr_size) / 2;
			$qr2 = $x2 + ($col_w - $qr_size) / 2;

    // judul
			$pdf->SetXY($x1, $y_ttd);
			$pdf->Cell($col_w, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd);
			$pdf->Cell($col_w, 5, 'Disetujui Oleh,', 0, 0, 'C');

    // QR
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', $qr1, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', $qr2, $y_ttd + 5, $qr_size, $qr_size, null, 'N');

    // jabatan
			$pdf->SetXY($x1, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY($x2, $y_ttd + 20);
			$pdf->Cell($col_w, 5, 'Supervisor QC', 0, 1, 'C');
		} else {
			$pdf->SetFont('times', '', 8);
			$pdf->SetTextColor(255, 0, 0);
			$margins = $pdf->getMargins();
			$pdf->SetXY($margins['left'], $y_ttd);
			$pdf->Cell($pdf->getPageWidth() - $margins['left'] - $margins['right'], 6, 'Data Belum Diverifikasi', 0, 1, 'C');
			$pdf->SetTextColor(0, 0, 0);
		}


		$pdf->setPrintFooter(false);
		$filename = "Pemusnahan Produk_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');

	}
}

