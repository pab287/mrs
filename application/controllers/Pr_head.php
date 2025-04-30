<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pr_head extends CI_Controller
{
	private $editPrList, $managePr;
    public function __construct(){
        parent::__construct();
        $this->load->model('Mrs_m','test');
        $this->load->model('Mrs_detail_m', 'mrsdetails');
        $this->load->model('Pr_head_m', 'prheadtbl');
        $this->load->model('Pr_body_m', 'prbodytbl');
        $this->load->model('Canvasedsuppliers_m', 'canvas_model');
        $this->load->model('Suppliers_m', 'tblSuppliers');
        $this->load->model('Users_m', 'tblusers');
        $this->load->model('Project_m', 'tblProject');
		$this->load->model('canvassed_m', 'canvassed');		
        $this->load->model('itemsupplier_m', 'tblItemSupplier');
        $this->load->helper('url');
        $this->load->database();
        $this->load->library('session');
		
		$this->core_layout->updateUserPrivileges("gccmrs");
		$this->editPrList = $this->core_layout->getUserPrivilege("edit_pr_list");
		$this->managePr = $this->core_layout->getUserPrivilege("manage_pr");
    }
    
    public function index()
    {
        if($this->session->userdata('logged_in'))
        {
			$this->core_layout->setPageIdentifier("pr_list");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_pr") {
                    $viewpage = TRUE;
                }
            }
            $datas['suppliers'] = $this->tblSuppliers->get_datatables();
            $datas['project'] = $this->tblProject->get_datatables();
            //if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                //$this->load->view('Pr_details_v',$datas);
                $this->load->view('new_pr_v',$datas);
                $this->load->view('templates/footer');
            //} else if ($viewpage == "") {
            //    redirect('dashboard', 'refresh');   
            //}
        }
        else
        {
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }   
    }
	
	function email_settings(){
		// $from = "procureaide@gccph.com";
		// $to = "jclucasan@gccph.com";
		
		// $cccSender = array();
		// $cccSender[] = "procureaide@gccph.com";
		// $cccSender[] = "jclucasan@gccph.com";
		// $ccData = serialize($cccSender);
		
		// $arrData = array();
		// $arrData["from"] = $from;
		// $arrData["to"] = $to;
		// $arrData["cc"] = $ccData;
		// echo "<pre>";
		// var_dump($arrData);
		// echo "</pre>";
		
		// $temp = $this->getEmailTemplate("procurement_system");
		// if($temp){
		// 	echo "<pre>";
		// 	var_dump($temp);
		// 	echo "</pre>";
		// }
	}
	
	function getEmailTemplate($name=null){
		if($name){
			$query = $this->db->get_where("gccmrs.email_to",array("name"=>$name));
			if($query->num_rows() == 1){
				$row = $query->row_array();
				if($row){
					$ccData = unserialize($row["cc_sender"]);
					$row["cc_sender"] = $ccData;
					return $row;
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
    
    function pr_mass_approval(){
        $data = $this->prheadtbl->updatePrStatus();
        $this->output
            ->set_content_type('json')
            ->set_output(json_encode($data));
    }
    
	function email_pr(){
		$session_data = $this->session->userdata('logged_in');
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		$privileges = $session_data['privileges'];
		$viewpage = "";
		
		$itemStatus = "Disapproved Item";
		$id = 187;
		$remarks = "test";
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
		/* $this->load->view('templates/header');
		$this->load->view('templates/nav',$data); */
		$this->load->view('templates/email-pr_template2', $ndata);
		/* $this->load->view('templates/footer'); */
	}
	
    public function pr_edit_dt($id=null){
		$session_data = $this->session->userdata('logged_in');
		if($session_data){
			$data = array();
			$data['id'] = $session_data['id'];
			$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
			$data['privileges'] = $session_data['privileges'];
			$data['group_id'] = $session_data['group_id'];
			
			$this->load->view('templates/header');
			$this->load->view('templates/nav',$data);
			$this->load->view('pr_edit_items');
			$this->load->view('templates/footer');			
		}else{
			redirect(login_url(), "refresh");
		}
	}
	
    public function pr_dt(){
		$this->core_layout->addCss("plugins/bootstrap-table-mobile/bootstrap-table.min.css");
		$this->core_layout->addJs("plugins/bootstrap-table-mobile/bootstrap-table.min.js");
		$this->core_layout->addJs("js/maskMoney/jquery.maskMoney.js");
		
		$session_data = $this->session->userdata('logged_in');
		$data['id'] = $session_data['id'];
		$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
		$data['privileges'] = $session_data['privileges'];
		$data['group_id'] = $session_data['group_id'];
		$privileges = $session_data['privileges'];
		$viewpage = "";
		
		$get = $this->input->get();
		$prId = (isset($get["id"]) && $get["id"])? $get["id"]: 0;
		$prStatusRenderer = (isset($get["status"]) && $get["status"])? $get["status"]: "undefined";
		
		if($prStatusRenderer == "ForApproved" && $prId){
			$prQuery = $this->db->get_where("gccmrs.pr_head", array("id"=>$prId));
			if($prQuery->num_rows() == 1){
				$row = $prQuery->row();
				
				if($row->pr_status !== "PR For Approval" && $row->pr_status == "DONE PO" && $row->pr_status !== "PO For Approval"){
					redirect(site_url("pr_head/pr_dt?id={$prId}&status=prDonePO"), "refresh");
				}
				if($row->pr_status !== "PR For Approval" && $row->pr_status == "Approved PR" && $row->pr_status !== "PO For Approval" && $row->pr_status == "Approved PO"){
					redirect(site_url("pr_head/pr_dt?id={$prId}&status=prApproved"), "refresh");
				}
				if($row->pr_status !== "PR For Approval" && $row->pr_status == "Disapproved PR" && $row->pr_status !== "PO For Approval" && $row->pr_status == "Disapproved PO"){
					redirect(site_url("pr_head/pr_dt?id={$prId}&status=prDisapproved"), "refresh");
				}
				if($row->pr_status !== "PR For Approval" && $row->pr_status == "Cancelled PR" && $row->pr_status !== "PO For Approval" && $row->pr_status == "Cancelled PO"){
					redirect(site_url("pr_head/pr_dt?id={$prId}&status=prCancelled"), "refresh");
				}
				if($row->pr_status !== "PR For Approval" && $row->pr_status == "Recanvassed PR" && $row->pr_status !== "PO For Approval" && $row->pr_status == "Recanvassed PO"){
					redirect(site_url("pr_head/pr_dt?id={$prId}&status=prRecanvassed"), "refresh");
				}
			}
		}
		
		if($prId){ $this->prbodytbl->updatePrStatus($prId); }
		/* $prActions = $this->prBodyPendingItems($prId);
		$baseAction = $this->prHeadApproved($prId);
		$actions = ($baseAction == false && $prActions == true)? true: false; */
		$actions = true;
		
		$prPending = $this->prBodyPendingItems($prId);
		$prPendingRecanvass = $this->prBodyRecanvassItems($prId);
		$prCancelled = $this->prBodyCancelledItems($prId);
		
		$prPendingHead = $this->prHeadPending($prId);
		$_prPending = ($prPendingHead && $prPending)? true: false;
		
		$prApproved = $this->prHeadApproved($prId);
		$prDonePo = $this->prHeadDonePo($prId);
		// $approvedPR = ($prApproved || $prDonePo)? true: false;
		$approvedPR = $this->prHeadApproved($prId);
		$donePo = $this->prHeadDonePo($prId);
		$received = $this->prHeadReceived($prId);

		$prDisapproved = $this->prHeadDisapproved($prId);
		
		$data["_state"] = array("pending"=>$_prPending, "recanvass"=>$prPendingRecanvass, "cancelled"=>$prCancelled,"approved"=>$approvedPR, "disapproved"=>$prDisapproved, "donePo" => $donePo, "received" => $received);
		
		$astate = ($prDisapproved == false && $prApproved == false)? true: false;

        $check_po_for_approval = $this->prheadtbl->checkHasPOforApproval($prId);
        $data['has_po_for_approval'] = $check_po_for_approval;
		
		$data["enable_top_action"] = $astate;
		$data["enable_approve"] = $astate;
		$data["disapproved"] = $prDisapproved;
		$data["pending_pr"] = $prPendingHead;
		
		$data["enable_actions"] = $actions;
		$data["pr_approve_disapprove"] = $this->prApproveDisapprove($prId);
		$this->load->view('templates/header');
		$this->load->view('templates/nav',$data);
		$this->load->view('pr_dt');
		$this->load->view('templates/footer');
    }
	
	private function prApproveDisapprove($id=null){
		$this->db
		->from("gccmrs.pr_head")
		->where("id", $id)
		->group_start()
			->where("pr_status", "approved pr")
			->or_where("pr_status", "disapproved pr")
		->group_end()
        ->group_start()
			->or_where("pr_status", "approved po")
			->or_where("pr_status", "disapproved po")
		->group_end();;
		
		$query = $this->db->get();
		
		if($query->num_rows() == 1){
			return true;
		}else{
			return false;
		}
	}
	
	private function prBodyPendingItems($prId=null){
		if($prId){
			$where = array(
				"pr_id"=> $prId,
				"itemstatus"=> "PO For Approval"
			);
			
			$prBody = $this->db->get_where("gccmrs.pr_body2", $where);
			if($prBody->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	private function prBodyRecanvassItems($prId=null){
		if($prId){
			$where = array(
				"pr_id"=> $prId,
				"itemstatus"=> "Recanvassed PO",
				"itemstatus !="=> "PO For Approval", 
			);
			
			$prBody = $this->db->get_where("gccmrs.pr_body2", $where);
			if($prBody->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	private function prBodyCancelledItems($prId=null){
		if($prId){
			$where = array(
				"pr_id"=> $prId,
				"itemstatus"=> "Cancelled PO"
			);
			
			$prBody = $this->db->get_where("gccmrs.pr_body2", $where);
			if($prBody->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	private function prHeadPending($prId=null){
		if($prId){
			$this->db->where("id", $prId);
			$this->db->where("pr_status", "PO For Approval");
			$this->db->from("gccmrs.pr_head");
			$prHead = $this->db->get();
			
			if($prHead->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	private function prHeadApproved($prId=null){
		if($prId){
			$this->db->where("id", $prId);
			$this->db->where("pr_status !=", "PO For Approval");
			$this->db->where("pr_status", "Approved PO");
			$this->db->from("gccmrs.pr_head");
			$prHead = $this->db->get();
			
			if($prHead->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	private function prHeadDonePo($prId=null){
		if($prId){
			$this->db->where("id", $prId);
			$this->db->where("pr_status !=", "PO For Approval");
            $this->db->group_start();
			$this->db->where("pr_status", "DONE PO");
			$this->db->or_where("pr_status", "Done PO");
            $this->db->group_end();
			$this->db->from("gccmrs.pr_head");
			$prHead = $this->db->get();
			
			if($prHead->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
	private function prHeadDisapproved($prId=null){
		if($prId){
			$where = array(
				"id"=> $prId,
				"pr_status"=> "Disapproved PO"
			);
			
			$prHead = $this->db->get_where("gccmrs.pr_head", $where);
			if($prHead->num_rows() > 0){
				$updatedCount = 0;
				$prBody = $this->db->get_where("gccmrs.pr_body2", array("pr_id"=>$prId));
				if($prBody->num_rows() > 0){
					foreach($prBody->result() as $rs){
						$dataBody = array();
						$dataBody["itemstatus"] = "Disapproved Item";
						
						$whereBody = array();
						$whereBody["id"] = $rs->id;
						
						$updated = $this->db->update("gccmrs.pr_body2", $dataBody, $whereBody);
						if($updated){
							$updatedCount++;
						}
					}
				}
				
				if($updatedCount == $prBody->num_rows()){ return true; }
				else{ return false;	}
			}
			else{ return false; }
		}else{ return false; }
	}

    private function prHeadReceived($prId=null){
		if($prId){
			$this->db->where("id", $prId);
			$this->db->where("pr_status !=", "PO For Approval");
			$this->db->where("pr_status", "Received");
			$this->db->from("gccmrs.pr_head");
			$prHead = $this->db->get();
			
			if($prHead->num_rows() > 0){ return true; }
			else{ return false; }
		}else{ return false; }
	}
	
    public function receiving()
    {
     
       if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['id'] = $session_data['id'];
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['privileges'] = $session_data['privileges'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if($privileges[$i]->privilege_name == "view_receiving")
                  {
                    $viewpage = TRUE;
                  }
            }
            if ($viewpage)
            {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('receving_v');
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }
        else
        {
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }
    }

    public function pr_list()
    {
        if($this->session->userdata('logged_in'))
        {
			$this->core_layout->setPageIdentifier("pr_list");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_pr") {
                    $viewpage = TRUE;
                }
            }
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Pr_list_v');               
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }
        else
        {
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }   
    }

    public function pr_body()
    {
        if($this->session->userdata('logged_in'))
        {
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_item_status") {
                    $viewpage = TRUE;
                }
            }
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('Pr_body_item_v');
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }
        else
        {
          //If no session, redirect to login page
          redirect('login', 'refresh');
        }   
    }
	
	function get_pr_status(){
		$resultset = array();
		$post = $this->input->post();
		if($post){
			$query = $this->db->get_where("gccmrs.pr_head", $post);
			if($query->num_rows() == 1){
				$row = $query->row();
				$approvedDate = date("F d, Y", strtotime($row->approved_dt));
				$prStatus = strtolower($row->pr_status);
				
				$message = "Current status of purchase request is `{$row->pr_status}`.";
				
				switch($prStatus){
					case "approved po": $message = "You have approved this purchase request last `{$approvedDate}`."; break; 
					case "disapproved po": $message = "You have disapproved this purchase request last `{$approvedDate}`."; break; 
				}
				$resultset["response"] = true;
				$resultset["toastr_msg"] = $message;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;			
		}
		
		echo json_encode($resultset);
	}
    
    private function generateRsNumberByPrId($id=null){
        $arrData = array();
        if($id){
            $this->db->select("rsno");
            $this->db->order_by("rsno", "ASC");
            $query = $this->db->get_where("gccmrs.pr_body2", array("pr_id"=>$id));
            if($query->num_rows() > 0){
                foreach($query->result() as $rs){
                    if(!in_array($rs->rsno, $arrData)){
                        $arrData[] = $rs->rsno;
                    }
                }
            }
        }

        return $arrData;
    }

    public function get_pr_listing($status=null){
        $session_data = $this->session->userdata('logged_in');
        $privileges = $session_data['privileges'];

        $list = array();
        if($status=='approved'){
            $list = $this->prheadtbl->get_pr_approved2();
        }else if($status=='hold'){
            $list = $this->prheadtbl->get_pr_hold();
        }else if($status=='pending'){
            $list = $this->prheadtbl->get_pr_pending2();
        }else if($status=='donepo'){
            $list = $this->prheadtbl->get_donepo();
        }else{
            $list = $this->prheadtbl->get_datatables();
        }

        if($list && count($list) > 0){
            $tempList = array();
            foreach ($list as $key => $lst) {
                $st = 'undefined';
                $btn = "";

                
                // $btn .= '<div class="dropdown">';
                // $btn .= '<button class="btn btn-default dropdown-toggle" type="button" id="about-us" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border: none; background-color: transparent"><b style="font-size: 18px" data-dropdown-parent="#test-td">...</b> </button>';
                // $btn .= '<ul class="dropdown-menu" aria-labelledby="about-us" style="min-width: 130px; box-shadow: unset;">';

                // switch(strtolower($lst->pr_status)){
                //     case "done po": $st = "prDonePO"; break;
                //     case "approved pr": $st = "prApproved"; break;
                //     case "disapproved pr": $st = "prDisapproved"; break;
                //     case "pr for approval": $st = "ForApproved"; break;
                //     case "cancelled pr": $st = "prCancelled"; break;
                //     case "pr for approval": $st = "prRecanvassed"; break;
                // }

                // for ($i=0; $i<sizeof($privileges); $i++) {
                //     if($privileges[$i]->privilege_name == "pr_view_only" || $privileges[$i]->privilege_name == "purchasers_action"){
                //         $btn .='<li><a class="btn btn-xs" href="javascript:void()" title="View" onclick="view_pr(' . "'" . $lst->id . "'" . ')" style="margin-right: 0 !important">View PO</a></li>';
                //     }
                //     if ($privileges[$i]->privilege_name == "purchasers_action") {
                //         $btn .='<li><a class="btn btn-xs" href="javascript:void()" title="Print" onclick="print_pr(' . "'" . $lst->id . "'" . ')" style="margin-right: 0 !important">Print PO</a></li>';
                //         $btn .='<li><a class="btn btn-xs" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $lst->id . "'" . ')" style="margin-right: 0 !important">Update QNE</a></li>';
                //     }
                //     if ($privileges[$i]->privilege_name == "cmd_view_pr_dt") {
                //         $btn .= '<li><a class="btn btn-xs" href="javascript:void(0);" title="View" onclick="check_pr(' . "'" . $lst->id . "','".$st."'".')" style="margin-right: 0 !important">View</li>';
                //     }
                //     if ($privileges[$i]->privilege_name == "view_receiving") {
                //         $btn .= '<li><a class="btn btn-xs" href="'.base_url().'pr_head/receiving?id='. $lst->id .'" title="Receive"  style="margin-right: 0 !important">Recieve PO</a></li>';
                //     }
                // }
                // $btn .= '</ul>';
                // $btn .= '</div>';

                switch(strtolower($lst->pr_status)){
                    case "done po": $st = "prDonePO"; break;
                    case "approved po": $st = "prApproved"; break;
                    case "disapproved po": $st = "prDisapproved"; break;
                    case "po for approval": $st = "ForApproved"; break;
                    case "cancelled po": $st = "prCancelled"; break;
                    case "po for approval": $st = "prRecanvassed"; break;
                }

                for ($i=0; $i<sizeof($privileges); $i++) {
                    if($privileges[$i]->privilege_name == "pr_view_only" || $privileges[$i]->privilege_name == "purchasers_action"){
                        $btn .='<a class="btn btn-sm btn-warning" href="javascript:void()" title="View" onclick="view_pr(' . "'" . $lst->id . "'" . ')"><i class="fa fa-eye"></i></a>';
                    }
                    if ($privileges[$i]->privilege_name == "purchasers_action") {
                        $btn .='<a class="btn btn-sm yellow-soft" href="javascript:void()" title="Print" onclick="print_pr(' . "'" . $lst->id . "'" . ')"><i class="fa fa-print"></i></a>';
                        // $btn .='<a class="btn btn-sm green-dark" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $lst->id . "'" . ')"><i class="fa fa-file"></i></a>';
                        if($lst->pr_status == 'Done PO' || $lst->pr_status == 'Approved PO' || $lst->pr_status == 'Received'){
                            $btn .='<a class="btn btn-sm green-dark" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $lst->id . "'" . ')"><i class="fa fa-file"></i></a>';
                        }else{
                            $btn .='<a class="btn btn-sm green-dark" href="javascript:void()" title="QNE Status"><i class="fa fa-file"></i></a>';
                        }
                    }
                    if ($privileges[$i]->privilege_name == "cmd_view_pr_dt") {
                        // $btn .= '<a class="btn btn-xs red" href="javascript:void(0);" title="View" onclick="check_pr(' . "'" . $lst->id . "','".$st."'".')"><i class="fa fa-eye"></i></a>';
                    }
                    if ($privileges[$i]->privilege_name == "view_receiving") {
                        // $btn .= '<a class="btn btn-sm red" href="'.base_url().'pr_head/receiving?id='. $lst->id .'" title="Receive"><i class="fa fa-inbox"></i></a>';
                        if($lst->pr_status == 'Done PO'){
                            $btn .= '<a class="btn btn-sm red" href="'.base_url().'pr_head/receiving?id='. $lst->id .'" title="Receive"><i class="fa fa-inbox"></i></a>';
                        }else if($lst->pr_status == 'Cancelled PO' || $lst->pr_status == 'Recanvassed PO' || $lst->pr_status == 'PO For Approval' || $lst->pr_status == 'Received'){
                            $btn .= '<a class="btn btn-sm red disabled" href="javascript:void(0)" title="Receive"><i class="fa fa-inbox"></i></a>';
                        }else{
                            $toDone = 'onclick="toDone()"';
                            $btn .= '<a class="btn btn-sm red" href="javascript:void(0)" '.$toDone.' title="Receive"><i class="fa fa-inbox"></i></a>';
                        }
                    }
                }
                $rsno = $this->generateRsNumberByPrId($lst->id);
                $lst->rsno = ($rsno)? $rsno: "";
                $lst->has_checkbox = (strtolower($lst->pr_status) == "pr for approval" || strtolower($lst->pr_status) == "po for approval")? true: false;
                $lst->actions = $btn;
                $tempList[$key] = $lst;
            }
            $list = $tempList;
        }

        echo json_encode($list);
    }
    
    public function ajax_pr_list($status) 
    {
        $session_data = $this->session->userdata('logged_in');
		$privileges = $session_data['privileges'];
		
        $list = array();
        if($status=='approved'){            
            $list = $this->prheadtbl->get_pr_approved2();
        }else if($status=='hold'){
            $list = $this->prheadtbl->get_pr_hold();
        }else if($status=='pending'){
            $list = $this->prheadtbl->get_pr_pending2();
        }else if($status=='donepo'){
            $list = $this->prheadtbl->get_donepo();
        }else{
            $list = $this->prheadtbl->get_datatables();
        }

        $data = array();        
        foreach ($list as $myList){
            $rsno = $this->generateRsNumberByPrId($myList->id);
            $tempRsNo = "";
            if($rsno){
                foreach($rsno as $rs){
                    $tempRsNo .= "<span class='custom-badge badge badge-info'>{$rs}</span>";
                }
            }else{
                $tempRsNo = "";
            }

            $row = array();
            $sup  = $this->tblSuppliers->get_by_id($myList->supplier);
            $row[] = $myList->pr_status;
            $row[] = $myList->prno;   
            $row[] = $myList->supplier;
            $row[] = $myList->delivery;  
            $row[] = $myList->term;
            $row[] = $myList->contact_person; 
            $btn = '';
           
            // $btn .= '<div class="dropdown">';
            //     $btn .= '<button class="btn btn-default dropdown-toggle" type="button" id="about-us" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style="border: none; background-color: transparent"><b style="font-size: 18px">...</b> </button>';
            //     $btn .= '<ul class="dropdown-menu" aria-labelledby="about-us" style="min-width: 130px; box-shadow: unset;">';
            //         for ($i=0; $i<sizeof($privileges); $i++) {
            //             if($privileges[$i]->privilege_name == "pr_view_only" || $privileges[$i]->privilege_name == "purchasers_action"){
            //                 $btn .='<li><a class="btn btn-xs" href="javascript:void()" title="View" onclick="view_pr(' . "'" . $myList->id . "'" . ')" style="margin-right: 0 !important">View PO</a></li>';
            //             }
            //             if ($privileges[$i]->privilege_name == "purchasers_action") {
            //                 $btn .='<li><a class="btn btn-xs" href="javascript:void()" title="Print" onclick="print_pr(' . "'" . $myList->id . "'" . ')" style="margin-right: 0 !important">Print PO</a></li>';
            //                 $btn .='<li><a class="btn btn-xs" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $myList->id . "'" . ')" style="margin-right: 0 !important">Update QNE</a></li>';
            //             }
            //         }

            $st = 'undefined';
    
            switch(strtolower($myList->pr_status)){
                case "done po": $st = "prDonePO"; break;
                case "approved po": $st = "prApproved"; break;
                case "disapproved po": $st = "prDisapproved"; break;
                case "po for approval": $st = "ForApproved"; break;
                case "cancelled po": $st = "prCancelled"; break;
                // case "pr for approval": $st = "prRecanvassed"; break;
                case "po for approval": $st = "ForApproved"; break;
            }

            //         for ($i=0; $i<sizeof($privileges); $i++) {
            //             if ($privileges[$i]->privilege_name == "cmd_view_pr_dt") {
            //                 /* $btn .= '<a class="btn btn-xs red" href="javascript:void(0);" title="View" onclick="check_pr(' . "'" . $myList->id . "','".$st."'".')"><i class="fa fa-eye"></i> View</a>'; */
            //                 $btn .= '<li><a class="btn btn-xs" href="javascript:void(0);" title="View" onclick="check_pr(' . "'" . $myList->id . "','".$st."'".')" style="margin-right: 0 !important">View</a></li>';
            //             }
            //         }

            //         for ($i=0; $i<sizeof($privileges); $i++) {
            //             if ($privileges[$i]->privilege_name == "view_receiving") {
            //                 /* $btn .= '<a class="btn btn-xs red" href="'.base_url().'pr_head/receiving?id='. $myList->id .'" title="Receive"><i class="fa fa-eye"></i> Receive</a>'; */
            //                 $btn .= '<li><a class="btn btn-xs" href="'.base_url().'pr_head/receiving?id='. $myList->id .'" title="Receive" style="margin-right: 0 !important">Recieve PO</a></li>';
            //             }
            //         }
            //     $btn .= '</ul>';
            // $btn .= '</div>';

            for ($i=0; $i<sizeof($privileges); $i++) {
                 if($privileges[$i]->privilege_name == "pr_view_only" || $privileges[$i]->privilege_name == "purchasers_action"){
                     $btn .='<a class="btn btn-sm btn-warning" href="javascript:void()" title="View" onclick="view_pr(' . "'" . $myList->id . "'" . ')"><i class="fa fa-eye"></i></a>';
                 }
                 if ($privileges[$i]->privilege_name == "purchasers_action") {
                     /*** $btn .= '<a class="btn btn-xs purple" href="javascript:void()" title="View" onclick="view_pr(' . "'" . $myList->id . "'" . ')"><i class="fa fa-eye"></i> View</a>
			 		<a class="btn btn-xs btn-primary hidden" href="javascript:void()" title="Edit" onclick="edit_pr(' . "'" . $myList->id . "'" . ')"><i class="fa fa-edit"></i> Edit</a>
			 		<a class="btn btn-xs yellow-soft" href="javascript:void()" title="Print" onclick="print_pr(' . "'" . $myList->id . "'" . ')"><i class="fa fa-print"></i> Print</a>
			 		<a class="btn btn-xs green-dark" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $myList->id . "'" . ')"><i class="fa fa-file"></i> QNE</a>'; ***/
			
                     /*** $btn .='<a class="btn btn-xs purple" href="javascript:void()" title="View" onclick="view_pr(' . "'" . $myList->id . "'" . ')"><i class="fa fa-eye"></i></a>'; ***/
			 		$btn .='<a class="btn btn-sm yellow-soft" href="javascript:void()" title="Print" onclick="print_pr(' . "'" . $myList->id . "'" . ')"><i class="fa fa-print"></i></a>';
			 		// $btn .='<a class="btn btn-sm green-dark" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $myList->id . "'" . ')"><i class="fa fa-file"></i></a>';
                     if($myList->pr_status == 'Approved PO' || $myList->pr_status == 'Done PO' || $myList->pr_status == 'Received'){
                        $btn .='<a class="btn btn-sm green-dark" href="javascript:void()" title="QNE Status" onclick="qne_stat(' . "'" . $myList->id . "'" . ')"><i class="fa fa-file"></i></a>';
                    }else{
                        $btn .='<a class="btn btn-sm green-dark disabled" href="javascript:void()" title="QNE Status"><i class="fa fa-file"></i></a>';
                    }
                 }
             }
			
            /*** if($myList->pr_status=='PR CANCELLED'){ $st = 'cancelled'; } ***/
           
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "cmd_view_pr_dt") {
                    /* $btn .= '<a class="btn btn-xs red" href="javascript:void(0);" title="View" onclick="check_pr(' . "'" . $myList->id . "','".$st."'".')"><i class="fa fa-eye"></i> View</a>'; */
                    // $btn .= '<a class="btn btn-xs red" href="javascript:void(0);" title="View" onclick="check_pr(' . "'" . $myList->id . "','".$st."'".')"><i class="fa fa-eye"></i></a>';
                }
            }

            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_receiving") {
                    /* $btn .= '<a class="btn btn-xs red" href="'.base_url().'pr_head/receiving?id='. $myList->id .'" title="Receive"><i class="fa fa-eye"></i> Receive</a>'; */
                    if($myList->pr_status == 'Done PO'){
                        $btn .= '<a class="btn btn-sm red" href="'.base_url().'pr_head/receiving?id='. $myList->id .'" title="Receive"><i class="fa fa-inbox"></i></a>';
                    }else if($myList->pr_status == 'Cancelled PO' || $myList->pr_status == 'Recanvassed PO' || $myList->pr_status == 'PO For Approval'){
                        $btn .= '<a class="btn btn-sm red disabled" href="javascript:void(0)" title="Receive"><i class="fa fa-inbox"></i></a>';
                    }else if($myList->pr_status == 'Received'){
                        $btn .= '<a class="btn btn-sm red disabled" href="javascript:void(0)" title="Receive"><i class="fa fa-inbox"></i></a>';
                    }else{
                        $toDone = 'onclick="toDone()"';
                        $btn .= '<a class="btn btn-sm red" href="javascript:void(0)" '.$toDone.' title="Receive"><i class="fa fa-inbox"></i></a>';
                    }
                }
            }

            $hasCheckbox = ($st == "ForApproved")? true: false;

            $row[] = $btn;   
            $row[] = $myList->pono;
            $row[] = $myList->qne_status;    
            $row[] = $myList->company;   
            $row[] = $myList->approved_dt;  
            $row[] = '';//$myList->item;  
            $row[] = $myList->created_dt;   
            $row[] = $tempRsNo;
            $row[] = $myList->qne_prno;
            $row[] = $hasCheckbox;
            $row[] = $myList->id;
            $data[] = $row;
        }

        $output = array(
            "data" => $data,
            "status" =>$status
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list($id)
    {
        $data = array();    
        $list = $this->canvas_model->canvased_items($id);              
        foreach ($list as $Mrslist)
        {                    
            $row   = array();
            $row[] = '<a class="" >'.$Mrslist->description.'</a>';
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsnumber.'</span></h4>';
            $sup  = $this->tblSuppliers->get_by_id($Mrslist->supplierid);
            /*$sup  = $this->canvas_model->get_item_supplier($Mrslist->body_id);
            $supplier_list = '';
            foreach ($sup as $supp)
            {
                $supplier_list .="<b>Supplier: </b>".$supp->supplier_name."<br>"."<b>Brand: </b>".$supp->brand."<br>"."<b>Price: </b>".$supp->price."<br>---------------";
            } */
            $row[] = $sup->supplier_name;//'<a class="btn btn-xs btn-primary" href="javascript:void()" title="View" onclick="viewSuppliers(' . "'" . $Mrslist->body_id . "'" . ')">View Suppliers</a>';
            //TAKE NOTE THAT IT COULD PASS SAME ID BECAUSE IT IT QUERY AS SUPPLIER WITH SAME ITEM
            //SAMPLE NUTS-NIKKO,NUTS-GAISANO,NUTS,REPUBLICc
            $row[] = $Mrslist->mrscontrolno;    
            $supplier_status="<h4> <span class='label label-danger'>Drop</span></h4>";
            if($Mrslist->isAwarded==1){
                $supplier_status = "<h4> <span class='label label-primary'>Awarded</span></h4>";
            }
            $row[] =  $supplier_status;//$Mrslist->status;       
            $row[] = '<button type="button" class="btn btn-xs btn-warning" title="Add" onclick="additem(' . "'" . $Mrslist->body_id . "','".$Mrslist->supplier_id."','".$Mrslist->supplier_id."'" .')">ADD</button>';
            //mrs body id
            $row[] = $Mrslist->body_id;
            $row[] = $Mrslist->brand;       
            $row[] = $Mrslist->price;   
            //supplier_id is unique row id of canvasedsuppliers table to be used to remove by unique value in table
            $row[] = $Mrslist->supplier_id;
            $data[] = $row;
        }         
        
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_list_item_status($status)
    {
        $data = array();    
        $list = '';   
        if($status=='Hold')
        {
           $list =  $this->prbodytbl->view_hold_items($status);
        }

        if($status=='Disapproved')
        {
            $list =  $this->prbodytbl->view_disapproved_items($status);
        }   

        foreach ($list as $arr)
        {                    
            $row   = array();
            $row[] = $arr->mrsno;
            $row[] = $arr->rsno;            
            $row[] = $arr->code;
            $row[] = $arr->item;
            $row[] = $arr->price;         
            $row[] = $arr->uom;
            $row[] = $arr->qty;    
            $sup  = $this->tblSuppliers->get_by_id($arr->supplier);
            $row[] = $sup->supplier_name;

            if($status=='Hold')
            {
              $row[] = '<button type="button" class="btn btn-xs btn-primary" title="Approved Item" onclick="updateitemstatus(' ."'".$arr->id."', 'Approved'".')">Approved</button> <button type="button" class="btn btn-xs btn-danger" title="Disapproved Item" onclick="updateitemstatus(' ."'".$arr->id."','Dissapproved'".')">Dissapproved</button>';
            }

            if($status=='Disapproved')
            {
               $row[] = '<button type="button" class="btn btn-xs btn-primary" title="Approved Item" onclick="updateitemstatus(' ."'".$arr->id."', 'Approved'".')">Approved</button> <button type="button" class="btn btn-xs btn-warning" title="Disapproved Item" onclick="updateitemstatus(' ."'".$arr->id."','Hold'".')">Hold</button>';
            } 
               
            $row[] = $arr->id;
            $row[] = $arr->itempr;
            $data[] = $row;
        } 
        $output = array(          
            "data" => $data
        );
        echo json_encode($output);
    }
	
	public function ajax_table_pr($id=null, $editable=false){
		$data = array();
		$list = $this->prbodytbl->get_by_pr_head_id($id);
		if($list){
            foreach($list as $index => $lst){
                $get_mrs_head = $this->test->get_by_mrsno($lst->mrsno);
                $tempLocation = ($get_mrs_head->delivery_location)? $get_mrs_head->delivery_location: "";
                if($tempLocation == "other" && $get_mrs_head->other_location){
                    $tempLocation = $get_mrs_head->other_location;
                }
                $drLoc = $tempLocation;
                
				$_currency = $this->canvassed->getCurrencyAwarded($lst->itemsupplier_id);
				$ccx = ($_currency)? $_currency: "php";
				$nscurrency = $this->canvassed->customCurrencies($ccx, false);
				$nscurrency = ($nscurrency)? $nscurrency: "&#8369;";
				
				$price = ($lst->price)? $lst->price: 0;
				/*** $qty = ($lst->qty)? $lst->qty: 0; ***/
				$qty = ($lst->item_qty)? $lst->item_qty: 0;
				$total = floatval($qty) * floatval($price);
				
				$temp1 = number_format($price, 2, ".", ",");
				$temp2 = number_format($total, 2, ".", ",");
				
				if($editable){
					$price = "{$temp1}";
					$total = "{$temp2}";					
				}else{					
					$price = "{$nscurrency}{$temp1}";
					$total = "{$nscurrency}{$temp2}";
				}
				
				$remarks = ($lst->remarks)? $lst->remarks: "";
				$state = ($remarks)? "btn-info": "";
				$itemStatus = ($lst->itemstatus == "PR For Approval" || $lst->itemstatus == "Approved Item" || $lst->itemstatus == 'PO For Approval' || $lst->itemstatus == 'Approved PO' || $lst->itemstatus == 'Done PO' || $lst->itemstatus == 'Received') ? true: false;
				$noData = true;
				$qtyHtml = "";
				
				$remarksHtml = "";
				
				$prStatus = "";

                $for_approval_selected = ($lst->itemstatus == "PR For Approval" || $lst->itemstatus == 'PO For Approval') ? 'selected' : "";
                $recanvass_selected = ($lst->itemstatus == "Recanvassed PR" || $lst->itemstatus == 'Recanvassed PO') ? 'selected' : "";
                $cancelled_selected = ($lst->itemstatus == 'Cancelled PR' || $lst->itemstatus == 'Cancelled PO') ? 'selected' : "";

				$statusHtml = "";
				$statusHtml .= "<select id='item_status' name='item_status[]' class='form-control' data-id='{$lst->id}'>";
				$statusHtml .= "<option value='PO For Approval' {$for_approval_selected}>PO FOR APPROVAL</option>";
				$statusHtml .= "<option value='Recanvassed PO' {$recanvass_selected}>RECANVASS ITEM</option>";
				$statusHtml .= "<option value='Cancelled PO' {$cancelled_selected}>CANCEL ITEM</option>";
				$statusHtml .= "</select>";
				
				$isCancelledPO = $editable && $lst->itemstatus == 'Cancelled PO';
                if($editable && $itemStatus && ($this->editPrList || $this->managePr) || $isCancelledPO){
					$prStatus = $statusHtml;
					$remarksHtml .= "<input type='hidden' class='pr_id' name='pr_id[]' value='{$lst->id}' />";
					$remarksHtml .= "<input type='hidden' id='pr_remarks-{$lst->id}' class='pr_remarks' name='remarks[]' />";
                    $remarksHtml .= "<input type='hidden' id='pr_recanvassQty-{$lst->id}' class='pr_recanvass_qty' name='recanvass_qty[]'>";
                    $remarksHtml .= "<input type='hidden' id='pr_isOther-{$lst->id}' class='pr_isOther' name='isOther[]'>";
					$qtyHtml .= "<input type='text' class='pr_qty numeric-qty form-control' name='qty[]' value='{$qty}' data-index='{$index}' style='width: 100%; text-align: right; padding-right: 5px !important;' />";
				}else{
					$prStatus = $lst->itemstatus;
					$qtyHtml .= $qty;
				}
				
				$remarksHtml .= "<button id='remarks-{$lst->id}' type='button' class='btn btn-sm btnRemarks {$state}' data-id='pr_remarks-{$lst->id}' data-pr_id='{$lst->id}' data-toggle='tooltip' data-placement='left' title='Edit / View Remarks'><i class='fa fa-comments-o'></i></button>";
                
                $htmlDescEntities = htmlentities($lst->item_description);
                $tempDescription = "";
                $tempDescription .= "<div class='custom-content'>";
                $tempDescription .= "<p>{$htmlDescEntities}</p>";
                // $tempDescription .= "<p>RS: {$lst->mrscontrolno}</p>";
                $tempDescription .= "<p>RS: <a href='".site_url('mrsdetails/request_item/').$lst->mrshead_id."' target='_blank'>{$lst->mrscontrolno}</a></p>";
                $tempDescription .= "</div>";

				$row = array();
				$row["id"] = $lst->id;
				$row["code"] = $lst->code;
				$row["item"] = $tempDescription;
				$row["delivery_location"] = $drLoc;
				$row["qty"] = $qtyHtml;
				$row["uom"] = $lst->item_unit;
				$row["price"] = $price;
				$row["total"] = $total;
				$row["status"] = $prStatus;
				$row["remarks"] = $remarksHtml;
                $row["state"] = $itemStatus;
                $row["curr_code"] = $nscurrency;
                $row["currency"] = $_currency;
                $row["supplier_id"] = $lst->itemsupplier_id;
				
				$data[] = $row;
			}
		}
		
		$output = array();
		$output["data"] = $data;
		
		echo json_encode($output);
	}
	
	public function ajax_update_pr_remarks(){
		$post = $this->input->post();
		$resultset = array();
		if(isset($post) && $post){
			$where = array();
			$where["id"] = $post["id"];
			$data = array();
			$data["remarks"] = $post["remarks"];
			$state = (isset($post["remarks"]) && $post["remarks"])? true: false;
			$update = $this->db->update("gccmrs.pr_body2", $data, $where);
			if($update){
				$resultset["response"] = true;
				$resultset["state"] = $state;
				$resultset["remarks_id"] = "remarks-{$post["id"]}";
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;	
		}
		
		echo json_encode($resultset);
	}
	
	public function get_ajax_pr_remarks(){
		$post = $this->input->post();
		$resultset = array();
		if(isset($post["id"]) && $post["id"]){
			$qPrBody = $this->db->get_where("gccmrs.pr_body2", $post);
			if($qPrBody->num_rows() > 0){
				$row = $qPrBody->row_array();
				
				$html = $this->load->view("purchase_request/modal/remarks_content", array("row"=>$row), true);
				$resultset["html"] = $html;
				$resultset["response"] = true;
			}else{
				$resultset["response"] = false;
			}
		}else{
			$resultset["response"] = false;			
		}
		
		echo json_encode($resultset);
	}
	
	public function update_prlist_items(){
		$data = $this->prbodytbl->updatePrListItems();
		echo json_encode($data);
	}
	public function get_ajax_edit_prlist(){
		$data = $this->prbodytbl->getPrList();
		echo json_encode($data);
	}
	
	public function cancel_pritems(){
		$data = $this->prbodytbl->cancelPrItems();
		echo json_encode($data);
	}
	public function recanvass_pritems(){
		$data = $this->prbodytbl->recanvassPrItems();
		echo json_encode($data);
	}
	
    public function ajax_get_pr_body($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_by_pr_head_id($id);              
        foreach ($list as $Mrslist)
        {                   
            // var_dump($Mrslist);
            $row   = array();
            /*** $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>'; ***/
            $row[] = $Mrslist->id;
            $row[] = $Mrslist->code;
            $row[] = htmlentities($Mrslist->item_description);       
            $row[] = $Mrslist->price;   
            $row[] = $Mrslist->brand;
            $row[] = '<a class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</a><button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
            $row[] = $Mrslist->model;
            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            $btn = '';
            /*** $item = str_replace('"'," ",$Mrslist->item); ***/
            $item = htmlentities($Mrslist->item_description);
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "update_po_of_item") {
                    //$btn = ($Mrslist->itempo==null?'<a class="btn btn-xs btn-primary"  title="Update" onclick="update_po(' . "'" . $Mrslist->mrsbody_id . "','".$Mrslist->item."'" . ')">Update</a>':'DONE');
                    $btn = '<select class="form-control item_status" style="width:100%;" onchange="updateitemstatus('."'".$Mrslist->id."','".$item."','item_status".$Mrslist->id."'".')" name="item_status" id="item_status'.$Mrslist->id.'"><option selected disabled>Select</option><option value="Approved" >Approved</option><option value="Hold">Hold</option><option value="Disapproved">Disapproved</option> </select>';
                }
            }
            $row[] = $btn;
            $row[] = $Mrslist->itemstatus;
            $row[] = $Mrslist->price;
            $row[] = $Mrslist->qty;
            $row[] = floatval($Mrslist->qty)*floatval($Mrslist->price);
            $getmrs_details = $this->mrsdetails->get_by_id($Mrslist->price); 
            $row[] = ($getmrs_details!=null?$getmrs_details->purpose:'').'<br>'.($getmrs_details!=null?$getmrs_details->itempurpose:'');
            $row[] = $Mrslist->itemstatus;
            $row[] = $Mrslist->remarks;
            $get_mrs_head = $this->test->get_by_mrsno($Mrslist->mrsno);
            $row[] = $get_mrs_head->delivery_location;       
            /* $row[] = $Mrslist->uom;      */
            $row[] = $Mrslist->item_unit;     
            $get_det = $this->test->get_items_pending_detail($Mrslist->mrsbody_id);
            $row[] = $get_det;
            if($Mrslist->itemstatus == 'Done PO' || $Mrslist->itemstatus == 'Received'){
                if($Mrslist->served_status == 'Complete' && round($Mrslist->qty, 0) == $Mrslist->served){
                    $row[] = $Mrslist->served;
                    $row[] = $Mrslist->served_status;
                }else{
                    $_qty = $Mrslist->qty == 1 ? round($Mrslist->qty, 0) : ($Mrslist->served == 0 ? '' : $Mrslist->served);
                    $row[] = '<input type="number" value="'.$_qty.'" id="served_qty'.$Mrslist->id.'" class="form-control" /><small id="served_msg'.$Mrslist->id.'" class="hidden" style="color: #e77676">Current qty is greater than Purchased order qty.</small>';
                    $row[] = '<select name="served_status" id="served_status'.$Mrslist->id.'" class="form-control"><option value="Complete" '.($Mrslist->served_status=="Complete"?" selected":"").'>Complete </option>
                <option value="Partial" '.($Mrslist->served_status=="Partial"?" selected":"").'>Partial </option></select>';
                }
            }else{
                $row[] = ' --- ';
                $row[] = $Mrslist->itemstatus;
            }

             $a = new DateTime($Mrslist->served_dt);
			$formatted_date = $a->format('M d, Y'); // 2003-10-16

                if($Mrslist->itemstatus == 'Done PO' || $Mrslist->itemstatus == 'Received'){
                    if($Mrslist->served_status == 'Complete' && round($Mrslist->qty, 0) == $Mrslist->served){
                        $row[] = $formatted_date;
                        $row[] = ' <span class="glyphicon glyphicon-lock"></span> ';
                    }else{
                        $row[] = ' <div class="form-group"><div class="input-group date dt_ndd_rsd">
                        <input type="text" class="form-control" name="date_needed'.$Mrslist->id.'" id="date_needed'.$Mrslist->id.'" value="'.$formatted_date.'"/>
                        <span class="input-group-addon"><span class="glyphicon glyphicon-calendar"></span></span>
                    </div</div>';
                        $row[] = '<a class="btn btn-sm btn-primary"  title="Receive" onclick="receive(' . "'" . $Mrslist->id . "'" . ')">Receive</a>';
                    }
                }else{
                    $row[] = ' --- ';
                    $row[] = ' --- ';
                }
            $row[] = $Mrslist->qty;
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_receiving") {
                    $btn .= '<a class="btn btn-sm red" href="'.base_url().'?id='. $Mrslist->id .'" title="Receive"><i class="fa fa-eye"></i> Receive</a>';
                }
            }
            if($Mrslist->itemstatus == 'Done PO' || $Mrslist->itemstatus == 'Received'){
                if($Mrslist->served_status == 'Complete' && round($Mrslist->qty, 0) == $Mrslist->served){
                    $row[] = $Mrslist->served_rr;
                }else{
                    $row[] = '<textarea width="150px" id="served_rr'.$Mrslist->id.'" class="form-control" style="resize: none;">'.$Mrslist->served_rr.'</textarea>';
                }
            }else{
                $row[] = ' --- ';
            }
            $row['qty'] = round($Mrslist->qty);
            $data[] = $row;
        }         
        
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_get_pr_body3($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_by_pr_head_id($id);              
        foreach ($list as $Mrslist)
        {                    
            $row   = array();
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';//$Mrslist->mrsno;
            $row[] = $Mrslist->code;
            $row[] = htmlentities($Mrslist->item_description);       
            $row[] = "PHP ".number_format($Mrslist->price,2);
            $row[] = $Mrslist->brand;
            $row[] = '<a class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</a><button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
            $row[] = $Mrslist->model;
            $session_data = $this->session->userdata('logged_in');
            $privileges = $session_data['privileges'];
            $btn = '';
            /* $item = str_replace('"'," ",$Mrslist->item); */
            $item = htmlentities($Mrslist->item_description);
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "update_po_of_item") {
                    //$btn = ($Mrslist->itempo==null?'<a class="btn btn-xs btn-primary"  title="Update" onclick="update_po(' . "'" . $Mrslist->mrsbody_id . "','".$Mrslist->item."'" . ')">Update</a>':'DONE');
                    $btn = '<select class="form-control item_status" style="width:100%;" onchange="updateitemstatus('."'".$Mrslist->id."','".$item."','item_status".$Mrslist->id."'".')" name="item_status" id="item_status'.$Mrslist->id.'"><option selected disabled>Select</option><option value="Approved" >Approved</option><option value="Hold">Hold</option><option value="Disapproved">Disapproved</option> </select>';
                }
            }
            $row[] = $btn;
            $row[] = $Mrslist->itemstatus;
            $row[] = "PHP ".number_format($Mrslist->price,2);
            $row[] = $Mrslist->qty;
            $row[] = "PHP ".number_format(floatval($Mrslist->qty)*floatval($Mrslist->price),2);
            $getmrs_details = $this->mrsdetails->get_by_id($Mrslist->price); 
            $row[] = ($getmrs_details!=null?$getmrs_details->purpose:'').'<br>'.($getmrs_details!=null?$getmrs_details->itempurpose:'');
            $row[] = '<input type="checkbox" name="cb_id_'.$Mrslist->id.'" />';
            $row[] = '<input type="text" name="ip_id_'.$Mrslist->id.'" value="'.$Mrslist->remarks.'" id="ip_id_'.$Mrslist->id.'" class="form-control"/> ';
            $row[] = $Mrslist->itemstatus;//($Mrslist->itemstatus=="Pending PR"?"Pending PR":$Mrslist->itemstatus);
            $row[] = "ip_id_".$Mrslist->id;
            $btn2 = '';
            /*for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "pr_actionbtn") {
                    $btn2 .= ($Mrslist->itemstatus=="remove item"?'<a class="btn btn-xs btn-info"  title="Re Add" onclick="readd_item(' . "'" . $Mrslist->id . "'" . ')"><i class="fa fa-refresh"></i></a>':'<a class="btn btn-xs btn-danger"  title="Refresh" onclick="remove_item(' . "'" . $Mrslist->id . "'" . ')"><i class="fa fa-remove"></i></a>');
                    $btn2 .=' <a class="btn btn-xs btn-primary"  title="Edit" onclick="edit_remarks(' . "'" . $Mrslist->id . "'" . ')">Save</i></a>';
                  }
            }*/
            
            /*$btn2 .= ($Mrslist->itemstatus=="remove item"?'<a class="btn btn-xs btn-info"  title="Re Add" onclick="readd_item(' . "'" . $Mrslist->id . "'" . ')"><i class="fa fa-refresh"></i></a>':'<a class="btn btn-xs btn-danger"  title="Remove" onclick="remove_item(' . "'" . $Mrslist->id . "'" . ')"><i class="fa fa-remove"></i></a>');*/

            $btn2 .= ($Mrslist->itemstatus=="remove item"?'<button type="button" title="Re Add" class="btn btn-xs btn-info" onclick="readd_item(' . "'" . $Mrslist->id . "'" . ')"><i class="fa fa-refresh"></i></button>':'<button type="button" title="Remove" class="btn btn-xs btn-danger" onclick="remove_item(' . "'" . $Mrslist->id . "'" . ')"><i class="fa fa-remove"></i></button>');

       


            //$btn2 .=' <a class="btn btn-xs btn-primary"  title="Save" onclick="edit_remarks(' . "'" . $Mrslist->id . "'" . ')">Save</i></a>';
            $btn2 .='<button type="button" title="Save" class="btn btn-xs btn-primary" onclick="edit_remarks(' . "'" . $Mrslist->id . "'" . ')">Save</button>';

            $row[] = $btn2;
            $get_mrs_head = $this->test->get_by_mrsno($Mrslist->mrsno);
            $row[] = $get_mrs_head->delivery_location;   
            /* $row[] = $Mrslist->uom;      */
            $row[] = $Mrslist->item_unit;     
            $get_det = $this->test->get_items_pending_detail($Mrslist->mrsbody_id);
            $row[] = $get_det;
            $data[] = $row;
        }         
        
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_item_pono()
    {
        $data = array(
            'itempo' => $this->input->post('pono'),     
        );
       $update = $this->prbodytbl->update(array('mrsbody_id' => $this->input->post('mrsdetailid')), $data);     
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_update_item_status($id,$status)
    {
        $data = array(
            'itemstatus' => $status,     
        );
       $update = $this->prbodytbl->update(array('id' => $id), $data);     
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_done_po($id)
    {
        $currDate  = date("Y-m-d");
        $session_data = $this->session->userdata('logged_in');  
        $data = array(
            'pr_status' => "Done PO", 
            'done_po_dt' => $this->input->post('pono'),
            'done_po_by' => $session_data['firstname'].' '.$session_data['lastname'],    
        );
        $update = $this->prheadtbl->update(array('id' => $id), $data);     
       
        echo json_encode(array(
            "status" => TRUE,
        ));
    } 


    public function ajax_get_pr_body2($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_by_pr_head_id($id);              
        foreach ($list as $Mrslist)
        {                    
            $row   = array();
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';
            $row[] = $Mrslist->code;
            $row[] = htmlentities($Mrslist->item_description);       
            $row[] = $Mrslist->price;   
            $row[] = $Mrslist->brand;
            $row[] = '<button type="button" class="btn btn-xs btn-success"  title="Select" onclick="sel_pr_body(' . "'" . $Mrslist->id . "'" . ')">ADD</button>';
            $row[] = '<input type="checkbox" name="pr_items[]" id="pr_items" class="pr_items" value="'.$Mrslist->id.'">';
            $row[] = $Mrslist->id;
            $canvased_det = $this->canvas_model->get_by_id($Mrslist->canvased_id);
            $supplier_status="<h4> <span class='label label-danger'>Drop</span></h4>";
            if($canvased_det->isAwarded==1){
                $supplier_status = "<h4> <span class='label label-primary'>Awarded</span></h4>";
            }
            $row[] = $supplier_status;// $Mrslist->canvased_id;//$Mrslist->status;   
            $data[] = $row;
        }                 
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function get_approved_pr($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_approved_pr($id);              
        foreach ($list as $Mrslist)
        {                    
            if($Mrslist->pr_status=="APPROVED PR"||$Mrslist->pr_status=="HOLD PR"||$Mrslist->pr_status=="DENY PR" || $Mrslist->pr_status=="APPROVED PO"||$Mrslist->pr_status=="HOLD PO"||$Mrslist->pr_status=="DENY PO")
            {
                $row   = array();
                $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';
                $row[] = $Mrslist->code;
                $row[] = $Mrslist->item;       
                $row[] = $Mrslist->price;   
                $row[] = $Mrslist->brand;
                $row[] = '<button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
                $row[] = '<input type="checkbox" name="items[]" id="items" value="'.$Mrslist->id.'">';

                $status = '<h4> <span class="label label-success">Approved</span></h4>';
                if($Mrslist->pr_status=="Hold PR item" || $Mrslist->pr_status=="Hold PO item"){
                    $status = '<h4> <span class="label label-warning">Hold</span></h4>';
                }else if($Mrslist->pr_status=="Deny PR item" || $Mrslist->pr_status=="Deny PO item"){
                    $status = '<h4> <span class="label label-danger">Denied</span></h4>';
                }else{
                    $status;
                }
                $row[] = $status;
                $data[] = $row;
            }            
        } 
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

     public function finance_filter($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_approved_pr($id);              
        foreach ($list as $Mrslist)
        {                    
            if($Mrslist->pr_status=="APPROVED PR"||$Mrslist->pr_status=="HOLD PR"||$Mrslist->pr_status=="DENY PR" || $Mrslist->pr_status=="APPROVED PO"||$Mrslist->pr_status=="HOLD PO"||$Mrslist->pr_status=="DENY PO")
            {
                $row   = array();
                $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';
                $row[] = $Mrslist->code;
                $row[] = $Mrslist->item;       
                $row[] = $Mrslist->price;   
                $row[] = $Mrslist->brand;
                $row[] = '<button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
                $row[] = '<input type="checkbox" name="items[]" id="items" value="'.$Mrslist->id.'">';

                $status = '<h4> <span class="label label-success">Approved</span></h4>';
                if($Mrslist->pr_status=="Hold PR item" || $Mrslist->pr_status=="Hold PO item"){
                    $status = '<h4> <span class="label label-warning">Hold</span></h4>';
                }else if($Mrslist->pr_status=="Deny PR item" || $Mrslist->pr_status=="Deny PO item"){
                    $status = '<h4> <span class="label label-danger">Denied</span></h4>';
                }else{
                    $status;
                }
                $row[] = $status;

                $row[] = '<button type="button" class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</button>
                            <button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
                $data[] = $row;
            }            
        } 
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function get_approved_pr2($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_approved_pr($id);              
        foreach ($list as $Mrslist)
        {                
            if($Mrslist->pr_status=="APPROVED PR"||$Mrslist->pr_status=="HOLD PR"||$Mrslist->pr_status=="DENY PR" || $Mrslist->pr_status=="APPROVED PO"||$Mrslist->pr_status=="HOLD PO"||$Mrslist->pr_status=="DENY PO")
            {    
                $row   = array();
                $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';
                $row[] = $Mrslist->code;
                $row[] = $Mrslist->item;       
                $row[] = $Mrslist->price;   
                $row[] = $Mrslist->brand;
                $row[] = '<button type="button" class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</button>
                            <button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
                $row[] = '<input type="checkbox" name="items[]" id="items" value="'.$Mrslist->id.'">';
                $status = '<h4> <span class="label label-default">Pending</span></h4>';
                if($Mrslist->pr_status=="HOLD PR" || $Mrslist->pr_status=="HOLD PO"){
                    $status = '<h4> <span class="label label-warning">HOLD</span></h4>';
                } if($Mrslist->pr_status=="DENY PR" || $Mrslist->pr_status=="DENY PO"){
                    $status = '<h4> <span class="label label-danger">DENIED</span></h4>';
                } if($Mrslist->pr_status=="APPROVED PR" || $Mrslist->pr_status=="APPROVED PO"){
                    $status = '<h4> <span class="label label-success">APPROVED</span></h4>';
                }
                $row[] = $status;
                $row[] = $Mrslist->id;
                $data[] = $row;
            }
        } 
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function display_approved_po($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_approved_pr($id);        
        $session_data = $this->session->userdata('logged_in');      
        foreach ($list as $Mrslist)
        {                
            if($Mrslist->pr_status=="APPROVED PO")
            {    
                $row   = array();
                $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';
                $row[] = $Mrslist->code;
                $row[] = $Mrslist->item;       
                $row[] = $Mrslist->price;   
                $row[] = $Mrslist->brand;

                $privileges = $session_data['privileges'];
                $button = '';
                for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "auth_to_edit") {
                        $button = $button.'<button type="button" class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</button>';
                    }
                }

                for ($i=0; $i<sizeof($privileges); $i++) { 
                    if ($privileges[$i]->privilege_name == "auth_to_delete") {
                        $button = $button.'<button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
                    }
                }
                $row[] = $button;
                /*$row[] = '<button type="button" class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</button>
                            <button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';*/
                $row[] = '<input type="checkbox" name="items[]" id="items" value="'.$Mrslist->id.'">';
                $status = '<h4> <span class="label label-default">Pending</span></h4>';
                if($Mrslist->pr_status=="HOLD PR" || $Mrslist->pr_status=="HOLD PO"){
                    $status = '<h4> <span class="label label-warning">Hold</span></h4>';
                } if($Mrslist->pr_status=="DENY PR" || $Mrslist->pr_status=="DENY PO"){
                    $status = '<h4> <span class="label label-danger">Denied</span></h4>';
                } if($Mrslist->pr_status=="APPROVED PR" || $Mrslist->pr_status=="APPROVED PO"){
                    $status = '<h4> <span class="label label-success">Approved</span></h4>';
                }
                $row[] = $status;
                $row[] = $Mrslist->id;
                $data[] = $row;
            }
        } 
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_add()
    {
        $currDate  = date("Y-m-d H:i:s");
        $session_data = $this->session->userdata('logged_in'); 
        $a = new DateTime('Apr 21, 2017');
        $timestamp = $a->getTimestamp(); // Unix timestamp
        $formatted_date = $a->format('Y-m-d'); // 2003-10-16
        $data = array(
            'supplier' => $this->input->post('supplier_name'),
            'supplier_id' => $this->input->post('supplier_id'),
            'delivery' => $this->input->post('delivery'),
            'term' => $this->input->post('term'),
            'address' => $this->input->post('address'),
            'contact_person' => $this->input->post('contactperson'),
            'req_date' => $formatted_date,
            'created_dt' => $currDate ,
            'created_by' => $session_data['id'],
            'pr_status' => 'PO For Approval' ,
            'company' =>  $this->input->post('company') ,
        );        
        $insert = $this->prheadtbl->save($data);
        echo json_encode(array(
            "status" => TRUE,
            "pr_head_id" => $insert,
        ));
    }

    public function ajax_update()
    {
        $currDate  = date("Y-m-d H:i:s");
        $session_data = $this->session->userdata('logged_in'); 
        $a = new DateTime($this->input->post('date_required'));
        $timestamp = $a->getTimestamp(); // Unix timestamp
        $formatted_date = $a->format('Y-m-d'); // 2003-10-16
        $data = array(
            'supplier' => $this->input->post('supplier_name'),
            'delivery' => $this->input->post('delivery'),
            'term' => $this->input->post('term'),
            'address' => $this->input->post('address'),
            'contact_person' => $this->input->post('contactperson'),
            'req_date' => $formatted_date,
            'update_dt' => $currDate ,
            'update_by' => $session_data['id'],
            'company' =>  $this->input->post('company') ,
        );        
        $this->prheadtbl->update(array('id' => $this->input->post('id')), $data);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function update_qne()
    {
        $currDate  = date("Y-m-d H:i:s");
        $session_data = $this->session->userdata('logged_in'); 
        $pr_po = $this->input->post('qne_stat');
        $pr_stat = "Approved PO";
        if($pr_po!=null)
        {
            $pr_stat = "Done PO";
        }

        $data = array(
            'qne_status' => $pr_po,
            'qne_remarks' => $this->input->post('qne_remarks'),
            'pr_status' => $pr_stat,
            'qne_dt' => $currDate,
            'qne_by' => $session_data['firstname'].' '.$session_data['lastname'],
        ); 
        
        $_update = $this->prheadtbl->update(array('id' => $this->input->post('qne_id')), $data);
        if($_update){
            $this->core_layout->po_logs($this->input->post('qne_id'), "Successfully Done PO with PR no. of `$data[qne_status]` with remarks of `$data[qne_remarks]`", 'update', 'Done PO');
        }else{
            $this->core_layout->po_logs($this->input->post('qne_id'), "Failed to Done PO with PR no. of `$data[qne_status]` with remarks of `$data[qne_remarks]`", 'update', 'Done PO');
        }

        $getbypr = $this->prheadtbl->get_pr_id($this->input->post('qne_id'));     
    
        foreach ($getbypr as $key)
        {
            $data2 = array(
                'update_po_dt' => $currDate,
                'update_po_by' => $session_data['firstname'].' '.$session_data['lastname'],      
                'itempo' => $this->input->post('qne_stat'),
                'itemStatus' => "Done PO",
            );
            if($pr_po!=null)
            {
              $update = $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);   
            }
               
        }

        foreach ($getbypr as $key)
        {
            $status = $key->itemstatus == 'Approved PO' ? 'Done PO' : $key->itemstatus;
            $data2 = array(
                'update_po_dt' => $currDate,
                'update_po_by' => $session_data['firstname'].' '.$session_data['lastname'],      
                'itempo' => $this->input->post('qne_stat'),
                'itemstatus' => $status
            );

            $this->prbodytbl->update(array('mrsbody_id' => $key->mrsbody_id), $data2);
        }
        echo json_encode(array(
            "status" => TRUE,
            "qne" => $getbypr,
            "dsf" => $pr_stat 
        ));
    }

    public function ajax_edit($id)
    {
        $data = $this->prheadtbl->get_by_id($id);         
        $output = array(
            "data" => $data,
        );
       echo json_encode($output);
    }

    public function ajax_edit_get_po_body($id)
    {
        $data = $this->prbodytbl->get_by_id($id);         
        $output = array(
            "data" => $data,
        );
       echo json_encode($output);
    }


    public function ajax_add_item_pr($id,$pr_id,$canvased_id)
    {
        
        $get_mrs_body = $this->mrsdetails->get_by_id($id);
        $get_mrs_head = $this->test->get_by_id($get_mrs_body->mrshead_id);
        $get_supplier = $this->canvas_model->get_awareded($id,$canvased_id);
        $data = array(
            'pr_id' => $pr_id,
            'mrsbody_id' => $id,
            'mrsno' => $get_mrs_head->mrsnumber,
            'rsno' => $get_mrs_head->mrscontrolno,
            'code' => ($get_mrs_body->stock_code==null?'New Code':$get_mrs_body->stock_code),
            'item' => $get_mrs_body->description,
            'price' => $get_supplier->Price,
            'qty'=> $get_mrs_body->requested_qty,
            'uom' => $get_mrs_body->uom,
            'pr_status' => 'PO For Approval',
            //'pr_status' => 'Pending PR Approval',
            //'po_status' => 'Pending PO',
            //supplier id
            'supplier' =>$get_supplier->supplierid,
            //canvased id
            'canvased_id' =>$get_supplier->id,
            'brand' => $get_supplier->brand,
            'model' => $get_supplier->model
        );
        
        $insert = $this->prbodytbl->save($data);

        $data2 = array(
            'itemStatus' => 'PO For Approval',
            //'itempr' => 'Ready PO'
        ); 
$this->mrsdetails->update(array('id' => $get_mrs_body->id), $data2);

        echo json_encode(array(
            "status" => TRUE,
            "uniqued_id" =>$get_supplier->id
        ));
    }

    public function remove_multiple_tbl_only($id,$pr_id)
    {
        $get_supplier = $this->canvas_model->get_awareded($id);
        echo json_encode(array(
            "status" => TRUE,
            "uniqued_id" =>$get_supplier->id
        ));
    }

    public function ajax_delete_pr_body($id)
    {
        $this->prbodytbl->delete_by_id($id);
        echo json_encode(array(
            "status" => TRUE
        ));
    } 

  public function ajax_send_email1($id)
    {      
        // original source code
    //      $config = Array(
    //         'protocol' => 'smtp',
    //         'smtp_host' => 'ssl://smtp.googlemail.com',  
    //         'smtp_port' => 465, 
    //         'smtp_user' => 'procureaide@gmail.com',
    //         'smtp_pass' => 'user!234',
    //         'mailtype'  => 'html', 
    //         'charset'   => 'iso-8859-1'
    //      );


       
    //             $this->load->library('email', $config);
                
    //  $this->email->set_newline("\r\n");
    //             $this->email->from("procureaide@gccph.com", "Procurement System");
    //             $this->email->to('jclucasan@gccph.com');
    //             $this->email->cc('procureaide@gmail.com');
               
            
    //              $message='test';

           
    //             $this->email->subject("PR No:");

               
    //             $this->email->message(nl2br($message));
                
    //             $aa= $this->email->send(); 
    //             // $this->email->print_debugger();
               

    //              echo json_encode(array(
    //                 "debugger" => $aa,
    //             ));
    // original source code
    }

    //cmd will set pr to appr3oved
    public function ajax_set_pr_approve($id)
    {
        //update items from pr_body
        $data = array(
            //'pr_status' => 'Approved PR item',
            'pr_status' => 'APPROVED PO',
            //'po_status' => 'Ready PO'
        );        
        $data2 = array(
            'itemStatus' => 'APPROVED PO',
            //'itempr' => 'Ready PO'
        );     
        $get = $this->prbodytbl->get_by_id($id);
        $this->prbodytbl->update(array('id' => $id), $data);
        $this->mrsdetails->update(array('id' => $get->mrsbody_id), $data2);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_set_pr_Hold($id)
    {
        //update items from pr_body
        $data = array(
            'pr_status' => 'HOLD PO',
            //'po_status' => 'Hold PO'
        );        
        $data2 = array(
            'itemStatus' => 'HOLD PO',
            //'itempr' => 'Ready PO'
        );     
        $get = $this->prbodytbl->get_by_id($id);
        $this->prbodytbl->update(array('id' => $id), $data);
        $this->mrsdetails->update(array('id' => $get->mrsbody_id), $data2);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_set_pr_deny($id)
    {
        //update items from pr_body
        $data = array(
            'pr_status' => 'DENY PO',
            //'po_status' => 'Deny PO'
        );        
        $data2 = array(
            'itemStatus' => 'DENY PO',
            //'itempr' => 'Ready PO'
        );     
        $get = $this->prbodytbl->get_by_id($id);
        $this->prbodytbl->update(array('id' => $id), $data);
        $this->mrsdetails->update(array('id' => $get->mrsbody_id), $data2);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_remarks($id)
    {
        $data = array(
            'remarks' => $this->input->post('pr_head_remarks'),
        );        
        $this->prheadtbl->update(array('id' => $id), $data);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_update_po_body()
    {
        $data = array(
            //'qty' =>$this->input->post('pr_qty'),
            'price' => $this->input->post('pr_price'),
            'brand' => $this->input->post('pr_brand')
        );        
        $this->prbodytbl->update(array('id' => $this->input->post('pr_body_id')), $data);
        $get_pr_body_det = $this->prbodytbl->get_by_id($this->input->post('pr_body_id'));
        $data2 = array(
            //'qty' =>$this->input->post('pr_qty'),
            'Price' => $this->input->post('pr_price'),
            'brand' => $this->input->post('pr_brand')
        );   
        $this->canvas_model->update(array('id' => $get_pr_body_det->canvased_id), $data2);
        echo json_encode(array(
            "status" => TRUE,
        ));
    }

    public function ajax_update_po_for_approval($id,$pr_head_id)
    {      
        $data = array(
            'pr_status' => "PENDING PO"
        );   
        $this->prbodytbl->update(array('id' => $id), $data);

        $data3 = array(
            'pr_status' => "PENDING PO"
        );   
        $this->prheadtbl->update(array('id' => $pr_head_id), $data3);

         $get_mrs_body = $this->prbodytbl->get_by_id($id);
          $data2 = array(
            'itemStatus' => 'PENDING PO',
            //'itempr' => 'Ready PO'
        ); 
        $this->mrsdetails->update(array('id' => $get_mrs_body->mrsbody_id), $data2);
        echo json_encode(array(
            "status" => TRUE,
            "mrs_body"=>$get_mrs_body ,
            "id"=>$id
        ));
    }

    //PASS URL ID:PR_HEAD_ID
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
            $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);
            $this->prbodytbl->update(array('mrsbody_id' => $key->mrsbody_id), $data2);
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

        // original source code
        // $this->load->library('email', $config);
        // $this->email->set_newline("\r\n");
        // $this->email->from("procureaide@gccph.com", "Procurement System");
        // $this->email->to("jc0cjp@gmail.com");
        // $this->email->cc('jclucasan@gccph.com');
        // $this->email->cc('procureaide@gmail.com');
        // $message = '';

        // $sup  = $this->tblSuppliers->get_by_id($getMrsDet->supplier);
        // $message.="Supplier: ".$sup->supplier_name."<br>";
        // $message.="Address: ".$getMrsDet->address."<br>";
        // $message.="Contact No: ".$getMrsDet->contact_person."<br>";
        // //$message.="Delivery: ".$getMrsDet->delivery."<br>";
        // $message.="Term: ".$getMrsDet->term."<br>";
        // $message.="Request Date: ".$getMrsDet->req_date."<br>";

       
        //         $this->email->subject("PR No:".$prno);
        //         $message.=$this->input->post('content');
        //         $message.= $this->load->view('templates/pr',$datas,TRUE);
        //         $this->email->message($message);                
        //         /*$at = '';
        //         $bt = '';
        //         $g = $this->input->post('attachment');
        //             $x=0;
        //                     if($g!=null){
        //                         $x=1;
        //                             foreach ($g as $key=>$val) {
        //                       foreach ($val as $keys ) {
        //                             $fet = trim($keys," ");
        //                             $bt = trim($keys," ");
        //                          $at = $this->email->attach(base_url().'server/php/files/'.$fet);
        //                       }
        //                 }
        //                     }*/
                        
                    
               
  
                
        //         $aa= $this->email->send(); 
        //          $this->email->print_debugger();
        // original source code

        // temp
        $aa = '';
        // temp
                 echo json_encode(array(
                    "debugger" => $aa,
                    "get_mrs_ids" =>$get_mrs_ids,
                    //"attachment"=>$x,
                    //"content"=> $this->input->post('content'),
                    //"bt"=>$bt,
                    //"arr" =>base_url().'server/php/files/chartofa (15).csv'
                ));

               /* $this->email->subject("PR No:");
                $message = $this->load->view('templates/pr',$getMrsDet,TRUE);
                $this->email->message($message);
                $this->email->send(); 
 
                 echo json_encode(array(
                    "status" => TRUE
                ));*/
    }

    public function get_approved_po($id)
    {
        $data = array();    
        $list = $this->prbodytbl->get_by_po_head_id($id);              
        foreach ($list as $Mrslist)
        {                    
            $row   = array();
            $row[] = '<h4> <span class="label label-success">'.$Mrslist->mrsno.'</span></h4>';
            $row[] = $Mrslist->code;
            $row[] = $Mrslist->item;       
            $row[] = $Mrslist->price;   
            $row[] = $Mrslist->brand;
            $row[] = '<button type="button" class="btn btn-xs btn-primary"  title="Edit" onclick="edit_pr_body(' . "'" . $Mrslist->id . "'" . ')">Edit</button> <button type="button" class="btn btn-xs btn-danger"  title="Delete" onclick="del_pr_body(' . "'" . $Mrslist->id . "'" . ')">Remove</button>';
            $row[] = '<input type="checkbox" name="items[]" id="items" value="'.$Mrslist->id.'">';
            $status = '<h4> <span class="label label-default">Pending</span></h4>';
            if($Mrslist->pr_status=="HOLD PR item" || $Mrslist->pr_status=="HOLD PO item"){
                $status = '<h4> <span class="label label-warning">Hold</span></h4>';
            } if($Mrslist->pr_status=="DENY PR item" || $Mrslist->pr_status=="DENY PO item"){
                $status = '<h4> <span class="label label-danger">Denied</span></h4>';
            } if($Mrslist->pr_status=="APPROVED PR item" || $Mrslist->pr_status=="APPROVED PO item"){
                $status = '<h4> <span class="label label-success">Approved</span></h4>';
            }
            $row[] = $status;
            $row[] = $Mrslist->id;
            $data[] = $row;
        } 
        $output = array(          
            "data" => $data
        );
        //output to json format
        echo json_encode($output);
    }

    public function ajax_send_email_po($id)
    {       
        $getMrsDet = $this->prheadtbl->get_by_id($id); 
        $getMrsDetails = $this->prbodytbl->get_approved_pr($id);
        //$getMrsDetails = $this->prbodytbl->send_for_po($id);


        $pono = "PR".date("y-").str_pad($id, 5, "0", STR_PAD_LEFT);
        $data = array(
            'pono' => $pono,
        );        
        $this->prheadtbl->update(array('id' => $id), $data);
        /*$get_mrs_ids = $this->prbodytbl->get_by_pr_id($id);
        foreach ($get_mrs_ids as $key) {
            $data = array(
            'itempo' =>  $pono
            ); 
            $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data);
        }*/


        $config = Array(
           'protocol' => 'smtp',
           'smtp_host' => 'ssl://smtp.googlemail.com',  
           'smtp_port' => 465, 
           'smtp_user' => 'procureaide@gmail.com',
           'smtp_pass' => 'user!234',
           'mailtype'  => 'html', 
           'charset'   => 'utf-8',//'iso-8859-1'
        );       
        $rec = (explode(",",$this->input->post('recepient')));
        $img[] = $this->input->post('images');
        $r='';
        foreach ($rec as $key ) {
            $r.=$key.',';
        }           
        // original source code
        // $this->load->library('email', $config);
        // $this->email->set_newline("\r\n");
        // $this->email->from("procureaide@gccph.com", "Procurement System");
        // $this->email->to("jc0cjp@gmail.com");
        // $this->email->cc('jclucasan@gccph.com');
        // $message = '';
        // $message.="Supplier: ".$getMrsDet->supplier."<br>";
        // $message.="Address: ".$getMrsDet->address."<br>";
        // $message.="Contact No: ".$getMrsDet->contact_person."<br>";
        // $message.="Delivery: ".$getMrsDet->delivery."<br>";
        // $message.="Term: ".$getMrsDet->term."<br>";
        // $message.="Request Date: ".$getMrsDet->req_date."<br>";
        // $message.="Status : ".$getMrsDet->pr_status."<br>";

        //       //  $message .='<table class="table table-striped table-bordered" style="border-color: #666;border: 1px solid black;" cellpadding="10"><thead><tr> <th>Reuqested By</th> <th>Purpose</th> <th>Stock Code</th> <th>Description</th><th>Description</th></tr></thead>';
        // $message .='<table class="table table-striped table-bordered" style="border-color: #666;border: 1px solid black;" cellpadding="10"><thead><tr> <th>Reuqested By</th> <th>Purpose</th> <th>Stock Code</th> <th>Description</th>    <th>Quantity</th>  <th>UOM</th> <th>Supplier1</th> <th>Supplier2</th> <th>Supplier3</th> <th>Supplier4</th> <th>Awarded</th> </tr></thead>';


        //         foreach ($getMrsDetails as $val)
        //         {
        //             //$getMrs=$this->mrs_m->get_by_id($val->mrshead_id);
        //             //$getPreparedBy = $this->emp->get_by_id($getMrs->prepared_by);


        //             //$getMrsAwardedSuppliers= $this->canvas_model->get_datatables_supplier_list($val->id);   
        //               $getmrshead = $this->test->get_by_mrsno($val->mrsno);    
        //             $getmrsbody = $this->mrsdetails->get_by_id($val->mrsbody_id);    
        //             $getuserdata = $this->tblusers->check_employee($getmrshead->prepared_by);

        //             $getMrsAwardedSuppliers= $this->canvas_model->get_datatables_supplier_list($val->mrsbody_id);      
        //                     $message.='<tr style="background: #eee;">';
        //                     $message.='<td>'.$getuserdata->firstname.' '.$getuserdata->lastname.'</td>';
        //                     $message.='<td>'.$getmrsbody->purpose.'</td>';
        //                     $message.='<td>'.$val->code.'</td>';
        //                     $message.='<td>'.$val->item.'</td>';
        //                     $message.='<td>'.$val->qty.'</td>';
        //                    $message.='<td> UOM</td>';
        //                     $approved_supplier ='';
        //                     $approved_price ='';
        //                     $currency = '₱';
        //                     foreach($getMrsAwardedSuppliers as $match)
        //                     {                   
        //                             $getSupllierName = $this->tblSuppliers->get_by_id($match->supplierid);

        //                             if($match->isAwarded=='1'){
        //                                 $approved_supplier=$getSupllierName->supplier_name;
        //                             $message.='<td bgcolor="green">'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
        //                             }else{

        //                             $message.='<td>'.$getSupllierName->supplier_name.' - Php'.$match->Price.'</td>';
        //                             } 
        //                             $approved_price = $match->Price;
                                   
        //                     }
        //                          if(count($getMrsAwardedSuppliers)==3){
                                          
        //                                       $message.='<td></td>';
        //                             }else if(count($getMrsAwardedSuppliers)==2){
        //                                 $message.='<td></td>';
        //                                     $message.='<td></td>';
        //                             }else if(count($getMrsAwardedSuppliers)==1){
                                         
        //                                     $message.='<td></td>';
        //                                      $message.='<td></td>';
        //                                       $message.='<td></td>';
        //                             }

        //                             $message.='<td>'.$approved_supplier.'</td>';
        //                      $message.='</tr>';
        //         }

        //         $message.='</table><hr>';
        //         //http://222.127.236.182/web/mrs/
        //         $message.="This email is generated as CMD Change the status of Item\n";
        //         //$message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/mrs_request_status/PR_FOR_APPROVED/'.$id.'">Click Link to Approved</a> ';
        //         $message.='<a href="http://222.127.236.182/web/mrs/Mrsdetails_Email/send_email_po/APPROVED/'.$id.'">Click Link to Approved</a> ';
        //         $message.='<a href="'.base_url().'Mrsdetails_Email/send_email_po/HOLD/'.$id.'">Click Link to Hold</a> ';
        //         $message.='<a href="'.base_url().'Mrsdetails_Email/send_email_po/DISAPPROVED/'.$id.'">Click Link to Disapproved</a>';
        //         //$getMrsNumber = $this->mrs_m->get_by_id($getMrsDet->mrshead_id);
        //         $this->email->subject("PO No:".$pono);
        //         $message.=$this->input->post('content');
        //         $this->email->message(nl2br($message));                
        //         $aa= $this->email->send(); 
        //          $this->email->print_debugger();              

        //          echo json_encode(array(
        //             "debugger" => $aa,
        //         ));
        // original source code
    }

    public function ajax_finance_approved($id)
    {
        $session_data = $this->session->userdata('logged_in');
        $data = array(
            'pr_status' => "FINANCE APPROVED",
            'finance_approved_dt' => date('Y-m-d'),
            'finance_approved_by' => $session_data['firstname'].' '.$session_data['lastname'],
            'finance_approved_remarks' => $this->input->post('finance_remarks')
        );   
        $this->prheadtbl->update(array('id' => $id), $data); 
        //$get = $this->prbodytbl->get_mrsbody_id($id);
        /*foreach ($get as $key)
        {
            $data2 = array(
                'itemStatus' => "FINANCE APPROVED",
            );     
            $this->mrsdetails->update(array('id' => $key->mrsbody_id), $data2);
        }*/
        echo json_encode(array(
            "status" => TRUE,   
            "id"=>$id
        ));
    }

    public function print_pr($id)
    {       
        $datas['id'] = $id;
        $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "view_pr") {
                    $viewpage = TRUE;
                }
            }
            $datas['suppliers'] = $this->tblSuppliers->get_datatables();
            $datas['project'] = $this->tblProject->get_datatables();
         $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
        $this->load->view('print_pr',$datas);
                $this->load->view('templates/footer');
        //$this->load->view('templates/nav',$data);
        //$this->load->view('templates/footer');       
    }

    public function update_pr()
    {
       // if(!$this->session->userdata('logged_in'))
      //  {
                 //update pr_body
        if($this->input->post('type')=="approve")
        {      
                    $data = array(
                        'itemStatus' => 'Approved Item',
                    );    
                    $array = array('itemStatus !=' => 'remove item', 'pr_id' => $this->input->post('id'));
                    $this->prbodytbl->update($array, $data); 
                    $pr_head = array(
                        'pr_status' => 'Approved PO',
                    );    
                    $this->prheadtbl->update(array('id' => $this->input->post('id')), $pr_head);

                    $get_pr_head = $this->prbodytbl->get_by_pr_head_id($this->input->post('id'));

                    foreach ($get_pr_head as $key)
                    {
                        $update_mrsdetail = array(
                            'itemStatus' => 'Approved Item',
                        ); 
                        $this->mrsdetails->update(array('id' => $key->mrsbody_id), $update_mrsdetail);

                        $update_itemsupplier = array(
                            'status' => 'Approved Item',
                        ); 
                        $this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
                    }
        }

        if($this->input->post('type')=="hold")
        {
            $data = array(
                        'itemStatus' => 'Hold Item',
                    );    
                    $array = array('itemStatus !=' => 'remove item', 'pr_id' => $this->input->post('id'));
                    $this->prbodytbl->update($array, $data); 
                    $pr_head = array(
                        'pr_status' => 'Hold PO',
                    );    
                    $this->prheadtbl->update(array('id' => $this->input->post('id')), $pr_head);

                    foreach ($get_pr_head as $key)
                    {
                        $update_mrsdetail = array(
                            'itemStatus' => 'Hold Item',
                        ); 
                        $this->mrsdetails->update(array('id' => $key->mrsbody_id), $update_mrsdetail);

                        $update_itemsupplier = array(
                            'status' => 'Hold Item',
                        ); 
                        $this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
                    }
        }
        
        if($this->input->post('type')=="disapprove")
        {
            $data = array(
                        'itemStatus' => 'Disapproved Item',
                    );    
                    $array = array('itemStatus !=' => 'remove item', 'pr_id' => $this->input->post('id'));
                    $this->prbodytbl->update($array, $data); 
                    $pr_head = array(
                        'pr_status' => 'Disapproved PO',
                    );    
                    $this->prheadtbl->update(array('id' => $this->input->post('id')), $pr_head);  

                    foreach ($get_pr_head as $key)
                    {
                        $update_mrsdetail = array(
                            'itemStatus' => 'Disapproved Item',
                        ); 
                        $this->mrsdetails->update(array('id' => $key->mrsbody_id), $update_mrsdetail);

                        $update_itemsupplier = array(
                            'status' => 'Disapproved Item',
                        ); 
                        $this->tblItemSupplier->update(array('id' => $key->itemsupplier_id), $update_itemsupplier);
                    }
        }

    echo json_encode(array(
            "status" => TRUE, 
        ));
       // }

   
        
    }

    public function remove_item($id)
    {
        $data = array(
                            'itemStatus' => 'remove item',
                        ); 
                        $this->prbodytbl->update(array('id' => $id), $data);
                        echo json_encode(array(
            "status" => TRUE, 
        ));
    }

    public function edit_remarks()
    {
        $data = array(
            'remarks' => $this->input->post('field'),
        ); 
        $this->prbodytbl->update(array('id' => $this->input->post('id')), $data);
        echo json_encode(array(
            "status" => TRUE, 
        ));
    }

    public function receive(){
        $post = $this->input->post();
        $userId = $this->core_layout->getUserId();
        
        $check_qty = $this->db->get_where('gccmrs.pr_body2', array('id' => $post['id']))->row();
        $checkItems = $this->db->get_where('gccmrs.pr_body2', array('pr_id' => $post['pr_id'], 'itemstatus' => 'Done PO'))->num_rows();
        $_status = 'Done PO';
        if($post['qty'] > round($check_qty->qty, 0)){
            echo json_encode(
                array(
                    "status" => FALSE,
                    "msg" => 'Served quantity must not be greater than the Purchase Order quantity.'
                )
            );
        }else{
            $date=date_create($this->input->post('date'));
            $served_dt = date_format($date,"Y-m-d H:i:s");
            $data = array(
                'served' => $this->input->post('qty'),
                'served_status' => $this->input->post('status'),
                'served_rr' => $this->input->post('rr'),
                'served_dt' => $served_dt,
                'itemStatus' => $this->input->post('status') == 'Complete' ? 'Received' : 'Done PO',
                'served_by' => $userId
            ); 
            $up = $this->prbodytbl->update(array('id' => $this->input->post('id')), $data);
            if($up){
                $checkItems = $this->db->get_where('gccmrs.pr_body2', array('pr_id' => $post['pr_id'], 'itemstatus' => 'Done PO'))->num_rows();
                $_status = $checkItems > 0 ? 'Done PO' : 'Received';
            }
            
            $data2 = array(
                'prbody' => $this->input->post('id'),
                'qty' => $this->input->post('qty'),
                'date' => $served_dt,
            ); 

            $get_pr_body = $this->prbodytbl->get_by_id($this->input->post('id'));

            $update_data = array(
                'served_qty' => $this->input->post('qty'),                            
                'rr' => $this->input->post('rr'),
                'itemStatus' => $this->input->post('status') == 'Complete' ? 'Received' : $this->input->post('status'),
            ); 
            $this->mrsdetails->update(array('id' => $get_pr_body->mrsbody_id), $update_data, 'recieve');

            
            $this->prheadtbl->update(array('id' => $get_pr_body->pr_id), array('pr_status' => $_status));

            $insert = $this->prbodytbl->save_qty_history($data2, $this->input->post('status'), $this->input->post('qty')); 

            if($insert){
                $this->prbodytbl->sendTelegram($post['id']);
            }

            echo json_encode(array(
                "status" => TRUE, 
            ));
        }  
    }
    
    public function readd_item($id)
    {
        $data = array(
                            //'itemStatus' => 'Approved Item',
                            'itemStatus' => 'PO For Approval',
                        ); 
                        $this->prbodytbl->update(array('id' => $id), $data);
                        echo json_encode(array(
            "status" => TRUE, 
        ));
    }
	
	/*** new Code 090418 ***/
	function test_email(){
		$result = $this->sendEmailTemplate();
		var_dump($result);
	}
	
	private function sendEmailTemplate(){
		/* $post = $this->input->post(); */
		$resultset = array();
		$post["id"] = 70;
		$post["pr_no"] = "PR18-00070";
		$post["status"] = "PO For Approval";
		$post["remarks"] = "Resend PO For Approval";
		
		if(isset($post['id'], $post['pr_no'], $post["status"]) && $post['id'] && $post['pr_no'] && $post["status"]){
			$id = $post["id"];
			$prno = $post["pr_no"];
			$itemStatus = (isset($post["status"]) && $post["status"])? $post["status"]: "";
			$remarks = (isset($post["remarks"]) && $post["remarks"])? $post["remarks"]: "";
			
			$getMrsDet = $this->prheadtbl->get_by_id($id); 
			$getMrsDetails = $this->prbodytbl->get_approved_pr($id, $itemStatus);
			
			$ndata = array();
			$ndata['id'] = $id;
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
			$this->email->to("0judy.mathew@g2xmail.top");
			$this->email->cc('jp01@gccph.com');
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
				$resultset["response"] = true;
			}else{
				$resultset["response"] = false;
			}	
		}else{
			$resultset["response"] = false;
		}
		
		return $resultset;
	}
	/*** new Code 090418 ***/
	
	function test_data($id=null, $code=null){
		$updateCode = ($code)? $code: "60d3f0e2dd567df2982d37da14b4634e";
		$id = ($id)? $id: "581";
		
		$this->prbodytbl->sendEditedPrEmailTemplate($id, $updateCode);
    }
    
    function get_current_pr_supplier($id=null){
        $data = $this->prheadtbl->getCurrentPrSupplier($id);
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_current_pr_supplier_logs($id=null){
        $data = $this->prheadtbl->getCurrentPrSupplierLogs($id);
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
    
    function get_temp_item_datatable_request(){
        $data = $this->prheadtbl->getTempItemDatatableRequest();
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_supplier_select2_data(){
        $data = $this->prheadtbl->getSupplierSelect2Data();
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function update_pr_supplier(){
        $data = $this->prheadtbl->updatePrSupplier();
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function update_temp_field(){
        $data = $this->prheadtbl->updateTempField();
		
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_activity_log($id=null, $isPO = false){
		$data = $this->prbodytbl->getActivityLog($id, $isPO);

		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
	}
}