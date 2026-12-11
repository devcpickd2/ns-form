<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Access_roles extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_superadmin();
        $this->load->model('Access_role_model');
        $this->load->model('Access_permission_model');
        $this->load->library('form_validation');
    }

    private function require_superadmin()
    {
        if ((int) $this->session->userdata('tipe_user') !== 9) {
            show_error('Halaman Access Control hanya dapat diakses Superadmin.', 403);
            exit;
        }
    }

    public function index()
    {
        $data['title'] = 'Daftar Role';
        $data['roles'] = $this->Access_role_model->get_all();
        $data['active_nav'] = 'access_control';

        $this->load->view('partials/head', $data);
        $this->load->view('access_control/roles/index', $data);
        $this->load->view('partials/footer');
    }

    public function create()
    {
        $data['title'] = 'Tambah Role';
        $data['role'] = null;
        $data['allowed_types'] = $this->available_types();
        $data['active_nav'] = 'access_control';

        $this->load->view('partials/head', $data);
        $this->load->view('access_control/roles/form', $data);
        $this->load->view('partials/footer');
    }

    public function store()
    {
        $this->form_validation->set_rules('tipe_user', 'Tipe User', 'required|integer');
        $this->form_validation->set_rules('nama_role', 'Nama Role', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');

        if ($this->form_validation->run() === false) {
            return $this->create();
        }

        $tipe_user = (int) $this->input->post('tipe_user', true);

        if (!in_array($tipe_user, $this->allowed_type_values(), true)) {
            $this->session->set_flashdata('error', 'Tipe user tidak valid.');
            redirect('access_roles/create');
            return;
        }

        if ($this->Access_role_model->get_by_tipe_user($tipe_user)) {
            $this->session->set_flashdata('error', 'Tipe user tersebut sudah terdaftar.');
            redirect('access_roles/create');
            return;
        }

        if ($this->Access_role_model->create($this->input->post(NULL, true))) {
            $this->session->set_flashdata('success', 'Role berhasil ditambahkan.');
            redirect('access_roles');
            return;
        }

        $this->session->set_flashdata('error', 'Role gagal ditambahkan.');
        redirect('access_roles/create');
    }

    public function edit($id = null)
    {
        $role = $this->Access_role_model->get((int) $id);

        if (!$role) {
            show_404();
        }

        $data['title'] = 'Edit Role';
        $data['role'] = $role;
        $data['allowed_types'] = array();
        $data['active_nav'] = 'access_control';

        $this->load->view('partials/head', $data);
        $this->load->view('access_control/roles/form', $data);
        $this->load->view('partials/footer');
    }

    public function update($id = null)
    {
        $role = $this->Access_role_model->get((int) $id);

        if (!$role) {
            show_404();
        }

        $this->form_validation->set_rules('nama_role', 'Nama Role', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim|max_length[255]');

        if ($this->form_validation->run() === false) {
            return $this->edit($id);
        }

        if ($this->Access_role_model->update($id, $this->input->post(NULL, true))) {
            $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Role gagal diperbarui.');
        }

        redirect('access_roles');
    }

    public function permissions($id = null)
    {
        $role = $this->Access_role_model->get((int) $id);

        if (!$role) {
            show_404();
        }

        $data['title'] = 'Atur Permission Role';
        $data['role'] = $role;
        $data['permissions'] = $this->Access_permission_model->get_all();
        $data['selected_ids'] = $this->Access_role_model->get_permission_ids($id);
        $data['active_nav'] = 'access_control';

        $this->load->view('partials/head', $data);
        $this->load->view('access_control/roles/permissions', $data);
        $this->load->view('partials/footer');
    }

    public function save_permissions($id = null)
    {
        $role = $this->Access_role_model->get((int) $id);

        if (!$role) {
            show_404();
        }

        $ids = $this->input->post('permission_ids');

        if ($this->Access_role_model->save_permissions($id, is_array($ids) ? $ids : array())) {
            $this->session->set_flashdata('success', 'Permission role berhasil disimpan.');
        } else {
            $this->session->set_flashdata('error', 'Permission role gagal disimpan.');
        }

        redirect('access_roles/permissions/' . (int) $id);
    }

    public function delete($id = null)
    {
        if (strtoupper($this->input->method()) !== 'POST') {
            show_error('Method tidak diizinkan.', 405);
        }

        $role = $this->Access_role_model->get((int) $id);

        if (!$role) {
            show_404();
        }

        if ($this->Access_role_model->delete($id)) {
            $this->session->set_flashdata('success', 'Role berhasil dihapus.');
        } else {
            $this->session->set_flashdata(
                'error',
                'Role tidak bisa dihapus. Pastikan role bukan Admin/Superadmin dan tidak memiliki assignment permission. Periksa juga apakah masih dipakai user.'
            );
        }

        redirect('access_roles');
    }

    private function available_types()
    {
        $used = array();

        foreach ($this->Access_role_model->get_all() as $role) {
            $used[] = (int) $role->tipe_user;
        }

        $types = array();

        foreach ($this->allowed_type_values() as $value) {
            if (!in_array($value, $used, true)) {
                $types[$value] = $value;
            }
        }

        return $types;
    }

    private function allowed_type_values()
    {
        // Tipe lama NS tetap didukung.
        // Pastikan tipe_user akun login sesuai dengan nilai role.
        return range(0, 20);
    }
}
