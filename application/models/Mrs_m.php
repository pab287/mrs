<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mrs_m extends CI_Model {

	var $table = 'mrshead';
	var $sectionTable = 'gccmrs.section';
	private $sessionId = 0;
	private $privilegeNames = array();

	var $column = array('mrsnumber',
						  'mrscontrolno',
						  'date_requested',
						  'date_needed',
						  'date_encoded',
						  'department_code',
						  'domain_code',
						  'prepared_by',
						  'recommend_by',
						  'approved_by',
						  'date_prepared',
						  'date_recommend',
						  'date_approved',
						  'urgent',
						  'purpose',
						  'ischecked',
						  'isapproved',
						  'iscancelled',
						  'DateCancelled',
						  'status',
						  'Remarks');
	var $order = array('id' => 'mrscontrolno');


	function __construct(){
		parent::__construct();

		$session_data = $this->session->userdata('logged_in');
		if($session_data){
			$this->sessionId = $session_data["id"];
			$privileges = $session_data['privileges'];
			if($privileges){
				foreach($privileges as $priv){ $this->privilegeNames[] = $priv->privilege_name; }
			}
		}
	}

	public function join_head_detail_mrs()
	{


		$this->db->select('h.mrsnumber,d.id,h.purpose,h.date_approved,d.itemcode,d.requested_qty');
		$this->db->from('mrshead h');
		$this->db->join('mrsdetails d', 'd.mrshead_id = h.id', 'left');
		$this->db->where('d.canvas_number =',NULL);
		$this->db->where('h.status =', 2);
		$query = $this->db->get();
		return $query->result();

	}

	/*public function join_mrs_detail_canvas()
	{
		$this->db->distinct();
		$this->db->select('mrs.domain_code,mrs.id,mrs.department_code,mrs.mrscontrolno,mrs.mrsnumber,mrs.date_requested,mrs.purpose,mrs.prepared_by,mrs.status,mrs.created_by,mrs.project,mrs.section');
		$this->db->from('mrshead mrs');
		$this->db->join('mrsdetails d', 'd.mrshead_id = mrs.id', 'left');
		$this->db->join('canvasedsuppliers c', 'c.mrsdetailid = d.id', 'left');
		//$this->db->where('c.isAwarded =',NULL);
		$query = $this->db->get();
		return $query->result();
	}*/

	// public function view_own_request($id)
	// {
	// 	$this->db->distinct();
	// 	$this->db->select('mrs.domain_code,mrs.id,mrs.department_code,mrs.mrscontrolno,mrs.mrsnumber,mrs.date_requested,mrs.purpose,mrs.prepared_by,mrs.status,mrs.created_by,mrs.project,mrs.section');
	// 	$this->db->from('mrshead mrs');
	// 	$this->db->join('mrsdetails d', 'd.mrshead_id = mrs.id', 'left');
	// 	$this->db->join('canvasedsuppliers c', 'c.mrsdetailid = d.id', 'left');
	// 	//$this->db->where('c.isAwarded =',NULL);
	// 	$this->db->where('mrs.created_by',$id);
	// 	$query = $this->db->get();
	//	return $query->result();
	//  }

	function join_mrs_detail_canvas()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount,b.update_po_dt');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_approved_pr()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->where('b.itemStatus','PR APPROVED');
		$this->db->where('b.itempo',null);
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_items_for_receving()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->where('b.itemStatus','PR APPROVED');
		//$this->db->or_where('b.itemStatus','Receive');
		$this->db->where('b.itempo!=',null);
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_items_received()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->or_where('b.itemStatus','Receive');
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_items_pending()
	{
		$this->db->distinct();
		$this->db->select('h.created_by,b.served_qty,b.rr,h.cancelled_reason,b.date_needed,b.description,b.update_po_dt,b.requested_qty,b.uom,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno, h.date_needed as date_needed2, i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		//$this->db->where('b.itemStatus','PENDING');
		//$this->db->order_by('h.id','desc');
		//$this->db->order_by('h.date_requested','desc');
		$this->db->order_by('h.mrscontrolno','desc');
		$query = $this->db->get();
		return $query->result();
	}


	function get_items_pending_detail($id)
	{
		//$this->db->distinct();
		/*$this->db->select('b.description,b.itemStatus as status,b.itempr,prh.created_dt as prdt,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount,i.id as itemsupp_id,i.*');*/
		//remove prh.created_dt as prdt
		$this->db->select('b.description,b.update_po_dt,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.id as itemsupp_id,i.*,CONCAT("Php ", FORMAT(i.s1amount, 2)) as s1amount,CONCAT("Php ", FORMAT(i.s2amount, 2)) as s2amount,CONCAT("Php ", FORMAT(i.s3amount, 2)) as s3amount,CONCAT("Php ", FORMAT(i.s4amount, 2)) as s4amount,CONCAT("Php ", FORMAT(i.s5amount, 2)) as s5amount');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		//$this->db->join('pr_head prh', 'prh.prno = b.itempr', 'left');
		//$this->db->where('b.itemStatus','PENDING');
		$this->db->where('b.id',$id);
		$this->db->order_by('h.id','asc');
		$this->db->limit('1');
		$query = $this->db->get();
		return $query->result();
	}

	function get_overdue_item($id)
	{
		/*$this->db->select('b.description,b.itemStatus as status,b.itempr,prh.created_dt as prdt,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount,i.id as itemsupp_id,i.*');*/
		//remove prh.created_dt as prdt
		$this->db->select('b.description,b.update_po_dt,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount,i.id as itemsupp_id,i.*');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		//$this->db->join('pr_head prh', 'prh.prno = b.itempr', 'left');
		//$this->db->where('b.itemStatus','PENDING');
		$this->db->where('b.id',$id);
		$this->db->where('b.date_needed<',date("Y-m-d"));
		$this->db->where('b.itempr',null);
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_items_canvassed()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1name,i.s2name,i.s3name,i.s4name,i.s5name,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');
		$this->db->where('b.itemStatus','CANVASSED');
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_items_awarded()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->where('b.itemStatus','awarded');
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_pending_pr()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->group_start();
		$this->db->where('b.itemStatus','PR For Approval');
		$this->db->where('b.itemStatus','PO For Approval');
		$this->db->group_end();
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_hold_pr()
	{
		$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');
		$this->db->group_start();
		$this->db->where('b.itemStatus','PR HOLD');
		$this->db->or_where('b.itemStatus','PO HOLD');
		$this->db->group_end();
		$this->db->order_by('h.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function view_own_request($id)
	{
		/*$this->db->select('b.description,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount');*/
		$this->db->select('h.created_by,b.served_qty,h.cancelled_reason,b.rr,b.description,b.date_needed,b.update_po_dt,b.requested_qty,b.uom,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno, h.date_needed as date_needed2, i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
		$this->db->join('itemsupplier i', 'i.mrsdetailid  = b.id', 'left');
		$this->db->where('h.created_by',$id);
		//$this->db->order_by('h.date_requested','desc');
		$this->db->order_by('h.mrscontrolno','desc');
		$query = $this->db->get();
		return $query->result();
	}

	function for_canvass_items($id)
	{
		$this->db->select('h.created_by,b.served_qty,b.date_needed,h.cancelled_reason,b.rr,h.purpose,b.description,b.update_po_dt,b.requested_qty,b.uom,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1name,i.s2name,i.s3name,i.s4name,i.s5name,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount,i.s1isawarded,i.s2isawarded,i.s3isawarded,i.s4isawarded,i.s5isawarded,i.id as itemid,i.s1comment,i.s2comment,i.s3comment,i.s4comment,i.s5comment');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
		$this->db->join('itemsupplier i', 'i.mrsdetailid  = b.id', 'left');
		$this->db->where('b.itemStatus',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function for_canvass_items_all($id)
	{
		$this->db->distinct();
		$this->db->select('h.created_by,b.served_qty,h.cancelled_reason,b.date_needed,b.rr,h.purpose,b.description,b.update_po_dt,b.requested_qty,b.uom,b.itemStatus as status,b.itempr,b.itempo,b.category,b.id as body_id,h.project,h.section,h.domain_code,h.pono,h.prno,h.mrsnumber,h.prepared_by,h.id,h.date_requested,h.mrscontrolno,i.s1name,i.s2name,i.s3name,i.s4name,i.s5name,i.s1amount,i.s2amount,i.s3amount,i.s4amount,i.s5amount,i.s1isawarded,i.s2isawarded,i.s3isawarded,i.s4isawarded,i.s5isawarded,i.id as itemid,i.s1comment,i.s2comment,i.s3comment,i.s4comment,i.s5comment');
		$this->db->from('mrsdetails b');
		$this->db->join('mrshead h', 'b.mrshead_id = h.id', 'left');
		$this->db->join('itemsupplier i', 'i.mrsdetailid  = b.id', 'left');
		//$this->db->like('b.itemStatus','PENDING');
		//$this->db->or_like('b.itemStatus','AWARDED');
		$query = $this->db->get();
		return $query->result();
	}


	function for_canvass_items_all2(){
		$query = $this->db->query('CALL getItemCanvass()');
		$res = $query->result();
		$query->next_result();
		$query->free_result();

		return $res;
	}

	function get_datatables()
	{
		$userId = $this->core_layout->getUserId();
		$this->db->select('a.*');
		$this->db->from($this->table.' a');
		$this->db->join('gccmrs.boqm b', 'b.id = a.boqm_id', 'left');
		$this->db->join('gccmrs.boqm_users c', 'c.boqm_id = b.id', 'left');

		if(in_array("view_own_request", $this->privilegeNames)){
			$this->db->where('a.created_by', $this->sessionId);
			$this->db->or_where('c.user_id', $userId);
		}
		$this->db->order_by('a.date_encoded', 'desc');
		$this->db->group_by('a.id');
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_backup20230425()
	{
		$this->db->from($this->table);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_grpbymrsid()
	{
		$this->db->select('gccmrs.canvasedsuppliers.*');
    	$this->db->from('canvasedsuppliers');
		$query = $this->db->get();
		$this->db->group_by("mrsdetailid");
		return $query->result();
	}

	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function get_by_id($id)
	{
		$tempRow = array();
		/*** $sqlSelect = "a.*, IFNULL(IF(a.section = 'other section', IFNULL(a.section, a.other_section), IF(a.section > 0, b.desc, a.section)), b.desc) as section"; ***/
		$sqlSelect = "a.*, IFNULL(IF(a.section = 'other section' OR a.section = 'other', IFNULL(a.section, a.other_section), IF(a.section > 0, a.section, b.desc)), a.section) as section, ";
		$sqlSelect .= "IFNULL(c.desc, '') as parent_section";
		$this->db->select($sqlSelect);
		$this->db->from("{$this->table} a");
		$this->db->join("{$this->sectionTable} b", "b.id = a.section", "LEFT");
		$this->db->join("{$this->sectionTable} c", "c.id = a.other_section", "LEFT");
		$this->db->where('a.id', $id);
		$query = $this->db->get();

		if($query->num_rows() == 1){
			$tempRow = $query->row();
			if(is_numeric($tempRow->section)){
				$qTemp = $this->db->get_where($this->sectionTable, array("id"=>$tempRow->section));
				if($qTemp->num_rows() == 1){
					$tempRow->section_description = $qTemp->row()->desc;
				}
			}else{
				$tempRow->section_description = $tempRow->section;
			}

			$tempRow->arr_other_section = false;
			$tempRow->has_other_section = false;
			$tempRow->is_textarea = false;

			$tempSubSection = @unserialize($tempRow->other_section);
			if($tempSubSection == true && is_array($tempSubSection)){
				$this->db->from($this->sectionTable);
				$this->db->where_in("id", $tempSubSection);
				$qSection = $this->db->get();
				if($qSection->num_rows() > 0){
					$sectionId = array();
					$sectionDesc = array();
					foreach($qSection->result() as $kk => $vv){
						$sectionId[$kk] = $vv->id;
						$sectionDesc[$kk] = $vv->desc;
					}
					$tempRow->arr_other_section = true;
					$tempRow->other_section = $sectionId;
					$tempRow->parent_section = $sectionDesc;
				}
			}

			if($tempRow->section == "other section" || $tempRow->section == "other"){
				$tempRow->has_other_section = true;
				$tempRow->is_textarea = true;
			}else{
				$querySubSection = $this->db->get_where($this->sectionTable, array("parent_id"=>$tempRow->section));
				if($querySubSection->num_rows() > 0){
					$tempRow->has_other_section = true;
					$tempRow->is_textarea = false;
				}else{
					$tempRow->has_other_section = false;
				}
			}
		}

		return $tempRow;
	}

	public function get_by_prno($id)
	{
		$this->db->from($this->table);
		$this->db->where('prno',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

	public function get_by_mrsno($id)
	{
		$sqlSelect = "a.*, IFNULL(IF(a.section = 'other section', IFNULL(a.section, a.other_section), IF(a.section > 0, b.desc, a.section)), b.desc) as section, ";
		$sqlSelect .= "IFNULL(IF(a.other_section = 'other section', IFNULL(a.other_section, a.other_section), IF(a.other_section > 0, c.desc, a.other_section)), c.desc) as other_section";
		$this->db->select($sqlSelect);
		$this->db->from("{$this->table} a");
		$this->db->join("{$this->sectionTable} b", "b.id = a.section", "LEFT");
		$this->db->join("{$this->sectionTable} c", "c.id = a.other_section", "LEFT");
		$this->db->where('a.mrsnumber',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_by_id_print($id)
	{
		$this->db->select('h.mrsnumber,h.delivery_location,h.project,h.purpose_reason,h.section,h.mrscontrolno,h.date_requested,h.date_needed,h.date_prepared,h.isUrgent,h.isBudgeted,h.purpose,h.Remarks,e.firstname,e.lastname,e.department_id');
		$this->db->from('mrshead h');
		$this->db->join('gccmaster.tblemployees e', 'h.prepared_by = e.id', 'left');
		$this->db->where('h.id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}


	public function Approved()
	{
		$this->db->from($this->table);
		$this->db->where('status',"APPROVED");
		return $this->db->count_all_results();
	}

	public function Pending()
	{
		$this->db->from($this->table);
		$this->db->where('status',"PENDING");
		$this->db->where_or('status',"FOR CANVASSING");
		return $this->db->count_all_results();
	}

	public function Cancel()
	{
		$this->db->from($this->table);
		$this->db->where('status',"CANCELLED");
		return $this->db->count_all_results();
	}

	public function Hold()
	{
		$this->db->from($this->table);
		$this->db->where('status',"HOLD");
		return $this->db->count_all_results();
	}

	public function Urgent()
	{
		$this->db->from($this->table);
		$this->db->where('isUrgent',1);
		return $this->db->count_all_results();
	}

	public function Budgeted()
	{
		$this->db->from($this->table);
		$this->db->where('isBudgeted',1);
		return $this->db->count_all_results();
	}


	public function updateStatus($where,$data){
		$this->db->set('h.status', '1');
		$this->db->where($where);
		$this->db->where('h.id = d.mrshead_id');
		$this->db->update('mrshead as h, mrsdetails as d');
		$query = $this->db->get();
		return $query->row();
	}

	public function getUpdatedQuantityByBodyId($bodyId=null, $updateCode=null){
		$resultset = array();
		if($bodyId && $updateCode){
			$query = $this->db->get_where("gccmrs.pr_updated_qty", array("body_id"=>$bodyId, "update_code"=>$updateCode));
			if($query->num_rows() == 1){
				$resultset = $query->row();
			}
		}
		return $resultset;
	}

	public function getRemarksByBodyId($bodyId=null, $updateCode=null){
		$remarks = "";
		if($bodyId && $updateCode){
			$query = $this->db->get_where("gccmrs.pr_item_remarks", array("body_id"=>$bodyId, "update_code"=>$updateCode));
			if($query->num_rows() == 1){
				$row = $query->row();
				$remarks = $row->remarks;
			}
		}

		return $remarks;
	}

	function getParentSection(){
		$arrData = array();
		$resultset = array();
		$get = $this->input->get();
		if(isset($get) && $get){
			$this->db->select("id, desc as text");
			$this->db->from($this->sectionTable);
			$this->db->where("parent_id", 0);
			if(isset($get["company"]) && $get["company"]){
				$this->db->where("company", $get["company"]);
			}
			if(isset($get["term"]) && $get["term"]){
				$this->db->like("`desc`", $get["term"], "BOTH");
			}
			$this->db->order_by("id", "ASC");
			$query = $this->db->get();
			if($query->num_rows() > 0){
				$arrData = $query->result();
			}
		}

		$resultset["results"] = $arrData;
		return $resultset;
	}

	function getParentSubSectionData(){
		$arrData = array();
		$resultset = array();
		$get = $this->input->get();
		if(isset($get) && $get){
			$this->db->select("id, desc as text");
			$this->db->from($this->sectionTable);
			$this->db->where("parent_id !=", 0);
			if(isset($get["parent_id"]) && $get["parent_id"]){
				$this->db->where("parent_id", $get["parent_id"]);
			}
			if(isset($get["term"]) && $get["term"]){
				$this->db->like("`desc`", $get["term"], "BOTH");
			}
			$this->db->order_by("id", "ASC");
			$query = $this->db->get();
			if($query->num_rows() > 0){
				$arrData = $query->result();
			}
		}

		$resultset["results"] = $arrData;
		return $resultset;
	}
}