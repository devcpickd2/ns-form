<?php
defined('BASEPATH') OR exit('No direct script access allowed');
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use Dompdf\Dompdf;
setlocale(LC_TIME, 'id_ID.UTF-8');

class Ketidaksesuaian extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model'); 
		$this->load->model('ketidaksesuaian_model');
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
			return $this->datatable_ssr->run($this->ketidaksesuaian_model, 'format_datatable_row');
		}

		$data = ['active_nav' => 'ketidaksesuaian'];

		$this->load->view('partials/head', $data);
		$this->load->view('form/ketidaksesuaian/ketidaksesuaian', $data);
		$this->load->view('partials/footer');
	}

	public function detail($uuid)
	{
		$data = array(
			'ketidaksesuaian' => $this->ketidaksesuaian_model->get_by_uuid($uuid),
			'active_nav' => 'ketidaksesuaian');

		$this->load->view('partials/head', $data);
		$this->load->view('form/ketidaksesuaian/ketidaksesuaian-detail', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->ketidaksesuaian_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->ketidaksesuaian_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data Ketidaksesuaian Produk berhasil di simpan');
				redirect('ketidaksesuaian');
			} else {
				$this->session->set_flashdata('error_msg', 'Data Ketidaksesuaian Produk gagal di simpan');
				redirect('ketidaksesuaian');
			}
		}

		$data = array(
			'active_nav' => 'ketidaksesuaian',
			'produk' => $this->produk_model->get_all()
		);

		$this->load->view('partials/head', $data);
		$this->load->view('form/ketidaksesuaian/ketidaksesuaian-tambah', $data);
		$this->load->view('partials/footer');
	}


	public function edit($uuid)
	{
		$rules = $this->ketidaksesuaian_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			
			$update = $this->ketidaksesuaian_model->update($uuid);
			if ($update) {
				$this->session->set_flashdata('success_msg', 'Data Ketidaksesuaian Produk berhasil di Update');
				redirect('ketidaksesuaian');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Ketidaksesuaian Produk gagal di Update');
				redirect('ketidaksesuaian');
			}
		}

		$data = array(
			'ketidaksesuaian' => $this->ketidaksesuaian_model->get_by_uuid($uuid),
			'produk' => $this->produk_model->get_all(),
			'active_nav' => 'ketidaksesuaian');

		$this->load->view('partials/head', $data);
		$this->load->view('form/ketidaksesuaian/ketidaksesuaian-edit', $data);
		$this->load->view('partials/footer');
	}

	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('ketidaksesuaian');
		}

		$deleted = $this->ketidaksesuaian_model->delete_by_uuid($uuid);

		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal menghapus data.');
		}

		redirect('ketidaksesuaian/verifikasi');
	}
	
	public function verifikasi()
	{
		if ($this->input->method() === 'post') {
			return $this->datatable_ssr->run($this->ketidaksesuaian_model, 'format_verifikasi_row');
		}

		$data = [
			'active_nav' => 'verifikasi-ketidaksesuaian'
		];

		$this->load->view('partials/head', $data);
		$this->load->view('form/ketidaksesuaian/ketidaksesuaian-verifikasi', $data);
		$this->load->view('partials/footer');
	}


	public function status($uuid)
	{
		$rules = $this->ketidaksesuaian_model->rules_verifikasi();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {

			$update = $this->ketidaksesuaian_model->verifikasi_update($uuid);
			if ($update) {
				$this->session->set_flashdata('success_msg', 'Data Ketidaksesuaian Produk berhasil di Update');
				redirect('ketidaksesuaian/verifikasi');
			}else {
				$this->session->set_flashdata('error_msg', 'Data Ketidaksesuaian Produk gagal di Update');
				redirect('ketidaksesuaian/verifikasi');
			}
		}

		$data = array(
			'ketidaksesuaian' => $this->ketidaksesuaian_model->get_by_uuid($uuid),
			'active_nav' => 'verifikasi-ketidaksesuaian');

		$this->load->view('partials/head', $data);
		$this->load->view('form/ketidaksesuaian/ketidaksesuaian-status', $data);
		$this->load->view('partials/footer');
	}

	public function cetak()
	{
		$tanggal = $this->input->post('tanggal');  

		log_message('debug', 'Tanggal yang dipilih: ' . print_r($tanggal, true));

		if (empty($tanggal)) {
			show_error('Tidak ada tanggal yang dipilih', 404);
		}

		$form = $this->data_form_model->get_by_id(18);
		if (!$form) {
			show_error('Data tidak ditemukan');
		}
		$ketidaksesuaian_data = $this->ketidaksesuaian_model->get_by_date($tanggal); 
		$ketidaksesuaian_data_verif = $this->ketidaksesuaian_model->get_last_verif_by_date($tanggal); 

		if (!$ketidaksesuaian_data || !$ketidaksesuaian_data_verif) {
			$this->session->set_flashdata('error_msg', 'Data tidak ditemukan untuk tanggal yang dipilih.');
			redirect('ketidaksesuaian/verifikasi'); 
		}

		$data['ketidaksesuaian'] = $ketidaksesuaian_data_verif;
		$data['ketidaksesuaian']->nama_lengkap_qc = $this->pegawai_model->get_nama_lengkap($data['ketidaksesuaian']->username);
		$data['ketidaksesuaian']->nama_lengkap_spv = $this->pegawai_model->get_nama_lengkap($data['ketidaksesuaian']->nama_spv);
		$data['ketidaksesuaian']->nama_lengkap_produksi = $this->pegawai_model->get_nama_lengkap($data['ketidaksesuaian']->nama_produksi);

		require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

		$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, 'LEGAL', true, 'UTF-8', false);
		$pdf->setPrintHeader(false); 
		$pdf->SetMargins(17, 16, 15); 
		$pdf->AddPage('L', 'LEGAL');
		$pdf->SetFont('times', 'B', 14);

		$logo_path = FCPATH . 'assets/img/logo.jpg';
		if (file_exists($logo_path)) {
			$pdf->Image($logo_path, 17, 14, 45);
		} else {
			$pdf->Write(7, "Logo tidak ditemukan\n");
		}

		$pdf->Write(10, "\n");
		$pdf->MultiCell(0, 5, $form->nama_form, 0, 'C');
		$pdf->Ln(5);

		setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'indonesian');
		$tanggal = $data['ketidaksesuaian']->date;
		$date = new DateTime($tanggal);
		$bulan = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
		$formatted_date = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));
		$formatted_date2 = date('d', strtotime($tanggal)) . ' ' . $bulan[date('n', strtotime($tanggal)) - 1] . ' ' . date('Y', strtotime($tanggal));

		$pdf->SetFont('times', '', 12);
		$pdf->SetX(16);
		$pdf->Write(0, 'Hari / Tanggal : ' . $formatted_date);
		$pdf->SetX($pdf->GetX() + 20);
		$pdf->Write(0, 'Shift: ' . $data['ketidaksesuaian']->shift);
		$pdf->Ln(6);

		$pdf->SetFont('times', '', 11);

		$pdf->Cell(10, 10, 'No.', 1, 0, 'C');
		$pdf->Cell(20, 10, 'Jam', 1, 0, 'C');
		$pdf->Cell(35, 10, 'Nama Produk', 1, 0, 'C');
		$pdf->Cell(55, 10, 'Uraian Ketidaksesuaian', 1, 0, 'C');
		$pdf->Cell(55, 10, 'Analisis Penyebab', 1, 0, 'C');
		$pdf->Cell(55, 10, 'Tindakan / Disposisi', 1, 0, 'C');
		$pdf->Cell(50, 10, 'Verifikasi', 1, 0, 'C');
		$pdf->Cell(40, 5, 'Paraf', 1, 1, 'C');

		$pdf->Cell(280, 10, '', 0, 0, 'C');
		$pdf->Cell(20, 5, 'QC', 1, 0, 'C');  
		$pdf->Cell(20, 5, 'Produksi', 1, 1, 'C'); 

		$no = 1;
		foreach ($ketidaksesuaian_data as $ketidaksesuaian) {
			$pdf->SetFont('times', '', 10);
			$created_time = (new DateTime($ketidaksesuaian->waktu))->format('H:i');

			$cols = [
				$no,
				$created_time,
				$ketidaksesuaian->nama_produk ?: '-',
				$ketidaksesuaian->ketidaksesuaian ?: '-',
				$ketidaksesuaian->penyebab ?: '-',
				$ketidaksesuaian->tindakan ?: '-',
				$ketidaksesuaian->verifikasi ?: '-',
				$ketidaksesuaian->username ?: '-',
				$ketidaksesuaian->nama_produksi ?: '-'
			];

			$widths = [10,20,35,55,55,55,50,20,20];
			$lineHeight = 4.5;
			$maxLines = 1;

			foreach ($cols as $i => $text) {
				$maxLines = max($maxLines, $pdf->getNumLines((string)$text, $widths[$i] - 2));
			}

			$rowHeight = max(7, ($maxLines * $lineHeight) + 2);
			$x = $pdf->GetX();
			$y = $pdf->GetY();
			$posX = $x;

			foreach ($cols as $i => $text) {
				$pdf->MultiCell($widths[$i], $rowHeight, $text, 1, 'C', false, 0, $posX, $y, true, 0, false, true, $rowHeight, 'M');
				$posX += $widths[$i];
			}

			$pdf->SetXY($x, $y + $rowHeight);
			$no++;
		}
		
		$pdf->SetFont('times', 'I', 7);
		$pdf->Cell(320, 5, $form->nomor_dokumen . '/' . $form->nomor_revisi , 0, 1, 'R'); 

		$pdf->SetY($pdf->GetY() + 2); 
		$pdf->SetFont('times', '', 8);
		$pdf->Cell(5, 3, 'Catatan : ', 0, 1, 'L');
		foreach ($ketidaksesuaian_data as $item) {
			if (!empty($item->catatan)) {
				$pdf->Cell(13, 0, '', 0, 0, 'L'); 
				$pdf->Cell(13, 0, ' - ' . $item->catatan, 0, 1, 'L');
			}
		}

		$y_after_keterangan = $pdf->GetY() + 2;
		$status_verifikasi = true;
		foreach ($ketidaksesuaian_data as $item) {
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

		foreach ($ketidaksesuaian_data as $item) {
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

		if (!empty($data['ketidaksesuaian']->nama_lengkap_produksi) && !empty($data['ketidaksesuaian']->tgl_update_produksi)) {
			$prod_tanggal = (new DateTime($data['ketidaksesuaian']->tgl_update_produksi ?? $data['ketidaksesuaian']->tgl_update_produksi))
			->format('d-m-Y | H:i');

			$qr_produksi_text = "Diketahui secara digital oleh,\n"
			. $data['ketidaksesuaian']->nama_lengkap_produksi . "\n"
			. "Foreman/Forelady Produksi\n"
			. $prod_tanggal;
		}

		$spv_tanggal = !empty($data['ketidaksesuaian']->tgl_update_spv)
		? (new DateTime($data['ketidaksesuaian']->tgl_update_spv))->format('d-m-Y | H:i')
		: '-';

		$qr_spv_text = "Disetujui secara digital oleh,\n"
		. $data['ketidaksesuaian']->nama_lengkap_spv . "\n"
		. "Supervisor QC Bread Crumb\n"
		. $spv_tanggal;

		if ($status_verifikasi) {
			$pdf->SetFont('times', '', 8);
			$pdf->SetXY(20, $y_ttd);
			$pdf->Cell(45, 5, 'Dibuat Oleh,', 0, 0, 'C');
			$pdf->SetXY(85, $y_ttd);
			$pdf->Cell(130, 5, 'Diketahui Oleh,', 0, 0, 'C');
			$pdf->SetXY(150, $y_ttd);
			$pdf->Cell(220, 5, 'Disetujui Oleh,', 0, 1, 'C');
			$pdf->write2DBarcode($qr_qc_text, 'QRCODE,L', 35,$y_ttd + 5, $qr_size, $qr_size, null, 'N');
			if ($qr_produksi_text) {
				$pdf->write2DBarcode($qr_produksi_text, 'QRCODE,L', 143, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			}
			$pdf->write2DBarcode($qr_spv_text, 'QRCODE,L', 253, $y_ttd + 5, $qr_size, $qr_size, null, 'N');
			$pdf->SetXY(20, $y_ttd + 20);
			$pdf->Cell(45, 5, 'QC Inspector', 0, 0, 'C');
			$pdf->SetXY(85, $y_ttd + 20);
			$pdf->Cell(130, 5, 'Foreman/Forelady Produksi', 0, 0, 'C');
			$pdf->SetXY(150, $y_ttd + 20);
			$pdf->Cell(220, 5, 'Supervisor QC', 0, 1, 'C');
		} else {
			$pdf->SetFont('times', '', 8);
			$pdf->SetTextColor(255, 0, 0);
			$pdf->SetXY(80, $y_ttd);
			$pdf->Cell(80, 6, 'Data Belum Diverifikasi', 0, 1, 'C');
			$pdf->SetTextColor(0, 0, 0);
		}

		$pdf->setPrintFooter(false);
		$filename = "Ketidaksesuaian Produk_{$formatted_date2}.pdf";
		$pdf->Output($filename, 'I');

	}
}

