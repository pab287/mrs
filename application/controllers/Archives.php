<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Archives extends CI_Controller
{
    public function __construct(){
        parent::__construct();

        $this->load->model('archive_m', 'archive');
    }

    public function index(){
        if($this->session->userdata('logged_in')){
            $this->core_layout->setPageIdentifier("mf_archive");
            $session_data = $this->session->userdata('logged_in');
            $data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
            $data['id'] = $session_data['id'];
            $data['privileges'] = $session_data['privileges'];
            $data['userid'] = $session_data['id'];
            $data['group_id'] = $session_data['group_id'];
            $privileges = $session_data['privileges'];
            $viewpage = "";
            for ($i=0; $i<sizeof($privileges); $i++) {
                if ($privileges[$i]->privilege_name == "archive_view") {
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
                $this->load->view('archives/index', $arrData);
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
		$list = $this->archive->getDatatable();
		$data = array();
		foreach ($list as $myList){
			$row = array();

            $item = '';
            $item .= '<div>';

            if($myList->tablename == 'BOQ / BOM Items'){
                $item .= "<p style='margin: 0 !important'>Item Name: $myList->itemname</p>";
                $item .= "<p style='margin: 0 !important'>Itemcode: $myList->row_name</p>";
                $item .= "<small style='font-weight: 800'>$myList->dbtable</small>";
            }else if($myList->tablename == 'BOQ / BOM Users'){
                $item .= "<p style='margin: 0 !important'>$myList->row_name</p>";
                $item .= "<small style='font-weight: 800'>$myList->dbtable</small>";
            }else{
                $item .= "<p style='margin: 0 !important'>$myList->dbtable</p>";
            }

            $item .= '</div>';

			$row[] = $myList->tablename;
			$row[] = $item;
			$row[] = $myList->archived_by;

            $click = 'onclick="restore('.$myList->tableId.', `'.$myList->boqm_table.'`)"';
            $button = "<button type='btn btn-primary' class='btn btn-primary' $click title='Restore Item'><i class='glyphicon glyphicon-repeat'></i></button>";

			$row[] = $button;
			$privileges = $session_data['privileges'];

			$data[] = $row;
		}
		$output = array(
		 	"data" => $data,
		);
		echo json_encode($output);
    }

    public function restore(){
        $data = $this->archive->restore();
		$this->output
        ->set_content_type('json')
        ->set_output(json_encode($data));
    }
}