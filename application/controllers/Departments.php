<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Departments extends CI_Controller {

	public function __construct(){
		parent::__construct();
		$this->load->model('Departments_m','tblDepartments');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
	}

	public function index(){
		if($this->session->userdata('logged_in'))
		{
			$session_data = $this->session->userdata('logged_in');
			$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
			$data['privileges'] = $session_data['privileges'];
			$data['group_id'] = $session_data['group_id'];
			$privileges = $session_data['privileges'];
			$viewpage = "";
			for ($i=0; $i<sizeof($privileges); $i++) {
				if ($privileges[$i]->privilege_name == "Departments_view") {
					$viewpage = TRUE;
				}
			}
			if ($viewpage) {
				$this->load->view('templates/header');
				$this->load->view('templates/nav', $data);	
				$this->load->view('Departments_v');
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

	public function logout(){
		$this->session->unset_userdata('logged_in');
		session_destroy();
		redirect('login', 'refresh');
	}


	public function ajax_list() {
		$session_data = $this->session->userdata('logged_in');
		$list = $this->tblDepartments->get_datatables();
		$data = array();
		//$no = "";

		foreach ($list as $myList) {
			//$no++;
			$row = array();
			$row[] = $myList->department_desc;
			$row[] = $myList->department_code;
			$privileges = $session_data['privileges'];
			$button = '';


			for ($i=0; $i<sizeof($privileges); $i++) { 
				if ($privileges[$i]->privilege_name == "Departments_edit") {
					$button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Departments('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
				} else if ($privileges[$i]->privilege_name == "Departments_delete"){
					$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Departments('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
				}
			}

			$row[] = $button;
			$data[] = $row;
		}

		$row[] = $button;
		$output = array(
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}


	public function ajax_list_querybuilder() {
		$query = $this->input->post('query');
		$list = $this->tblDepartments->get_query_builder_result($query);	
		$data = array();
		$no = "";

		foreach($list as $myList) {
			$no++;

			$row[] = $myList->department_desc;
			$row[] = $myList->department_code;

			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Departments('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Departments('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
			$data[] = $row;
		}

		$output = array(
			"data" => $data,
		);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_edit($id){
		$data = $this->tblDepartments->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add(){	
		$data = array(
		'department_desc' => $this->input->post('department_desc'),
		'department_code' => $this->input->post('department_code'),);
		$insert = $this->tblDepartments->save($data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_update(){
		$data = array(
		'department_desc' => $this->input->post('department_desc'),
		'department_code' => $this->input->post('department_code'),);
		$this->tblDepartments->update(array('id' => $this->input->post('id')), $data);
		echo json_encode(array("status" => TRUE));
	}


	public function ajax_delete($id){
		$this->tblDepartments->delete_by_id($id);
		echo json_encode(array("status" => TRUE));
	}

}
