<?php

	defined('BASEPATH') OR exit('No direct script access allowed');
	class Project extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Project_m','tblProject');
		$this->load->helper('url');
		$this->load->database();
	} 

	public function index()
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
	      		if ($privileges[$i]->privilege_name == "Project_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav', $data);	
			  	$this->load->view('Project_v');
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
		$list = $this->tblProject->get_datatables();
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

               if ($privileges[$i]->privilege_name == "Project_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Project('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
		
			   } else if ($privileges[$i]->privilege_name == "Project_delete"){

				 	$button = $button.' <a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Project('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }

			}			
				$row[] = $button;
				$data[] = $row;
			}

		$output = array(
		 				"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}


	public function ajax_list_querybuilder() 
	{
		$query = $this->input->post('query');
		$list = $this->tblProject->get_query_builder_result($query);	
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
		$data = $this->tblProject->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add()
	{	
			$data = array(
			'desc' => $this->input->post('desc'),
			'code' => $this->input->post('code'),);
			$insert = $this->tblProject->save($data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
			$data = array(
			'desc' => $this->input->post('desc'),
			'code' => $this->input->post('code'),);
			$this->tblProject->update(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}


	public function ajax_delete($id)
	{
			$this->tblProject->delete_by_id($id);
			echo json_encode(array("status" => TRUE));
	}

}
