<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Awards_model extends CI_Model {

	var $table = 'canvasedsuppliers';
	var $column = array('id',  
						  'supplierid',  
						  'itemcode',  
						  'crhead_id',  
						  'crbody_id',  
						  'specification',  
						  'terms',  
						  'delivery',  
						  'isAwarded');
	var $order = array('id' => 'award_id');


	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query()
	{
		
		$this->db->from($this->table);

		$i = 0;
	
		foreach ($this->column as $item) 
		{
			if($_POST['search']['value'])
				($i===0) ? $this->db->like($item, $_POST['search']['value']) : $this->db->or_like($item, $_POST['search']['value']);
			$column[$i] = $item;
			$i++;
		}
		
		if(isset($_POST['order']))
		{
			$this->db->order_by($column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		} 
		else if(isset($this->order))
		{
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables()
	{
		$this->_get_datatables_query();
		if($_POST['length'] != -1)
		$this->db->limit($_POST['length'], $_POST['start']);
		$query = $this->db->get();
		return $query->result();
	}


	function getListofCanvased()
	{

		$this->db->distinct();
		$this->db->select('crhead.id,crhead.crcontrolnumber,crhead.particulars,crhead.date_of_transaction,crhead.isCanvased,cvsup.isAwarded,h.mrs_number,h.id');
		$this->db->from('crhead crhead');
		//$this->db->where('cvsup.isAwarded =',1);
		$this->db->join('canvasedsuppliers cvsup', 'crhead.id = cvsup.crhead_id', 'left');
		$this->db->join('mrsdetails h', 'h.id = cvsup.mrsdetailid', 'left');
		$this->db->where('cvsup.isAwarded =',NULL);
		$query = $this->db->get(); 
		return $query->result();

	}

	function count_filtered()
	{
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}


	public function count_status($where)
	{
		$this->db->from($this->table, $where);		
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
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

}
