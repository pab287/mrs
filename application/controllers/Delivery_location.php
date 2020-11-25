<?php

	defined('BASEPATH') OR exit('No direct script access allowed');
	class Delivery_location extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Delivery_location_m','tblDelivery');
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
	      		if ($privileges[$i]->privilege_name == "delivery_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav', $data);	
			  	$this->load->view('Delivery_v');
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
		$list = $this->tblDelivery->get_datatables();
		$data = array();
		//$no = "";
		
		foreach ($list as $myList) {
			//$no++;
			$row = array();
			$row[] = $myList->location;
			$row[] = $myList->detail;
			$privileges = $session_data['privileges'];
			$button = '';


		    for ($i=0; $i<sizeof($privileges); $i++) { 

               if ($privileges[$i]->privilege_name == "delivery_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_location('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
		
			   } else if ($privileges[$i]->privilege_name == "delivery_delete"){

				 	$button = $button.' <a class="btn btn-sm btn-danger" title="Delete" onclick="delete_location('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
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
		$list = $this->tblDelivery->get_query_builder_result($query);	
		$data = array();
		$no = "";
		
		foreach($list as $myList) {
			$row[] = $myList->location;
			$row[] = $myList->detail;			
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
		$data = $this->tblDelivery->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add()
	{	
			$data = array(
			'location' => $this->input->post('location'),
			'detail' => $this->input->post('detail'),);
			$insert = $this->tblDelivery->save($data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
			$data = array(
			'location' => $this->input->post('location'),
			'detail' => $this->input->post('detail'),);
			$this->tblDelivery->update(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}


	public function ajax_delete($id)
	{
			$this->tblDelivery->delete_by_id($id);
			echo json_encode(array("status" => TRUE));
	}

}
