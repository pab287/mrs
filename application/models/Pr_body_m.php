<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Pr_body_m extends CI_Model {
	protected $table = 'pr_body2';
	protected $column = array('id','department_desc','department_code');
	protected $order = array('id' => 'department_desc');

	public function __construct(){
		parent::__construct();
		$this->load->database();
		$this->load->model('Mrs_m','mrs_model');
		$this->load->model('Pr_head_m', 'prheadtbl');
		$this->load->model('Suppliers_m', 'adm_supplier');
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

	function view_hold_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemstatus','Hold');	
		$this->db->order_by('id','desc');	
		$query = $this->db->get(); 
		return $query->result();
	}	

	function view_disapproved_items()
	{
		$this->db->from($this->table);
		$this->db->where('itemstatus','Disapproved');	
		$this->db->order_by('id','desc');	
		$query = $this->db->get(); 
		return $query->result();
	}

	function get_datatables()
	{
		$query = $this->db->query('SELECT * FROM pr_body ORDER BY id ASC'); //$this->db->get();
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

	public function send_for_po($id)
	{
		$this->db->from($this->table);
		//$this->db->where('pr_status','Approved PR item');
		$this->db->where('pr_id',$id);
		$this->db->where('pr_status',"PENDING PO");
		$query = $this->db->get();
		return $query->result();
	}

	public function get_pr_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('pr_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_itemsupplier_id($id)
	{
		$this->db->from('itemsupplier');
		$this->db->where('id',$id);
		$query = $this->db->get();
		return $query->row();
	}

	public function get_mrsbody_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('pr_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_last_record($id)
	{
		$this->db->from($this->table);
		$this->db->order_by('id','desc');
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_pr_head_id($id)
	{
		/*** $this->db->from($this->table); ***/
		$this->db->select("a.*, b.description as item_description, b.uom as item_unit, IF(b.edited_qty > 0, b.edited_qty, requested_qty) as item_qty, c.mrscontrolno, c.id as mrshead_id");
		$this->db->from("pr_body2 a");
		$this->db->join("mrsdetails b", "b.id = a.mrsbody_id");
		$this->db->join("mrshead c", "c.id = b.mrshead_id");
		/*** $this->db->where('pr_status','PENDING PR'); ***/
		$this->db->where('a.pr_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	function get_awarded_items($id)
	{
		$this->db->from('pr_body2');
		$this->db->where('mrsbody_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_pr_id($id)
	{
		$this->db->distinct();
		$this->db->select('mrsbody_id, mrsno, itemsupplier_id'); 
		$this->db->from($this->table);
		$this->db->where('pr_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_by_po_head_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('pr_status','PENDING PO');
		$this->db->where('pr_id',$id);
		$query = $this->db->get();
		return $query->result();
	}

	public function get_approved_pr($id=null, $itemStatus=null)
	{
		$this->db->select("a.*, b.description as item_description, b.uom as item_unit, b.specs");
		$this->db->from('pr_body2 a');
		$this->db->join("mrsdetails b", "b.id = a.mrsbody_id");
		if($id){ $this->db->where('a.pr_id',$id); }
		if($itemStatus){ $this->db->where("a.itemstatus", $itemStatus); }
		$query = $this->db->get();
		return $query->result();
	}

	public function resend_pr($id)
	{
		$this->db->select("a.*, b.description as item_description, b.uom as item_unit");
		$this->db->from('pr_body2 a');
		$this->db->join("mrsdetails b", "b.id = a.mrsbody_id");
		$this->db->where('a.pr_id',$id);
		$this->db->group_start();
		$this->db->where('a.itemstatus','PR For Approval');
		$this->db->or_where('a.itemstatus','PO For Approval');
		$this->db->group_end();
		
		$query = $this->db->get();
		return $query->result();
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

	public function save2($data)
	{
		$this->db->insert('pr_body2', $data);
		return $this->db->insert_id();
	}

	public function update2($where, $data)
	{
		$this->db->update('pr_body2', $data, $where);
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

	function get_items_for_pr($id)
	{
		$this->db->distinct();
		$this->db->select('p.code,p.item,p.brand,p.price,p.qty'); 
		$this->db->from('pr_body p');
		//$this->db->join('mrsdetails m', 'c.mrsbody_id = m.id', 'full');
		$this->db->where('p.pr_id',$id);
		$query = $this->db->get(); 
		return $query->result();
	}

	public function update_qty_history($where, $data)
	{
		$userId = $this->core_layout->getUserId();

		$query = $this->db->update('prhistory', $data, $where);
		$po_head_id = $this->getPOHeadID($data['prbody']);

		if($query){
			$this->core_layout->po_logs($po_head_id->pr_id, "Successfully updated received item `$po_head_id->item` with Itemcode of `$po_head_id->code`", 'update', 'receive PO');
		}else{
			$this->core_layout->po_logs($po_head_id, "failed to update receive item `$po_head_id->item` with Itemcode of `$po_head_id->code`", 'update', 'receive PO');
		}

		return $this->db->affected_rows();
	}

	public function save_qty_history($data, $status, $qty)
	{	
		// $this->db->insert('prhistory', $data);
		// return $this->db->insert_id();
		$query = $this->db->insert('prhistory', $data);
		$po_head_id = $this->getPOHeadID($data['prbody']);

		$_status = $status == 'Complete' ? 'recieved item' : 'Partially recieved item';
		if($query){
			$this->core_layout->po_logs($po_head_id->pr_id, "Successfully {$_status} `$po_head_id->item` with Itemcode of `$po_head_id->code` with quantity of `$qty`", 'insert', 'receive PO');
		}else{
			$this->core_layout->po_logs($po_head_id->pr_id, "failed to {$_status} `$po_head_id->item` with Itemcode of `$po_head_id->code` with quantity of `$qty`", 'insert', 'receive PO');
		}

		return $this->db->insert_id();
	}
	
	/***** new code 090318 *****/
	public function updatePrListItems_oldcode_061919(){
		$post = $this->input->post();
		$resultset = array();
		if(isset($post["pr_id"], $post["qty"]) && ($post["pr_id"] && $post["qty"])){
			$ids = (isset($post["pr_id"]) && $post["pr_id"])? $post["pr_id"]: array();
			$qty = (isset($post["qty"]) && $post["qty"])? $post["qty"]: array();
			
			foreach($ids as $index => $cId){
				$cQty = $qty[$index];
				$data = array();
				$data["qty"] = intval($cQty);
				
				$where = array();
				$where["id"] = $cId;
				
				$updatePrBody = $this->db->update("gccmrs.pr_body2", $data, $where);
			}
			
			$resultset["response"] = true;
		}else{
			$resultset["response"] = false;
		}
		
		return $resultset;
	}
	
	public function updatePrListItems(){
		$post = $this->input->post();
		$resultset = array();
		$updateCode = "";
		$userId = $this->core_layout->getUserId();
		
		if(isset($post["id"], $post["pr_id"], $post["qty"]) && ($post["pr_id"] && $post["qty"] && $post["id"])){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$countUpdates = 0;
			$editedPr = false;
			$editedContent = (isset($post["edited_content"]) && $post["edited_content"] == "true")? true: false;
			
			$ids = (isset($post["pr_id"]) && $post["pr_id"])? $post["pr_id"]: array();
			$qty = (isset($post["qty"]) && $post["qty"])? $post["qty"]: array();
			$item_status = (isset($post["item_status"]) && $post["item_status"])? $post["item_status"]: array();
			$item_remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: array();
			$item_recanvass_qty = (isset($post["recanvass_qty"]) && $post["recanvass_qty"]) ? $post['recanvass_qty'] : array();
			$item_isOther = (isset($post["isOther"]) && $post["isOther"]) ? $post['isOther'] : array();

			$cancelCount = 0;
			
			foreach($ids as $index => $cId){
				$_isOther = (isset($item_isOther[$index]) && $item_isOther[$index] == 1) ? $item_isOther[$index] : 0;
				if($_isOther == 1){
					$requested_qty = (isset($qty[$index]) && $qty[$index])? str_replace(",","",$qty[$index]): 0;
					$_cQty = (isset($item_recanvass_qty[$index]) && $item_recanvass_qty[$index])? str_replace(",","",$item_recanvass_qty[$index]): 0;
					$cQty = str_replace(",","",$requested_qty - $_cQty);
					$_ItemStatus = ($requested_qty - $_cQty == 0) ? $item_status[$index] : "PO For Approval";

					$prbody_ = $this->db->get_where("gccmrs.pr_body2", array('id' => $cId))->row_array();
					$mrsdetails_duplicate = $this->db->get_where("gccmrs.mrsdetails", array('id' => $prbody_['mrsbody_id']))->row_array();
					$itemSupplier_duplicate = $this->db->get_where("gccmrs.itemsupplier", array('mrsdetailid' => $prbody_['mrsbody_id']))->row_array();
					$itemMeta_duplicate = $this->db->get_where("gccmrs.itemsupplier_meta", array('meta_id' => $itemSupplier_duplicate['id']))->result_array();

					unset($mrsdetails_duplicate['id']);
					$mrsdetails_duplicate['itemStatus'] = 'FOR CANVASSING';
					$mrsdetails_duplicate['requested_qty'] = $_cQty;
					$mrsdetails_duplicate['edited_qty'] = $_cQty;
					$mrsdetails_duplicate['is_cloned'] = 1;

					$mrsdetail_ = $this->db->insert("gccmrs.mrsdetails", $mrsdetails_duplicate);
					if($mrsdetail_){
						unset($itemSupplier_duplicate['id']);
						unset($itemSupplier_duplicate['created_at']);
						unset($itemSupplier_duplicate['updated_at']);
						unset($itemSupplier_duplicate['prno']);
						$itemSupplier_duplicate['status'] = 'FOR CANVASSING';

						$mrsId_ = $this->db->insert_id();
						$itemSupplier_duplicate['mrsdetailid'] = $mrsId_;
						$itemSupplier_duplicate['created_by'] = $mrsId_;

						$mrsItemSupplier_ = $this->db->insert("gccmrs.itemsupplier", $itemSupplier_duplicate);

						if($mrsItemSupplier_){
							$itemSupplier_ = $this->db->insert_id();

							foreach($itemMeta_duplicate as $meta){
									unset($meta['id']);
                                    $meta['meta_id'] = $itemSupplier_;
                                    $this->db->insert("itemsupplier_meta", $meta);
							}
						}
						$msg = "Successfully Recanvassed Item with MRS number `{$prbody_['mrsno']}` with a quantity of `{$_cQty}` from the requested qty of `{$requested_qty}` and a status of Recanvassed PO";
						$this->core_layout->po_logs($id, $msg, 'update', 'Recanvassed PO');
					}

				}else{
					$cQty = (isset($qty[$index]) && $qty[$index])? str_replace(",","",$qty[$index]): 0;
					$_ItemStatus = (isset($item_status[$index]) && $item_status[$index])? $item_status[$index]: "PO For Approval";
				}

				$_ItemRemarks = (isset($item_remarks[$index]) && $item_remarks[$index])? $item_remarks[$index]: "";
				
				$data = array();
				$data["qty"] = floatval($cQty);
				
				$data["itemStatus"] = $_ItemStatus;
				if($_ItemRemarks){
					$data["remarks"] = $_ItemRemarks;					
				}
				
				$where = array();
				$where["id"] = $cId;
				
				$qq = $this->db->get_where("gccmrs.pr_body2", $where);
				$currentQty = 0;
				$requestedQty = 0;
				$mrsBody = 0;
				if($qq->num_rows() == 1){
					$currentQty = $qq->row()->qty;
					$mrsBody = $qq->row()->mrsbody_id;
										
					$mrsBodyItem = $this->db->get_where("gccmrs.mrsdetails", array("id"=>$mrsBody));
					if($mrsBodyItem->num_rows() == 1){	
						$requestedQty = $mrsBodyItem->row()->requested_qty;
					}
				}
				
				
				$updatePrBody = $this->db->update("gccmrs.pr_body2", $data, $where);
				if($updatePrBody){
					$updateCode = md5(date("YmdHis"));
					
					$arrData = array();
					$arrData["body_id"] = $cId;
					$arrData["edited_qty"] = floatval($cQty);
					$arrData["current_qty"] = floatval($currentQty);
					$arrData["requested_qty"] = floatval($requestedQty);
					$arrData["update_code"] = $updateCode;
					
					$insertedQty = $this->updatePrQty($mrsBody, $arrData);
					if($insertedQty){
						if($_ItemStatus == "Recanvassed PO"){
							$updateRecanvass = $this->updateRecanvassPrItems($cId, $cQty);
							if($updateRecanvass){ $editedPr = true; }
						}else if($_ItemStatus == "Cancelled PO"){
							$updateCancelled = $this->updateCancelledPrItems($cId);	
							if($updateCancelled){ $editedPr = true; $cancelCount++; }
						}						
					}
					
					$this->updatePrRemarks($cId, $_ItemRemarks, $_ItemStatus, $updateCode);
					$this->core_layout->po_logs($id, "Successfully updated Purchased Order item with MRS number `{$qq->row()->mrsno}` and a status of `{$_ItemStatus}`", 'update', $_ItemStatus);
					$countUpdates++;
				}
			}
			
			/***
			if($cancelCount > 0 && $cancelCount == count($ids)){
				$disapproved = $this->updateDisapprovedPr($id);
			}
			***/
			
			if($countUpdates > 0 && ($editedPr || $editedContent)){
				$this->updatePrStatus($id);
				$this->sendEditedPrEmailTemplate($id, $updateCode);
				$resultset["response"] = true;
			}else{				
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "No changes has been made!";
			}
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "No data found!";
		}
		
		return $resultset;
	}
	
	function updatePrStatus($id=null){
		$query = $this->db->get_where("gccmrs.pr_body2", array("pr_id"=>$id));
		if($query->num_rows() > 0){
			$pendingCount = 0;
			$recanvassCount = 0;
			$cancelledCount = 0;
			
			foreach($query->result() as $rs){
				// if($rs->itemstatus == "PR For Approval"){ $pendingCount++; }
				if($rs->itemstatus == "PO For Approval"){ $pendingCount++; }
				if($rs->itemstatus == "Recanvassed PO"){ $recanvassCount++; }
				if($rs->itemstatus == "Cancelled PO"){ $cancelledCount++; }
			}
			
			if($pendingCount > 0){
				$this->db->update("gccmrs.pr_head", array("pr_status"=>"PO For Approval"), array("id"=>$id));				
			}else{
				if($recanvassCount > 0){
					$itemCount = $query->num_rows();
					if($itemCount == $recanvassCount && $pendingCount == 0){
						$this->db->update("gccmrs.pr_head", array("pr_status"=>"Recanvassed PO"), array("id"=>$id));
					}
				}
				
				if($cancelledCount > 0){
					$itemCount = $query->num_rows();
					if($itemCount == $cancelledCount && $pendingCount == 0){
						$this->db->update("gccmrs.pr_head", array("pr_status"=>"Cancelled PO"), array("id"=>$id));
					}
				}				
			}
			
		}
	}
	
	function updatePrQty($mrsBody=null, $arrData = array()){
		if($mrsBody && $arrData){
			$userLogged = $this->core_layout->getUserLoggedIn();
			$arrData["user_id"] = $userLogged["employee_id"];
			
			$editedQty = (isset($arrData["edited_qty"]) && $arrData["edited_qty"])? $arrData["edited_qty"]: 0;
			$updateItem = $this->db->update("gccmrs.mrsdetails", array("edited_qty"=>$editedQty), array("id"=>$mrsBody));
			if($updateItem){
				$added = $this->db->insert("gccmrs.pr_updated_qty", $arrData);
				if($added){ return true; }
				else{ return false; }		
			}else{ return false; }
		}else{ return false; }
	}
	
	function updateDisapprovedPr($prId=null){
		if($prId){
			$where = array();
			$where["id"] = $prId;
			
			$data = array();
			$data["pr_status"] = "Disapproved PR";
			
			$update = $this->db->update("gccmrs.pr_head", $data, $where);
			if($update){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	function updatePrRemarks($bodyId=null, $remarks=null, $itemStatus="PO For Approval", $updateCode=null){
		if($bodyId && $remarks){
			$user = $this->core_layout->getUserLoggedIn();
			$data = array();
			$data["body_id"] = $bodyId;
			$data["remarks"] = $remarks;
			$data["item_status"] = $itemStatus;
			$data["user_id"] = (isset($user["employee_id"]) && $user["employee_id"])? $user["employee_id"]: 0;
			if($updateCode){ $data["update_code"] = $updateCode; }
			
			$added = $this->db->insert("gccmrs.pr_item_remarks", $data);
			if($added){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	public function updateCancelledPrItems($id=null){
		if($id){
			$updateCount = 0;
			$prBody = $this->db->get_where("gccmrs.pr_body2", array("id"=>$id));
			if($prBody->num_rows() > 0){
				$row = $prBody->row();
				if($row){
					$itemSupplierUpdate = $this->db->update("gccmrs.itemsupplier", array("status"=>"Cancelled PO"), array("id"=>$row->itemsupplier_id));
					if($itemSupplierUpdate){ $updateCount++; }
					$mrsBodyUpdate = $this->db->update("gccmrs.mrsdetails", array("itemStatus"=>"Cancelled PO"), array("id"=>$row->mrsbody_id));
					if($mrsBodyUpdate){ $updateCount++; }
				}
				if($updateCount > 0){
					return true;
				}else{
					return false;
				}
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	public function updateRecanvassPrItems($id=null){
		if($id){
			$updateCount = 0;
			$prBody = $this->db->get_where("gccmrs.pr_body2", array("id"=>$id));
			if($prBody->num_rows() == 1){
				$row = $prBody->row();
				if($row){
					$itemData = array();
					$itemData["itemStatus"] = "FOR CANVASSING";
					
					$itemSupplierUpdate = $this->db->update("gccmrs.itemsupplier", array("status"=>"FOR CANVASSING"), array("id"=>$row->itemsupplier_id));
					if($itemSupplierUpdate){
						$updateCount++;
					}
					$mrsBodyUpdate = $this->db->update("gccmrs.mrsdetails", $itemData, array("id"=>$row->mrsbody_id));
					if($mrsBodyUpdate){ $updateCount++; }
				}
				if($updateCount > 0){
					return true;
				}else{
					return false;
				}
			}else{
				return false;
			}
		}else{
			return false;
		}
	}
	
	public function sendEditedPrEmailTemplate($id = null, $updateCode = null){
		if($id){
			$getMrsDet = $this->prheadtbl->get_by_id($id); 
			$getMrsDetails = $this->prbodytbl->get_approved_pr($id);
			if($getMrsDetails){
				// original source code
				// $prno = $getMrsDet->prno;
				
				// $ndata = array();
                // $ndata['id'] = $id;
                // $ndata['pass_id'] = $id;
                // $ndata['item_detail'] = $getMrsDetails;
                // $ndata['mrs_detail'] = $getMrsDet;
				// $ndata["mrs_data"] = $this->mrs_model;
				// $ndata["update_code"] = $updateCode;
				
				// $module = "mrs_pr_process";
				
				// $email_title = "Procurement System | {$prno}";
				// $tempSubject = "Changes has been made | {$prno}";
                // $subject = $tempSubject;
				
				// $content = "";
                // $content .= $this->load->view("templates/email-edited_pr_template", $ndata, true);
				
				// $overrideMailer = array();
                // $overrideMailer["email_user"] = "procureaide@gmail.com";
				// $overrideMailer["email_pass"] = "user!234";
				
				// $sections = array();
				// $projectData = $this->adm_supplier->getPurchaseRequestProjectSection($id);
				// if($projectData){
				// 	foreach ($projectData as $key => $value) {
				// 		if(isset($value->section) && $value->section){
				// 			$sections[] = strtoupper($value->section);
				// 		}
				// 	}
				// }

				// $hasSection = false;
				// if(in_array("DPWH", $sections) || in_array("ASPHALT PLANT", $sections) || in_array("CONCRETE BATCHING PLANT", $sections)){ $hasSection = true; }

				// if(isset($getMrsDet->company) && strtoupper($getMrsDet->company) == "HWC" && $hasSection == true){
				// 	$module = "mrs_pr_asphalt_dpwh_process";
				// }
				// /*** $overrideMailer["send_bcc"] = array("jp01@gccph.com", "qmsassistant@gccph.com", "june1987paul@gmail.com"); ***/
				// /*** $overrideMailer["send_bcc"] = array("jonalieemaquilan@gmail.com"); ***/

                // $sent_mail = $this->core_layout->send_email($module, $email_title, $subject, $content, $overrideMailer);

                // if($sent_mail){ return true; }
				// else{ return false; }
				// original source code

				// temp
				return true;
				// temp
			}else{ return false; }
		}else{ return false; }
	}
	
	public function getPrList(){
		$post = $this->input->post();
		$resultset = array();
		if(isset($post["id"]) && $post["id"]){
			$arrData = array();
			$arrData["prId"] = $post["id"];
			$html = $this->load->view("purchase_request/table/pr_edit", $arrData, true);
			$resultset["html"] = $html;
			$resultset["response"] = true;
		}else{
			$resultset["response"] = false;
		}
		
		return $resultset;
	}
	
	public function cancelPrItems(){
		$post = $this->input->post();
		$resultset = array();
		
		$emailSent = false;
		if(isset($post["id"], $post["pr_id"]) && $post["id"] && $post["pr_id"]){
			$prId = $post["pr_id"];
			$itemStatus = "Cancelled PR";
			$remarks = $post["remarks"];
			
			foreach($post["id"] as $id){
				$prBody = $this->db->get_where("gccmrs.pr_body2", array("id"=>$id));
				if($prBody->num_rows() > 0){
					$row = $prBody->row_array();
					if($row){
						$updatePrBody = $this->db->update("gccmrs.pr_body2", array("itemstatus"=>$itemStatus, "remarks"=>$remarks), array("id"=>$row["id"]));
						if($updatePrBody){
							$itemSupplierUpdate = $this->db->update("gccmrs.itemsupplier", array("status"=>"Cancelled PO"), array("id"=>$row["itemsupplier_id"]));
							$mrsBodyUpdate = $this->db->update("gccmrs.mrsdetails", array("itemStatus"=>"Cancelled PO"), array("id"=>$row["mrsbody_id"]));
						}
						
						if($remarks){
							$supplierId = $row["itemsupplier_id"];
							$ssData = $this->db->get_where("gccmrs.itemsupplier", array("id"=>$supplierId));
							if($ssData->num_rows() == 1){
								$ssRow = $ssData->row_array();
								$dataUpdate = array();
								for($i=1; $i<=5; $i++):
									if($ssRow["s{$i}isawarded"] == 1){
										$dataUpdate["s{$i}remarks"] = $remarks;
									}
								endfor;
								
								if($dataUpdate){
									$itemSupplierRemarks = $this->db->update("gccmrs.itemsupplier", $dataUpdate, array("id"=>$supplierId));
									$this->core_layout->po_logs($prId, 'Successfully cancelled requested item', 'update', 'Cancel Item');
								}
							}
						}
					}
				}
			}
			
			$prHead = $this->db->get_where("gccmrs.pr_head", array("id"=>$prId));
			if($prHead->num_rows() == 1){
				$row = $prHead->row_array();
				if($row){
					$postData = array();
					$postData["id"] = $row["id"];
					$postData["pr_no"] = $row["prno"];
					$postData["status"] = $itemStatus;
					$postData["remarks"] = $remarks;
					
					// $sentx = $this->sendEmailTemplate($postData);
					// if($sentx){
					// 	$emailSent = true;
					// }
				}
			}
			
			$resultset["response"] = true;
		}else{
			$resultset["response"] = false;
		}
		$resultset["email_sent"] = $emailSent;
		
		return $resultset;
	}
	public function recanvassPrItems(){
		$post = $this->input->post();
		$resultset = array();
		
		$emailSent = false;
		if(isset($post["id"], $post["pr_id"]) && $post["id"] && $post["pr_id"]){
			$prId = $post["pr_id"];
			$itemStatus = "Recanvassed PO";
			$remarks = $post["remarks"];
			
			foreach($post["id"] as $id){
				$prBody = $this->db->get_where("gccmrs.pr_body2", array("id"=>$id));
				if($prBody->num_rows() > 0){
					$row = $prBody->row_array();
					if($row){
						$updatePrBody = $this->db->update("gccmrs.pr_body2", array("itemstatus"=>$itemStatus, "remarks"=>$remarks), array("id"=>$row["id"]));
						if($updatePrBody){
							$itemSupplierUpdate = $this->db->update("gccmrs.itemsupplier", array("status"=>"FOR CANVASSING"), array("id"=>$row["itemsupplier_id"]));
							$mrsBodyUpdate = $this->db->update("gccmrs.mrsdetails", array("itemStatus"=>"FOR CANVASSING"), array("id"=>$row["mrsbody_id"]));
						}
						
						if($remarks){
							$supplierId = $row["itemsupplier_id"];
							$ssData = $this->db->get_where("gccmrs.itemsupplier", array("id"=>$supplierId));
							if($ssData->num_rows() == 1){
								$ssRow = $ssData->row_array();
								$dataUpdate = array();
								for($i=1; $i<=5; $i++):
									if($ssRow["s{$i}isawarded"] == 1){
										$dataUpdate["s{$i}remarks"] = $remarks;
									}
								endfor;
								
								if($dataUpdate){
									$itemSupplierRemarks = $this->db->update("gccmrs.itemsupplier", $dataUpdate, array("id"=>$supplierId));
									$this->core_layout->po_logs($prId, 'Successfully updated status of the requested item', 'update', 'Recanvass Item');
								}
							}
						}
					}
				}
			}
			
			$prHead = $this->db->get_where("gccmrs.pr_head", array("id"=>$prId));
			if($prHead->num_rows() == 1){
				$row = $prHead->row_array();
				if($row){
					$postData = array();
					$postData["id"] = $row["id"];
					$postData["pr_no"] = $row["prno"];
					$postData["status"] = $itemStatus;
					$postData["remarks"] = $remarks;
					
					// $sentx = $this->sendEmailTemplate($postData);
					// if($sentx){
					// 	$emailSent = true;
					// }
				}
			}
			
			$resultset["response"] = true;
		}else{
			$resultset["response"] = false;
		}
		$resultset["email_sent"] = $emailSent;
		
		return $resultset;
	}
	
	public function sendEmailTemplate($post = array()){
		if(isset($post['id'], $post['pr_no'], $post["status"]) && $post['id'] && $post['pr_no'] && $post["status"]){
			$id = $post["id"];
			$prno = $post["pr_no"];
			$itemStatus = (isset($post["status"]) && $post["status"])? $post["status"]: "";
			$remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
			
			$getMrsDet = $this->prheadtbl->get_by_id($id); 
			$getMrsDetails = $this->get_approved_pr($id, $itemStatus);
			
			$sections = array();
			$projectData = $this->adm_supplier->getPurchaseRequestProjectSection($id);
			if($projectData){
				foreach ($projectData as $key => $value) {
					if(isset($value->section) && $value->section){
						$sections[] = strtoupper($value->section);
					}
				}
			}

			$hasSection = false;
			if(in_array("DPWH", $sections) || in_array("ASPHALT PLANT", $sections) || in_array("CONCRETE BATCHING PLANT", $sections)){ $hasSection = true; }
			
			if($getMrsDetails){
				// original source code
                // $ndata = array();
                // $ndata['id'] = $id;
                // $ndata['pass_id'] = $id;
                // $ndata['item_detail'] = $getMrsDetails;
                // $ndata['mrs_detail'] = $getMrsDet;
                // $ndata['remarks'] = $remarks;
                // $ndata['item_status'] = $itemStatus;

                // $ndata["mrs_data"] = $this->test;

                // $module = "mrs_pr_process";
                // $email_title = "Procurement System | {$prno}";
				
				$tempSubject = "{$prno}";
				switch($itemStatus){
					case "Approved PR": $tempSubject .= " has been Approved"; break;					
					case "Disapproved PR": $tempSubject .= " has been Disapproved"; break;					
					case "Recanvassed PR": $tempSubject .= ", Items has been Recanvassed"; break;					
					case "Cancelled PR": $tempSubject .= ", Items has been Cancelled"; break;
					case "Approved PO": $tempSubject .= " has been Approved"; break;					
					case "Disapproved PO": $tempSubject .= " has been Disapproved"; break;					
					case "Recanvassed PO": $tempSubject .= ", Items has been Recanvassed"; break;					
					case "Cancelled PO": $tempSubject .= ", Items has been Cancelled"; break;
				}
				
                // $subject = $tempSubject;

                // $content = "";
                // $content .= $this->load->view("templates/email-pr_template", $ndata, true);

                // $overrideMailer = array();
                // $overrideMailer["email_user"] = "procureaide@gmail.com";
                // $overrideMailer["email_pass"] = "user!234";

				// if(isset($getMrsDet->company) && strtoupper($getMrsDet->company) == "HWC" && $hasSection == true){
				// 	$module = "mrs_pr_asphalt_dpwh_process";
				// 	/*** $overrideMailer["send_to"] = array("mbedang@gccph.com");
				// 	$overrideMailer["send_cc"] = array("esa@gccph.com", "busysanalyst@gccph.com", "canvasser03@gccph.com");
				// 	$overrideMailer["send_bcc"] = array("jp01@gccph.com", "qmsassistant@gccph.com", "june1987paul@gmail.com"); ***/
				// 	/*** $overrideMailer["send_to"] = array("jp01@gccph.com");
				// 	$overrideMailer["send_cc"] = array("jp03@gccph.com"); ***/ 
				// }

                // $sent_mail = $this->core_layout->send_email($module, $email_title, $subject, $content, $overrideMailer);

                // if($sent_mail){
                //     return true;
                // }else{
                //     return false;
                // }
				// original source code

				// temp
				return true;
				// temp
            }else{
                return false;
            }	
		}else{
			return false;
		}
	}
	
	public function sendEmailTemplate_121818($post = array()){
		if(isset($post['id'], $post['pr_no'], $post["status"]) && $post['id'] && $post['pr_no'] && $post["status"]){
			$id = $post["id"];
			$prno = $post["pr_no"];
			$itemStatus = (isset($post["status"]) && $post["status"])? $post["status"]: "";
			$remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
			
			$getMrsDet = $this->prheadtbl->get_by_id($id); 
			$getMrsDetails = $this->prbodytbl->get_approved_pr($id, $itemStatus);
			
			$ndata = array();
			$ndata['id'] = $id;
			$ndata['pass_id'] = $id;
			$ndata['item_detail'] = $getMrsDetails;
			$ndata['mrs_detail'] = $getMrsDet;
			$ndata['remarks'] = $remarks;
			$ndata['item_status'] = $itemStatus;
			
			$ndata["mrs_data"] = $this->test;
			
			$config = Array(
			   'protocol' => 'smtp',
			   'smtp_host' => 'ssl://smtp.googlemail.com',  
			   'smtp_port' => 465, 
			   'smtp_user' => 'procureaide@gmail.com',
			   'smtp_pass' => 'user!234',
			   'mailtype'  => 'html', 
			   'charset'   => 'iso-8859-1',
			   'wordwrap' => TRUE
			);
			
			$this->load->library('email', $config);
			$this->email->set_newline("\r\n");
			$this->email->from("procureaide@gccph.com", "Procurement System");
			
			$this->email->to("busysanalyst@gccph.com");
			$this->email->cc('jp01@gccph.com, julie.tolosa516@gmail.com, qmsassistant@gccph.com');
			
			/* $this->email->to("busysanalyst@gccph.com");
			$this->email->cc("qmsassistant@gccph.com"); */ 
			/*** $this->email->to("julie.tolosa516@gmail.com");
			$this->email->cc('procureaide@gmail.com, qmsassistant@gccph.com, julie.tolosa516@gmail.com'); ***/
			
			$subject = "PR No: {$prno}";
			$message = "";
			/* $message .= $this->load->view("templates/pr3", $ndata, true); */
			/* $message .= $this->load->view("templates/pr_template", $ndata, true); */
			$message .= $this->load->view("templates/email-pr_template", $ndata, true);
			$this->email->subject($subject);
			$this->email->message($message);
			$sent = $this->email->send();
			
			if($sent){
				return true;
			}else{
				return false;
			}	
		}else{
			return false;
		}
	}
	/***** new code 090318 *****/

	public function getPOHeadID($id){
		$this->db->where('id', $id);
		$this->db->from('pr_body2');
		$query = $this->db->get()->row();

		return $query;
	}

	function getActivityLog($id=null, $isPO = false){
		$resultset = array();
		if($id){
			$action = $isPO ? : "'action' => 'receive PO'";
			$tempDate = date('Y-m-d', strtotime('-7 days last sunday'));
			$this->db->order_by("created_at", "DESC");
			$query = $this->db->get_where("po_logs", array("po_id"=>$id, "created_at >="=>$tempDate, $action));
			if($query->num_rows() > 0){
				$tempRs = array();
				foreach($query->result() as $kk => $vv){
					// $vv->logged_time = $this->core_layout->getTimeAgo($vv->created_at);
					$vv->logged_time = date('M d, Y h:i A', strtotime($vv->created_at));
					$tempRs[$kk] = $vv;
				}
				$resultset["response"] = true;
				$resultset["count"] = $query->num_rows();
				$resultset["rows"] = $tempRs;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;
		}
		return $resultset;
	}

	public function sendTelegram($id){
		$prhead = $this->getPrHead($id);
		$prbody = $this->getPrBody($id);
		$mrshead = $this->getMrshead($id);

		if($prhead && $prbody){
			$telegram_msg = '';
			$status = $prbody->served_status == 'Complete' ? 'Recieved Item' : 'Partially Received Item';
			$telegram_msg .= '<b>MRS #</b>: '.strtoupper($prbody->mrsno).chr(10);
			$telegram_msg .= '<b>RS #</b>: '.strtoupper($prbody->rsno).chr(10);
			$telegram_msg .= '<b>PR #</b>: '.strtoupper($prhead->prno).chr(10);
			$telegram_msg .= '<b>QNE PO #</b>: '.strtoupper($prhead->qne_status).chr(10);
			$telegram_msg .= '<b>Supplier </b>: '.strtoupper($prhead->supplier).chr(10);
			$telegram_msg .= '<b>Item</b>: '.strtoupper($prbody->item).chr(10);
			$telegram_msg .= '<b>Itemcode</b>: '.strtoupper($prbody->code).chr(10);
			$telegram_msg .= '<b>Served Quantity</b>: '.strtoupper($prbody->served).chr(10);
			// $telegram_msg .= '<b>Quantity</b>: '.strtoupper($prbody->served).'/'.strtoupper(round($prbody->qty, 0)).chr(10);
			$telegram_msg .= '<b>Quantity</b>: '.strtoupper(round($prbody->qty, 0)).chr(10);
			$telegram_msg .= "<b>Status: </b>".strtoupper($prbody->served_status).chr(10);
			$telegram_msg .= "<b>Reference #: </b>".strtoupper($prbody->served_rr).chr(10);
			$telegram_msg .= "<b>Delivery Location: </b>".strtoupper($mrshead->delivery_location != 'other' ? $mrshead->delivery_location : $mrshead->other_location ).chr(10);
			$telegram_msg .= '<b>Requested By: </b>'.strtoupper($mrshead->prepared_by).chr(10);
			$telegram_msg .= '<b>Received Date: </b>'.date('F j, Y', strtotime($prbody->served_dt)).chr(10);
			$telegram_msg .= "<b>Received By: </b>".strtoupper($prbody->served_by).chr(10);
		}

		if($this->telegram_config_if_exist('Receiving Item', 'count') > 0){
			$this->telegram($telegram_msg);
		}

		return $telegram_msg;
	}

	public function telegram_config_if_exist($module, $data){
		$this->db->where("module",$module);
		$this->db->where('is_archived', 0);
		$telegram_details = $this->db->get("gccmrs.telegram_config");
		$details = $telegram_details->row();
		$count = $telegram_details->num_rows();
		if($data == 'count'){
			return $count;
		}else{
			return $details;
		}
	}

	public function telegram($msg){
		try {
			$data = $this->telegram_config_if_exist('Receiving Item', 'data');
			if($data){
				$telegrambot=$data->telegram_token_id;
				$telegramchatid= $data->chat_id;
				$url='https://api.telegram.org/bot'.$telegrambot.'/sendMessage';$data=array('chat_id'=>$telegramchatid,'text'=>$msg,'parse_mode'=>'html');
				$options=array('http'=>array('method'=>'POST','header'=>"Content-Type:application/x-www-form-urlencoded\r\n",'content'=>http_build_query($data),'ignore_errors'=>true),);
				$context=stream_context_create($options);
				$result=file_get_contents($url,false,$context);
				return $result;
			}else{
				return false;
			}
			
		} catch (Exception $e) {
			return false;
		}
	}

	public function getPrHead($id){
		$result = array();

		$this->db->select('a.*');
		$this->db->join($this->table.' b', 'b.pr_id = a.id', 'left');
		$this->db->from('gccmrs.pr_head a');
		$this->db->where('b.id', $id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$result = $query->row();
		}

		return $result;
	}

	public function getPrBody($id){
		$result = array();

		$this->db->select("a.*, CONCAT(c.lastname, ', ',c.firstname, ' ', c.middlename) AS served_by, CONCAT(d.lastname, ', ', d.firstname, ' ', d.middlename) AS _served_by");
		$this->db->join('gccmaster.tblusers b', 'b.id = a.served_by', 'LEFT');
		$this->db->join('gccmaster.tblemployees c', 'c.id = b.emp_id', 'LEFT');
		$this->db->join('gccmaster.tblemployees d', 'd.id = a.served_by', 'LEFT');
		$this->db->from($this->table.' a');
		$this->db->where('a.id', $id);
		$query = $this->db->get();

		if($query->num_rows() > 0){
			$result = $query->row();
		}

		return $result;
	}

	public function getMrshead($id){
		$result = array();
		$this->db->select('c.delivery_location, c.other_location, CONCAT(d.lastname, " ",d.firstname, " ", d.middlename) AS prepared_by');
		$this->db->join('gccmrs.mrsdetails b', 'b.id = a.mrsbody_id', 'left');
		$this->db->join('gccmrs.mrshead c', 'c.id = b.mrshead_id', 'left');
		$this->db->join('gccmaster.tblemployees d', 'd.id = c.prepared_by', 'LEFT');
		$this->db->from($this->table.' a');
		$this->db->where('a.id', $id);

		$query = $this->db->get();

		if($query->num_rows() > 0){
			$result = $query->row();
		}

		return $result;
	}
}