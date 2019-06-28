<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Mrsdetails_email extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->model('Mrs_m', 'test');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('referencenumber_m', 'refno');
        $this->load->model('CanvasedSuppliers_m', 'canvas_model');
        $this->load->model('Inventoryitems_m', 'InventoryitemsTbl');
        $this->load->model('Project_m', 'tblProject'); 
        $this->load->model('Section_m', 'tblSection');
        $this->load->model('Uom_m', 'uom'); 
        $this->load->model('Inventoryitems_m', 'items'); 
        $this->load->model('Suppliers_m', 'Suppliers');
        $this->load->model('Employees_m', 'emp'); //Items is the name of Items_model
        $this->load->model('Company_m', 'company');
        $this->load->model('Quotation_m', 'tblQuotation');
        $this->load->model('Pr_head_m', 'prheadtbl');
        $this->load->model('Pr_body_m', 'prbodytbl');
        $this->load->model('Users_m', 'tblusers');
        $this->load->model('itemsupplier_m', 'tblItemSupplier'); 
        $getGeneratedMrsNo="";
        $this->load->library('session');
    }
    
    public function index(){}

    public function mrs_request_status($status,$id)
    {
        //$last_record = $this->prheadtbl->get_last_record();
       $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            //'prno' => $prno,
            'approved_by' => 'Charles M. Dumancas',
            'approved_dt' => date("Y-m-d"),
            'pr_status' =>  "PR ".$status
        );        
        $this->prheadtbl->update(array('id' => $id), $data);

        $get_mrs_ids = $this->prbodytbl->get_by_pr_id($id);

        foreach ($get_mrs_ids as $key) {
            $data = array(
            //'itempr' =>  $prno
            'itemStatus' => "PR ".$status
            ); 
            $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data);
        }

        redirect('Pr_head?id='.$id);
    }
	
	private function allowPrPending($id){
		$this->db->from("gccmrs.pr_head");
		$this->db->where("id", $id);
		$this->db->where("pr_status !=", "DONE PO");
		$this->db->where("pr_status", "PR PENDING");
		$query = $this->db->get();
		if($query->num_rows() == 1){ return true; }
		else{ return false; }
	}
	 
	public function mrs_request_approval($id){
		$urlRedirect = "pr_head/pr_list";
		if($id){
			$resp = $this->allowPrPending($id);
			if($resp){
				$urlRedirect = "pr_head/pr_dt?id={$id}&status=ForApproved";
			}else{
				$status = "";
				$query = $this->db->get_where("gccmrs.pr_head", array("id"=>$id));
				if($query->num_rows() == 1){
					$row = $query->row();
					switch(strtolower($row->pr_status)){
						case "done po": $status = "prDonePO"; break; 
						case "approved pr": $status = "prApproved"; break; 
						case "disapproved pr": $status = "prDisapproved"; break; 
					}
				}
				
				if($status){
					$urlRedirect = "pr_head/pr_dt?id={$id}&status={$status}";
				}else{
					$urlRedirect = "pr_head/pr_dt?id={$id}";
				}
			}
		}
		
		redirect($urlRedirect, "refresh");
	}
	
    public function mrs_request_status_offline($status, $id){
		$emailSent = false;
		if($status == "Approved" || $status == "Approve"){ $status = "Approved"; }
		if($status == "Disapproved" || $status == "Disapprove"){ $status = "Disapproved"; }
		
		$prStatus = "{$status} PR";
		$urlRedirect = "pr_head/pr_list";
		if($id){
			$urlRedirect = "pr_head/pr_dt?id={$id}";
			$resp = $this->allowPrPending($id);
			if($resp){
				$prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
				$data = array(
					'approved_by' => 'Charles M. Dumancas',
					'approved_dt' => date("Y-m-d"),
					'pr_status' =>  $prStatus,
				);
				
				$this->prheadtbl->update(array('id' => $id), $data);
				$get_mrs_ids = $this->prbodytbl->get_by_pr_id($id);
				if($get_mrs_ids){
					foreach ($get_mrs_ids as $key) {
						$data1 = array('itemStatus' => "{$status} Item", 'itempr' => $prno); 
						$this->mrsdetails->update(array('id' => $key->mrsbody_id), $data1);

						$data2 = array('itempr' => $prno); 
						$this->prbodytbl->update(array('mrsbody_id' => $key->mrsbody_id), $data2);

						if($status=="Hold"){
							$data3 = array(
								'itemstatus' => "Hold"
							); 
							 $this->prbodytbl->update(array('mrsbody_id' => $key->mrsbody_id), $data3);
							 $update_itemsupplier = array(
										'status' => 'Hold Item',
									); 
									$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
						}

						if($status=="Disapproved"){
							$data4 = array('itemstatus' => 'Disapproved Item'); 
							$this->prbodytbl->update(array('mrsbody_id' => $key->mrsbody_id), $data4);
							$update_itemsupplier = array('status' => 'Disapproved Item'); 
							$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
						}

						if($status=="Approved"){
							$data4 = array('itemstatus' => "Approved Item"); 
							$this->prbodytbl->update(array('mrsbody_id' => $key->mrsbody_id), $data4);
							$update_itemsupplier = array('status' => 'Approved Item');
							$this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
						}
					}

					$prHead = $this->db->get_where("gccmrs.pr_head", array("id"=>$id));
					if($prHead->num_rows() == 1){
						$row = $prHead->row_array();
						if($row){
							$itemStatus = "";
							
							switch($status){
								case "Approved": $itemStatus = "Approved Item"; break;
								case "Disapproved": $itemStatus = "Disapproved Item"; break;
								case "Hold": $itemStatus = "Hold"; break;
								default: $itemStatus = ""; break;
							}
							
							$remarks = $status;
							
							$postData = array();
							$postData["id"] = $row["id"];
							$postData["pr_no"] = $row["prno"];
							$postData["status"] = $itemStatus;
							$postData["remarks"] = $remarks;
							
							$sentx = $this->prbodytbl->sendEmailTemplate($postData);
							if($sentx){
								$emailSent = true;
							}
						}
					}

					$urlRedirect = "pr_head/pr_dt?id={$id}&status={$status}&emailsent={$emailSent}";
				}
			}else{
				$urlRedirect = "pr_head/pr_dt?id={$id}&is_ticked=true"; 
			}
		}
		
		redirect($urlRedirect, "refresh");
    }

    public function ajax_send_email($id)
    {       
        $getMrsDet = $this->prheadtbl->get_by_id($id); 
        $getMrsDetails = $this->prbodytbl->get_approved_pr($id);
        //$getMrsDetails = $this->mrsdetails->get_datatables_list_mrshead($id);
        $datas['item_Detail'] = $getMrsDetails;
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['item_Detail1'] = $this->load->model('Mrs_detail_m');
        $datas['id'] = $id;
        
        $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            'prno' => $prno,
        );        
        $this->prheadtbl->update(array('id' => $id), $data);

        $this->test->update(array('id' => $id), $data);

        $get_mrs_ids = $this->prbodytbl->get_by_pr_id($id);
        
        foreach ($get_mrs_ids as $key) {
            $data2 = array(
            'itempr' =>  $prno
            ); 
            //$this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);
            $this->test->update(array('mrsnumber' => $key->mrsno), $data);
        }

        $config = Array(
           'protocol' => 'smtp',
           'smtp_host' => 'ssl://smtp.googlemail.com',  
           'smtp_port' => 465, 
           'smtp_user' => 'procureaide@gmail.com',
           'smtp_pass' => 'user!234',
           'mailtype'  => 'html', 
           'charset'   => 'utf-8',//'iso-8859-1'
        );   

        $this->load->library('email', $config);
        $this->email->set_newline("\r\n");
        $this->email->from("procureaide@gccph.com", "Procurement System");
        $this->email->to("jc0cjp@gmail.com");
        /*$this->email->cc('jclucasan@gccph.com');
        $this->email->cc('procureaide@gmail.com');*/

        if($getMrsDet->company=="GCC"||$getMrsDet->company=="MT AGG"||$getMrsDet->company=="Money Mill"||$getMrsDet->company=="7 11"||$getMrsDet->company=="Bago Crusher")
        {
            $this->email->cc('amsartorio@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
        }
        if($getMrsDet->company=="Crossscap"||$getMrsDet->company=="HWC"||$getMrsDet->company=="Wegaplas")
        {
            $this->email->cc('ccdelapaz@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
        }
        if($getMrsDet->company=="Proxima"||$getMrsDet->company=="VOP"||$getMrsDet->company=="TCD"||$getMrsDet->company=="One Comm"||$getMrsDet->company=="Lizares"||$getMrsDet->company=="Lacatan"||$getMrsDet->company=="Claparols")
        {
            $this->email->cc('proxfin@gccph.com,jclucasan@gccph.com,procureaide@gmail.com');
        }

        $message = '';

        $sup  = $this->Suppliers->get_by_id($getMrsDet->supplier);
        $message.="<b>Supplier: </b>".$sup->supplier_name."<br>";
        $message.="<b>Address: </b>".$getMrsDet->address."<br>";
        $message.="<b>Contact No: </b>".$getMrsDet->contact_person."<br>";
        //$message.="Delivery: ".$getMrsDet->delivery."<br>";
        $message.="<b>Term: </b>".$getMrsDet->term."<br>";
        $message.="<b>Request Date: </b>".$getMrsDet->req_date."<br>";
        $message.="<b>PR Status: </b>".$getMrsDet->pr_status."<br>";

       
                $this->email->subject("PR No:".$prno);
                $message.=$this->input->post('content');
                $message.= $this->load->view('templates/pr2',$datas,TRUE);
                $this->email->message($message);
                $aa= $this->email->send();


    }

    public function send_po($status,$id)
    {
        //$last_record = $this->prheadtbl->get_last_record();
        $prno = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            'prno' => $prno,
            'pr_status' =>  "PR ".$status
        );        
        $this->prheadtbl->update(array('id' => $id), $data);
        redirect('Pr_head?id='.$id);
    }

    public function send_email_po($status,$id)
    {
        //$last_record = $this->prheadtbl->get_last_record();
        $pono = "PO".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            'pono' => $pono,
            'pr_status' =>  $status." PO"
        );        
        $this->prheadtbl->update(array('id' => $id), $data);

        $get_mrs_ids = $this->prbodytbl->get_by_pr_id($id);

        foreach ($get_mrs_ids as $key) {
            $data = array(
            'itempo' =>  $pono,
            'itemStatus' => $status." PO"
            ); 
            $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data);
        }

        

        $get_mrs_ids2 = $this->prbodytbl->get_approved_pr($id);  
        foreach ($get_mrs_ids2 as $key) {
            $data = array(
            'pr_status' =>  $status." PO",
            //'po_status' =>  $status." PO",
            ); 
            $this->prbodytbl->update(array('pr_id' => $key->pr_id,'pr_status' => "Pending PO"), $data);
        }

        redirect('Pr_head?id='.$id);
    }

}
