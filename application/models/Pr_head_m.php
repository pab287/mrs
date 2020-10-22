<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pr_head_m extends CI_Model {

	var $table = 'pr_head';
	var $column = array('id','department_desc','department_code');
	var $order = array('id' => 'department_desc');
	var $tableBody = 'pr_body2';
	var $tableTemp = 'pr_item_temp';
	private $tableSupplier = "gccmaster.suppliers";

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
		$query = $this->db->query('SELECT * FROM pr_head ORDER BY id desc'); //$this->db->get();
		return $query->result();
	}

	function get_pr_approved()
	{
		// $this->db->from($this->table);
		// $this->db->where('pr_status','PR APPROVED');	
		// $this->db->order_by('id','desc');
		// $query = $this->db->get(); 
		// return $query->result();

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		$this->db->where('h.pr_status','PR APPROVED');
		$this->db->where('b.itemstatus','Approved');		
		$query = $this->db->get();
		return $query->result();
	}


	function get_pr_hold()
	{
		// $this->db->from($this->table);
		// $this->db->or_where('pr_status','PR HOLD');	
		// $this->db->order_by('id','desc');
		// $query = $this->db->get(); 
		// return $query->result();

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		//$this->db->where('h.pr_status','PR HOLD');
		$this->db->or_where('b.itemstatus','Hold');		
		$query = $this->db->get();
		return $query->result();
	}

	function get_pr_pending()
	{
		/*$this->db->from($this->table);
		$this->db->or_where('pr_status','Pending PR');	
		$this->db->order_by('id','desc');
		$query = $this->db->get(); 
		return $query->result();*/

		$this->db->select('b.*,b.id as body_id,h.*,h.id as head_id');
		$this->db->from('pr_body b');
		$this->db->join('pr_head h', 'b.pr_id = h.id');
		$this->db->where('h.pr_status','PR For Approval');
		$query = $this->db->get();
		return $query->result();
	}

	function count_filtered()
	{
		$this->_get_datatables_query();
		$query = $this->db->get();
		return $query->num_rows();
	}

	public function get_last_record()
	{
		$this->db->from($this->table);
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->row();
	}

	public function get_pr_id($id)
	{
		$this->db->from('pr_body2');
		$this->db->or_where('pr_id',$id);	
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
		// $this->db->select('h.id as head_id,h.*,s.supplier_name');
		// $this->db->from('pr_head h');
		// $this->db->join('gccmaster.suppliers s', 'h.supplier_id = s.id');
		// $this->db->where('h.id',$id);

		$this->db->select('h.id as head_id,h.*,s.supplier_name,h.company, x.desc as project_desc');
		$this->db->from('pr_head h');
		$this->db->join('gccmaster.suppliers s', 'h.supplier = s.supplier_name', 'left');
		$this->db->join('gccmrs.project x', 'x.code = h.company', "left");
		$this->db->where('h.id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_by_id2($id)
	{
		$this->db->from('pr_head');
		$this->db->or_where('id',$id);	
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

	public function get_pending_pr()
	{
		$this->db->from('pr_head');
		$this->db->or_where('pr_status','PR For Approval');	
		$query = $this->db->get();
		return $query->result();
	}

	public function get_approved_pr()
	{
		$this->db->from('pr_head');
		$this->db->or_where('pr_status','Approved PR');	
		$query = $this->db->get();
		return $query->result();
	}

	public function get_pr_pending2()
	{
		$this->db->from('pr_head');
		$this->db->or_where('pr_status','PR For Approval');	
		$query = $this->db->get();
		return $query->result();
	}

	public function get_donepo()
	{
		$this->db->from('pr_head');
		$this->db->or_where('pr_status','DONE PO');	
		$query = $this->db->get();
		return $query->result();
	}

	public function get_pr_approved2()
	{
		$this->db->from('pr_head');
		$this->db->or_where('pr_status','Approved PR');	
		$query = $this->db->get();
		return $query->result();
	}
	
	public function updatePrDonePoItems(){
		$this->db->select("a.id, a.itemsupplier_id, a.mrsbody_id, a.itemstatus");
		$this->db->from("gccmrs.pr_body2 a");
		$this->db->join("gccmrs.pr_head b", "b.id = a.pr_id");
		$this->db->where("b.pr_status", "DONE PO");
		$this->db->where("a.itemstatus", "PR For Approval");
		$query = $this->db->get();
		
		$arrData = array();
		
		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$row = array();
				
				$uPrBody = $this->db->update("gccmrs.pr_body2", array("itemstatus"=>"Approved PR"), array("id"=>$rs->id, "itemstatus"=>"PR For Approval"));
				if($uPrBody){ $row["pr_body"] = $rs->id; }
				
				$uMrsdetails = $this->db->update("gccmrs.mrsdetails", array("itemStatus"=>"DONE PO"), array("id"=>$rs->mrsbody_id, "itemStatus"=>"PR For Approval"));
				if($uMrsdetails){ $row["mrsdetails"] = $rs->mrsbody_id; }
				
				$uItemsupplier = $this->db->update("gccmrs.itemsupplier", array("status"=>"Approved PR"), array("id"=>$rs->itemsupplier_id, "status"=>"PR For Approval"));
				if($uItemsupplier){ $row["itemsupplier"] = $rs->itemsupplier_id; }
				
				if($row){ $arrData[] = $row; }
			}
		}
		
		var_dump($arrData);
	}

	function getCurrentPrSupplier($id=null){
		$resultset = array();
		if($id){
			$session = $this->core_layout->getCurrentSession();
			$query = $this->db->get_where($this->table, array("id"=>$id));
			if($query->num_rows() == 1){
				$row = $query->row();
				$this->db->select("id as prbody_id, pr_id, itemsupplier_id, mrsbody_id, item, qty, price");
				$queryItems = $this->db->get_where($this->tableBody, array("pr_id"=>$row->id));
				if($queryItems->num_rows() > 0){
					$deletedTemp = $this->db->delete($this->tableTemp, array("pr_id"=>$row->id, "user_id"=>$session["emp_id"]));
					foreach($queryItems->result() as $kk => $vv){
						$vv->user_id = $session["emp_id"];
						$this->db->insert($this->tableTemp, $vv);
					}
				}
				$resultset["response"] = true;
				$resultset["row"] = $row;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
	}

	function getTempItemDatatableRequest(){
		$post = $this->input->post();
		$employeeId = $this->core_layout->getCurrentEmployeeId();
		if($post){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$orderx = (isset($post["order"]) && $post["order"])? $post["order"]: false;
			$columns = array("item", "qty", "price", "id");
			$dir = "DESC";
			$order = "id";
			if($orderx){
				$dir = $orderx[0]["dir"];
				$order = $columns[$orderx[0]["column"]];
			}
				
			$draw = (isset($post['draw']) && $post['draw'])? $post['draw']: 0;
			$start = (isset($post["start"]) && $post["start"])? $post["start"]: 0;
			$limit = (isset($post["length"]) && $post["length"])? $post["length"]: 0;
			$searchValue = (isset($post["search"]["value"]) && $post["search"]["value"])? $post["search"]["value"]: "";
			$dtTemp = $this->dt_model->dataTable();
			$dtTemp->setTable($this->tableTemp);
			$dtTemp->setParameterFields($columns);
			
			$parameters = array();
            $parameters["pr_id"] = $id;
            $parameters["user_id"] = $employeeId;
			$dtTemp->setWhereParameters($parameters);
			
			$totalData = $dtTemp->dtAllPostsCount();
			$totalFiltered = $totalData;
			
			if(empty($searchValue)){
				$posts = $dtTemp->dtAllPosts($limit, $start, $order, $dir);
			}else {
				$posts = $dtTemp->dtSearch($limit, $start, $searchValue, $order, $dir);
				$totalFiltered = $dtTemp->dtPostSearchCount($searchValue);
			}
			
			$data = array();
			if(!empty($posts)){
				foreach ($posts as $pst){$nestedData = array();
					$nestedData['id'] = $pst->id;
					$nestedData['item'] = $pst->item;
					$nestedData['qty'] = $pst->qty;
					$nestedData['price'] = $pst->price;
					$data[] = $nestedData;
				}
			}

			$json_data = array(
                    "draw" => intval($draw),  
                    "recordsTotal" => intval($totalData),  
                    "recordsFiltered" => intval($totalFiltered), 
					"data"            => $data,
					"user_id"=>$employeeId,
                    );
            
			return $json_data;
		}else{
			return array(
				"draw"=>1,
				"recordsTotal"=>0,
				"recordsFiltered"=>0,
				"data"=>array(),
				"user_id"=>$employeeId,
				);
		}
	}

	function getSupplierSelect2Data(){
		$resultset = array();
		$arrData = array();
		$get = $this->input->get();

		$this->db->select("id, supplier_name as text");
		$this->db->from($this->tableSupplier);
		if (isset($get["term"]) && $get["term"]) {
			$this->db->like("supplier_name", $get["term"]);
		}

		$this->db->order_by("supplier_name", "ASC");
		$query = $this->db->get();
		if($query->num_rows() > 0){ $arrData = $query->result(); }
		$resultset["results"] = $arrData;
		return $resultset;
	}
}