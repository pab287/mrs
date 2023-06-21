<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Canvassed_m extends CI_Model {
	protected $supplierTable = "gccmaster.suppliers";
	protected $itemSupplierTable = "gccmrs.itemsupplier";
	protected $requestLogTable = 'gccmrs.request_item_log';
	
	function __construct(){
		parent::__construct();
		 $this->load->model('Inventoryitems_m', 'items');
		 $this->load->model('itemsupplier_m', 'supplier_item');
	}
	function getCanvassedList(){
		$items = $this->getCanvassedItemList();
		$resultset = array();
		if($items){
			$resultset["data"] = $items;
		}else{
			$resultset["data"] = array();
		}
		return $resultset;
	}
	
	function getCanvassedItemList_old(){
		$post = $this->input->post();
		$resultset = array();
		$sqlQuery = "select h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr,h.purpose, h.purpose_reason, b.description, x.inventorycode, b.update_po_dt, b.requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, b.specs, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, format(i.s1amount, 2) as s1amount, format(i.s2amount, 2) as s2amount, format(i.s3amount, 2) as s3amount, 
			format(i.s4amount, 2) as s4amount, format(i.s5amount, 2) as s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, i.s1remarks, i.s2remarks, i.s3remarks, i.s4remarks, i.s5remarks, i.prno as item_pr, h.date_encoded
			from mrsdetails b 
			left join mrshead h on b.mrshead_id = h.id 
			left join itemsupplier i on i.mrsdetailid  = b.id 
			left join inventoryitems x on x.item_description like Concat('%', b.description, '%') ";
		
		if(isset($post["status"]) && $post["status"]){
			$sqlQuery .= " where b.itemStatus = '{$post["status"]}' ";
		}
		
		$sqlQuery .= "group by itemid, body_id, id order by date_encoded desc";
		
		
		$query = $this->db->query($sqlQuery);
		
		if($query->num_rows() > 0){
			$resultset["data"] = $query->result_array();
		}else{
			$resultset["data"] = array();
		}
		return $resultset;
	}
	
	function getCanvassedModal(){
		$post = $this->input->post();
		$resultset = array();
		$arrData = array();
		
		$sqlQuery = "select h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr, h.purpose, h.purpose_reason, b.description, x.inventorycode, b.update_po_dt, 
			FORMAT(IF(b.edited_qty = 0, b.requested_qty, b.edited_qty), 2) as requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, b.specs, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, format(i.s1amount, 2) as s1amount, format(i.s2amount, 2) as s2amount, format(i.s3amount, 2) as s3amount, 
			format(i.s4amount, 2) as s4amount, format(i.s5amount, 2) as s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, i.s1remarks, i.s2remarks, i.s3remarks, i.s4remarks, i.s5remarks, i.prno as item_pr, h.date_encoded
			from mrsdetails b 
			left join mrshead h on b.mrshead_id = h.id 
			left join itemsupplier i on i.mrsdetailid  = b.id 
			left join inventoryitems x on x.item_description like Concat('%', b.description, '%') ";
			
		if(isset($post) && $post){
			$id = (isset($post["id"]) && $post["id"])? $post["id"]: 0;
			$bodyId = (isset($post["body_id"]) && $post["body_id"])? $post["body_id"]: 0;
			$itemId = (isset($post["item_id"]) && $post["item_id"])? $post["item_id"]: 0;
			$supplierIndex = (isset($post["supplier_index"]) && $post["supplier_index"])? $post["supplier_index"]: 0;
			$isPage = (isset($post["is_page"]) && $post["is_page"])? $post["is_page"]: "pending";
			$arrData["post_data"]["id"] = $id;
			$arrData["post_data"]["body_id"] = $bodyId;
			$arrData["post_data"]["item_id"] = $itemId;
			$arrData["post_data"]["supplier_index"] = $supplierIndex;
			$arrData["post_data"]["is_page"] = $isPage;
			$arrData["post_data"]["supplier_count"] = (isset($post["count"])) ? $post['count'] : 0;
			
			if($itemId){
				$sqlQuery .= "WHERE b.id = '{$bodyId}' AND h.id = '{$id}' AND i.id = '{$itemId}'";				
			}else{
				$sqlQuery .= "WHERE b.id = '{$bodyId}' AND h.id = '{$id}'";
			}
		}
		
		$query = $this->db->query($sqlQuery);
		if($query->num_rows() > 0){
			$row = $query->row_array();

			$sIndex = (isset($post["supplier_index"]) && $post["supplier_index"])? $post["supplier_index"]: 0;
			$itemId = (isset($post["item_id"]) && $post["item_id"])? $post["item_id"]: 0;
			
			$prBodyId = $this->getPrDetails($row, $sIndex);
			if($prBodyId){
				$row["prbody_id"] = $prBodyId;
				$row["back_topr"] = true;
			}else{ $row["back_topr"] = false; }
			$arrData["row"] = $row;
			
			$arrData["meta"] = $this->getItemSupplierMeta($itemId); 
		}
		$arrData["supplier"] = $this->getSupplierList();
		$html = $this->load->view("canvass_sheet/modal_content/content", $arrData, true);
		$resultset["html"] = $html;
		
		return $resultset;
	}
	
	public function getItemSupplierMeta($metaId=null){ 
		$meta = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$metaId));
		$arrData = array();
		if($meta->num_rows() > 0){
			$result = $meta->result_array();
			foreach($result as $rs){
				$field = $rs["meta_field"];
				$value = $rs["meta_value"];
				$nvalue = (@unserialize($value) !== false)? unserialize($value): $value;
				
				$arrData[$field] = $nvalue;
			}
		}
		
		return $arrData;
	}
	
	private function getPrDetails($data=array(), $index=1){
		
		$where = array();
		$where["a.supplier"] = $data["s{$index}name"];
		
		if(isset($data["item_pr"]) && $data["item_pr"]){
			$where["a.prno"] = $data["item_pr"];			
		}else{
			$where["a.prno"] = $data["prno"];
		}
		$where["b.itemsupplier_id"] = $data["itemid"];
		$where["b.mrsbody_id"] = $data["body_id"];
		
		$this->db->select("b.id as prbody_id");
		$this->db->from("gccmrs.pr_head as a");
		$this->db->join("gccmrs.pr_body2 as b", "b.pr_id = a.id");
		$this->db->where($where);
		
		$this->db->group_start();
		$this->db->where("a.pr_status", "PO For Approval");
		$this->db->or_where("a.pr_status", "Recanvassed PO");
		$this->db->group_end();
		
		$query = $this->db->get();
		
		if($query->num_rows() == 1){
			$row = $query->row_array();
			return $row["prbody_id"];
		}else{
			return false;
		}
	}
	
	public function backToPrCanvass(){
		$post = $this->input->post();
		$resultset = array();
		if(isset($post["prbody_id"]) && $post["prbody_id"]){
			$qty = (isset($post["qty"]) && $post["qty"])? floatval($post["qty"]): 0;
			$unit = (isset($post["uom"]) && $post["uom"])? $post["uom"]: "";
			if($qty && $unit){
				$employeeId = $this->core_layout->getCurrentEmployeeId();
				$selectedIndex = (isset($post["selected_index"]) && $post["selected_index"])? $post["selected_index"]: 0;
				
	
				$brand = (isset($post["brand"][$selectedIndex]) && $post["brand"][$selectedIndex])? $post["brand"][$selectedIndex] : "";
				$currency = (isset($post["currency"][$selectedIndex]) && $post["currency"][$selectedIndex])? $post["currency"][$selectedIndex] : "php";
				$price = (isset($post["price"][$selectedIndex]) && $post["price"][$selectedIndex])? str_replace(",", "", $post["price"][$selectedIndex]) : 0;
				$price = floatval($price);
				
				$where = array();
				$where["id"] = $post["prbody_id"];
				$where["itemstatus"] = "Recanvassed PO";
				
				$data = array();
				$data["price"] = $price;
				$data["qty"] = $qty;
				$data["uom"] = $unit;
				$data["itemstatus"] = "PO For Approval";
				$update = $this->db->update("gccmrs.pr_body2", $data, $where);
				if($update){
					$sIndex = (isset($post["supplier_index"]) && $post["supplier_index"])? $post["supplier_index"]: 1;
					$ssIndex = "s{$sIndex}";
					
					$where2 = array();
					$where2["id"] = $post["itemsupplier_id"];
					$where2["status"] = "FOR CANVASSING";
					
					$data2 = array();
					$data2["status"] = "PO For Approval";
					$data2["s{$sIndex}qty"] = $qty;
					$data2["s{$sIndex}uom"] = $unit;
					$data2["s{$sIndex}comment"] = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
					$data2["s{$sIndex}amount"] = $price;
					$data2["s{$sIndex}isawarded"] = 1;
	
					$this->db->update("gccmrs.itemsupplier", $data2, $where2);
					
					$where3 = array();
					$where3["id"] = $post["mrsdetails_id"];
					$where3["itemStatus"] = "CANVASSED";
					
					$data3 = array();
					$data3["edited_qty"] = $qty;
					$data3["uom"] = $unit;
					$data3["itemStatus"] = "PO For Approval";
					$requestItem = $this->db->get_where("gccmrs.mrsdetails", $where3);
					$rowRequest = ($requestItem->num_rows() == 1)? $requestItem->row(): array();
	
					$updateMrsDetails = $this->db->update("gccmrs.mrsdetails", $data3, $where3);
					if($updateMrsDetails){
						if($rowRequest){
							$ndata = array();
							$ndata["mrshead_id"] = $rowRequest->mrshead_id;
							$ndata["mrsdetail_id"] = $rowRequest->id;
							$ndata["notification"] = "Request item `{$rowRequest->description}` has been updated and was brought back to PO.";
							$ndata["current_qty"] = $rowRequest->edited_qty;
							$ndata["updated_qty"] = $qty;
							$ndata["unit"] = $unit;
							$ndata["remarks"] = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
							$ndata["type"] = "update";
							$ndata["employee_id"] = $employeeId;
							$this->db->insert($this->requestLogTable, $ndata);
						}
	
						$this->updateRecanvassedPR($post["prbody_id"]);
						$this->setSupplierMetaSelectedBrand($post["mrsdetails_id"], $price, $currency, $ssIndex, $selectedIndex);
					}
					$resultset["response"] = true;
				}else{
					$resultset["response"] = false;				
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Please dont leave quantity and unit field empty!";
			}
		}else{
			$resultset["response"] = false;
		}
		$resultset["data"] = $post;
		return $resultset;
	}
	
	function updateRecanvassedPR($prbody_id=null){
		$query = $this->db->get_where("gccmrs.pr_body2", array("id"=>$prbody_id));
		if($query->num_rows() == 1){
			$row = $query->row();
			
			$queryBody = $this->db->get_where("gccmrs.pr_body2", array("pr_id"=>$row->pr_id, "itemstatus"=>"PO For Approval"));
			if($queryBody->num_rows() > 0){
				$prId = $queryBody->row()->pr_id;
				
				$prHead = $this->db->get_where("gccmrs.pr_head", array("id"=>$prId, "pr_status"=>"Recanvassed PO"));
				if($prHead->num_rows() == 1){
					$data = array();
					$data["pr_status"] = "PO For Approval";
					
					$where = array();
					$where["id"] = $prId;
					
					$updated = $this->db->update("gccmrs.pr_head", $data, $where);
					if($updated){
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
		}else{
			return false;
		}
	}
	
	private function setSupplierMetaSelectedBrand($id=null, $sAmount=1200.50, $currency="php", $sIndex="s1", $index=0){
		$selectedBrand = array();
		$querySupplier = $this->db->get_where("gccmrs.itemsupplier", array("mrsdetailid"=>$id, "status"=>"PO For Approval"));
		if($querySupplier->num_rows() == 1){
			$row = $querySupplier->row_array();
			$supplierId = $row["id"];
			$selectedData = array();
			$metaSupplier = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$supplierId));
			if($metaSupplier->num_rows() > 0){
				
				foreach($metaSupplier->result_array() as $rs){
					if($rs["meta_field"] == "{$sIndex}brand"){
						$arrBrand = unserialize($rs["meta_value"]);
						$selectedBrand["awarded"]["brand"] = $arrBrand[$index];
						unset($arrBrand[$index]);
						$selectedBrand["list"]["brand"] = $arrBrand;
					}
					if($rs["meta_field"] == "{$sIndex}currency"){
						$arrCurrency = unserialize($rs["meta_value"]);
						$selectedBrand["awarded"]["currency"] = $arrCurrency[$index];
						unset($arrCurrency[$index]);
						$selectedBrand["list"]["currency"] = $arrCurrency;
					}
					if($rs["meta_field"] == "{$sIndex}amount"){
						$arrAmount = unserialize($rs["meta_value"]);
						$_amount = $arrAmount[$index];
						$_amount = str_replace(",","", $_amount);
						$_amount = floatval($_amount);
						
						$_camount = str_replace(",","", $sAmount);
						$_camount = floatval($_camount);
						
						$nAmount = ($_amount == $_camount)? $_amount: $_camount;
						
						$selectedBrand["awarded"]["amount"] = number_format($nAmount, 2, ".",",");
						unset($arrAmount[$index]);
						$selectedBrand["list"]["amount"] = $arrAmount;
					}
				}
			}
			
			$this->db->where("meta_id", $supplierId);
			$this->db->like("meta_field", "selected_brand");
			$this->db->from("gccmrs.itemsupplier_meta");
			$emptySelected = $this->db->get();
			if($emptySelected->num_rows() > 0){
				foreach($emptySelected->result_array() as $rs){
					$where = array();
					$where["meta_id"] = $rs["meta_id"];
					$where["meta_field"] = $rs["meta_field"];
					$data = array();
					$data["meta_value"] = serialize(array());
					
					$this->db->update("gccmrs.itemsupplier_meta", $data, $where);
				}
			}
			
			$selectedMeta = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$supplierId, "meta_field"=>"{$sIndex}selected_brand"));
			if($selectedMeta->num_rows() == 1){
				$sRow = $selectedMeta->row_array();
				$where = array("id"=>$sRow["id"]);
				$data = array("meta_value"=>serialize($selectedBrand));
				$updated = $this->db->update("gccmrs.itemsupplier_meta", $data, $where);
				if($updated){
					return true;
				}else{
					return false;
				}
			}else{
				$data = array();
				$data["meta_id"] = $supplierId;
				$data["meta_field"] = "{$sIndex}selected_brand";
				$data["meta_value"] = serialize($selectedBrand);
				
				$saved = $this->db->insert("gccmrs.itemsupplier_meta", $data);
				if($saved){
					return true;
				}else{
					return false;
				}
			}
		}else{
			return false;
		}
	}
	
	public function getCanvassedItemList(){
		$post = $this->input->post();
		$status = isset($post["status"]) && $post["status"]? $post["status"]: "pending";
		$draw = (isset($post["draw"]) && $post["draw"])? intval($post["draw"]): 1;
		$limit = (isset($post["length"]) && $post["length"])? intval($post["length"]): 10;
		$start = (isset($post["start"]) && $post["start"])? intval($post["start"]): 1;
		$order = (isset($post["order"][0]["column"]) && $post["order"][0]["column"])? $post["order"][0]["column"]: "h.date_encoded";
		$dir = (isset($post["order"][0]["dir"]) && $post["order"][0]["dir"])? $post["order"][0]["dir"]: "DESC";
		
		$search = (isset($post["search"]["value"]) && $post["search"]["value"])? $post["search"]["value"]: "";
		$totalData = $this->allposts_count($status);
		$totalFiltered = $totalData;
		
		$data = array();
		if(empty($search)){            
			$data = $this->allposts($limit, $start, $order, $dir, $status);
		}else{ 
			$sData = $this->posts_search($limit, $start, $search, $order, $dir, $status);
			foreach($sData as $sdd){
				$nStatus = strtoupper($sdd["status"]);
				$xStatus = strtoupper($status);
				if($nStatus == $xStatus){ $data[] = $sdd; }
			}
			$countTotal = count($data);
			$totalFiltered = $this->posts_search_count($search, $status);
			$totalFiltered = ($totalFiltered == $countTotal)? $totalFiltered: $countTotal;
		}
		
		$json_data = array(
			"draw"=>$draw,  
			"recordsTotal"=>intval($totalData),  
			"recordsFiltered" =>intval($totalFiltered), 
			"data" => $data);
				
		return $json_data; 
	}
	
	function getCanvassedItems(){
		$query = $this->db->query('CALL getItemCanvass()');
		if($query->num_rows() > 0){
			$res = $query->result_array();
			
			$query->next_result();
			$query->free_result();
			
			return $res;
		}else{
			return false;
		}
	}
	
	function getSupplierList(){
		$arrSupplier = array();
		$query = $this->db->get($this->supplierTable);
		if($query->num_rows() > 0){
			foreach($query->result_array() as $rs){
				$arrSupplier[] = $rs["supplier_name"];
			}
			$arrSupplier = array_unique($arrSupplier);
		}
		
		return $arrSupplier;
	}
	
	function saveCanvassedModal(){
		$post = $this->input->post();
		$resultset = array();
		$brandNotEmpty = false;
		$priceNotEmpty = false;
		if(isset($post) && $post){
			if(!in_array('', $post['brand'])){
				$brandNotEmpty = true;
			}
			if(!in_array('', $post['price'])){
				$priceNotEmpty = true;
			}

			
			if($brandNotEmpty && $priceNotEmpty){
				$updateRecord = false;
				$session = $this->session->userdata("logged_in");
				$itemId = (isset($post["itemsupplier_id"]) && $post["itemsupplier_id"])? $post["itemsupplier_id"]: 0;

				$mrshead_id = (isset($post["mrshead_id"]) && $post["mrshead_id"])? $post["mrshead_id"]: 0;
				$mrsdetails_id = (isset($post["mrsdetails_id"]) && $post["mrsdetails_id"])? $post["mrsdetails_id"]: 0;
				
				$index = (isset($post["supplier_index"]) && $post["supplier_index"])? $post["supplier_index"]: 0;
				
				$description = (isset($post["description"]) && $post["description"])? $post["description"]: "";
				$qty = (isset($post["qty"]) && $post["qty"])? str_replace(",","",$post["qty"]): 0;
				$qty = number_format($qty, 2, ".", "");
				
				$uom = (isset($post["uom"]) && $post["uom"])? $post["uom"]: "";
				$supplier = (isset($post["supplier"]) && $post["supplier"])? $post["supplier"]: "";
				$remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
							
				if($supplier){
					$price = (isset($post["price"][0]) && $post["price"][0])? str_replace(",","",$post["price"][0]): 0;
					$brand = (isset($post["brand"][0]) && $post["brand"][0])? $post["brand"][0]: NULL;
					$currency = (isset($post["currency"][0]) && $post["currency"][0])? $post["currency"][0]: "php";

					if($itemId == 0){
						$ndata = array();
						$ndata["mrsdetailid"] = $mrsdetails_id;
						for($i=1; $i<6; $i++):
							$ndata["s{$i}item"] = $description;
							$ndata["s{$i}qty"] = $qty;
							$ndata["s{$i}uom"] = $uom;
							
							$ndata["s{$i}name"] = ($i == $index)? $supplier: "";
							$ndata["s{$i}amount"] = ($i == $index)? $price: 0;
							$ndata["s{$i}brand"] = ($i == $index)? $brand: NULL;
							$ndata["s{$i}currency"] = ($i == $index)? $currency: "php";
							$ndata["s{$i}comment"] = ($i == $index)? $remarks: "";
						endfor;
						$ndata["created_by"] = $session["id"];

						$checkItemAlreadyExist = $this->db->get_where($this->itemSupplierTable, array("mrsdetailid"=>$mrsdetails_id));
						if($checkItemAlreadyExist->num_rows() == 0){
							$saved = $this->supplier_item->save($ndata);
							if($saved){
								$itemId = $saved;
								$updateRecord = true;
							}
						}else{
							$tempRowSupplier = $checkItemAlreadyExist->row();
							$itemId = $tempRowSupplier->id;
							$updateRecord = true;
						}
					}else{
						$updateRecord = true;
					}

					if($itemId !== 0 && $updateRecord == true){
						$meta_price = serialize(array());
						$meta_brand = serialize(array());
						$meta_currency = serialize(array());
						
						if(isset($post["brand"], $post["price"], $post["currency"])){
							foreach($post["price"] as $key => $item){
								$ccPrice = 0;
								if($item){
									$ccPrice = str_replace(",", "", $item);
									$ccPrice = number_format($ccPrice, 2, ".", ",");
								}
								$post["price"][$key] = $ccPrice;
							}
							
							$meta_price = serialize($post["price"]);
							$meta_brand = serialize($post["brand"]);
							$meta_currency = serialize($post["currency"]);
						}

						$rowCount = count($post["price"]);
						
						if($rowCount > 0){
							$itemData = $this->supplier_item->get_by_id($itemId);
							$itemData = (array)$itemData;

							if($itemData){
								$ndata = array();
								$ndata["s{$index}name"] = $supplier;
								$ndata["s{$index}amount"] = $price;
								$ndata["s{$index}brand"] = $brand;
								$ndata["s{$index}currency"] = $currency;
								$ndata["s{$index}comment"] = $remarks;
								$ndata["updated_by"] = $session["id"];
								$ndata["updated_at"] = date("Y-m-d H:i:s");

								$where = array();
								$where["id"] = $itemId;
								$updated = $this->supplier_item->update($where, $ndata);
								if($updated){ $updateRecord = true; }
							}

							$this->saveMetaBrand($meta_brand, $index, $itemId);
							$this->saveMetaPrice($meta_price, $index, $itemId);
							$this->saveMetaCurrency($meta_currency, $index, $itemId);
						}

						$resultset["response"] = true;
						$resultset["toastr_msg"] = "canvassed item has been saved!";
					}else{
						$resultset["response"] = false;
						$resultset["toastr_msg"] = "failed to save canvassed item!";
						$resultset["temp_error"] = array($itemId, $updateRecord);
					}
				}else{
					$resultset["response"] = false;
					$resultset["toastr_msg"] = "failed to save canvassed item, no supplier found!";
				}
			}else{
				$resultset["response"] = false;
				$resultset["toastr_msg"] = "Brand and Price field must not be empty!";
			}
			
		}else{
			$resultset["response"] = false;
			$resultset["toastr_msg"] = "no post found!";
		}

		return $resultset;
	}
	
	function saveMetaBrand($meta, $index, $item_id){
		$metaBrand = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$item_id, "meta_field"=>"s{$index}brand"));
		if($metaBrand->num_rows() > 0){
			$data = array();
			$data["meta_value"] = $meta;
			
			$where = array();
			$where["meta_id"] = $item_id;
			$where["meta_field"] = "s{$index}brand";
			
			$updated = $this->db->update("gccmrs.itemsupplier_meta", $data, $where);
			if($updated){
				return true;
			}else{
				return false;
			}
		}else{
			$data = array();
			$data["meta_id"] = $item_id;
			$data["meta_field"] = "s{$index}brand";
			$data["meta_value"] = $meta;
			
			$saved = $this->db->insert("gccmrs.itemsupplier_meta", $data);
			if($saved){
				return true;
			}else{
				return false;
			}
		}
	}
	
	function saveMetaPrice($meta, $index, $item_id){
		$metaBrand = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$item_id, "meta_field"=>"s{$index}amount"));
		if($metaBrand->num_rows() > 0){
			$data = array();
			$data["meta_value"] = $meta;
			
			$where = array();
			$where["meta_id"] = $item_id;
			$where["meta_field"] = "s{$index}amount";
			
			$updated = $this->db->update("gccmrs.itemsupplier_meta", $data, $where);
			if($updated){
				return true;
			}else{
				return false;
			}
		}else{
			$data = array();
			$data["meta_id"] = $item_id;
			$data["meta_field"] = "s{$index}amount";
			$data["meta_value"] = $meta;
			
			$saved = $this->db->insert("gccmrs.itemsupplier_meta", $data);
			if($saved){
				return true;
			}else{
				return false;
			}
		}
	}
	
	function saveMetaCurrency($meta, $index, $item_id){
		$metaBrand = $this->db->get_where("gccmrs.itemsupplier_meta", array("meta_id"=>$item_id, "meta_field"=>"s{$index}currency"));
		if($metaBrand->num_rows() > 0){
			$data = array();
			$data["meta_value"] = $meta;
			
			$where = array();
			$where["meta_id"] = $item_id;
			$where["meta_field"] = "s{$index}currency";
			
			$updated = $this->db->update("gccmrs.itemsupplier_meta", $data, $where);
			if($updated){
				return true;
			}else{
				return false;
			}
		}else{
			$data = array();
			$data["meta_id"] = $item_id;
			$data["meta_field"] = "s{$index}currency";
			$data["meta_value"] = $meta;
			
			$saved = $this->db->insert("gccmrs.itemsupplier_meta", $data);
			if($saved){
				return true;
			}else{
				return false;
			}
		}
	}
	
	function old_code(){
		/* $sqlSelect = "h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr,h.purpose, b.description, x.inventorycode, b.update_po_dt, b.requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, i.s1amount, i.s2amount, i.s3amount, 
			i.s4amount, i.s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, h.date_encoded";
		$this->db->select($sqlSelect);
		$this->db->from("mrsdetails as b");
		$this->db->join("mrshead as h", "b.mrshead_id = h.id", "left");
		$this->db->join("itemsupplier as i", "i.mrsdetailid  = b.id", "left");
		$this->db->join("inventoryitems as x", "x.item_description like % b.description %", "left");
		$this->db->group_by("itemid", "body_id", "id");
		$this->db->order_by("date_encoded", "DESC");
		
		$query = $this->db->get(); */
	}
	
	/******************************/
	/******** Data Tables ********/
	protected function allposts_count($status="pending"){   
		$sqlQuery = "SELECT h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr,h.purpose, h.purpose_reason, b.description, x.inventorycode, b.update_po_dt, b.requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, b.specs, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, format(i.s1amount, 2) as s1amount, format(i.s2amount, 2) as s2amount, format(i.s3amount, 2) as s3amount, 
			format(i.s4amount, 2) as s4amount, format(i.s5amount, 2) as s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, i.s1remarks, i.s2remarks, i.s3remarks, i.s4remarks, i.s5remarks, i.prno as item_pr, h.date_encoded
			FROM mrsdetails b 
			LEFT JOIN mrshead h on b.mrshead_id = h.id 
			LEFT JOIN itemsupplier i on i.mrsdetailid  = b.id 
			LEFT JOIN inventoryitems x on x.item_description LIKE CONCAT('%', b.description, '%')";
			
		if(isset($status) && $status){
			$sqlQuery .= " WHERE b.itemStatus = '{$status}' AND h.project = 'GCC'";
		}
		$sqlQuery .= " GROUP BY i.id, b.id, h.id";
		
        $query = $this->db->query($sqlQuery);
        return $query->num_rows();  

    }
	protected function allposts($limit=10, $start=1, $col="h.date_encoded", $dir="DESC", $status="pending"){   
		$sqlQuery = "SELECT h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr,h.purpose, h.purpose_reason, b.description, x.inventorycode, b.update_po_dt, b.requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, b.specs, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, format(i.s1amount, 2) as s1amount, format(i.s2amount, 2) as s2amount, format(i.s3amount, 2) as s3amount, 
			format(i.s4amount, 2) as s4amount, format(i.s5amount, 2) as s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, i.s1remarks, i.s2remarks, i.s3remarks, i.s4remarks, i.s5remarks, i.prno as item_pr, h.date_encoded,
			aa1.meta_value as sc1brand, aa2.meta_value as sc1amount, bb1.meta_value as sc2brand, bb2.meta_value as sc2amount,
			cc1.meta_value as sc3brand, cc2.meta_value as sc3amount, dd1.meta_value as sc4brand, dd2.meta_value as sc4amount,
			ee1.meta_value as sc5brand, ee2.meta_value as sc5amount,
			i.s1brand, i.s2brand, i.s3brand, i.s4brand, i.s5brand
			FROM mrsdetails b 
			LEFT JOIN mrshead h on b.mrshead_id = h.id 
			LEFT JOIN itemsupplier i on i.mrsdetailid  = b.id 
			LEFT JOIN itemsupplier_meta aa1 on aa1.meta_id = i.id and aa1.meta_field = 's1brand' 
			LEFT JOIN itemsupplier_meta aa2 on aa2.meta_id = i.id and aa2.meta_field = 's1amount' 
			LEFT JOIN itemsupplier_meta bb1 on bb1.meta_id = i.id and bb1.meta_field = 's2brand' 
			LEFT JOIN itemsupplier_meta bb2 on bb2.meta_id = i.id and bb2.meta_field = 's2amount' 
			LEFT JOIN itemsupplier_meta cc1 on cc1.meta_id = i.id and cc1.meta_field = 's3brand' 
			LEFT JOIN itemsupplier_meta cc2 on cc2.meta_id = i.id and cc2.meta_field = 's3amount' 
			LEFT JOIN itemsupplier_meta dd1 on dd1.meta_id = i.id and dd1.meta_field = 's4brand' 
			LEFT JOIN itemsupplier_meta dd2 on dd2.meta_id = i.id and dd2.meta_field = 's4amount' 
			LEFT JOIN itemsupplier_meta ee1 on ee1.meta_id = i.id and ee1.meta_field = 's5brand' 
			LEFT JOIN itemsupplier_meta ee2 on ee2.meta_id = i.id and ee2.meta_field = 's5amount' 
			LEFT JOIN inventoryitems x on x.item_description LIKE CONCAT('%', b.description, '%')";
			
		if($status){ $sqlQuery .= " where b.itemStatus = '{$status}' AND h.project = 'GCC'"; }
		
		$sqlQuery .= " GROUP BY i.id, b.id, h.id ";
		if($limit > 0){ $sqlQuery .= "LIMIT {$limit} OFFSET {$start} "; }
		$sqlQuery .= "ORDER BY {$col} {$dir}";
		
		$query = $this->db->query($sqlQuery);
        
        if($query->num_rows() > 0){
            $arrData = array();
            foreach($query->result_array() as $ii => $rs){
				for($i=1; $i<=5; $i++){
					$rs["sc{$i}brand"] = json_encode(unserialize($rs["sc{$i}brand"]));
					$rs["sc{$i}amount"] = json_encode(unserialize($rs["sc{$i}amount"]));
				}
				$arrData[$ii] = $rs;
			}
			return $arrData;
        }else{
            return array();
        }
        
    }
	protected function posts_search($limit=10, $start=1, $search=null, $col="h.date_encoded", $dir="DESC", $status="pending"){
		$sqlQuery = "SELECT h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr, h.purpose, h.purpose_reason, b.description, x.inventorycode, b.update_po_dt, b.requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, b.specs, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, format(i.s1amount, 2) as s1amount, format(i.s2amount, 2) as s2amount, format(i.s3amount, 2) as s3amount, 
			format(i.s4amount, 2) as s4amount, format(i.s5amount, 2) as s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, i.s1remarks, i.s2remarks, i.s3remarks, i.s4remarks, i.s5remarks, i.prno as item_pr, h.date_encoded,
			aa1.meta_value as sc1brand, aa2.meta_value as sc1amount, bb1.meta_value as sc2brand, bb2.meta_value as sc2amount,
			cc1.meta_value as sc3brand, cc2.meta_value as sc3amount, dd1.meta_value as sc4brand, dd2.meta_value as sc4amount,
			ee1.meta_value as sc5brand, ee2.meta_value as sc5amount,
			i.s1brand, i.s2brand, i.s3brand, i.s4brand, i.s5brand
			FROM mrsdetails b 
			LEFT JOIN mrshead h on b.mrshead_id = h.id 
			LEFT JOIN itemsupplier i on i.mrsdetailid  = b.id 
			LEFT JOIN itemsupplier_meta aa1 on aa1.meta_id = i.id and aa1.meta_field = 's1brand' 
			LEFT JOIN itemsupplier_meta aa2 on aa2.meta_id = i.id and aa2.meta_field = 's1amount' 
			LEFT JOIN itemsupplier_meta bb1 on bb1.meta_id = i.id and bb1.meta_field = 's2brand' 
			LEFT JOIN itemsupplier_meta bb2 on bb2.meta_id = i.id and bb2.meta_field = 's2amount' 
			LEFT JOIN itemsupplier_meta cc1 on cc1.meta_id = i.id and cc1.meta_field = 's3brand' 
			LEFT JOIN itemsupplier_meta cc2 on cc2.meta_id = i.id and cc2.meta_field = 's3amount' 
			LEFT JOIN itemsupplier_meta dd1 on dd1.meta_id = i.id and dd1.meta_field = 's4brand' 
			LEFT JOIN itemsupplier_meta dd2 on dd2.meta_id = i.id and dd2.meta_field = 's4amount' 
			LEFT JOIN itemsupplier_meta ee1 on ee1.meta_id = i.id and ee1.meta_field = 's5brand' 
			LEFT JOIN itemsupplier_meta ee2 on ee2.meta_id = i.id and ee2.meta_field = 's5amount' 
			LEFT JOIN inventoryitems x on x.item_description LIKE CONCAT('%', b.description, '%')";
			
		if($status){ $sqlQuery .= " WHERE b.itemStatus = '{$status}' "; }
		
		$sqlQuery .= "AND h.project LIKE '%{$search}%' ";
		$sqlQuery .= "OR b.description LIKE '%{$search}%' ";
		$sqlQuery .= "OR h.mrscontrolno LIKE '%{$search}%' ";
		$sqlQuery .= "OR x.inventorycode LIKE '%{$search}%' ";
		$sqlQuery .= "OR b.requested_qty LIKE '%{$search}%' ";
		$sqlQuery .= "OR b.uom LIKE '%{$search}%' ";
		$sqlQuery .= "OR h.purpose LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s1name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s2name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s3name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s4name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s5name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s1amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s2amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s3amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s4amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s5amount LIKE '%{$search}%' ";
		
		$sqlQuery .= "GROUP BY i.id, b.id, h.id ";
		if($limit > 0){ $sqlQuery .= "LIMIT {$limit} OFFSET {$start} "; }
		$sqlQuery .= "ORDER BY {$col} {$dir}";
		
        $query = $this->db->query($sqlQuery);
        
        if($query->num_rows() > 0){
            $arrData = array();
            foreach($query->result_array() as $ii => $rs){
				for($i=1; $i<=5; $i++){
					$rs["sc{$i}brand"] = json_encode(unserialize($rs["sc{$i}brand"]));
					$rs["sc{$i}amount"] = json_encode(unserialize($rs["sc{$i}amount"]));
				}
				$arrData[$ii] = $rs;
			}
			return $arrData;
        }else{
			return array();
        }
    }
	protected function posts_search_count($search=null, $status="pending"){
        $sqlQuery = "SELECT h.created_by, b.served_qty, h.cancelled_reason, b.date_needed, b.rr, h.purpose, h.purpose_reason, b.description, x.inventorycode, b.update_po_dt, b.requested_qty, b.uom, 
			b.itemStatus as status, b.itempr, b.itempo, b.category, b.id as body_id, b.specs, h.project, h.section, h.domain_code, h.pono, h.prno, h.mrsnumber, 
			h.prepared_by, h.id, h.date_requested, h.mrscontrolno, i.s1name, i.s2name, i.s3name, i.s4name, i.s5name, format(i.s1amount, 2) as s1amount, format(i.s2amount, 2) as s2amount, format(i.s3amount, 2) as s3amount, 
			format(i.s4amount, 2) as s4amount, format(i.s5amount, 2) as s5amount, i.s1isawarded, i.s2isawarded, i.s3isawarded, i.s4isawarded, i.s5isawarded, i.id as itemid, i.s1comment, i.s2comment, 
			i.s3comment, i.s4comment, i.s5comment, i.s1remarks, i.s2remarks, i.s3remarks, i.s4remarks, i.s5remarks, i.prno as item_pr, h.date_encoded
			FROM mrsdetails b 
			LEFT JOIN mrshead h on b.mrshead_id = h.id 
			LEFT JOIN itemsupplier i on i.mrsdetailid  = b.id 
			LEFT JOIN inventoryitems x on x.item_description LIKE CONCAT('%', b.description, '%')";
			
		if($status){ $sqlQuery .= " WHERE b.itemStatus = '{$status}' "; }
		
		$sqlQuery .= "AND h.project LIKE '%{$search}%' ";
		$sqlQuery .= "OR b.description LIKE '%{$search}%' ";
		$sqlQuery .= "OR h.mrscontrolno LIKE '%{$search}%' ";
		$sqlQuery .= "OR x.inventorycode LIKE '%{$search}%' ";
		$sqlQuery .= "OR b.requested_qty LIKE '%{$search}%' ";
		$sqlQuery .= "OR b.uom LIKE '%{$search}%' ";
		$sqlQuery .= "OR h.purpose LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s1name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s2name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s3name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s4name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s5name LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s1amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s2amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s3amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s4amount LIKE '%{$search}%' ";
		$sqlQuery .= "OR i.s5amount LIKE '%{$search}%'";
		
		$sqlQuery .= " GROUP BY i.id, b.id, h.id";
		
        $query = $this->db->query($sqlQuery);
    
        return $query->num_rows();
    }
	
	public function customCurrencies($currency=NULL, $isArray=true){
		$currency_symbols = array();
		$currency_symbols['AED'] = '&#1583;.&#1573;'; 
		$currency_symbols['AFN'] = '&#65;&#102;';
		$currency_symbols['ALL'] = '&#76;&#101;&#107;';
		$currency_symbols['AMD'] = '';
		$currency_symbols['ANG'] = '&#402;';
		$currency_symbols['AOA'] = '&#75;&#122;'; 
		$currency_symbols['ARS'] = '&#36;';
		$currency_symbols['AUD'] = '&#36;';
		$currency_symbols['AWG'] = '&#402;';
		$currency_symbols['AZN'] = '&#1084;&#1072;&#1085;';
		$currency_symbols['BAM'] = '&#75;&#77;';
		$currency_symbols['BBD'] = '&#36;';
		$currency_symbols['BDT'] = '&#2547;'; 
		$currency_symbols['BGN'] = '&#1083;&#1074;';
		$currency_symbols['BHD'] = '.&#1583;.&#1576;'; 
		$currency_symbols['BIF'] = '&#70;&#66;&#117;'; 
		$currency_symbols['BMD'] = '&#36;';
		$currency_symbols['BND'] = '&#36;';
		$currency_symbols['BOB'] = '&#36;&#98;';
		$currency_symbols['BRL'] = '&#82;&#36;';
		$currency_symbols['BSD'] = '&#36;';
		$currency_symbols['BTN'] = '&#78;&#117;&#46;'; 
		$currency_symbols['BWP'] = '&#80;';
		$currency_symbols['BYR'] = '&#112;&#46;';
		$currency_symbols['BZD'] = '&#66;&#90;&#36;';
		$currency_symbols['CAD'] = '&#36;';
		$currency_symbols['CDF'] = '&#70;&#67;';
		$currency_symbols['CHF'] = '&#67;&#72;&#70;';
		$currency_symbols['CLF'] = '';
		$currency_symbols['CLP'] = '&#36;';
		$currency_symbols['CNY'] = '&#165;';
		$currency_symbols['COP'] = '&#36;';
		$currency_symbols['CRC'] = '&#8353;';
		$currency_symbols['CUP'] = '&#8396;';
		$currency_symbols['CVE'] = '&#36;'; 
		$currency_symbols['CZK'] = '&#75;&#269;';
		$currency_symbols['DJF'] = '&#70;&#100;&#106;'; 
		$currency_symbols['DKK'] = '&#107;&#114;';
		$currency_symbols['DOP'] = '&#82;&#68;&#36;';
		$currency_symbols['DZD'] = '&#1583;&#1580;'; 
		$currency_symbols['EGP'] = '&#163;';
		$currency_symbols['ETB'] = '&#66;&#114;';
		$currency_symbols['EUR'] = '&#8364;';
		$currency_symbols['FJD'] = '&#36;';
		$currency_symbols['FKP'] = '&#163;';
		$currency_symbols['GBP'] = '&#163;';
		$currency_symbols['GEL'] = '&#4314;'; 
		$currency_symbols['GHS'] = '&#162;';
		$currency_symbols['GIP'] = '&#163;';
		$currency_symbols['GMD'] = '&#68;'; 
		$currency_symbols['GNF'] = '&#70;&#71;'; 
		$currency_symbols['GTQ'] = '&#81;';
		$currency_symbols['GYD'] = '&#36;';
		$currency_symbols['HKD'] = '&#36;';
		$currency_symbols['HNL'] = '&#76;';
		$currency_symbols['HRK'] = '&#107;&#110;';
		$currency_symbols['HTG'] = '&#71;'; 
		$currency_symbols['HUF'] = '&#70;&#116;';
		$currency_symbols['IDR'] = '&#82;&#112;';
		$currency_symbols['ILS'] = '&#8362;';
		$currency_symbols['INR'] = '&#8377;';
		$currency_symbols['IQD'] = '&#1593;.&#1583;'; 
		$currency_symbols['IRR'] = '&#65020;';
		$currency_symbols['ISK'] = '&#107;&#114;';
		$currency_symbols['JEP'] = '&#163;';
		$currency_symbols['JMD'] = '&#74;&#36;';
		$currency_symbols['JOD'] = '&#74;&#68;'; 
		$currency_symbols['JPY'] = '&#165;';
		$currency_symbols['KES'] = '&#75;&#83;&#104;'; 
		$currency_symbols['KGS'] = '&#1083;&#1074;';
		$currency_symbols['KHR'] = '&#6107;';
		$currency_symbols['KMF'] = '&#67;&#70;'; 
		$currency_symbols['KPW'] = '&#8361;';
		$currency_symbols['KRW'] = '&#8361;';
		$currency_symbols['KWD'] = '&#1583;.&#1603;'; 
		$currency_symbols['KYD'] = '&#36;';
		$currency_symbols['KZT'] = '&#1083;&#1074;';
		$currency_symbols['LAK'] = '&#8365;';
		$currency_symbols['LBP'] = '&#163;';
		$currency_symbols['LKR'] = '&#8360;';
		$currency_symbols['LRD'] = '&#36;';
		$currency_symbols['LSL'] = '&#76;'; 
		$currency_symbols['LTL'] = '&#76;&#116;';
		$currency_symbols['LVL'] = '&#76;&#115;';
		$currency_symbols['LYD'] = '&#1604;.&#1583;'; 
		$currency_symbols['MAD'] = '&#1583;.&#1605;.';
		$currency_symbols['MDL'] = '&#76;';
		$currency_symbols['MGA'] = '&#65;&#114;'; 
		$currency_symbols['MKD'] = '&#1076;&#1077;&#1085;';
		$currency_symbols['MMK'] = '&#75;';
		$currency_symbols['MNT'] = '&#8366;';
		$currency_symbols['MOP'] = '&#77;&#79;&#80;&#36;'; 
		$currency_symbols['MRO'] = '&#85;&#77;'; 
		$currency_symbols['MUR'] = '&#8360;'; 
		$currency_symbols['MVR'] = '.&#1923;'; 
		$currency_symbols['MWK'] = '&#77;&#75;';
		$currency_symbols['MXN'] = '&#36;';
		$currency_symbols['MYR'] = '&#82;&#77;';
		$currency_symbols['MZN'] = '&#77;&#84;';
		$currency_symbols['NAD'] = '&#36;';
		$currency_symbols['NGN'] = '&#8358;';
		$currency_symbols['NIO'] = '&#67;&#36;';
		$currency_symbols['NOK'] = '&#107;&#114;';
		$currency_symbols['NPR'] = '&#8360;';
		$currency_symbols['NZD'] = '&#36;';
		$currency_symbols['OMR'] = '&#65020;';
		$currency_symbols['PAB'] = '&#66;&#47;&#46;';
		$currency_symbols['PEN'] = '&#83;&#47;&#46;';
		$currency_symbols['PGK'] = '&#75;'; 
		$currency_symbols['PHP'] = '&#8369;';
		$currency_symbols['PKR'] = '&#8360;';
		$currency_symbols['PLN'] = '&#122;&#322;';
		$currency_symbols['PYG'] = '&#71;&#115;';
		$currency_symbols['QAR'] = '&#65020;';
		$currency_symbols['RON'] = '&#108;&#101;&#105;';
		$currency_symbols['RSD'] = '&#1044;&#1080;&#1085;&#46;';
		$currency_symbols['RUB'] = '&#1088;&#1091;&#1073;';
		$currency_symbols['RWF'] = '&#1585;.&#1587;';
		$currency_symbols['SAR'] = '&#65020;';
		$currency_symbols['SBD'] = '&#36;';
		$currency_symbols['SCR'] = '&#8360;';
		$currency_symbols['SDG'] = '&#163;'; 
		$currency_symbols['SEK'] = '&#107;&#114;';
		$currency_symbols['SGD'] = '&#36;';
		$currency_symbols['SHP'] = '&#163;';
		$currency_symbols['SLL'] = '&#76;&#101;'; 
		$currency_symbols['SOS'] = '&#83;';
		$currency_symbols['SRD'] = '&#36;';
		$currency_symbols['STD'] = '&#68;&#98;'; 
		$currency_symbols['SVC'] = '&#36;';
		$currency_symbols['SYP'] = '&#163;';
		$currency_symbols['SZL'] = '&#76;'; 
		$currency_symbols['THB'] = '&#3647;';
		$currency_symbols['TJS'] = '&#84;&#74;&#83;';
		$currency_symbols['TMT'] = '&#109;';
		$currency_symbols['TND'] = '&#1583;.&#1578;';
		$currency_symbols['TOP'] = '&#84;&#36;';
		$currency_symbols['TRY'] = '&#8356;';
		$currency_symbols['TTD'] = '&#36;';
		$currency_symbols['TWD'] = '&#78;&#84;&#36;';
		$currency_symbols['TZS'] = '';
		$currency_symbols['UAH'] = '&#8372;';
		$currency_symbols['UGX'] = '&#85;&#83;&#104;';
		$currency_symbols['USD'] = '&#36;';
		$currency_symbols['UYU'] = '&#36;&#85;';
		$currency_symbols['UZS'] = '&#1083;&#1074;';
		$currency_symbols['VEF'] = '&#66;&#115;';
		$currency_symbols['VND'] = '&#8363;';
		$currency_symbols['VUV'] = '&#86;&#84;';
		$currency_symbols['WST'] = '&#87;&#83;&#36;';
		$currency_symbols['XAF'] = '&#70;&#67;&#70;&#65;';
		$currency_symbols['XCD'] = '&#36;';
		$currency_symbols['XDR'] = '';
		$currency_symbols['XOF'] = '';
		$currency_symbols['XPF'] = '&#70;';
		$currency_symbols['YER'] = '&#65020;';
		$currency_symbols['ZAR'] = '&#82;';
		$currency_symbols['ZMK'] = '&#90;&#75;'; 
		$currency_symbols['ZWL'] = '&#90;&#36;';
		
		if($currency){
			if($isArray == true){
				$arrData = array();			
				if(is_array($currency)){
					foreach($currency as $cc){
						$elem = strtoupper($cc);
						if(isset($currency_symbols[$elem])){
							$arrData[$cc] = $currency_symbols[$elem];
						}
					}
				}
				
				return $arrData;			
			}
			if($isArray == false){
				$elem = strtoupper($currency);
				return (isset($currency_symbols[$elem]))? $currency_symbols[$elem]: "";
			}
		}else{
			return false;
		}
	}
	
	function getCurrencyAwarded($id=null){
		if($id){
			$this->db->from("gccmrs.itemsupplier_meta");
			$this->db->where("meta_id", $id);
			$this->db->like("meta_field", "selected_brand");
			$query = $this->db->get();
			
			if($query->num_rows() == 1){
				$row = $query->row();
				$value = unserialize($row->meta_value);
				$currency = (isset($value["awarded"]["currency"]) && $value["awarded"]["currency"])? $value["awarded"]["currency"]: "php";
				return $currency;
			}
		}else{
			return false;
		}
	}
}