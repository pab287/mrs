<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Boqm extends CI_Controller
{
    public function __construct(){
        parent::__construct();

        $this->load->model('boqm_m', 'boqm');
    }

    public function index(){
        if($this->session->userdata('logged_in')){
            $this->core_layout->setPageIdentifier("mf_boq");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "boqm_view") {
                    $viewpage = TRUE;
                }
            }
            
            $arrData = array();
            $employeeData = $this->core_layout->getEmployeeData();
            $tempData["employee_name"] = (isset($employeeData["display_name_1"]) && $employeeData["display_name_1"])? $employeeData["display_name_1"]: "No Assigned Name";
            if($tempData){
                $arrData["_data"] = $tempData;
            }
            
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('boqm/index', $arrData);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }else{
            redirect('login', 'refresh');
        }
    }

    public function new_boqm(){
        if($this->session->userdata('logged_in')){
            $this->boqm->resetTempRequestItem();
            $this->boqm->resetTempRequestUser();
            $this->core_layout->setPageIdentifier("mf_boq");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "boqm_view") {
                    $viewpage = TRUE;
                }
            }
            
            $arrData = array();
            $employeeData = $this->core_layout->getEmployeeData();
            $tempData["employee_name"] = (isset($employeeData["display_name_1"]) && $employeeData["display_name_1"])? $employeeData["display_name_1"]: "No Assigned Name";
            if($tempData){
                $arrData["_data"] = $tempData;
            }
            
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('boqm/new_boqm', $arrData);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }else{
            redirect('login', 'refresh');
        }
    }

    public function update_boqm($id){
        if($this->session->userdata('logged_in')){
            $this->core_layout->setPageIdentifier("mf_boq");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "boqm_view") {
                    $viewpage = TRUE;
                }
            }
            
            $arrData = array();
            $employeeData = $this->core_layout->getEmployeeData();
            $boqm = $this->boqm->getBoqm($id);
            $tempData["employee_name"] = (isset($employeeData["display_name_1"]) && $employeeData["display_name_1"])? $employeeData["display_name_1"]: "No Assigned Name";
            if($tempData){
                $arrData["_data"] = $tempData;
                $arrData['id'] = $id;
                $arrData['boqm'] = $boqm[0];
            }
            
            if ($viewpage) {
                $this->load->view('templates/header');
                $this->load->view('templates/nav',$data);
                $this->load->view('boqm/update_boqm', $arrData);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }else{
            redirect('login', 'refresh');
        }
    }

    public function set_new_boqm(){
        $data = $this->boqm->setNewBoqm();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    public function update_boq($id){
        $data = $this->boqm->updateBoqm($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request($id=null){
        $data = $this->boqm->getModalRequest($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request_user($id=null){
        $data = $this->boqm->getModalRequestUser($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function temp_add_request_item(){
        $data = $this->boqm->temp_add_item();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
    
    function temp_add_request_user(){
        $data = $this->boqm->temp_add_user();
        $this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function temp_request_item_listing(){
        $data = $this->boqm->tempRequestItemListing();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function temp_request_user_listing(){
        $data = $this->boqm->tempRequestUserListing();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_users(){
        $data = $this->boqm->get_users();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function confirm_temp_item_removal($id = null, $isTemp=false){
        $data = $this->boqm->tempItemRemoval($id, $isTemp);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
    
    function remove_temp_request_item($id){
        $data = $this->boqm->tempItemRemove($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
    
    function confirm_temp_user_removal($id = null, $isTemp=false){
        $data = $this->boqm->tempUserRemoval($id, $isTemp);
        $this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function remove_temp_request_user($id){
        $data = $this->boqm->tempUserRemove($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request_temp_update($tempId=null){
        $data = $this->boqm->getModalRequestTempUpdate($tempId);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function modal_temp_update_request_item(){
        $data = $this->boqm->updateTempItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function list_all_items(){
        $session_data = $this->session->userdata('logged_in');
		$list = $this->boqm->get_all_items();
		$data = array();
		foreach ($list as $myList){
			$row = array();
			$row[] = $myList->boqmcode;		
			$row[] = $myList->project_site;
			$row[] = $myList->company;
			$row[] = ($myList->section != 'other') ? $myList->desc: $myList->section;
			$row[] = $myList->delivery_location;
			$privileges = $session_data['privileges'];
			
            $button = '';
		    for ($i=0; $i<sizeof($privileges); $i++){ 
               if ($privileges[$i]->privilege_name == "boqm_edit") {
				    $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_boqm('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';		
			   } else if ($privileges[$i]->privilege_name == "boqm_delete"){
				    $button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_boqm('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}
            
			$row[] = $button;
			$data[] = $row;
		}
		$output = array(
		 	"data" => $data,
		);
		echo json_encode($output);
    }

    function archive_boqm(){
        $data = $this->boqm->archive_boqm();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
    
    function request_item_listing($id){
        $data = $this->boqm->requestItemListing($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function request_user_listing($id){
        $data = $this->boqm->requestUserListing($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function archive_requested_item($id){
        $data = $this->boqm->archiveRequestedItem($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function archive_requested_user($id){
        $data = $this->boqm->archiveRequestedUser($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function check_requested_user(){
        $data = $this->boqm->checkRequestedUser();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function add_requested_user(){
        $data = $this->boqm->addRequestedUser();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function check_requested_item(){
        $data = $this->boqm->checkRequestedItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function add_requested_item(){
        $data = $this->boqm->addRequestedItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_modal_request_item_update($tempId=null){
        $data = $this->boqm->getModalRequestItemUpdate($tempId);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function modal_update_request_item(){
        $data = $this->boqm->updateRequestItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_select2_boqm(){
        $data = $this->boqm->getSelect2Boqm();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function boqm_get_select2_items($id){
        $data = $this->boqm->getSelect2BoqmItem($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function get_activity_log($id){
        $data = $this->boqm->getBoqmLogs($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function check_requested_temp_user(){
        $data = $this->boqm->checkRequestedTempUser();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function check_requested_temp_item(){
        $data = $this->boqm->checkRequestedTempItem();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    function request_delivery_listing($id){
        $data = $this->boqm->requestDeliveryListing($id);
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
}