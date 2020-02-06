<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_m extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	public function get_by_id($id)
	{
		$this->db->from('gccmaster.tblusers');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function update($where, $data)
	{
		$this->db->update('gccmaster.tblusers', $data, $where);
		return $this->db->affected_rows();
	}

	public function get_privileges_by_id($id)
    {
	    $this->db->select('tblprivilegeusers.privilege_id, tblprivileges.privilege_name');
	    $this->db->from('tblprivilegeusers');
	    $this->db->join('tblprivileges','tblprivileges.id = tblprivilegeusers.privilege_id');
	    $this->db->where('tblprivilegeusers.user_id',$id);
	    $this->db->order_by('tblprivilegeusers.privilege_id','asc');
	    $query = $this->db->get();
	    return $query->result();
    }

}
