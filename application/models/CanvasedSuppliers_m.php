<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CanvasedSuppliers_m extends CI_Model {

	var $table = 'canvasedsuppliers';
	var $column = array('id','supplierid','itemcode','crhead_id','crbody_id','specification','terms','delivery');
	var $order = array('id' => 'supplier_description');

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

	function get_datatables_supplier_list($id)
	{
		$this->db->from($this->table);
		$this->db->where('mrsdetailid',$id);
		$query = $this->db->get();
		return $query->result();
	}

	
	function get_datatables_supplier_list_quotation($id)
	{
		$this->db->distinct();
		$this->db->select('c.*,c.id as canvasid,q.*,q.id as quotationid'); 
		$this->db->from('canvasedsuppliers c');
		$this->db->join('quotation q', 'c.id = q.canvas_id', 'full');
		$this->db->where('c.mrsdetailid',$id);
		$query = $this->db->get(); 
		return $query->result();
	}



	function get_datatables_supplier_canvased($id)
	{
		$this->db->from($this->table);
		$this->db->where('mrsdetailid',$id,'isAwarded',1);
		$query = $this->db->get();
		return $query->result();
	}

	function get_item_supplier($id)
	{
		//$this->db->from($this->table);
		$this->db->select('c.price,c.brand,c.remarks,c.isAwarded,s.supplier_name'); 
		$this->db->from('canvasedsuppliers c');
		$this->db->join('suppliers s', 'c.supplierid = s.id', 'left');
		$this->db->where('c.mrsdetailid ',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables_supplier_list_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function canvased_items($id)
	{
		
		$this->db->select('c.price,c.supplierid,c.brand,c.remarks,c.id as supplier_id,c.isAwarded,d.description,d.itemStatus as status,d.id as body_id,h.mrscontrolno,h.mrsnumber'); 
		$this->db->from('canvasedsuppliers c');
		$this->db->join('mrsdetails d', 'c.mrsdetailid = d.id', 'left');
		$this->db->join('mrshead h', 'd.mrshead_id = h.id', 'left');
		$this->db->where('d.itemStatus','Awarded');
		$this->db->where('h.mrsnumber',$id);
		$this->db->order_by('d.description','asc');
		$query = $this->db->get(); 
		return $query->result();
	}

	function get_awareded($id,$canvased_id)
	{
		$this->db->from($this->table);
		//query with mrsbody id with awarded
		//$this->db->where('mrsdetailid',$id);
		//$this->db->where('isAwarded',1);
		$this->db->where('id',$canvased_id);
		$query = $this->db->get();
		return $query->row();
	}

	function view_all_canvased_items()
	{
		
		$this->db->select('h.id as headId,d.id as DetailID,c.itemcode,c.isAwarded,c.price,c.supplierid,h.mrsnumber,d.itemStatus,h.purpose,h.prepared_by,h.domain_code,d.description'); 
		$this->db->from('mrshead h');
		$this->db->join('mrsdetails d', 'h.id = d.mrshead_id', 'left');
		$this->db->join('canvasedsuppliers c', 'd.id = c.mrsdetailid', 'left');
		$this->db->where('c.isAwarded =',true);
		$query = $this->db->get(); 
		return $query->result();
	}

	public function view_all_canvased_items_param($status)
	{
		
		$this->db->select('h.id as headId,d.id as DetailID,c.itemcode,c.isAwarded,c.price,c.supplierid,h.mrsnumber,d.itemStatus,h.purpose,h.prepared_by,h.domain_code'); 
		$this->db->from('mrshead h');
		$this->db->join('mrsdetails d', 'h.id = d.mrshead_id', 'left');
		$this->db->join('canvasedsuppliers c', 'd.id = c.mrsdetailid', 'left');
		$this->db->where('c.isAwarded =',true);
		$this->db->where('d.itemStatus =',$status);
		$query = $this->db->get(); 
		return $query->result();
	}
		
	function count_filtered()
	{

		$this->db->from($this->table);
		$query = $this->db->get();
		return $query->num_rows();
	}	

	public function get_items()
	{

	$this->db->select('inventorycode,idinventoryitems,item_description'); 
    $this->db->from($this->table);   
   
    return $this->db->get()->result();
		
	}

	function get_datatables_list_items()
	{
		$this->_get_datatables_query();
		//$this->db->where('mrshead_id',$id);
		$query = $this->db->get();
		return $query->result();
	}


	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function Canvased()
	{
		$this->db->from($this->table);
		$this->db->where('isAwarded',null);		
		return $this->db->count_all_results();
	}

	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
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
		$this->db->where('idinventoryitems', $id);
		$this->db->delete($this->table);
	}

	public function delete_by_supplier($id)
	{
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

}
