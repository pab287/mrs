<?php
	defined('BASEPATH') OR exit('No direct script access allowed');

	class Creditors extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->library('session');
		$this->load->model('Creditors_m','tblCreditors');
		$this->load->helper('url');
		$this->load->library('csvimport');	
		$this->load->database();
	}

	public function creditors_bracket()
	{
		if($this->session->userdata('logged_in'))
	    {
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
	      	$data['id'] = $session_data['id'];
	      	$datas['class'] = $this->tblCreditors->get_datatables_creditors_class();
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "creditors_view_bracket") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav1', $data);	
			  	$this->load->view('creditors_bracket_v',$datas);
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

	public function creditors_class()
	{
		if($this->session->userdata('logged_in'))
	    {
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
	      	$data['id'] = $session_data['id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "creditors_view_class") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav1', $data);	
			  	$this->load->view('creditors_class_v');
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

	public function creditors_creditors()
	{
		if($this->session->userdata('logged_in'))
	    {
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "creditors_view_creditors") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav1', $data);	
			  	$this->load->view('creditors_creditors_v');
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

	public function creditors_creditors_add()
	{
		if($this->session->userdata('logged_in'))
	    {
	      	$session_data = $this->session->userdata('logged_in');
	     	$data['username'] = $session_data['firstname'].' '.$session_data['lastname'];
	      	$data['privileges'] = $session_data['privileges'];
	      	$data['group_id'] = $session_data['group_id'];
 	      	$privileges = $session_data['privileges'];
	      	$viewpage = "";
	      	for ($i=0; $i<sizeof($privileges); $i++) {
	      		if ($privileges[$i]->privilege_name == "creditors_creditors_add") {
			    	$viewpage = TRUE;
				}
		    }
		    if ($viewpage) {
		    	$this->load->view('templates/header');
			  	$this->load->view('templates/nav1', $data);	
			  	$this->load->view('creditors_creditors_add_v');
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
	
	public function ajax_list_querybuilder() 
	{
		$query = $this->input->post('query');
		$list = $this->tblCreditors->get_query_builder_result($query);	
		$data = array();
		$no = "";
		
		foreach($list as $myList) {
			$no++;	  
			$row[] = $myList->lastname;
			$row[] = $myList->firstname;
			$row[] = $myList->middlename;
			$row[] = $myList->suffix;
			$row[] = $myList->email;
			$row[] = $myList->position;
			$row[] = $myList->is_active;		
			$row[] = '<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_Tblemployees('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>
			<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_Tblemployees('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';		  
			$data[] = $row;
		}
		
		$output = array(
						"data" => $data,
				);
		//output to json format
		echo json_encode($output);
	}
	//BRAKET - SECTION
	public function ajax_list_bracket() 
	{
	    $session_data = $this->session->userdata('logged_in');
		$list = $this->tblCreditors->get_query_builder_result_creditors_bracket_join_class();
		$data = array();
		foreach ($list as $myList)
		{
			$row = array();
			$row['fy'] = $myList->from_years;
			$row['ty'] = $myList->to_years;
			$row['amt'] = $myList->amount;
			$row['class'] = $myList->class_name;
			$button = '';
			$privileges = $session_data['privileges'];


		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "creditors_bracket_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_bracket('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';	
			   } else if ($privileges[$i]->privilege_name == "creditors_bracket_delete"){
				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_bracket('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }

			}
			
			$row['action'] = $button;
			$data[] = $row;
		}

			$output = array("data" => $data,);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_edit_bracket($id)
	{
		$data = $this->tblCreditors->get_by_id_creditors_bracket($id);
		echo json_encode($data);
	}

	public function ajax_add_bracket()
	{	
			$data = array(
			'from_years' => $this->input->post('fy'),
			'to_years' => $this->input->post('ty'),
			'amount' => $this->input->post('amount'),
			'creditor_class_id' => $this->input->post('class'),);
			$insert = $this->tblCreditors->save_creditors_bracket($data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_update_bracket()
	{
			$data = array(
			'from_years' => $this->input->post('fy'),
			'to_years' => $this->input->post('ty'),
			'amount' => $this->input->post('amount'),
			'creditor_class_id' => $this->input->post('class'),);
			$this->tblCreditors->update_creditors_bracket(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_bracket($id)
	{
			$this->tblCreditors->delete_by_id_creditors_bracket($id);
			echo json_encode(array("status" => TRUE));
	}

	//CLASSIFICATION - SECTION	
	public function ajax_list_classification() 
	{
	    $session_data = $this->session->userdata('logged_in');
		$list = $this->tblCreditors->get_datatables_creditors_class();
		$data = array();
		foreach ($list as $myList)
		{
			$row = array();
			$row['class'] = $myList->class_name;
			$button = '';
			$privileges = $session_data['privileges'];

		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "creditors_class_edit") 
               {
					 $button = $button.'<a class="btn btn-sm btn-primary" title="Edit" onclick="edit_class('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';	
			   } else if ($privileges[$i]->privilege_name == "creditors_class_delete"){
				 	$button = $button.'<a class="btn btn-sm btn-danger" title="Delete" onclick="delete_class('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }
			}
			
			$row['action'] = $button;
			$data[] = $row;
		}

			$output = array("data" => $data,);
		//output to json format
		echo json_encode($output);
	}

	public function ajax_edit_classification($id)
	{
		$data = $this->tblCreditors->get_by_id_creditors_class($id);
		echo json_encode($data);
	}

	public function ajax_add_classification()
	{	
			$data = array(
			'class_name' => $this->input->post('class'));
			$insert = $this->tblCreditors->save_creditors_class($data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_update_classification()
	{
			$data = array(
			'class_name' => $this->input->post('class'));
			$this->tblCreditors->update_creditors_class(array('id' => $this->input->post('id')), $data);
			echo json_encode(array("status" => TRUE));
	}

	public function ajax_delete_classification($id)
	{
			$this->tblCreditors->delete_by_id_creditors_class($id);
			echo json_encode(array("status" => TRUE));
	}

	//CREDITORS - SECTION
	public function ajax_add_creditors()
	{	
			$data = array(
			'lastname' => $this->input->post('lname'),
			'firstname' => $this->input->post('fname'),
			'middlename' => $this->input->post('mname'),
			'suffix' => $this->input->post('suffix'),
			'fullname' => $this->input->post('fname').' '.substr($this->input->post('fname'),0,1).' '.$this->input->post('lname'),
			'picture' => $this->input->post('pic'),
			'gender' => $this->input->post('gender'),
			'civil_status' => $this->input->post('civil'),
			'age' => $this->input->post('age'),
			'Address' => $this->input->post('address'),
			'mobileno' => $this->input->post('mobo'),
			'telno' => $this->input->post('telno'),
			'emailadd' => $this->input->post('emailadd'),
			'birthdate' => $this->input->post('dob'),
			'no_dependents' => $this->input->post('no_dep'),
			'no_studying' => $this->input->post('no_stud'),
			'home_type' => $this->input->post('hometype'),
			'employer' => $this->input->post('employer'),
			'employer_address' => $this->input->post('emp_address'),
			'emp_position' => $this->input->post('emp_position'),
			'employer_contactno' => $this->input->post('emp_contactno'),
			'employed_date' => $this->input->post('employeddate'),
			'lengthofservice' => $this->input->post('los'),
			'employee_code' => $this->input->post('emp_code'),
			'salary_level' => $this->input->post('sal_level'),
			'employee_class_id' => 1,
			'salary_daily' => $this->input->post('sal_daily'),
			'salary_monthly' => $this->input->post('sal_monthly'),
			'supervisor_name' => $this->input->post('super_name'),
			'supervisor_contact' => $this->input->post('super_contactno'),
			'isnotactive' => '',
			'remarks' => $this->input->post('remarks'),
			);
			$insert = $this->tblCreditors->save_creditors($data);
			echo json_encode(array("status" => TRUE));
	}

	//BRAKET - SECTION
	public function ajax_list_creditors() 
	{
	    $session_data = $this->session->userdata('logged_in');
		$list = $this->tblCreditors->get_datatables_creditors();
		$data = array();
		foreach ($list as $myList)
		{
			$row = array();
			$row['pic'] = $myList->picture;
			$row['fn'] = $myList->fullname;
			$row['sex'] = $myList->gender;
			$row['cs'] = $myList->civil_status;
			$row['age'] = $myList->age;
			$button = '';
			$privileges = $session_data['privileges'];

		    for ($i=0; $i<sizeof($privileges); $i++) { 
               if ($privileges[$i]->privilege_name == "creditors_creditors_edit") 
               {
					 $button = $button.'<a class="btn btn-xs btn-primary" title="Edit" onclick="edit_bracket('."'".$myList->id."'".')"><i class="glyphicon glyphicon-pencil"></i></a>';	
			   } else if ($privileges[$i]->privilege_name == "creditors_creditors_delet"){
				 	$button = $button.'<a class="btn btn-xs btn-danger" title="Delete" onclick="delete_bracket('."'".$myList->id."'".')"><i class="glyphicon glyphicon-trash"></i></a>';	  
			   }

			}
			
			$row['action'] = $button;
			$data[] = $row;
		}

			$output = array("data" => $data,);
		//output to json format
		echo json_encode($output);
	}
}
