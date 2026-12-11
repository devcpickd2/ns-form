<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/tcpdf/tcpdf.php';

class Pdf_metal extends TCPDF
{
	public $header_title   = '';
	public $header_logo    = '';
	public $header_tanggal = '';
	public $header_shift   = '';

	// Dipanggil otomatis di setiap AddPage()
	public function Header()
	{
		if ($this->header_logo && file_exists($this->header_logo)) {
			$this->Image($this->header_logo, 10, 10, 35);
		}

		$this->SetTextColor(0, 0, 0);
		$this->SetFont('times', 'B', 12);
		$this->SetXY(10, 20);
		$this->MultiCell(0, 5, $this->header_title, 0, 'C');

		$this->SetFont('times', '', 9);
		$this->SetXY(10, 29);
		$this->Write(0, 'Tanggal: ' . $this->header_tanggal);
		$this->SetX($this->GetX() + 20);
		$this->Write(0, $this->header_shift);
	}
}