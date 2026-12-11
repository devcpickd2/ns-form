<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

	public function __construct()
	{
		parent::__construct();

		$this->load->model('auth_model');
		$this->load->library('form_validation');
		$this->load->config('sso');

	}

	public function index()
	{
		if ($this->session->userdata('logged_in')) {
			redirect('home');
		} else {
			redirect('auth/login');
		}
		
	}

	public function login()
{
    // Jika sudah login secara lokal
    if ($this->auth_model->current_user()) {
        redirect('home');
        return;
    }

    // Pengecekan redirect PDQC hanya saat GET
    if (strtoupper($this->input->server('REQUEST_METHOD')) === 'GET') {

        // Ambil access_key dari URL
        $bypass_key   = $this->input->get('access_key');
        $expected_key = $this->config->item('login_bypass_key');

        // Cek apakah access_key valid
        $has_valid_bypass =
            $bypass_key &&
            $expected_key &&
            hash_equals($expected_key, $bypass_key);

        // Jika tidak menggunakan bypass
        if (!$has_valid_bypass) {

            $portal_url = rtrim(
                $this->config->item('employee_portal_url'),
                '/'
            );

            // Cek apakah PDQC bisa diakses
            $ch = curl_init($portal_url);

            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_TIMEOUT        => 3,
                CURLOPT_CONNECTTIMEOUT => 3,
            ]);

            curl_exec($ch);

            $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            curl_close($ch);

            // Jika PDQC bisa diakses
            if ($http_code >= 200 && $http_code < 400) {
                redirect($portal_url);
                return;
            }

            // Jika PDQC tidak bisa diakses,
            // lanjut tampilkan login lokal
        }
    }

    // =========================
    // LOGIN LOKAL
    // =========================

    $rules = $this->auth_model->rules();

    $this->form_validation->set_rules($rules);

    if ($this->form_validation->run() == FALSE) {
        return $this->load->view('auth/login');
    }

    $username = $this->input->post('username');
    $password = $this->input->post('password');

    if ($this->auth_model->login($username, $password)) {

        // Bersihkan session input produksi saat login baru
        $this->session->unset_userdata('produksi_input');

        redirect('home');
        return;

    } else {

        $this->session->set_flashdata(
            'error_msg',
            'Login Gagal, pastikan username dan password benar!'
        );
    }

    $this->load->view('auth/login');
}

	/*public function logout()
	{
		$this->auth_model->logout();
		redirect(base_url('auth/login'));
	}*/

	public function logout()
	{
		$this->auth_model->logout();
                $this->session->unset_userdata('produksi_input');

		redirect('http://10.68.1.28');
	}
}
