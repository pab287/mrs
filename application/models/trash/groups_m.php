<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class groups_m extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	function get_datatables()
	{
		$this->db->from('tblgroups');
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_contact($group_id)
	{
		$this->db->select('tblcontacts.firstname,tblcontacts.lastname,tblcontacts.cp_no,tblgroupmembers.group_id,tblgroupmembers.id');
		$this->db->from('tblcontacts');
		$this->db->join('tblgroupmembers','tblgroupmembers.contact_id = tblcontacts.id');
		$this->db->where('tblgroupmembers.group_id',$group_id);
		$this->db->order_by('firstname','asc');
		$this->db->order_by('lastname','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_id($id)
	{
		$this->db->from('tblgroups');
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	public function save($data)
	{
		$this->db->insert('tblgroups', $data);
		return $this->db->insert_id();
	}
	
	public function save_contact($data)
	{
		$this->db->insert('tblgroupmembers', $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update('tblgroups', $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tblgroups');
	}

	public function delete_contact_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('tblgroupmembers');
	}
}
