<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Logs extends CI_Controller
{
    public function __construct(){
        parent::__construct();

        $this->load->model('logs_m', 'logs');
    }

    public function index(){
        if($this->session->userdata('logged_in')){
            $this->core_layout->setPageIdentifier("mf_logs");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "logs_view") {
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
                $this->load->view('logs/index', $arrData);
                $this->load->view('templates/footer');
            } else if ($viewpage == "") {
                redirect('dashboard', 'refresh');   
            }
        }else{
            redirect('login', 'refresh');
        }
    }

    public function get_table(){
        $session_data = $this->session->userdata('logged_in');
		$list = $this->logs->getDatatable();
		$data = array();
		foreach ($list as $myList){
			$row = array();

            
            $module = '';
            if($myList->tablename != 'Privilege' && $myList->dbtable != 'masterfile'){
                $module .= '<div>';
                $module .= "<p style='margin: 0 !important'>$myList->tablename</p>";
                $module .= "<small style='font-weight: 800'>$myList->dbtable</small>";
                $module .= '</div>';
            }else{
                $module = $myList->tablename;
            }
            
            if($myList->tablename != 'Privilege' ){
                
            }

			$row[] = $module;
			$row[] = $myList->message;
			$row[] = $myList->action;
			$row[] = $myList->created_by;
			$row[] = $myList->created_date;
			$privileges = $session_data['privileges'];

			$data[] = $row;
		}
		$output = array(
		 	"data" => $data,
		);
		echo json_encode($output);
    }
}