<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Inventoryitems_m extends CI_Model {

	protected $table = 'gccmaster.items';
	protected $itemsTable = 'gccmrs.inventoryitems';
	protected $itemsCategoryTable = 'gccmrs.itemcategory';
	protected $column = array('id','inventorycode','barcode','item_description','uom','non_stock','stock_level','item_category');
	protected $order = array('id' => 'item_description');

	public function __construct()
	{
		parent::__construct();
		$this->load->database();
	}

	private function _get_datatables_query(){
		$this->db->from($this->table);
		$i = 0;
		foreach ($this->column as $item) {
			if($_POST['search']['value'])
				($i===0) ? $this->db->like($item, $_POST['search']['value']) : $this->db->or_like($item, $_POST['search']['value']);
			$column[$i] = $item;
			$i++;
		}
		
		if(isset($_POST['order'])){
			$this->db->order_by($column[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
		}else if(isset($this->order)){
			$order = $this->order;
			$this->db->order_by(key($order), $order[key($order)]);
		}
	}

	function get_datatables(){
		/*$query = $this->db->query('SELECT * FROM inventoryitems ORDER BY id ASC'); //$this->db->get();
		return $query->result();*/

		//$this->db->from('gccmaster.items');
		$this->db->from('gccmrs.inventoryitems');
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_datatables2()
	{
		/*$query = $this->db->query('SELECT * FROM inventoryitems ORDER BY id ASC'); //$this->db->get();
		return $query->result();*/

		$this->db->from('gccmrs.inventoryitems');
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_all_items()
	{
		/*$query = $this->db->query('SELECT * FROM inventoryitems ORDER BY id ASC'); //$this->db->get();
		return $query->result();*/
		$this->db->select("a.*, b.description as category_desc");
		$this->db->from('gccmrs.inventoryitems a');
		$this->db->join('gccmrs.itemcategory b', 'b.id = a.item_category', 'LEFT');
		$this->db->order_by('a.id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_subcat($id)
	{
		$this->db->select('id,cat,subcat');
		$this->db->where('cat',$id); 
	    $this->db->from('gccmaster.items');      
	    return $this->db->get()->result();			
	}

	function count_filtered()
	{
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function get_items($id)
	{

	
	$this->db->select('stockCode,id,description'); 
	$this->db->where('id', $id); 
    $this->db->from($this->table);   
   
    return $this->db->get()->result();
		
	}

	public function get_by_uom()
	{

		$this->db->distinct();
		$this->db->select('stockCode,substr(`stockCode`,1,3) as stck',false);  
		$this->db->from('gccmaster.items');
		$this->db->group_by('stck','ASC');
	    $query = $this->db->get();
	    //return $query->result();
	    return $query->result();	
	}

	public function get_by_grp($id)
	{		
		$this->db->select('stockCode,description,id,substr(`stockCode`,1,3) as stck,subcat,cat',false);
		$this->db->from('gccmaster.items'); 
		$this->db->where('substr(`stockCode`,1,3)',$id);
		//$sql = 'SELECT `inventorycode`,`item_description`,`id` FROM `inventoryitems` WHERE SUBSTR(`inventorycode`,1,3) ="'.$id.'"';    //SUBSTR('inventorycode',1,3)
	    //$query = $this->db->query($sql);
		$query = $this->db->get();
	    return $query->result();		
	}
	

	public function count_all()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}

	public function get_by_id($id)
	{
		$this->db->select('a.*, b.description as category_desc');
		$this->db->from('gccmrs.inventoryitems a');
		$this->db->join('gccmrs.itemcategory b', 'b.id = a.item_category', 'LEFT');
		$this->db->where('a.id', $id);
		$query = $this->db->get();
		return $query->row();
	}

	public function save($data)
	{
		$query = $this->db->insert('gccmrs.inventoryitems', $data);

		if($query){
			$ndata = array();
			$userId = $this->core_layout->getUserId();
			$ndata['module'] = 'Items';
			$ndata['type'] = 'save';

			$category = ($data['item_category']) ? "category of `$data[item_category]`,": '';
			$code = ($data['inventorycode']) ? "with a code of `$data[inventorycode]`" : '';
			$ndata['msg'] = "Successfully saved Item with a description of `$data[item_description]` $code and $category UOM `$data[uom]`";
			$ndata['created_by'] = $userId;

			$this->db->insert('gccmrs.masterfile_logs', $ndata);
		}

		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$query = $this->db->update('gccmrs.inventoryitems', $data, $where);

		if($query){
			$ndata = array();
			$userId = $this->core_layout->getUserId();
			$ndata['module'] = 'Project';
			$ndata['type'] = 'update';

			$category = ($data['item_category']) ? "category of `$data[item_category]`,": '';
			$code = ($data['inventorycode']) ? "with a code of `$data[inventorycode]`" : '';
			$ndata['msg'] = "Successfully updated Item with a description of `$data[item_description]` $code and $category UOM `$data[uom]`";
			$ndata['created_by'] = $userId;

			$this->db->insert('gccmrs.masterfile_logs', $ndata);
		}

		return $this->db->affected_rows();
	}

	public function delete_by_id($id)
	{
		$this->db->where('id', $id);
		$this->db->delete('gccmrs.inventoryitems');
	}

	function get_query_builder_result($qry)
	{
		$this->db->from($this->table);
		$this->db->where($qry);
		$this->db->order_by('id','asc');
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered_qb($qry)
	{
		$this->_get_datatables_query_qb();
		$this->db->where($qry);
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function count_all_qb($qry)
	{
		$this->db->from($this->table);
		$this->db->where($qry);
		return $this->db->count_all_results();
	}

	/*public function Items()
	{
		$this->db->from($this->table);
		return $this->db->count_all_results();
	}*/

	public function search_asset($assetcode,$cat,$subcat)
    {    	
		$this->db->from('gccasset.assets');
		$this->db->like('assetname',$assetcode);
		$this->db->where('asset_category',$cat);
		$this->db->where('sub_cat_code',$subcat);
		$this->db->group_by('id','ASC');
		$query = $this->db->get();		
	 	echo json_encode($query->result_array());
    }

    public function get_by_asset($assetacode)
	{
		$this->db->from('gccasset.assets');
		$this->db->where('assetacode',$assetacode);
		$query = $this->db->get();
		return $query->row();
	}

	/*public function get_categories()
	{
		$this->db->from('gccasset.assetcategory');
		$query = $this->db->get();
		return $query->result();
	}*/

	/*public function get_sub_categories()
	{
		$this->db->from('gccasset.asset_sub_cat');
		$query = $this->db->get();
		return $query->result();
	}*/

	public function search_item($item)
    {    	
		$this->db->from('gccmrs.inventoryitems');
		$this->db->like('item_description',$item);
		$this->db->or_like('inventorycode',$item);
		$query = $this->db->get();
	 	echo json_encode($query->result_array());
	 	/*$query = $this->db->query('SELECT * FROM `inventoryitems` where item_description like "%'.$item.'%" ');
		return $query->result();*/
    }

	public function search_item2($item)
    {    	
		$this->db->from('gccmrs.inventoryitems');
		$this->db->like('item_description',$item);
		$query = $this->db->get();
		return $query->row();
	}
	
	function getSelect2Items(){
		$arrData = array();
		$data = array();
		$get = $this->input->get();
		
		$this->db->select("a.*, b.description as category_desc");
		$this->db->from($this->itemsTable." a");
		$this->db->join($this->itemsCategoryTable." b", "b.id = a.item_category", "LEFT");
		$this->db->where("a.inventorycode !=", "");
		$this->db->where("a.item_description !=", "");
		if(isset($get["term"]) && $get["term"]){
			$this->db->group_start();
			$this->db->like("a.inventorycode", $get["term"], "both");
			$this->db->or_like("a.item_description", $get["term"], "both");
			$this->db->group_end();
		}else{
			$this->db->limit(20);
		}
		$this->db->order_by("a.inventorycode", "ASC");
		$query = $this->db->get();

		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$row = array();
				$row["id"] = $rs->item_description;
				$row["text"] = "{$rs->inventorycode} | {$rs->item_description}";
				$row["item_id"] = $rs->id;
				$row["itemcode"] = $rs->inventorycode;
				$row["category_id"] = $rs->item_category;
				$row["category_desc"] = $rs->category_desc;
				$row["unit"] = $rs->uom;
				$data[] = $row;
			}
		}
		
		$arrData["results"] = $data;
		return $arrData;
	}
}