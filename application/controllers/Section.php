<?php
	defined('BASEPATH') OR exit('No direct script access allowed');
	class Section extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Section_m','tblSection');
        $this->load->model('Project_m', 'tblProject'); 
		$this->load->helper('url');
		$this->load->database();
	} 

	public function index()
	{
		if($this->session->userdata('logged_in'))
	    {
			$this->core_layout->setPageIdentifier("mf_section");
	      	$session_data = $this->session->userdata('logged_in');
	      	$data['id'] = $session_data['id'];
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
	      	$data['id'] = $session_data['id'];
                $passParam['project'] = $this->tblProject->get_datatables();
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "Section_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav', $data);	
			  	$this->load->view('Section_v',$passParam);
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

	public function logout()
	{
		$this->session->unset_userdata('logged_in');
		session_destroy();
		redirect('login', 'refresh');
	}

	
	public function ajax_list() 
	{
		$session_data = $this->session->userdata('logged_in');
		$list = $this->tblSection->get_datatables();
		$data = array();
		//$no = "";
		foreach ($list as $myList) {
			//$no++;
			$row = array();
			$row[] = $myList->code;
			$row[] = $myList->desc;
			$privileges = $session_data['privileges'];
			$button = '';
		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "Section_edit"){
					$button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Section('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
			   } else if ($privileges[$i]->privilege_name == "Section_delete"){
				 	$button = $button.' <a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Section('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}			
			$row[] = $button;
			$row[] = $myList->company;
			$row[] = $myList->parent_section;
			$data[] = $row;
		}

		$output = array("data"=>$data);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_list_querybuilder() 
	{
		$query = $this->input->post('query');
		$list = $this->tblSection->get_query_builder_result($query);	
		$data = array();
		$no = "";
		
		foreach($list as $myList) {
			$no++;
			$row[] = $myList->uom_code;
			$row[] = $myList->uom_desc;
			
			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Uom('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Uom('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
			$data[] = $row;
		}
		
		$output = array(
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_edit($id)
	{
		$data = $this->tblSection->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add()
	{	
			$data = array(
				'desc' => $this->input->post('desc'),
				'code' => $this->input->post('code'),
				'company' => $this->input->post('company'),
			);
			if($this->input->post('parent_id')){
				$data["parent_id"] = $this->input->post('parent_id');
			}
			$insert = $this->tblSection->save($data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
			$data = array(
				'desc' => $this->input->post('desc'),
				'code' => $this->input->post('code'),
				'company' => $this->input->post('company'),
			);
			if($this->input->post('parent_id')){
				$data["parent_id"] = $this->input->post('parent_id');
			}
			$this->tblSection->update(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}


	public function ajax_delete($id)
	{
			$this->tblSection->delete_by_id($id);
			echo json_encode(array("status" => TRUE));
	}

	function get_parent_section(){
		$data = $this->tblSection->getParentSection();
		echo json_encode($data);
	}

	function get_parent_section_data(){
		$data = $this->tblSection->getParentSectionData();
		echo json_encode($data);
	}

	function get_parent_section_by_id($id=null){
		$data = $this->tblSection->getParentSectionById($id);
		echo json_encode($data);
	}

}
