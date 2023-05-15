<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Users_m extends CI_Model {

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	/*function get_datatables()
	{
		$this->db->select('gccmaster.tblusers.*,gccmaster.tblemployees.firstname,gccmaster.tblemployees.lastname');
		$this->db->from('gccmaster.tblusers');
		$this->db->join('gccmaster.tblemployees','gccmaster.tblemployees.id = gccmaster.tblusers.emp_id');
		//$this->db->join('gccmrs.tblgroups','gccmrs.tblgroups.id = gccmaster.tblusers.group_id');
		$this->db->where('gccmaster.tblusers.is_suspended',0);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}*/

	function get_datatables()
	{
		$this->db->select('gccmaster.tblusers.*,gccmaster.tblemployees.firstname,gccmaster.tblemployees.lastname,gccmaster.tblusers.group_id as grp_id');
		$this->db->from('gccmaster.tblusers');
		$this->db->join('gccmaster.tblemployees','gccmaster.tblemployees.id = gccmaster.tblusers.emp_id');
		//$this->db->join('gccmrs.tblgroups','gccmrs.tblgroups.id = gccmaster.tblusers.group_id');
		$this->db->where('gccmaster.tblusers.is_suspended',0);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	/*function get_datatables()
	{
		$this->db->select('gccmaster.tblusers.*,gccmaster.tblemployees.firstname,gccmaster.tblemployees.lastname,gccmrs.tblgroups.description');
		$this->db->from('gccmaster.tblusers');
		$this->db->join('gccmaster.tblemployees','gccmaster.tblemployees.id = gccmaster.tblusers.emp_id');
		$this->db->join('gccmrs.tblgroups','gccmrs.tblgroups.id = gccmaster.tblusers.group_id');
		$this->db->where('gccmaster.tblusers.is_suspended',0);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}*/

	function get_datatables_suspended()
	{
		$this->db->select('gccmaster.tblusers.*,gccmaster.tblemployees.firstname,gccmaster.tblemployees.lastname,tblgroups.description');
		$this->db->from('gccmaster.tblusers');
		$this->db->join('gccmaster.tblemployees','gccmaster.tblemployees.id = gccmaster.tblusers.emp_id');
		$this->db->join('tblgroups','tblgroups.id = gccmaster.tblusers.group_id');
		$this->db->where('is_suspended',1);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_id($id)
	{
		$this->db->select('gccmaster.tblusers.*,gccmaster.tblemployees.firstname,gccmaster.tblemployees.lastname');
		$this->db->from('gccmaster.tblusers');
		$this->db->join('gccmaster.tblemployees','gccmaster.tblemployees.id = gccmaster.tblusers.emp_id');
		//$this->db->join('tblgroups','tblgroups.id = gccmaster.tblusers.group_id');
		$this->db->where('gccmaster.tblusers.id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	// public function get_by_id($id)
	// {
	// 	$this->db->select('gccmaster.tblusers.*,gccmaster.tblemployees.firstname,gccmaster.tblemployees.lastname,tblgroups.description');
	// 	$this->db->from('gccmaster.tblusers');
	// 	$this->db->join('gccmaster.tblemployees','gccmaster.tblemployees.id = gccmaster.tblusers.emp_id');
	// 	$this->db->join('tblgroups','tblgroups.id = gccmaster.tblusers.group_id');
	// 	$this->db->where('gccmaster.tblusers.id',$id);
	// 	$query = $this->db->get();

	// 	return $query->row();
	// }

	public function check_user($emp_id)
	{
		$this->db->from('gccmaster.tblusers');
		$this->db->where('emp_id',$emp_id);
		$query = $this->db->get();
		return $query->result();
	}

	public function check_employee($emp_id)
	{
		$this->db->from('gccmaster.tblemployees');
		$this->db->where('id',$emp_id);
		$query = $this->db->get();
		return $query->row();
	}

	public function save($data)
	{
		$this->db->insert('gccmaster.tblusers', $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update('gccmaster.tblusers', $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('gccmaster.tblusers');
	}

	public function delete_all_privileges_by_id($id)
	{
		$this->db->where('user_id', $id);
		$this->db->delete('tblprivilegeusers');
	}

	function get_privileges_by_id($id)
	{
		$this->db->from('tblprivilegeusers');
		$this->db->where('user_id',$id);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function update_privileges($user_id, $privilege_id)
	{
		$this->db->from('tblprivilegeusers');
		$this->db->where('user_id',$user_id);
		$this->db->where('privilege_id',$privilege_id);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function save_privileges($data)
	{
		if($data){
			$userId = $this->core_layout->getUserId();
			$ndata = array();

			$_name = $this->get_user_name($data['user_id']);
			$_privi = $this->get_privilege($data['privilege_id']);

			$ndata['privilege_id'] = $data['privilege_id'];
			$ndata['user_id'] = $data['user_id'];
			$ndata['type'] = 'save';
			$ndata['msg'] = "Privilege added to user `$_name->fullname` with privilege name of `$_privi->privilege_name`";
			$ndata['created_by'] = $userId;

			$this->db->insert('privilege_logs', $ndata);
		}

		$this->db->insert('tblprivilegeusers', $data);
		return $this->db->insert_id();
	}

	public function delete_privileges($id)
	{
		if($id){
			$userId = $this->core_layout->getUserId();
			$_priv = $this->db->get_where('tblprivilegeusers', array('id' => $id))->row();
			$ndata = array();

			$_name = $this->get_user_name($_priv->user_id);
			$_privi = $this->get_privilege($_priv->privilege_id);

			$ndata['privilege_id'] = $_priv->privilege_id;
			$ndata['user_id'] = $_priv->user_id;
			$ndata['type'] = 'delete';
			$ndata['msg'] = "Privilege removed to user `$_name->fullname` with privilege name of `$_privi->privilege_name`";
			$ndata['created_by'] = $userId;

			$this->db->insert('privilege_logs', $ndata);
		}

		$this->db->where('id', $id);
		$this->db->delete('tblprivilegeusers');
	}

	public function dropdown_list_group()
	{
		$this->db->from('tblgroups');
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function dropdown_list_employees()
	{
		$this->db->from('gccmaster.tblemployees');
		$this->db->order_by('firstname','asc');
		$this->db->order_by('middlename','asc');
		$this->db->order_by('lastname','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_user_name($id){
		$select = "CONCAt(b.firstname, ' ', b.lastname) as fullname";
		$this->db->select($select);
		$this->db->from('gccmaster.tblusers as a');
		$this->db->join('gccmaster.tblemployees as b', "b.id = a.emp_id", "left");
		$this->db->where('a.id', $id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_privilege($id){
		$select = 'privilege_name, description';
		$this->db->select($select);
		$this->db->from('tblprivileges');
		$this->db->where('id', $id);

		$query = $this->db->get();
		return $query->row();
	}

}
