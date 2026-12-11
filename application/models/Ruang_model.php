<?php 
date_default_timezone_set('Asia/Jakarta');
use Ramsey\Uuid\Uuid;

class Ruang_model extends CI_Model {
	
	public function rules()
	{
		return[
			[
				'field' => 'lokasi',
				'label' => 'Location',
				'rules' => 'required'
			]
		];
	}

	public function insert()
	{
		$uuid = Uuid::uuid4()->toString();
		$plant = $this->session->userdata('plant');
		$username = $this->session->userdata('username');
		$lokasi = $this->input->post('lokasi');
		$area = $this->input->post('area');

		$data = array(
			'uuid' => $uuid,
			'username' => $username,
			'plant' => $plant,
			'lokasi' => $lokasi,
			'area' => $area
		);

		$this->db->insert('ruang', $data);
		return ($this->db->affected_rows() > 0) ? true : false;
	}

	public function update($uuid)
	{
		$lokasi = $this->input->post('lokasi');
		$area = $this->input->post('area');

		$data = array(
			'lokasi' => $lokasi,
			'area' => $area,
			'modified_at' => date("Y-m-d H:i:s")
		);

		$this->db->update('ruang', $data, array('uuid' => $uuid));
		return($this->db->affected_rows() > 0) ? true :false;
	}

	public function get_all()
	{
		$this->db->order_by('created_at', 'DESC'); 
		$data = $this->db->get('ruang')->result();
		return $data;
	}
	
	public function get_by_uuid($uuid)
	{
		$data = $this->db->get_where('ruang', array('uuid' => $uuid))->row();
		return $data;
	}

	public function delete_by_uuid($uuid)
	{
		$this->db->where('uuid', $uuid);
		return $this->db->delete('ruang');
	}

	public function get_by_id($id)
	{
		return $this->db->get_where('ruang', ['id' => $id])->row();
	}
}