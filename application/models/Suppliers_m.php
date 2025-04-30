<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Suppliers_m extends CI_Model {
	private $table = "gccmaster.suppliers";
	private $column = array('id','category','class','supplier_name','contactperson','telno','fax','mobileno','city','address','email');
	private $order = array('id' => 'id');
	private $session_data = array();
	public function __construct(){
		parent::__construct();
		$this->load->database();
		$this->load->model('Pr_head_m', 'pr_head');
		$this->load->model('Pr_body_m', 'pr_body');
		$this->load->model('Inventoryitems_m', 'inventory_items');
		$this->load->model('Mrs_m','mrs');
		$this->load->model('Mrs_detail_m', 'mrs_details');
		$this->load->model('itemsupplier_m', 'item_supplier');
	}

	private function _get_datatables_query(){
		$this->db->from($this->table);
		$i = 0;
		foreach ($this->column as $item){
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
		//$query = $this->db->query('SELECT * FROM suppliers ORDER BY id ASC'); //$this->db->get();
		$this->db->from($this->table);
		$this->db->order_by("id", "DESC");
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

	public function get_by_id($id)
	{
		$this->db->from($this->table);
		$this->db->where('id',$id);
		$query = $this->db->get();

		return $query->row();
	}

	public function get_by_name($name)
	{
		$this->db->from($this->table);
		$this->db->like('supplier_name',$name);
		$query = $this->db->get();

		return $query->row();
	}

	public function save($data)
	{
		$query = $this->db->insert($this->table, $data);

		if($query){
			$ndata = array();
			$userId = $this->core_layout->getUserId();
			$ndata['module'] = 'Suppliers';
			$ndata['type'] = 'save';

			$ndata['msg'] = "Successfully saved supplier with supplier name `$data[supplier_name]`";
			$ndata['created_by'] = $userId;

			$this->db->insert('gccmrs.masterfile_logs', $ndata);
		}

		return $this->db->insert_id();
	}

	public function update($where, $data)
	{
		$query = $this->db->update($this->table, $data, $where);

		if($query){
			$ndata = array();
			$userId = $this->core_layout->getUserId();
			$ndata['module'] = 'Suppliers';
			$ndata['type'] = 'update';

			$ndata['msg'] = "Successfully updated supplier with supplier name `$data[supplier_name]`";
			$ndata['created_by'] = $userId;

			$this->db->insert('gccmrs.masterfile_logs', $ndata);
		}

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

    public function search_supplier($supp)
	{		
		$this->db->from($this->table);
		$this->db->like('supplier_name',$supp);
		$query = $this->db->get();
		echo json_encode($query->result_array());
	}

    public function search_supplier2($supp)
	{		
		$this->db->from('gccmaster.suppliers');
		$this->db->like('supplier_name',$supp);
		$query = $this->db->get();
		return $query->row();
	}
	public function addSupplierPr(){
		$post = $this->input->post();
		$arrMessage = array();

		if(isset($post["selected_items"], $post["form_content"]) && ($post["selected_items"] && $post["form_content"])){
			$this->session_data = $this->session->userdata("logged_in");
			$arrData = array();
			$supplierName = (isset($post["form_content"]["supplier_name"]) && $post["form_content"]["supplier_name"])? $post["form_content"]["supplier_name"]:"";
			$projectName = (isset($post["form_content"]["company"]) && $post["form_content"]["company"])? $post["form_content"]["company"]:"No Company";
			$prRemarks = (isset($post["form_content"]["remarks"]) && $post["form_content"]["remarks"])? $post["form_content"]["remarks"]:"";
			$qnePR = (isset($post["form_content"]["qne_prno"]) && $post["form_content"]["qne_prno"])? $post["form_content"]["qne_prno"]:"";
			if($qnePR){ $qnePR = strtoupper($qnePR); }
			
			$sData = $this->db->get_where($this->table, array("supplier_name"=>$supplierName));
			if($sData->num_rows() > 0){
				$rowSupplier = $sData->row_array();
				
				$ndata = array();
				$ndata["supplier"] = (isset($rowSupplier["supplier_name"]) && $rowSupplier["supplier_name"])? $rowSupplier["supplier_name"]: "No Supplier Name";
				$ndata["company"] = $projectName;
				$ndata["supplier_id"] = (isset($rowSupplier["id"]) && $rowSupplier["id"])? intval($rowSupplier["id"]): 0;
				$ndata["term"] = (isset($rowSupplier["terms"]) && $rowSupplier["terms"])? $rowSupplier["terms"]: "";
				$ndata["created_dt"] = date("Y-m-d H:i:s");
				$ndata["created_by"] = $this->session_data['id'];
				$ndata['pr_status'] = "PO For Approval";
				// $ndata['pr_status'] = "PR For Approval";
				$ndata['remarks'] = $prRemarks;
				$ndata['qne_prno'] = $qnePR;
	
				$arrData["pr_head"] = $ndata;
				
				if(isset($post["selected_items"]) && $post["selected_items"]){
					$flag = true;
					foreach($post["selected_items"] as $item){
						$ndata = array();
						$ck = $item["ck"];
						$mrsbody_id = (isset($item["mid"]) && $item["mid"])? $item["mid"]: 0;
						
						$awardedItem = explode("#", $ck);
						if($awardedItem){
							$itemSupplierId = $awardedItem[0];
							$sIndex = $awardedItem[1];
							$mrsChildId = $awardedItem[2];
							
							$sItems = $this->db->get_where("gccmrs.itemsupplier", array("id"=>$itemSupplierId, "mrsdetailid"=>$mrsChildId));
							if($sItems->num_rows() == 1){
								$ssRow = $sItems->row_array();
								
								$ssItems = array();
								$ssItems["id"] = $ssRow["id"];
								$ssItems["item"] = $ssRow["{$sIndex}item"];
								$ssItems["qty"] = $ssRow["{$sIndex}qty"];
								$ssItems["uom"] = $ssRow["{$sIndex}uom"];
								$ssItems["price"] = $ssRow["{$sIndex}amount"];
								
								$itemDetail = $this->inventory_items->search_item2($ssRow["{$sIndex}item"]);
								$ssItems["code"] = (isset($itemDetail->inventorycode) && $itemDetail->inventorycode)? $itemDetail->inventorycode: "No Stock Code";
								
								$prbody = $this->db->get_where("gccmrs.pr_body2", array("mrsbody_id"=>$mrsbody_id));
								if($prbody->num_rows() == 1){
									$rowPrId = $prbody->row()->pr_id;
									$rowPrBodyId = $prbody->row()->id;
									
									$ssItems["pr_data"] = array("id"=>$rowPrBodyId, "pr_id"=>$rowPrId);
								}

								$arrData["supplier_item"][] = $ssItems;
								$rowData = $this->getMrsData($mrsChildId);
								$arrData["mrs_data"][] = ($rowData)? $rowData: array();
							}else{
								$arrMessage["error"][] = "Item supplier data not found!";
								$flag = false;
							}
							if($flag == false){ break; }
						}
					}	
					if($flag){
						if(isset($arrData["pr_head"], $arrData["mrs_data"], $arrData["supplier_item"]) && ($arrData["pr_head"] && $arrData["mrs_data"] && $arrData["supplier_item"])){
							$insert = $this->pr_head->save($arrData["pr_head"]);
							if($insert){
								$prno = "PR".date("y-").str_pad($insert, 5, "0", STR_PAD_LEFT);
								$arrMessage["success"][] = "New Item PO # {$prno} has been added";
								
								$mrsHeadIds = array();
								foreach($arrData["supplier_item"] as $key => $data){
									$tempQty = str_replace(",", "", $data["qty"]);
									$cMrsData = $arrData["mrs_data"][$key];
									
									$prBody = array();
									$prBody["pr_id"] = $insert;
									$prBody["mrsno"] = (isset($cMrsData["mrsnumber"]) && $cMrsData["mrsnumber"])? $cMrsData["mrsnumber"]: "";
									$prBody["rsno"] = (isset($cMrsData["mrscontrolno"]) && $cMrsData["mrscontrolno"])? $cMrsData["mrscontrolno"]: "";
									$prBody["code"] = (isset($data["code"]) && $data["code"])? $data["code"]: "No Stock Code";
									$prBody["item"] =(isset($data["item"]) && $data["item"])? $data["item"]: "";
									$prBody["price"] = (isset($data["price"]) && $data["price"])? floatval($data["price"]): "0.00";
									$prBody["uom"] = (isset($data["uom"]) && $data["uom"])? $data["uom"]: "";
									$prBody["qty"] = ($tempQty)? floatval($tempQty): 0;
									$prBody["mrsbody_id"] = (isset($cMrsData["id"]) && $cMrsData["id"])? intval($cMrsData["id"]): 0;
									$ndata['pr_status'] = "PO For Approval";
									// $prBody["itemstatus"] = "PR For Approval";
									$prBody["pr_status"] = "";
									$prBody["itempr"] = $prno;
									$prBody["itemsupplier_id"] = (isset($data["id"]) && $data["id"])? intval($data["id"]): 0;

									$this->pr_body->save2($prBody);
									
									if(isset($data["pr_data"]) && $data["pr_data"]){
										$wherePrBody = $data["pr_data"];
										
										$cancelledData = array();
										$cancelledData["itemstatus"] = "Cancelled PO";
										$cancelledData["remarks"] = "Item has been cancelled because the current item was awarded to a different supplier.";
										
										$updatePrBody = $this->db->update("gccmrs.pr_body2", $cancelledData, $wherePrBody);
										if($updatePrBody){
											$this->pr_body->updatePrStatus($wherePrBody["pr_id"]);
										}
									}
									
									$mrsWhere = array();
									$mrsWhere["id"] = $cMrsData["id"];
									
									$ssItemWhere = array();
									$ssItemWhere["id"] = $data["id"];
									
									$mrsData = array();
									$mrsData["itempr"] = $prno;
									// $mrsData["itemStatus"] = "PR For Approval";
									$mrsData["itemStatus"] = "PO For Approval";
									
									$ssItemData = array();
									$ssItemData["prno"] = $prno;
									// $ssItemData["status"] = "PR For Approval";
									$ssItemData["status"] = "PO For Approval";
									
									$updateMrs = $this->mrs_details->update($mrsWhere, $mrsData);
									if($updateMrs){
										if(!in_array($cMrsData["mrshead_id"], $mrsHeadIds)){ $mrsHeadIds[] = $cMrsData["mrshead_id"]; }
										$arrMessage["success"][] = "Item PR # {$prno} has been updated and was set to `PO For Approval` status";
									}else{ $arrMessage["error"][] = "Failed to Update Item PR # {$prno}"; }
									
									$updateSsItem = $this->item_supplier->update($ssItemWhere, $ssItemData);
									if($updateSsItem){ $arrMessage["success"][] = "Supplier Item PR # {$prno} has been updated and was set to `PO For Approval` status"; }
									else{ $arrMessage["error"][] = "Failed to Update Supplier Item PR # {$prno}"; }
									
								}
								$prWhere = array();
								$prWhere["id"] = $insert;
								
								$prData = array();
								$prData["prno"] = $prno;
								$updatePrHead = $this->pr_head->update($prWhere, $prData);
								
								if($mrsHeadIds){
									foreach($mrsHeadIds as $id){
										$mrsheadWhere = array();
										$mrsheadWhere["id"] = $id;
										$updateMrsHead = $this->mrs->update($mrsheadWhere , $prData);
									}
								}
								$this->core_layout->po_logs($insert, 'Successfully added new PO', 'insert', 'create PO');
								$resultset["pr_id"] = $insert;
								$resultset["pr_no"] = $prno;
							}else{
								$arrMessage["error"][] = "Failed to Add New PR";
								$this->core_layout->po_logs($insert, 'Failed to add new PO', 'insert', 'create PO');
							}
							
							$resultset["data"] = $arrData;
							$resultset["response"] = true;
						}else{
							$arrMessage["error"][] = "No PR Data Found!";
							$resultset["response"] = false;					
						} 
					}else{
						$resultset["response"] = false;
					}
					
				}
			}else{
				$arrMessage["error"][] = "Supplier name `{$supplierName}` is not registered on the supplier list!";
				$resultset["response"] = false;
			}
							
			
		}else{
			$arrMessage["error"][] = "No Post Data Found";
			$resultset["response"] = false;
		}
		
		$resultset["message"] = $arrMessage;
		return $resultset;
	}
	
	function sendEmailPendingPr($arrData = array()){
        $resultset = array();
		if($arrData){ $post = $arrData; }
		else{ $post = $this->input->post(); }
		
		if(isset($post['id'], $post['pr_no']) && $post['id'] && $post['pr_no']){
			$id = $post["id"];
			$prno = $post["pr_no"];
			
			$getMrsDet = $this->pr_head->get_by_id($id);
			$getMrsDetails = $this->pr_body->get_approved_pr($id);
			
			$sections = array();
			$projectData = $this->getPurchaseRequestProjectSection($id);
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
                // $ndata['item_Detail'] = $getMrsDetails;
                // $ndata['getMrsDet'] = $getMrsDet;

                // $message = "";
				// $message .= $this->load->view("templates/pr_template_updated", $ndata, true);
                // $module = "mrs_pr_new_resend";
                // $email_title = "Procurement System | {$prno}";
                // $content_title = "{$prno} for Approval";
                // $content = $message;

                // $overrideMailer = array();
                // $overrideMailer["email_user"] = "procureaide@gmail.com"; 
                // $overrideMailer["email_pass"] = "user!234";
				
				// if(isset($getMrsDet->company) && strtoupper($getMrsDet->company) == "HWC" && $hasSection == true){
				// 	$module = "mrs_pr_asphalt_dpwh_new_resend";
				// 	/*** $overrideMailer["send_to"] = array("cmdumancas@gmail.com");
				// 	$overrideMailer["send_cc"] = array("busysanalyst@gccph.com", "esa@gccph.com", "mbedang@gccph.com", "canvasser03@gccph.com");
				// 	$overrideMailer["send_bcc"] = array("jp01@gccph.com", "qmsassistant@gccph.com", "june1987paul@gmail.com"); ***/
				// 	/*** $overrideMailer["send_to"] = array("jp01@gccph.com");
				// 	$overrideMailer["send_cc"] = array("jp03@gccph.com"); ***/
				// }
				
                // $sent = $this->core_layout->send_email($module, $email_title, $content_title, $content, $overrideMailer);

                // if($sent){
                //     $resultset["response"] = true;
                // }else{
				// 	$resultset["response"] = false;
                // }
				// original source code

				$resultset["response"] = true; //temporary added
            }else{
                $resultset["response"] = false;
            }	
		}else{
			$resultset["response"] = false;
		}
		
		return $resultset;
	}

	function getPrItems($id=null, $prno=null){
		$resultset = array();
		if($id && $prno){
			$getMrsDet = $this->pr_head->get_by_id($id);
			$getMrsDetails = $this->pr_body->get_approved_pr($id);
			
			if($getMrsDetails){
				// original source code
                // $ndata = array();
                // $ndata['id'] = $id;
                // $ndata['pass_id'] = $id;
                // $ndata['item_Detail'] = $getMrsDetails;
				// $ndata['getMrsDet'] = $getMrsDet;

				// $message = "";
				// $message .= $this->load->view("templates/pr_template_updated", $ndata, true);
                // $module = "mrs_pr_new_resend";
                // $email_title = "Procurement System | {$prno}";
                // $content_title = "{$prno} for Approval";
                // $content = $message;

                // $overrideMailer = array();
                // $overrideMailer["email_user"] = "procureaide@gmail.com";
				// $overrideMailer["email_pass"] = "user!234";

				// $overrideMailer["send_to"] = array("june1987paul@gmail.com");
				// $overrideMailer["send_cc"] = array("julie.tolosa516@gmail.com");
				// $overrideMailer["send_bcc"] = array("jp01@gccph.com");

				// $sent = $this->core_layout->send_email($module, $email_title, $content_title, $content, $overrideMailer);

                // if($sent){
                //     $resultset["response"] = true;
                // }else{
				// 	$resultset["response"] = false;
				// 	print($this->email->print_debugger());
                // }
				// original source code
				
				$resultset["response"] = true; //temp
			}else{
				$resultset["response"] = false;
				$resultset["message"] = "Nodata1";
			}
		}else{
			$resultset["response"] = false;
			$resultset["message"] = "Nodata0";
		}

		return $resultset;
	}

	function sendEmailPendingPrTesting($arrData = array()){
        $resultset = array();
		if($arrData){ $post = $arrData; }
		else{ $post = $this->input->post(); }
		
		if(isset($post['id'], $post['pr_no']) && $post['id'] && $post['pr_no']){
			$id = $post["id"];
			$prno = $post["pr_no"];
			
			$getMrsDet = $this->pr_head->get_by_id($id);
			$getMrsDetails = $this->pr_body->get_approved_pr($id);
			
			$sections = array();
			$projectData = $this->getPurchaseRequestProjectSection($id);
			if($projectData){
				foreach ($projectData as $key => $value) {
					if(isset($value->section) && $value->section){
						$sections[] = strtoupper($value->section);
					}
				}
			}

			$hasSection = false;
			if(in_array("DPWH", $sections) || in_array("ASPHALT PLANT", $sections) || in_array("CONCRETE BATCHING", $sections)){ $hasSection = true; }

            if($getMrsDetails){
				// original source code
                // $ndata = array();
                // $ndata['id'] = $id;
                // $ndata['pass_id'] = $id;
                // $ndata['item_Detail'] = $getMrsDetails;
                // $ndata['getMrsDet'] = $getMrsDet;

                // $message = "";
				// $message .= $this->load->view("templates/pr_template_updated", $ndata, true);
                // $module = "mrs_pr_new_resend";
                // /*** $email_title = "Procurement System | {$prno}";
				// $content_title = "{$prno} for Approval"; ***/
				
                // $email_title = "lorem ipsum dollars";
                // $content_title = "whats up!";
                // $content = $message;

                // $overrideMailer = array();
                // /*** $overrideMailer["email_user"] = "gccmrs@gmail.com";
				// $overrideMailer["email_pass"] = "user#!234"; ***/
				// $overrideMailer = array();
				// $overrideMailer["email_user"] = "mrs.procurement@gccph.com";
				// $overrideMailer["email_pass"] = "user!234";
				
				// $overrideMailer["send_to"] = array("june1987paul@gmail.com");
				// $overrideMailer["send_cc"] = array("julie.tolosa516@gmail.com");
				// $overrideMailer["send_bcc"] = array("jp01@gccph.com");

				// $tempConfig = array();
				// $tempConfig["protocol"] = "smtp";
				// $tempConfig["smtp_host"] = "mail.gccph.com";
				// $tempConfig["smtp_port"] = 465;
				
				// $overrideMailer["config"] = $tempConfig;

				// if(isset($getMrsDet->company) && strtoupper($getMrsDet->company) == "HWC" && $hasSection == true){
				// 	$module = "mrs_pr_asphalt_dpwh_new_resend";
				// 	/*** $overrideMailer["send_to"] = array("cmdumancas@gmail.com");
				// 	$overrideMailer["send_cc"] = array("busysanalyst@gccph.com", "esa@gccph.com", "mbedang@gccph.com");
				// 	$overrideMailer["send_bcc"] = array("jp01@gccph.com", "qmsassistant@gccph.com", "june1987paul@gmail.com"); ***/
				// 	/*** $overrideMailer["send_to"] = array("jp01@gccph.com");
				// 	$overrideMailer["send_cc"] = array("jp03@gccph.com"); ***/
				// }
				
                // $sent = $this->core_layout->send_email($module, $email_title, $content_title, $content, $overrideMailer);

                // if($sent){
                //     $resultset["response"] = true;
                // }else{
				// 	$resultset["response"] = false;
				// 	print($this->email->print_debugger());
                // }
				// original source code
                $resultset["response"] = true; // true
            }else{
                $resultset["response"] = false;
            }	
		}else{
			$resultset["response"] = false;
		}
		
		return $resultset;
	}
	
	function getPurchaseRequestProjectSection($prid=null){
		$arrData = array();
		if($prid){
			$sqlSelect = "a.id as pr_id, IFNULL(IF(d.project = 'other', d.other_project, d.project), d.project) as project, ";
			$sqlSelect .= "IFNULL(IF(d.section = 'other section', IFNULL(d.section, d.other_section), IF(d.section > 0, e.desc, d.section)), e.desc) as section, ";
			$sqlSelect .= "IFNULL(IF(d.delivery_location = 'other', d.other_location, d.delivery_location), d.delivery_location) as delivery_location, ";
			$sqlSelect .= "d.purpose, d.purpose_reason";

			$this->db->select($sqlSelect);
			$this->db->from("gccmrs.pr_head a");
			$this->db->join("gccmrs.pr_body2 b", "b.pr_id = a.id");
			$this->db->join("gccmrs.mrsdetails c", "c.id = b.mrsbody_id");
			$this->db->join("gccmrs.mrshead d", "d.id = c.mrshead_id");
			$this->db->join("gccmrs.section e", "e.id = d.section", "LEFT");
			$this->db->where("a.id", $prid);
			$query = $this->db->get();

			if($query->num_rows() > 0){
				$arrData = $query->result();
			}
		}
		return $arrData;
	}
	
	function sendEmailPendingPr_old121818($arrData = array()){
		$resultset = array();
		if($arrData){ $post = $arrData; }
		else{ $post = $this->input->post(); }
		
		if(isset($post['id'], $post['pr_no']) && $post['id'] && $post['pr_no']){
			$id = $post["id"];
			$prno = $post["pr_no"];
			
			$getMrsDet = $this->pr_head->get_by_id($id); 
			$getMrsDetails = $this->pr_body->get_approved_pr($id);
			
			$ndata = array();
			$ndata['id'] = $id;
			$ndata['pass_id'] = $id;
			$ndata['item_Detail'] = $getMrsDetails;
			$ndata['getMrsDet'] = $getMrsDet;
			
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
			$this->email->to("cmdumancas@gmail.com");
			$this->email->cc('jp01@gccph.com, busysanalyst@gccph.com, qmsassistant@gccph.com');
			
			/* $this->email->to("june1987paul@gmail.com");
			$this->email->cc('jp01@gccph.com'); */
			
			/*** $this->email->to("0judy.mathew@g2xmail.top"); ***/
			/*** $this->email->to("julie.tolosa516@gmail.com");
			$this->email->cc('procureaide@gmail.com, qmsassistant@gccph.com, julie.tolosa516@gmail.com'); ***/
			
			$subject = "PR No: {$prno}";
			$message = "";
			/* $message .= $this->load->view("templates/pr3", $ndata, true); */
			$message .= $this->load->view("templates/pr_template_updated", $ndata, true);
			$this->email->subject($subject);
			$this->email->message($message);
			$sent = $this->email->send();
			
			if($sent){
				$resultset["response"] = true;
			}else{
				$resultset["response"] = false;
			}	
		}else{
			$resultset["response"] = false;
		}
		
		return $resultset;
	}
	
	protected function getMrsData($id=null){
		$this->db->select("a.*, b.mrsnumber, b.mrscontrolno, b.project");
		$this->db->from("gccmrs.mrsdetails as a");
		$this->db->join("gccmrs.mrshead as b", "b.id = a.mrshead_id");
		$this->db->where("a.id", $id);
		$query = $this->db->get();
		if($query->num_rows() == 1){
			return $query->row_array();
		}else{
			return false;
		}
	}
}