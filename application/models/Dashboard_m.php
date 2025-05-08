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
	
	function getCurrentRecordCount(){
		$resultset = array();
		$forCanvassing = $this->Mrs_detail_m->get_pending_items();
		$canvassed = $this->Mrs_detail_m->get_canvassed_items();
		$awarded = $this->Mrs_detail_m->get_awarded_items();
		$cancelled = $this->Mrs_detail_m->get_cancelled_items();
		$for_verification = $this->Mrs_detail_m->get_for_verification_items();
		/***
		 * commented out due to dashboard removal of for Approval, Approved PR and Done PO status
		 * $forApproval = $this->Mrs_detail_m->get_pending_pr2();
		 * $approvedPr = $this->Mrs_detail_m->get_approved_pr2();
		 * $donePo = $this->Mrs_detail_m->get_done_po();
		***/

		$forApproval = $this->Mrs_detail_m->get_pending_pr2();
		$approvedPr = $this->Mrs_detail_m->get_approved_pr2();
		$donePo = $this->Mrs_detail_m->get_done_po();
		$overdueItem = $this->Mrs_detail_m->get_overdue_items();

		if($forCanvassing){	$resultset["for_canvassing"] = number_format($forCanvassing); }
		if($canvassed){	$resultset["canvassed"] = number_format($canvassed); }
		if($awarded){ $resultset["awarded"] = number_format($awarded); }
		if($cancelled){	$resultset["cancelled"] = number_format($cancelled); }
		if($overdueItem){ $resultset["overdue_item"] = number_format($overdueItem); }
		if($forApproval){ $resultset["for_approval"] = number_format($forApproval); }
		if($approvedPr){ $resultset["approved_pr"] = number_format($approvedPr); }
		if($donePo){ $resultset["done_po"] = number_format($donePo); }
		if($for_verification){ $resultset["for_verification"] = number_format($for_verification); }

		/*** 
		 * if($forApproval){ $resultset["for_approval"] = number_format($forApproval); }
		 * if($approvedPr){ $resultset["approved_pr"] = number_format($approvedPr); }
		 * if($donePo){ $resultset["done_po"] = number_format($donePo); }
		 */
		return $resultset;
	}

}
