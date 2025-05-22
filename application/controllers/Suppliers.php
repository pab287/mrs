<?php defined('BASEPATH') OR exit('No direct script access allowed');
	class Suppliers extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Suppliers_m','tblSuppliers');
		$this->load->helper('url');
		$this->load->database();
		$this->load->library('session');
	}
 
	public function index()
	{
		if($this->session->userdata('logged_in'))
	    {
			$this->core_layout->addJs("js/jquery.form-validator.min.js");
			
			$this->core_layout->setPageIdentifier("mf_suppliers");
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "Suppliers_view") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav', $data);	
			  	$this->load->view('Suppliers_v');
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
		$list = $this->tblSuppliers->get_datatables();
		$data = array();
		//$no = "";
		
		foreach ($list as $myList) {
			//$no++;
			$row = array();
			$row[] = $myList->category;
			$row[] = $myList->class;
			$row[] = $myList->supplier_name;
			$row[] = $myList->contactperson;
			$row[] = $myList->telno;
			$row[] = $myList->fax;
			$row[] = $myList->mobileno;
			$row[] = $myList->city;
			$row[] = $myList->address;
			$row[] = $myList->email;
			$privileges = $session_data['privileges'];
			
			$button = '';
		    for ($i=0; $i<sizeof($privileges); $i++) { 

               if ($privileges[$i]->privilege_name == "Suppliers_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Suppliers('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';
		
			   } else if ($privileges[$i]->privilege_name == "Suppliers_delete"){

				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Suppliers('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }

			}
			
			$row[] = $button;
			$data[] = $row;
		}

		// $row[] = $button;
		$output = array(
		 				"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}


	public function ajax_list_querybuilder() 
	{
		$query = $this->input->post('query');
		$list = $this->tblSuppliers->get_query_builder_result($query);	
		$data = array();
		$no = "";
		
		foreach($list as $myList) {
			$no++;
			$row[] = $myList->category;
			$row[] = $myList->class;
			$row[] = $myList->supplier_name;
			$row[] = $myList->contactperson;
			$row[] = $myList->telno;
			$row[] = $myList->fax;
			$row[] = $myList->mobileno;
			$row[] = $myList->city;
			$row[] = $myList->address;
			$row[] = $myList->email;
			
			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Suppliers('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Suppliers('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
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
		$data = $this->tblSuppliers->get_by_id($id);
		echo json_encode($data);
	}

	public function ajax_add()
	{	
		$data = array(
			'category' => $this->input->post('category'),
			'class' => $this->input->post('class'),
			'supplier_name' => $this->input->post('supplier_name'),
			'contactperson' => $this->input->post('contactperson'),
			'telno' => $this->input->post('telno'),
			'fax' => $this->input->post('fax'),
			'mobileno' => $this->input->post('mobileno'),
			'city' => $this->input->post('city'),
			'address' => $this->input->post('address'),
			'email' => $this->input->post('email'),
		);
		$insert = $this->tblSuppliers->save($data);
		echo json_encode(array("status" => TRUE));
	}

	public function ajax_update()
	{
		$data = array(
			'category' => $this->input->post('category'),
			'class' => $this->input->post('class'),
			'supplier_name' => $this->input->post('supplier_name'),
			'contactperson' => $this->input->post('contactperson'),
			'telno' => $this->input->post('telno'),
			'fax' => $this->input->post('fax'),
			'mobileno' => $this->input->post('mobileno'),
			'city' => $this->input->post('city'),
			'address' => $this->input->post('address'),
			'email' => $this->input->post('email'),
		);
		$this->tblSuppliers->update(array('id' => $this->input->post('id')), $data);
		echo json_encode(array("status" => TRUE));
	}


	public function ajax_delete($id){
			$this->tblSuppliers->delete_by_id($id);
			echo json_encode(array("status" => TRUE));
	}

	/*public function search_supplier()
    {
        $term = $this->input->post('term', TRUE);
        $this->tblSuppliers->search_suppliers($term);
    }*/
    
    /*public function search_supplier()
    {
        $term = $this->input->post('term', TRUE);
        $this->tblSuppliers->search_suppliers($term);
    }*/


    public function search_supplier2()
    {
        $term = $this->input->post('term', TRUE);
        $this->tblSuppliers->search_supplier($term);
    }
}
