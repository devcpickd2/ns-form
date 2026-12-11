<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ruang extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->library('form_validation');
		$this->load->model('auth_model');
		$this->load->model('Ruang_model');
		if(!$this->auth_model->current_user()){
			redirect('login');
		}
	}

	public function index()
	{
		$data = array( 
			'ruang' => $this->Ruang_model->get_all(),
			'active_nav' => 'ruang', 
		);

		$this->load->view('partials/head', $data);
		$this->load->view('ruang/ruang', $data);
		$this->load->view('partials/footer');
	}

	public function tambah()
	{
		$rules = $this->Ruang_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			$insert = $this->Ruang_model->insert();
			if ($insert) {
				$this->session->set_flashdata('success_msg', 'Data List Ruang berhasil di simpan');
				redirect('ruang');
			}else {
				$this->session->set_flashdata('error_msg', 'Data List Ruang gagal di simpan');
				redirect('ruang');
			}
		}

		$data = array(
			'active_nav' => 'ruang');

		$this->load->view('partials/head', $data);
		$this->load->view('ruang/ruang-tambah');
		$this->load->view('partials/footer');
	}


	public function edit($uuid)
	{
		$rules = $this->Ruang_model->rules();
		$this->form_validation->set_rules($rules);

		if ($this->form_validation->run() == TRUE) {
			
			$update = $this->Ruang_model->update($uuid);
			if ($update) {
				$this->session->set_flashdata('success_msg', 'Data List Ruang berhasil di Update');
				redirect('ruang');
			}else {
				$this->session->set_flashdata('error_msg', 'Data List Ruang gagal di Update');
				redirect('ruang');
			}
		}

		$data = array(
			'ruang' => $this->Ruang_model->get_by_uuid($uuid), 
			'active_nav' => 'ruang');
		
		if (!$data['ruang']) {
			show_404();
		}

		$this->load->view('partials/head', $data);
		$this->load->view('ruang/ruang-edit', $data);
		$this->load->view('partials/footer');
	}

	public function delete($uuid)
	{
		if (!$uuid) {
			$this->session->set_flashdata('error_msg', 'ID tidak ditemukan.');
			redirect('ruang');
		}

		$deleted = $this->Ruang_model->delete_by_uuid($uuid);

		if ($deleted) {
			$this->session->set_flashdata('success_msg', 'Data List Ruang berhasil dihapus.');
		} else {
			$this->session->set_flashdata('error_msg', 'Gagal List Ruang menghapus data.');
		}

		redirect('ruang');
	}
}
