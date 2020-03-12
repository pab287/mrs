<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class itemsupplier_m extends CI_Model {

	var $table = 'itemsupplier';
	var $column = array('id','uom_code','uom_desc');
	var $order = array('id' => 'id');

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	function get_datatables()
	{
		$this->db->from($this->table);
		$query = $this->db->get();//$query = $this->db->query('SELECT * FROM uom ORDER BY id ASC'); //$this->db->get();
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
		$updated = $this->db->update($this->table, $data, $where);
		return ($updated || $this->db->affected_rows())? true: false;
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete($this->table);
	}

	public function delete_by_mrsdetailid($id)
	{
		$this->db->where('mrsdetailid', $id);
		$this->db->delete($this->table);
	}

	public function count_all_qb($qry)
	{
		$this->db->from($this->table);
		$this->db->where($qry);
		return $this->db->count_all_results();
	}
	
	public function search_by_supplier_project($supplier=null, $project=null)
	{
		$this->db->select("i.*, a.project, a.mrscontrolno, c.description as item_description, c.requested_qty, c.uom as requested_uom");
		$this->db->from('itemsupplier i');
		$this->db->join("mrsdetails c","i.mrsdetailid = c.id");
		$this->db->join("mrshead a","c.mrshead_id = a.id");
		if($project){ $this->db->where('a.project', $project); }
		if($supplier){
			$this->db->group_start();
			$this->db->like('i.s1name',$supplier);
			$this->db->or_like('i.s2name',$supplier);
			$this->db->or_like('i.s3name',$supplier);
			$this->db->or_like('i.s4name',$supplier);
			$this->db->or_like('i.s5name',$supplier);			
			$this->db->group_end();
		}
		$this->db->group_by("i.id");
		$query = $this->db->get();
		
		if($supplier || $project){
			if($query->num_rows() > 0){
				return $query->result();
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	public function search_by_supplier($supplier,$project)
	{	
		/*$this->db->from($this->table);
		$this->db->like('s1name',$supplier);
		$this->db->or_like('s2name',$supplier);
		$this->db->or_like('s3name',$supplier);
		$this->db->or_like('s4name',$supplier);
		$this->db->or_like('s5name',$supplier);
		$query = $this->db->get();
		return $query->result();*/

		$this->db->select("i.*,a.project");
		$this->db->from('itemsupplier i');
		$this->db->join("mrsdetails c","i.mrsdetailid = c.id");
		$this->db->join("mrshead a","c.mrshead_id = a.id");
		//$this->db->where('a.project',$project);
		$this->db->like('i.s1name',$supplier);
		$this->db->or_like('i.s2name',$supplier);
		$this->db->or_like('i.s3name',$supplier);
		$this->db->or_like('i.s4name',$supplier);
		$this->db->or_like('i.s5name',$supplier);
		$query = $this->db->get();
		return $query->result();
	}

	public function search_by_supplier1($supplier)
	{	
		$this->db->from($this->table);
		$this->db->like('s1name',$supplier);
		$this->db->or_like('s2name',$supplier);
		$this->db->or_like('s3name',$supplier);
		$this->db->or_like('s4name',$supplier);
		$this->db->or_like('s5name',$supplier);
		$query = $this->db->get();
		return $query->result();
	}

	public function search_by_supplier2($project){
		$this->db->select("i.*,a.project");
		$this->db->from('itemsupplier i');
		$this->db->join("mrsdetails c","i.mrsdetailid = c.id");
		$this->db->join("mrshead a","c.mrshead_id = a.id");
		$this->db->where('a.project', $project);
		$query = $this->db->get();
		return $query->result();
	}
	
	public function search_by_supplier22($project)
	{	
		/*$this->db->from($this->table);
		$this->db->like('s1name',$supplier);
		$this->db->or_like('s2name',$supplier);
		$this->db->or_like('s3name',$supplier);
		$this->db->or_like('s4name',$supplier);
		$this->db->or_like('s5name',$supplier);
		$query = $this->db->get();
		return $query->result();*/

		$this->db->select("c.*,a.project,a.delivery_location");
		$this->db->from('mrsdetails c');
		//$this->db->join("mrsdetails c","i.mrsdetailid = c.id");
		$this->db->join("mrshead a","c.mrshead_id = a.id");
		$this->db->where('a.project',$project);
		$query = $this->db->get();
		return $query->result();
	}

	public function getLastSupplier($supplier)
	{	
		$this->db->from($this->table);
		$this->db->like('s1name',$supplier);
		$this->db->or_like('s2name',$supplier);
		$this->db->or_like('s3name',$supplier);
		$this->db->or_like('s4name',$supplier);
		$this->db->or_like('s5name',$supplier);
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->row();
	}
}