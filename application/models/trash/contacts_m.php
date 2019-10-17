<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class contacts_m extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	function get_datatables()
	{
		//$this->db->select('tblcontacts.id,tblcontacts.firstname,tblcontacts.lastname,tblcontacts.cp_no,tblgroups.group_name');
		$this->db->from('tblcontacts');
		//$this->db->join('tblgroups', 'tblgroups.id = tblcontacts.group_id');
		$this->db->order_by('firstname','asc');
		$this->db->order_by('lastname','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_id($id)
	{
		$this->db->from('tblcontacts');
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	public function save($data)
	{
		$this->db->insert('tblcontacts', $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update('tblcontacts', $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tblcontacts');
	}


}
