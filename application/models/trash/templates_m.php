<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class templates_m extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	function get_datatables($user)
	{
		$this->db->from('tbltemplates');
		$this->db->where('user',$user);
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_id($id)
	{
		$this->db->from('tbltemplates');
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	public function save($data)
	{
		$this->db->insert('tbltemplates', $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update('tbltemplates', $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tbltemplates');
	}

}
