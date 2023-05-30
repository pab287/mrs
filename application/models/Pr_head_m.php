<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pr_head_m extends CI_Model {

	var $table = 'pr_head';
	var $column = array('id','department_desc','department_code');
	var $order = array('id' => 'department_desc');
	var $tableBody = 'pr_body2';
	var $tableTemp = 'pr_item_temp';
	var $tableItemSupplier = "itemsupplier";
	var $tableItemSupplierMeta = "itemsupplier_meta";
	var $tableSupplier = "gccmaster.suppliers";
	var $tablePrUpdate = "pr_updated_supplier";
	var $tablePrUpdateItems = "pr_updated_supplier_items";
	var $tableMrsBody = "mrsdetails";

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
		// $query = $this->db->query('SELECT * FROM pr_head ORDER BY id desc'); //$this->db->get();
		// return $query->result();

		$session_data = $this->session->userdata('logged_in');
		$userId = $this->core_layout->getUserId();
		$privileges = $session_data['privileges'];
		$view_own = false;

		$this->db->select('a.*');
		$this->db->from('pr_head as a');
		$this->db->join('pr_body2 as b', 'b.pr_id = a.id', 'left');
		$this->db->join('mrshead as c', 'c.mrsnumber = b.mrsno', 'left');

		for ($i=0; $i<sizeof($privileges); $i++) {
			if($privileges[$i]->privilege_name == "view_own_request"){
				$view_own = true;
			}
		}

		if($view_own){
			$this->db->join('boqm_users as d', 'd.boqm_id = c.boqm_id', 'left');

			$this->db->where("c.created_by", $session_data["id"]);
			$this->db->or_where('d.user_id', $userId);
		}

		$this->db->group_by('a.id');
		$this->db->order_by('a.id', 'desc');
		$query = $this->db->get();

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
		$this->db->group_start();
		$this->db->where('h.pr_status','PR APPROVED');
		$this->db->or_where('h.pr_status','PO APPROVED');
		$this->db->group_end();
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
		$this->db->group_start();
		$this->db->where('h.pr_status','PR For Approval');
		$this->db->or_where('h.pr_status','PO For Approval');
		$this->db->group_end();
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
		// $this->db->or_where('pr_status','PR For Approval');	
		$this->db->group_start();
		$this->db->where('pr_status','PR For Approval');	
		$this->db->or_where('pr_status','PO For Approval');	
		$this->db->group_end();
		$query = $this->db->get();
		return $query->result();
	}

	public function get_approved_pr()
	{
		$this->db->from('pr_head');
		$this->db->group_start();
		$this->db->where('pr_status','Approved PO');	
		$this->db->or_where('pr_status','Approved PR');	
		$this->db->group_end();
		$query = $this->db->get();
		return $query->result();
	}

	public function get_pr_pending2()
	{
		$session_data = $this->session->userdata('logged_in');
		$userId = $this->core_layout->getUserId();
		$privileges = $session_data['privileges'];
		$view_own = false;

		// $this->db->from('pr_head');
		// // $this->db->or_where('pr_status','PR For Approval');	
		// $this->db->group_start();
		// $this->db->where('pr_status','PR For Approval');	
		// $this->db->or_where('pr_status','PO For Approval');	
		// $this->db->group_end();
		// $query = $this->db->get();
		// return $query->result();

		$this->db->select('a.*');
		$this->db->from('pr_head as a');
		$this->db->join('pr_body2 as b', 'b.pr_id = a.id', 'left');
		$this->db->join('mrshead as c', 'c.mrsnumber = b.mrsno', 'left');

		for ($i=0; $i<sizeof($privileges); $i++) {
			if($privileges[$i]->privilege_name == "view_own_request"){
				$view_own = true;
			}
		}

		if($view_own){
			$this->db->join('boqm_users as d', 'd.boqm_id = c.boqm_id', 'left');

			$this->db->where("c.created_by", $session_data["id"]);
			$this->db->or_where('d.user_id', $userId);
		}

		$this->db->group_start();
		$this->db->where('a.pr_status','PR For Approval');	
		$this->db->or_where('a.pr_status','PO For Approval');	
		$this->db->group_end();

		$this->db->group_by('a.id');
		$this->db->order_by('a.id', 'desc');
		$query = $this->db->get();

		return $query->result();
	}

	public function get_donepo()
	{
		$this->db->from('pr_head');
		$this->db->or_where('pr_status','Done PO');	
		$query = $this->db->get();
		return $query->result();
	}

	public function get_pr_approved2()
	{
		$this->db->from('pr_head');
		$this->db->group_start();
		$this->db->where('pr_status','Approved PO');	
		$this->db->or_where('pr_status','Approved PR');	
		$this->db->group_end();
		$query = $this->db->get();
		return $query->result();
	}
	
	public function updatePrDonePoItems(){
		$this->db->select("a.id, a.itemsupplier_id, a.mrsbody_id, a.itemstatus");
		$this->db->from("gccmrs.pr_body2 a");
		$this->db->join("gccmrs.pr_head b", "b.id = a.pr_id");
		$this->db->where("b.pr_status", "Done PO");
		$this->db->group_start();
		$this->db->where("a.itemstatus", "PR For Approval");
		$this->db->or_where("a.itemstatus", "PO For Approval");
		$this->db->group_end();
		$query = $this->db->get();
		
		$arrData = array();
		
		if($query->num_rows() > 0){
			foreach($query->result() as $rs){
				$row = array();
				
				$uPrBody = $this->db->update("gccmrs.pr_body2", array("itemstatus"=>"Approved PO"), array("id"=>$rs->id, "itemstatus"=>"PO For Approval"));
				if($uPrBody){ $row["pr_body"] = $rs->id; }
				
				$uMrsdetails = $this->db->update("gccmrs.mrsdetails", array("itemStatus"=>"Done PO"), array("id"=>$rs->mrsbody_id, "itemStatus"=>"PO For Approval"));
				if($uMrsdetails){ $row["mrsdetails"] = $rs->mrsbody_id; }
				
				$uItemsupplier = $this->db->update("gccmrs.itemsupplier", array("status"=>"Approved PO"), array("id"=>$rs->itemsupplier_id, "status"=>"PO For Approval"));
				if($uItemsupplier){ $row["itemsupplier"] = $rs->itemsupplier_id; }
				
				if($row){ $arrData[] = $row; }
			}
		}
		
		var_dump($arrData);
	}

	function getCurrentPrSupplierLogs($id=null){
		$resultset = array();
		if($id){
			$sqlSelect = "a.id, a.remarks, a.created_at, a.created_by, b.supplier_name as current_supplier, c.supplier_name as previous_supplier";
			$this->db->select($sqlSelect);
			$this->db->from($this->tablePrUpdate." a");
			$this->db->join($this->tableSupplier." b", "b.id = a.current_supplier_id");
			$this->db->join($this->tableSupplier." c", "c.id = a.supplier_id");
			$this->db->where("a.pr_id", $id);
			$this->db->order_by("a.id", "DESC");
			$query = $this->db->get();
			if($query->num_rows() > 0){
				$tempData = array();
				foreach ($query->result() as $kk => $vv) {
					$tempDate = date("Y-m-d", strtotime($vv->created_at));
					$formatDate = date("F d, Y h:i A", strtotime($vv->created_at));

					$tempName = (object) $this->core_layout->getEmployeeData($vv->created_by);
					$tempName =  (isset($tempName->display_name_1) && $tempName->display_name_1)? $tempName->display_name_1: "No assinged name";
					$vv->display_name = $tempName;
					$vv->display_date = ($tempDate == date("Y-m-d"))? $this->core_layout->getTimeAgo($vv->created_at): $formatDate;

					$sqlSelect = "a.*, b.item, b.code";
					$this->db->select($sqlSelect);
					$this->db->from($this->tablePrUpdateItems." a");
					$this->db->join($this->tableBody." b", "b.id = a.prbody_id");
					$this->db->where("a.parent_id", $vv->id);
					$tempQuery = $this->db->get();
					if($tempQuery->num_rows() > 0){
						$tempItems = array();
						$tempUpdateCount = 0;
						foreach ($tempQuery->result() as $kx => $vx) {
							$hasUpdates = ($vx->current_qty !== $vx->qty || $vx->current_price !== $vx->price)? true: false;
							$vx->has_update = $hasUpdates;
							$tempItems[$kx] = $vx;
							if($hasUpdates == true){ $tempUpdateCount++; }
						}
						$vv->current_items = $tempItems;
						$vv->item_count = count($tempUpdateCount);
					}
					$tempData[$kk] = $vv;
				}
				$resultset["response"] = true;
				$resultset["data"] = $tempData;
				$resultset["count"] = count($tempData);
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}

		return $resultset;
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
						$tempCurrency = "php";
						$queryAwarded = $this->db->get_where($this->tableItemSupplier, array("id"=>$vv->itemsupplier_id));
						if($queryAwarded->num_rows() == 1){
							$tempRow = $queryAwarded->row_array();
							for($i=1; $i<=5; $i++){
								if(isset($tempRow["s{$i}isawarded"]) && $tempRow["s{$i}isawarded"] == 1){
									$tempCurrency = $tempRow["s{$i}currency"];
								}
							}
						}
						$vv->currency = $tempCurrency;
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
			$columns = array("item", "qty", "price", "id", "currency");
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
				foreach ($posts as $pst){
					$nestedData = array();
					$nestedData['id'] = $pst->id;
					$nestedData['item'] = $pst->item;
					$nestedData['currency'] = $pst->currency;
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
		if(isset($get["supplier_id"]) && $get["supplier_id"]){
			$this->db->where("id !=", $get["supplier_id"]);
		}
		if (isset($get["term"]) && $get["term"]) {
			$this->db->like("supplier_name", $get["term"]);
		}
		$this->db->order_by("supplier_name", "ASC");
		$query = $this->db->get();
		if($query->num_rows() > 0){ $arrData = $query->result(); }
		$resultset["results"] = $arrData;
		return $resultset;
	}

	function updatePrSupplier(){
		$resultset = array();
		$post = $this->input->post();

		if(isset($post["id"], $post["supplier_id"]) && $post["id"] && $post["supplier_id"]){
			$employeeId = $this->core_layout->getCurrentEmployeeId();
			$id = $post["id"];
			$where = array("id"=>$post["id"]);
			$arrQty = $post["qty"];
			$arrPrice = $post["price"];
			$arrCurrency = $post["currency"];
			unset($post["id"], $post["qty"], $post["price"], $post["currency"]);
			$this->db->select("id as supplier_id, supplier_name as supplier, contactperson as contact_person, terms as term, address");
			$qSupp = $this->db->get_where($this->tableSupplier, array("id"=>$post["supplier_id"]));
			if($qSupp->num_rows() == 1){
				$row = $qSupp->row();
				if(isset($post["remarks"]) && $post["remarks"]){
					$row->remarks = $post["remarks"];
				}
				$queryPr = $this->db->get_where($this->table, $where);
				if($queryPr->num_rows() == 1){
					$queryPrRow = $queryPr->row();
					$updated = $this->db->update($this->table, $row, $where);
					if($updated && $this->db->affected_rows() > 0){
						$tempData = array();
						$tempData["pr_id"] = $queryPrRow->id;
						$tempData["supplier_id"] = $queryPrRow->supplier_id;
						$tempData["current_supplier_id"] = $post["supplier_id"];
						if(isset($row->remarks) && $row->remarks){ $tempData["remarks"] = $row->remarks; }
						$tempData["created_by"] = $employeeId;

						$insertUpdateSupplier = $this->db->insert($this->tablePrUpdate, $tempData);
						if($insertUpdateSupplier){
							$parentId = $this->db->insert_id();
							$qTemp = $this->db->get_where($this->tableTemp, array("pr_id"=>$id, "user_id"=>$employeeId));
							if($qTemp->num_rows() > 0){
								foreach ($qTemp->result() as $key => $value) {
									$tempWhere = array();
									$tempWhere["id"] = $value->prbody_id;
									$tempQty = floatval($value->qty);
									$tempPrice = floatval($value->price);
									$tempCurrency = $value->currency;

									$tempData = array();
									$tempData["qty"] = $tempQty;
									$tempData["price"] = $tempPrice;

									$queryPrItems = $this->db->get_where($this->tableBody, $tempWhere);
									if($queryPrItems->num_rows() == 1){
										$queryPrItemRow = $queryPrItems->row();
										if($value->itemsupplier_id){
											$supplierIndex = array();
											$existingSupplierIndex = 0;
											$isAwardedIndex = 0;
											$tempIndex = 0;
											$tempDataAwarded = array();
											$queryItemSupplier = $this->db->get_where($this->tableItemSupplier, array("id"=>$value->itemsupplier_id));
											if($queryItemSupplier->num_rows() == 1){
												$itemRow = $queryItemSupplier->row_array();
												for($i=1; $i<=5; $i++){
													$supplierIndexExist = $this->db->get_where($this->tableItemSupplier, array("id"=>$itemRow["id"], "s{$i}name"=>$row->supplier));
													if($supplierIndexExist->num_rows() == 1){ $existingSupplierIndex = $i; }
													$tempSupplier = $itemRow["s{$i}name"];
													$tempIsawarded = $itemRow["s{$i}isawarded"];
													if(!$tempSupplier){ $supplierIndex[] = $i; }
													if($tempIsawarded == 1){ $isAwardedIndex = $i; }
												}
											}

											if(is_array($supplierIndex) && count($supplierIndex) > 0){
												$tempIndex = $supplierIndex[0];
											}else{
												if($isAwardedIndex == 5){ $tempIndex = $isAwardedIndex - 1;
												}else{ $tempIndex = 5; }
											}

											if($existingSupplierIndex !== 0){ $tempIndex = $existingSupplierIndex; }
											$tempSupplierUpdate = array();
											$tempSupplierUpdate["s{$tempIndex}name"] = $row->supplier;
											$tempSupplierUpdate["s{$tempIndex}id"] = $row->supplier_id;
											$tempSupplierUpdate["s{$tempIndex}amount"] = $tempPrice;
											for($i=1; $i<=5; $i++){
												if($tempIndex == $i){ $tempSupplierUpdate["s{$i}isawarded"] = 1; }
												else{ $tempSupplierUpdate["s{$i}isawarded"] = 0; }
											}
											$tempSupplierUpdate["s{$tempIndex}currency"] = $tempCurrency;
											$tempSupplierUpdate["updated_by"] = $employeeId;
											$tempSupplierUpdate["updated_at"] = date("Y-m-d H:i:s");

											$updateAwarded = $this->db->update($this->tableItemSupplier, $tempSupplierUpdate, array("id"=>$value->itemsupplier_id));
											if($updateAwarded && $this->db->affected_rows() > 0){
												$this->db->from($this->tableItemSupplierMeta);
												$this->db->where("meta_id", $value->itemsupplier_id);
												$this->db->like("meta_field", "selected_brand", "both");
												$queryMeta = $this->db->get();
												if($queryMeta->num_rows() == 1){
													$queryMetaRow = $queryMeta->row();
													$arrMetaData = unserialize($queryMetaRow->meta_value);
													$tempBrand = $arrMetaData["awarded"]["brand"];
													$arrMetaData["awarded"]["amount"] = $tempPrice; 
													$arrMetaData["awarded"]["currency"] = $tempCurrency;
													$arrMetaData["list"] = array();
													$arrMetaData["list"]["brand"] = $tempBrand;
													$arrMetaData["list"]["amount"] = $tempPrice;
													$arrMetaData["list"]["currency"] = $tempCurrency;
													$arrMetaData = serialize($arrMetaData);
													
													$updatedMetaData = $this->db->update($this->tableItemSupplierMeta, 
														array("meta_field"=>"s{$tempIndex}selected_brand", "meta_value"=>$arrMetaData), 
														array("id"=>$queryMetaRow->id));
													if($updatedMetaData && $this->db->affected_rows() > 0){
														$tempMetax = array("s{$tempIndex}brand", "s{$tempIndex}amount", "s{$tempIndex}currency");
														$tempMetaValue = array($tempBrand, $tempPrice, $tempCurrency);
														foreach ($tempMetax as $key => $value) {
															$qMeta = $this->db->get_where($this->tableItemSupplierMeta, 
															array("meta_id"=>$queryMetaRow->meta_id, "meta_field"=>$value));
															if($qMeta->num_rows() == 1){
																$tempRowx = $qMeta->row();
																$this->db->update($this->tableItemSupplierMeta, array("meta_value"=>serialize($tempMetaValue[$key])), array("id"=>$tempRowx->id));
															}else{
																$this->db->insert($this->tableItemSupplierMeta, array("meta_field"=>$value, "meta_value"=>serialize($tempMetaValue[$key])));
															}
														}
													}
												}

												$mrsBody = $this->db->update($this->tableMrsBody, array("edited_qty"=>$tempQty));
												if($mrsBody && $this->db->affected_rows() > 0){
													$tempUpdateBody = $this->db->update($this->tableBody, $tempData, $tempWhere);
													if($tempUpdateBody && $this->db->affected_rows() > 0){
														$tempDataItems = array();
														$tempDataItems["parent_id"] = $parentId;
														$tempDataItems["prbody_id"] = $queryPrItemRow->id;
														$tempDataItems["qty"] = $queryPrItemRow->qty;
														$tempDataItems["price"] = $queryPrItemRow->price;
														$tempDataItems["current_qty"] = $tempQty;
														$tempDataItems["current_price"] = $tempPrice;
														$tempDataItems["current_currency"] = $tempCurrency;
														$this->db->insert($this->tablePrUpdateItems, $tempDataItems);
													}
												}
											}
										}
									}
								}
							}
						}
	
						$resultset["response"] = true;
						$resultset["data"] = $row;
					}else{
						$resultset["response"] = false;
					}
				}else{
					$resultset["response"] = false;
				}
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function updateTempField(){
		$resultset = array();
		$post = $this->input->post();
		if(isset($post["id"], $post["field"], $post["value"]) && $post["id"] && $post["field"]){
			$updated = $this->db->update($this->tableTemp, array($post["field"] => $post["value"]), array("id"=>$post["id"]));
			if($updated && $this->db->affected_rows() > 0){
				$resultset["response"] = true;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function updatePrStatus(){
		$resultset = array();
		$post = $this->input->post();
		$ctr = 0;
		$tempStatus = (isset($post["pr_status"]) && $post["pr_status"])? $post["pr_status"]: "";
		$tempRemarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
		if(isset($post["selected"]) && $post["selected"]){
			$session = $this->session->userdata('logged_in');
			$tempIds = explode(",", $post["selected"]);
			if($tempIds && count($tempIds) > 0){
				if($tempStatus){
					foreach($tempIds as $kk => $vv){
						$tempQ = $this->db->get_where($this->table, array("id"=>$vv, "pr_status"=>"PO For Approval"));
						if($tempQ->num_rows() == 1){
							$tempRow = $tempQ->row();
							$tempData = array();
							$tempData["pr_status"] = $tempStatus;
							$tempData["remarks"] = $tempRemarks;
							$tempData["approved_by"] = $session["emp_id"];
							$tempData["approved_dt"] = date("Y-m-d");

							$updatedPR = $this->db->update($this->table, $tempData, array("id"=>$tempRow->id));
							if($updatedPR && $this->db->affected_rows() > 0){
								$_tempData = array();
								$_tempData["itemstatus"] = $tempStatus;
								$_tempData["remarks"] = $tempRemarks;
								$updatePrBody = $this->db->update($this->tableBody, $_tempData, array("pr_id"=>$tempRow->id, "itemstatus"=>"PO For Approval"));
								if($updatePrBody && $this->db->affected_rows() > 0){
									$queryTemp = $this->db->get_where($this->tableBody, array("pr_id"=>$tempRow->id, "itemstatus"=>$tempStatus));
									if($queryTemp->num_rows() > 0){
										foreach ($queryTemp->result() as $ii => $vv) {
											$tempWherex = array("id"=>$vv->mrsbody_id);
											$tempDatax = array("itemStatus"=>$tempStatus);
											$this->db->update($this->tableMrsBody, $tempDatax, $tempWherex);
										}
									}
								}
								$ctr++;
							}
						}
					}
				}
			}
		}

		if($ctr > 0){
			$resultset["response"] = true;
			$resultset["toastr_msg"] = "Mass approval with `{$tempStatus}` status has been made.";
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	function undoDone(){
		$result = array();
		$get = $this->input->post();

		$data = array(
			'pr_status' => 'Approved PO',
			'undo_done_po' => $get['remarks']
		);

		$this->db->where("id", $get['id']);
		$query = $this->db->update('gccmrs.pr_head', $data);

		if($query){
			$_data = array(
				'itemstatus' => 'Approved PO'
			);

			$this->db->where("pr_id", $get['id']);
			$this->db->where('itemstatus', 'Done PO');
			$this->db->update('gccmrs.pr_body2', $_data);

			$result['state'] = true;
			$this->core_layout->po_logs($get['id'], 'Successfully undo PO', 'undo', 'undo PO');
		}else{
			$result['state'] = false;
			$this->core_layout->po_logs($get['id'], 'Failed to undo PO', 'undo', 'undo PO');
		}

		return $result;
	}

	function checkHasPOforApproval($id){
		$this->db->from('gccmrs.pr_head as a');
		$this->db->join('gccmrs.pr_body2 as b', "b.pr_id = a.id", 'left');
		$this->db->where('a.id', $id);
		$this->db->group_start();
		$this->db->where('b.itemstatus', 'PO For Approval');
		$this->db->or_where('b.itemstatus', 'PR For Approval');
		$this->db->group_end();
		$query = $this->db->get();
	
		if($query->num_rows() > 0){
			return true;
		}else{
			return false;
		}
	}
}