<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mrs_detail_m extends CI_Model {
 
	var $table = 'mrsdetails';
	var $column = array('mrshead_id',  
						  'itemcode',  
						  'uom',  
						  'requested_qty',  
						  'served_qty',  
						  'budgeted',  
						  'rfqnumber',  
						  'mrs_number',  
						  'canvas_number', 
						  'description');

	var $order = array('id' => 'id');


	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}


	function get_datatables()
	{
		$this->db->from($this->table);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_list($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_list_mrshead($id)
	{
		$this->db->from($this->table);
		$this->db->where('mrshead_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_list_mrshead_print($id)
	{
		$this->db->select('d.requested_qty,d.description,d.specs,d.itemStatus,u.code,i.barcode,i.item_description');
		$this->db->from('mrsdetails d');
		$this->db->join('uom u', 'd.uom = u.id', 'left');
		$this->db->join('inventoryitems i', 'i.id = d.itemcode', 'left');
		$this->db->where('mrshead_id',$id);	
		$query = $this->db->get(); 
		return $query->result();
	}
	

	function get_by_id_in_assetdb($id)
	{
		$this->db->select('d.*,d.id as mrsdetails_id,a.*,a.id as assetid, d.specs as mrs_specs,a.specs as asset_specs');
		$this->db->from('mrsdetails d');
		$this->db->join('gccasset.assets a', 'd.itemcode = a.assetacode', 'left');
		$this->db->where('d.id',$id);	
		$query = $this->db->get(); 
		return $query->row();
	}


	function count_filtered()
	{
		$this->db->from($this->table);
		$query = $this->db->get();
		return $query->num_rows();
	}

	function count_filtered_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function count_all_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		return $this->db->count_all_results();
	}

	public function get_by_id($id)
	{
		$this->db->from('mrsdetails');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_by_rs($id)
	{
		$this->db->from('mrshead');
		$this->db->where('mrscontrolno',$id);
		$query = $this->db->get();
		return $query->row();		
	}

	public function get_by_id_2($id)
	{		
		$this->db->from('mrsdetails');
		$this->db->where('mrshead_id',$id);
		$query = $this->db->get();
		return $query->result();


		/*$this->db->select('if(c.isAwarded=1, (m.requested_qty,m.uom,m.description,m.specs,s.supplier_name),'."'".') ');
		$this->db->from('mrsdetails m');
		$this->db->join('canvasedsuppliers c', 'm.id = c.mrsdetailid', 'left');
		$this->db->join('suppliers s', 'c.supplierid = s.id', 'left');
		$this->db->where('m.mrshead_id',$id);	
		$query = $this->db->get(); 
		return $query->result();*/
	}

	public function save($data)
	{
		$this->db->insert($this->table, $data);
		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$this->db->update($this->table, $data, $where);
		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

	public function Hold()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus',"hold");		
		return $this->db->count_all_results();
	}

	public function Cancel()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus',"cancel");		
		return $this->db->count_all_results();
	}

	public function Award()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus',"approved");		
		return $this->db->count_all_results();
	}

	public function get_approved_pr()
	{
		/*$this->db->from($this->table);
		$this->db->where('itemStatus','PR APPROVED');	
		$this->db->where('itempo',null);*/

		/*$this->db->from('pr_head');
		$this->db->where('pr_status','PR APPROVED');	
		return $this->db->count_all_results();*/

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		$this->db->where('h.pr_status','PR APPROVED');
		$this->db->where('b.itemstatus','Approved');
		return $this->db->count_all_results();
	}

	public function get_receiving_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','PR APPROVED');	
		$this->db->where('itempo !=',null);		
		return $this->db->count_all_results();
	}

	public function get_pending_items()
	{
		$this->db->from('mrsdetails b');		
		$this->db->join('mrshead h', 'b.mrshead_id = h.id');	
		$this->db->join('itemsupplier i', 'b.id = i.mrsdetailid', 'left');	
		$this->db->where('itemStatus','PENDING');		
		return $this->db->count_all_results();
	}

	public function get_canvassed_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','CANVASSED');		
		return $this->db->count_all_results();
	}

	public function get_awarded_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','AWARDED');		
		return $this->db->count_all_results();
	}

	public function get_cancelled_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','CANCELLED');	
		return $this->db->count_all_results();
	}

	public function get_pending_pr()
	{
		/*$this->db->from($this->table);
		$this->db->where('itemStatus','PENDING PR');*/
		/*$this->db->from('pr_head');
		$this->db->where('pr_status','PR PENDING');		
		return $this->db->count_all_results();*/

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		$this->db->where('h.pr_status','PR PENDING');
		$query = $this->db->get();
		//return $query->result();
		return $this->db->count_all_results();
	}

	public function get_hold_pr()
	{
		//$this->db->from($this->table);
		$this->db->from('pr_head');
		$this->db->where('pr_status','PR HOLD');
		//$this->db->where('itemStatus','PR HOLD');		
		return $this->db->count_all_results();
	}

	public function get_pending_pr2()
	{
		$this->db->from('pr_head');
		$this->db->where('pr_status','PR PENDING');
		return $this->db->count_all_results();
	}

	public function get_approved_pr2()
	{
		$this->db->from('pr_head');
		$this->db->where('pr_status','Approved PR');
		return $this->db->count_all_results();
	}

	public function get_done_po()
	{
		$this->db->from('pr_head');
		$this->db->where('pr_status','DONE PO');
		return $this->db->count_all_results();
	}

	public function get_received_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemStatus','Receive');		
		return $this->db->count_all_results();
	}

	public function get_hold_items()
	{
		$this->db->from('gccmrs.pr_body');
		$this->db->where('itemstatus','Hold');		
		return $this->db->count_all_results();
	}

	public function get_disapproved_items()
	{
		$this->db->from('gccmrs.pr_body');
		$this->db->where('itemstatus','Disapproved');		
		return $this->db->count_all_results();
	}

	public function get_overdue_items()
	{
		$cdate = date("Y-m-d");
		
		$this->db->from($this->table);
		$this->db->where('itemStatus !=',"CANCELLED");		
		$this->db->where('date_needed <', $cdate);
		$this->db->where('itempr', NULL);
		$query = $this->db->get();
		
		return $query->num_rows();
	}

	public function getLastSupplierx($supplier)
	{	
		/*$this->db->limit(1);
		$this->db->from('itemsupplier');
		$this->db->like('s1item',$supplier);
		$this->db->or_like('s2item',$supplier);
		$this->db->or_like('s3item',$supplier);
		$this->db->or_like('s4item',$supplier);
		$this->db->or_like('s5item',$supplier);
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();*/
 //$query = $this->db->query("CALL dashboard1(".'"'.$period.'","'.$domain.'"'.")");
		$res = preg_replace("/[^a-zA-Z]/", " ", $supplier);
		$query = $this->db->query("CALL getSuggested('".$res."')");
		$res = $query->result();
		$query->next_result();
		$query->free_result();
	 return $res;
		/*SELECT * FROM `itemsupplier` where s1item like "%BATTERY CHARGER%" or s2item like "%BATTERY CHARGER%"or s3item like "%BATTERY CHARGER%"or s4item like "%BATTERY CHARGER%"or s5item like "%BATTERY CHARGER%" order by id desc limit 1*/
	}
}
