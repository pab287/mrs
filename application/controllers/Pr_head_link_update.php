<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pr_head_link_update extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Mrs_m','test');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('Pr_head_m', 'prheadtbl');
        $this->load->model('Pr_body_m', 'prbodytbl');
        $this->load->model('Canvasedsuppliers_m', 'canvas_model');
        $this->load->model('Suppliers_m', 'tblSuppliers');
        $this->load->model('Users_m', 'tblusers');
        $this->load->model('Project_m', 'tblProject'); 
        $this->load->model('itemsupplier_m', 'tblItemSupplier');
        $this->load->helper('url');
        $this->load->database();
    }
    
    public function index(){
		$post = $this->input->post();
		$resultset = array();
		$emailSent = false;

		if(isset($post["id"], $post["type"]) && $post["id"] && $post["type"]){
			$id= $post["id"];
			$type= $post["type"];
			$remarks= $post["remarks"];
			$itemStatus = "";
			$get_pr_head = $this->prbodytbl->get_by_pr_head_id($id);
			if($type == "approve"){      
				$itemStatus = "Approved PO";
				$data = array('itemStatus'=>'Approved PO');    
				$wherePrBody = array('itemStatus'=>'PO For Approval', 'pr_id' => $id);
				$this->prbodytbl->update($wherePrBody, $data);
				
				$pr_head = array('pr_status' => 'Approved PO', 'approved_dt' => date('Y-m-d'));    
				$this->prheadtbl->update(array('id' => $id), $pr_head);
				
				foreach ($get_pr_head as $key){
					/*** mrs table ***/
					$update_mrsdetail = array('itemStatus' => 'Approved PO'); 
					$this->mrsdetails->update(array('id'=>$key->mrsbody_id, 'itemStatus'=>'PO For Approval'), $update_mrsdetail);
					
					$updateCancelled = array("itemStatus"=>"FOR CANVASSING", "itempr"=>NULL);
					$this->mrsdetails->update(array('id'=>$key->mrsbody_id, 'itemStatus'=>'Recanvassed PO'), $updateCancelled);

					/*** supplier table ***/
					$update_itemsupplier = array('status' => 'Approved PO'); 
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'PO For Approval'), $update_itemsupplier);
					
					if($remarks){
						$supplierId = $key->itemsupplier_id;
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
								$itemSupplierRemarks = $this->db->update("gccmrs.itemsupplier", $dataUpdate, array("id"=>$supplierId, "status"=>"Approved PO"));
							}
						}
					}
					
					$updateCancelledSupplier = array(
						"prno"=>NULL, "s1isawarded"=>0, 
						"s2isawarded"=>0, "s3isawarded"=>0, 
						"s4isawarded"=>0, "s5isawarded"=>0);
					
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'PENDING'), $updateCancelledSupplier);
					
					$this->core_layout->po_logs($id, 'Successfully Approved PO', 'update', 'Approved PO');
				}
			}

			/* if($type == "hold"){
				$itemStatus = "Hold Item";
				$data = array('itemStatus' => 'Hold Item');    
				$array = array('itemStatus !=' => 'remove item', 'pr_id' => $id);
				$this->prbodytbl->update($array, $data);
				
				$pr_head = array('pr_status' => 'Hold PR');    
				$this->prheadtbl->update(array('id' => $id), $pr_head);

				foreach ($get_pr_head as $key){
					$update_mrsdetail = array('itemStatus' => 'Hold Item'); 
					$this->mrsdetails->update(array('id' => $key->mrsbody_id), $update_mrsdetail);

					$update_itemsupplier = array('status' => 'Hold Item'); 
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
					
					if($remarks){
						$supplierId = $key->itemsupplier_id;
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
							}
						}
					}
					
					$updateCancelledSupplier = array(
						"prno"=>"", "s1isawarded"=>0, 
						"s2isawarded"=>0, "s3isawarded"=>0, 
						"s4isawarded"=>0, "s5isawarded"=>0);
					
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'PENDING'), $updateCancelledSupplier);
				}
			} */
			
			if($type == "disapprove"){
				$itemStatus = "Disapproved PO";
				$data = array('itemStatus' => 'Disapproved PO');    
				$wherePrBody = array('itemStatus'=>'PO For Approval', 'pr_id' => $id);
				$this->prbodytbl->update($wherePrBody, $data); 
				
				$pr_head = array('pr_status' => 'Disapproved PO');    
				$this->prheadtbl->update(array('id'=>$id), $pr_head);  

				foreach ($get_pr_head as $key){
					$update_mrsdetail = array('itemStatus' => 'Disapproved PO'); 
					$this->mrsdetails->update(array('id'=>$key->mrsbody_id, 'itemStatus'=>'PO For Approval'), $update_mrsdetail);
					
					$updateCancelled = array("itemStatus"=>"FOR CANVASSING", "itempr"=>NULL);
					$this->mrsdetails->update(array('id'=>$key->mrsbody_id, 'itemStatus'=>'Recanvassed PO'), $updateCancelled);
					
					$update_itemsupplier = array('status' => 'Disapproved PO'); 
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'PO For Approval'), $update_itemsupplier);
					
					if($remarks){
						$supplierId = $key->itemsupplier_id;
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
								$itemSupplierRemarks = $this->db->update("gccmrs.itemsupplier", $dataUpdate, array("id"=>$supplierId, "status"=>"Disapproved PO"));
							}
						}
					}
					
					$updateCancelledSupplier = array(
						"prno"=>"", "s1isawarded"=>0, 
						"s2isawarded"=>0, "s3isawarded"=>0, 
						"s4isawarded"=>0, "s5isawarded"=>0);
					
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'PENDING'), $updateCancelledSupplier);
					$this->core_layout->po_logs($id, 'Successfully Disapproved PO For Approval', 'update', 'Disapprove PO');
				}
			}

			if($type == "cancel"){
				$itemStatus = "Cancelled PO";
				$data = array('itemStatus' => 'Cancelled PO');    
				$wherePrBody = array('itemStatus'=>'PO For Approval', 'pr_id' => $id);
				$this->prbodytbl->update($wherePrBody, $data); 
				
				$pr_head = array('pr_status' => 'Cancelled PO');    
				$this->prheadtbl->update(array('id'=>$id), $pr_head);  

				foreach ($get_pr_head as $key){
					$update_mrsdetail = array('itemStatus' => 'Cancelled PO'); 
					$this->mrsdetails->update(array('id'=>$key->mrsbody_id, 'itemStatus'=>'PO For Approval'), $update_mrsdetail);
					
					$updateCancelled = array("itemStatus"=>"FOR CANVASSING", "itempr"=>NULL);
					$this->mrsdetails->update(array('id'=>$key->mrsbody_id, 'itemStatus'=>'Recanvassed PO'), $updateCancelled);
					
					$update_itemsupplier = array('status' => 'Cancelled PO'); 
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'PO For Approval'), $update_itemsupplier);
					
					if($remarks){
						$supplierId = $key->itemsupplier_id;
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
								$itemSupplierRemarks = $this->db->update("gccmrs.itemsupplier", $dataUpdate, array("id"=>$supplierId, "status"=>"Cancelled PO"));
							}
						}
					}
					
					$updateCancelledSupplier = array(
						"prno"=>"", "s1isawarded"=>0, 
						"s2isawarded"=>0, "s3isawarded"=>0, 
						"s4isawarded"=>0, "s5isawarded"=>0);
					
					$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id, 'status'=>'FOR CANVASSING'), $updateCancelledSupplier);

					$this->core_layout->po_logs($id, 'Successfully Cancelled PO For Approval', 'update', 'Cancel PO');
				}
			}
			
			$prHead = $this->db->get_where("gccmrs.pr_head", array("id"=>$id));
			if($prHead->num_rows() == 1){
				$row = $prHead->row_array();
				if($row){
					$postData = array();
					$postData["id"] = $row["id"];
					$postData["pr_no"] = $row["prno"];
					$postData["status"] = $itemStatus;
					$postData["remarks"] = $remarks;
					
					// $sentx = $this->prbodytbl->sendEmailTemplate($postData); -> original source code
					// if($sentx){
					// 	$emailSent = true;
					// }
				}
			}
			
			$resultset["redirect"] = site_url("pr_head/pr_list");
			$resultset["response"] = true;
		}else{
			$resultset["response"] = false;
		}
		$resultset["email_sent"] = $emailSent;
		echo json_encode($resultset);
    }

	public function undo_po(){
		$data = $this->prheadtbl->undoDone();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}
}