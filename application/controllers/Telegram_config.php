<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Telegram_config extends CI_Controller
{
    public function __construct(){
        parent::__construct();

        $this->load->model('telegram_m', 'telegram');
    }

    public function index(){
        if($this->session->userdata('logged_in')){
            $this->core_layout->setPageIdentifier("telegram");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "telegram_view") {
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
                $this->load->view('telegram/index', $arrData);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }else{
            redirect('login', 'refresh');
        }
    }

    public function list_all_items(){
        $session_data = $this->session->userdata('logged_in');
		$list = $this->telegram->get_all_items();
		$data = array();
		foreach ($list as $myList){
			$row = array();
			$row[] = $myList->module;		
			$row[] = $myList->chat_id;
			$row[] = $myList->telegram_token_id;
			$row[] = $myList->created_at;
			$privileges = $session_data['privileges'];
			
            $button = '';
            $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_config('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';		
            $button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="archive_config('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
		    // for ($i=0; $i<sizeof($privileges); $i++){ 
            //    if ($privileges[$i]->privilege_name == "boqm_edit") {
			// 	    $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_boqm('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';		
			//    } else if ($privileges[$i]->privilege_name == "boqm_delete"){
			// 	    $button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_boqm('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			//    }
			// }
            
			$row[] = $button;
			$data[] = $row;
		}
		$output = array(
		 	"data" => $data,
		);
		echo json_encode($output);
    }

    public function add(){
        $data = $this->telegram->save();
        $this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    public function archive(){
        $data = $this->telegram->archive();
        $this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    public function get_config($id){
        $data = $this->telegram->getConfig($id);
        $this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }

    public function update(){
        $data = $this->telegram->update();
        $this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
}